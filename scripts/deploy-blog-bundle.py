"""Publish a reviewed bundle through an authenticated, temporary FTP runner."""
import ftplib
import http.client
import hashlib
import io
import json
import os
from pathlib import Path
import re
import secrets
import socket
import urllib.error
import time
import urllib.request


def main():
    upgrade_mode = bool(os.environ.get('UPGRADE_BUNDLE'))
    metadata_mode = bool(os.environ.get('METADATA_BUNDLE'))
    spoke_mode = bool(os.environ.get('SPOKE_BUNDLE'))
    city_mode = bool(os.environ.get('CITY_BUNDLE')) and not spoke_mode
    bundle = os.environ['METADATA_BUNDLE'] if metadata_mode else (os.environ['SPOKE_BUNDLE'] if spoke_mode else (os.environ['CITY_BUNDLE'] if city_mode else os.environ.get('BLOG_BUNDLE', '')))
    valid = bundle == 'seo_metadata_2026_10_25.json' if metadata_mode else (bundle == 'seo_spokes_seattle_2026_10_09.json' if spoke_mode else (bundle == 'seo_city_seattle_2026_10_09.json' if city_mode else re.fullmatch(r'blogs_[a-z0-9_]+\.json', bundle)))
    if upgrade_mode:
        bundle = os.environ['UPGRADE_BUNDLE']
        valid = re.fullmatch(r'blog_page1_upgrade_[0-9_]+\.json', bundle)
    if not valid:
        raise ValueError('Invalid bundle filename')
    bundle_bytes = (Path(__file__).parent / bundle).read_bytes()
    posts = json.loads(bundle_bytes)
    if upgrade_mode:
        posts = posts['posts']
    if city_mode and posts.get('city_slug') != 'seattle':
        raise ValueError('Invalid city bundle')
    if spoke_mode and [p['slug'] for p in posts] != ['contractor-web-design', 'ecommerce-development', 'small-business-web-design', 'wordpress-developer']:
        raise ValueError('Invalid Seattle service scope')
    if not upgrade_mode and not metadata_mode and not city_mode and not spoke_mode and len(posts) not in (2, 4):
        raise ValueError('Expected two or four articles')
    token = secrets.token_hex(32)
    filename = 'cbd-publish-' + secrets.token_hex(16) + '.php'
    # Never place the bearer secret in a URL, repository, or log.
    print('::add-mask::' + token, flush=True)
    source = '''<?php
ini_set('display_errors', '0');
header('Content-Type: application/json');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'
    || time() > EXPIRY
    || !hash_equals('TOKEN_HASH', hash('sha256', (string)($_SERVER['HTTP_X_CBD_PUBLISH_TOKEN'] ?? '')))) {
    http_response_code(404); exit;
}
try {
    if (!hash_equals('BUNDLE_HASH', hash_file('sha256', __DIR__ . '/scripts/BUNDLE'))) {
        throw new RuntimeException('Bundle verification failed.');
    }
    define('CBD_DEPLOY_BLOG_AUTHORIZED', true);
    require __DIR__ . '/scripts/publish-blog-bundle.php';
    echo json_encode(cbd_publish_blog_bundle('BUNDLE'), JSON_THROW_ON_ERROR);
} catch (Throwable $error) {
    error_log('Editorial publish failed: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Editorial publish failed; review server logs.']);
}
'''.replace('EXPIRY', str(int(time.time()) + 600)).replace('TOKEN_HASH', hashlib.sha256(token.encode()).hexdigest()).replace('BUNDLE_HASH', hashlib.sha256(bundle_bytes).hexdigest()).replace('BUNDLE', bundle)
    if upgrade_mode:
        # Rehearse first; write nothing unless every post and every edit is found.
        source = source.replace('publish-blog-bundle.php', 'publish-blog-ctr-upgrade.php').replace(
            "echo json_encode(cbd_publish_blog_bundle('" + bundle + "'), JSON_THROW_ON_ERROR);",
            "$result = cbd_publish_blog_ctr_upgrade('" + bundle + "', true);\n"
            "    if ($result['missing_slugs'] || $result['edits_not_found']) $result['success'] = false;\n"
            "    else $result = cbd_publish_blog_ctr_upgrade('" + bundle + "');\n"
            "    echo json_encode($result, JSON_THROW_ON_ERROR);")
        if 'cbd_publish_blog_bundle' in source:
            raise RuntimeError('Upgrade runner was not prepared')
    if spoke_mode:
        source = source.replace('publish-blog-bundle.php', 'publish-seattle-spokes.php').replace('cbd_publish_blog_bundle', 'cbd_publish_seattle_spokes')
    if city_mode:
        source = source.replace('publish-blog-bundle.php', 'publish-city-seo.php').replace('cbd_publish_blog_bundle', 'cbd_publish_city_seo')
    if metadata_mode:
        source = source.replace('publish-blog-bundle.php', 'publish-metadata.php').replace('cbd_publish_blog_bundle', 'cbd_publish_metadata')
    def connect_ftp():
        ftp = ftplib.FTP(timeout=60)
        print('Connecting to FTP server port 21...', flush=True)
        ftp.connect(os.environ['FTP_SERVER'], 21)
        print('Connected. Sending FTP login...', flush=True)
        ftp.login(os.environ['FTP_USERNAME'], os.environ['FTP_PASSWORD'])
        print('FTP login succeeded.', flush=True)
        ftp.cwd('./')
        return ftp

    # Use separate FTP sessions so an HTTPS request cannot leave cleanup using
    # an idle control connection. Remove only this publisher's temporary files.
    with connect_ftp() as ftp:
        ftp.storbinary('STOR scripts/' + bundle, io.BytesIO(bundle_bytes))
        repo_root = Path(__file__).resolve().parent.parent
        for img_rel in sorted(set(re.findall(r'assets/images/uploads/[a-z0-9._-]+\.(?:jpg|jpeg|png|webp)', bundle_bytes.decode('utf-8', errors='ignore')))):
            img_path = repo_root / img_rel
            if img_path.is_file():
                ftp.storbinary('STOR ' + img_rel, io.BytesIO(img_path.read_bytes()))
        for old_name in ftp.nlst():
            if re.fullmatch(r'cbd-publish-[a-f0-9]{32}\.php', old_name):
                ftp.delete(old_name)
        ftp.storbinary('STOR ' + filename, io.BytesIO(source.encode()))
    try:
        request = urllib.request.Request('https://www.chulbuldesign.com/' + filename, data=b'publish=1', headers={'X-CBD-Publish-Token': token, 'User-Agent': 'Mozilla/5.0 (compatible; ChulbulDeployMonitor/1.0)', 'Content-Type': 'application/x-www-form-urlencoded'}, method='POST')
        # HTTPS certificate verification stays enabled; redirects are not needed.
        class NoRedirect(urllib.request.HTTPRedirectHandler):
            def redirect_request(self, req, fp, code, msg, headers, newurl):
                return None
        opener = urllib.request.build_opener(NoRedirect())
        def open_with_retry(request, timeout=30):
            for attempt in range(3):
                try:
                    return opener.open(request, timeout=timeout)
                except urllib.error.URLError as error:
                    # Retry transport/DNS errors, never certificate or HTTP errors.
                    if not isinstance(error.reason, (socket.gaierror, TimeoutError, ConnectionError)) or attempt == 2:
                        raise
                except (http.client.RemoteDisconnected, TimeoutError):
                    if attempt == 2:
                        raise
                time.sleep(2 ** (attempt + 1))
        with open_with_retry(request, timeout=30) as response:
            result = json.load(response)
        if upgrade_mode:
            print(json.dumps(result), flush=True)
            if not result.get('success') or result.get('dry_run') or result.get('posts_updated', 0) + result.get('posts_unchanged', 0) != len(posts):
                raise RuntimeError('Upgrade was not applied; see the response above')
        elif metadata_mode:
            if not result.get('success') or result.get('paths') != [post['path'] for post in posts] or result.get('missing_local') or result.get('updated', 0) + result.get('unchanged', 0) != len(posts):
                raise RuntimeError('Publication response did not confirm reviewed metadata')
        elif spoke_mode:
            if not result.get('success') or result.get('city_slug') != 'seattle' or result.get('slugs') != [p['slug'] for p in posts]:
                raise RuntimeError('Publication response did not confirm four Seattle services')
        elif city_mode:
            if not result.get('success') or result.get('city_slug') != 'seattle' or result.get('faq_count') != 7:
                raise RuntimeError('Publication response did not confirm Seattle update')
        else:
            expected = [post['slug'] for post in posts]
            if not result.get('success') or result.get('slugs') != expected or result.get('inserted', 0) + result.get('unchanged', 0) + result.get('updated', 0) != len(posts):
                raise RuntimeError('Publication response did not confirm the reviewed articles')
        print(json.dumps(result), flush=True)
    finally:
        with connect_ftp() as ftp:
            ftp.delete(filename)
            print('Temporary publication runner removed.', flush=True)
    # Confirm each live article, its canonical URL and sitemap inclusion.
    sitemap_request = urllib.request.Request('https://www.chulbuldesign.com/sitemap.xml', headers={'User-Agent': 'Mozilla/5.0 (compatible; ChulbulDeployMonitor/1.0)'})
    with open_with_retry(sitemap_request, timeout=30) as response:
        sitemap = response.read().decode()
    if upgrade_mode:
        import html
        for post in posts:
            url = 'https://www.chulbuldesign.com/blog/' + post['slug']
            request = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0 (compatible; ChulbulDeployMonitor/1.0)'})
            with open_with_retry(request, timeout=60) as response:
                markup = response.read().decode()
            if any(html.escape(post[field], quote=False) not in markup for field in ('title', 'meta_title')) or url not in sitemap:
                raise RuntimeError('Live upgrade verification failed: ' + post['slug'])
            print('Verified live upgrade: ' + url, flush=True)
        return
    if metadata_mode:
        import html
        # Spot-check each repository type here; the full live crawl is reviewed separately.
        for path in ['/city/noida', '/city/pune/ecommerce-development', '/blog/wordpress-vs-shopify', '/api-integration', '/nextjs-development']:
            post = next(post for post in posts if post['path'] == path)
            url = 'https://www.chulbuldesign.com' + path
            request = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0 (compatible; ChulbulDeployMonitor/1.0)'})
            with open_with_retry(request, timeout=60) as response:
                markup = response.read().decode()
            if any(html.escape(value, quote=False) not in markup for value in post['after'].values()) or url not in sitemap:
                raise RuntimeError('Live metadata verification failed: ' + path)
            print('Verified live metadata: ' + url, flush=True)
        return
    if spoke_mode:
        import html
        for post in posts:
            url = 'https://www.chulbuldesign.com/city/seattle/' + post['slug']
            request = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0 (compatible; ChulbulDeployMonitor/1.0)'})
            with open_with_retry(request, timeout=60) as response:
                markup = response.read().decode()
            if html.escape(post['after']['meta_title']) not in markup or post['after']['heading_html'] not in markup or 'city-service-v3' not in markup or url not in markup or url not in sitemap:
                raise RuntimeError('Live service verification failed: ' + post['slug'])
            print('Verified live Seattle service, enquiry form and sitemap: ' + url, flush=True)
        return
    if city_mode:
        import html
        checks = [('https://www.chulbuldesign.com/city/seattle', [html.escape(posts['city']['after']['meta_title']), 'What Your Seattle Web Design &amp; Development Project Includes'])]
        checks += [('https://www.chulbuldesign.com/blog/' + post['slug'], ['Seattle web design and development services']) for post in posts['blogs']]
        for url, phrases in checks:
            request = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0 (compatible; ChulbulDeployMonitor/1.0)'})
            with open_with_retry(request, timeout=60) as response:
                markup = response.read().decode()
            if any(phrase not in markup for phrase in phrases) or url not in markup or url not in sitemap:
                raise RuntimeError('Live Seattle verification failed: ' + url)
            print('Verified live Seattle content and sitemap: ' + url, flush=True)
        return
    for post in posts:
        url = 'https://www.chulbuldesign.com/blog/' + post['slug']
        request = urllib.request.Request(url, headers={'User-Agent': 'ChulbulDeployMonitor/1.0'})
        with open_with_retry(request, timeout=60) as response:
            markup = response.read().decode()
        if post['title'] not in markup or url not in markup or url not in sitemap:
            raise RuntimeError('Live article verification failed: ' + post['slug'])
        print('Verified live article and sitemap: ' + url, flush=True)


if __name__ == '__main__':
    main()
