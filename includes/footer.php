</main>

<!-- ============================================================
     FOOTER — Light & Clean
============================================================ -->
<footer aria-label="Site footer" class="bg-gray-50 border-t border-gray-100 mt-20">

    <!-- Main footer grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">

            <!-- Col 1: Brand -->
            <div class="lg:col-span-1">
                <a href="<?= $base ?>/">
                    <img src="<?= $base ?>/assets/images/logo/chulbuldesign.svg" alt="Chulbul Design" class="h-7 mb-4" width="160" height="28">
                </a>
                <p class="text-gray-500 text-sm leading-relaxed mb-5">
                    Web design &amp; development agency headquartered in <strong class="text-gray-700">Gurugram, India</strong> — serving businesses remotely across the US, Australia, UK, Canada, UAE &amp; India.
                </p>
                <!-- Social icons -->
                <div class="flex gap-3">
                    <a href="https://wa.me/919990548795" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"
                       class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:text-green-500 hover:border-green-300 hover:bg-green-50 transition">
                        <i class="bi bi-whatsapp text-base"></i>
                    </a>
                    <a href="https://www.facebook.com/chulbuldesign/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"
                       class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:text-blue-600 hover:border-blue-300 hover:bg-blue-50 transition">
                        <i class="bi bi-facebook text-base"></i>
                    </a>
                    <a href="https://www.instagram.com/chulbuldesign/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                       class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:text-pink-500 hover:border-pink-300 hover:bg-pink-50 transition">
                        <i class="bi bi-instagram text-base"></i>
                    </a>
                    <a href="https://twitter.com/ChulbulDesign/" target="_blank" rel="noopener noreferrer" aria-label="Twitter/X"
                       class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:text-gray-900 hover:border-gray-400 hover:bg-gray-50 transition">
                        <i class="bi bi-twitter-x text-base"></i>
                    </a>
                    <a href="https://www.linkedin.com/company/chulbuldesign/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"
                       class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:text-blue-700 hover:border-blue-300 hover:bg-blue-50 transition">
                        <i class="bi bi-linkedin text-base"></i>
                    </a>
                </div>
                <!-- TechBehemoths Verified Agency Badge -->
                <div class="mt-4">
                    <a href="https://techbehemoths.com/company/chulbul-design" target="_blank" rel="noopener" data-techbehemoths-verification class="inline-block opacity-95 hover:opacity-100 transition">
                        <img src="https://cdn.techbehemoths.com/public/static/validation/tb-verified-logo.svg" alt="TechBehemoths Verification" width="136" height="40" loading="lazy" />
                    </a>
                </div>
            </div>

            <!-- Col 2: Services -->
            <div>
                <h3 class="text-xs font-extrabold uppercase tracking-widest text-gray-600 mb-4">Our Services</h3>
                <ul class="space-y-2.5">
                    <li><a href="<?= $base ?>/web-design"                   class="text-gray-600 hover:text-[#EE483D] text-sm transition inline-flex items-center min-h-[26px]">Web Design</a></li>
                    <li><a href="<?= $base ?>/web-development"              class="text-gray-600 hover:text-[#EE483D] text-sm transition inline-flex items-center min-h-[26px]">Web Development</a></li>
                    <li><a href="<?= $base ?>/ecommerce-website-development"     class="text-gray-600 hover:text-[#EE483D] text-sm transition inline-flex items-center min-h-[26px]">E-Commerce Website</a></li>
                    <li><a href="<?= $base ?>/wordpress-development"        class="text-gray-600 hover:text-[#EE483D] text-sm transition inline-flex items-center min-h-[26px]">WordPress Development</a></li>
                    <li><a href="<?= $base ?>/android-app-development"      class="text-gray-600 hover:text-[#EE483D] text-sm transition inline-flex items-center min-h-[26px]">Mobile App Development</a></li>
                    <li><a href="<?= $base ?>/local-seo-services"           class="text-gray-600 hover:text-[#EE483D] text-sm transition inline-flex items-center min-h-[26px]">Online Marketing</a></li>
                </ul>
            </div>

            <!-- Col 3: Cities -->
            <div>
                <h3 class="text-xs font-extrabold uppercase tracking-widest text-gray-600 mb-4">Cities We Serve</h3>
                <div class="grid grid-cols-2 gap-x-2 gap-y-2 cbd-footer-cities">
                    <a href="<?= $base ?>/city/gurgaon"   class="text-gray-600 hover:text-[#EE483D] text-sm transition">Gurgaon</a>
                    <a href="<?= $base ?>/city/delhi"      class="text-gray-600 hover:text-[#EE483D] text-sm transition">Delhi</a>
                    <a href="<?= $base ?>/city/noida"      class="text-gray-600 hover:text-[#EE483D] text-sm transition">Noida</a>
                    <a href="<?= $base ?>/city/mumbai"     class="text-gray-600 hover:text-[#EE483D] text-sm transition">Mumbai</a>
                    <a href="<?= $base ?>/city/bangalore"  class="text-gray-600 hover:text-[#EE483D] text-sm transition">Bangalore</a>
                    <a href="<?= $base ?>/city/hyderabad"  class="text-gray-600 hover:text-[#EE483D] text-sm transition">Hyderabad</a>
                    <a href="<?= $base ?>/city/bristol"    class="text-gray-600 hover:text-[#EE483D] text-sm transition">Bristol</a>
                    <a href="<?= $base ?>/city/dallas"     class="text-gray-600 hover:text-[#EE483D] text-sm transition">Dallas</a>
                    <a href="<?= $base ?>/city/new-york"   class="text-gray-600 hover:text-[#EE483D] text-sm transition">New York</a>
                    <a href="<?= $base ?>/city/london"     class="text-gray-600 hover:text-[#EE483D] text-sm transition">London</a>
                    <a href="<?= $base ?>/city/dubai"      class="text-gray-600 hover:text-[#EE483D] text-sm transition">Dubai</a>
                    <a href="<?= $base ?>/city/toronto"    class="text-gray-600 hover:text-[#EE483D] text-sm transition">Toronto</a>
                    <a href="<?= $base ?>/city/seattle"    class="text-gray-600 hover:text-[#EE483D] text-sm transition">Seattle</a>
                    <a href="<?= $base ?>/city/kirkland"   class="text-gray-600 hover:text-[#EE483D] text-sm transition">Kirkland</a>
                    <a href="<?= $base ?>/city/chicago"    class="text-gray-600 hover:text-[#EE483D] text-sm transition">Chicago</a>
                    <a href="<?= $base ?>/city/sydney"     class="text-gray-600 hover:text-[#EE483D] text-sm transition">Sydney</a>
                </div>
                <a href="<?= $base ?>/cities" class="inline-block mt-3 text-xs hover:underline font-semibold" style="color:#c8231a;min-height:28px;display:inline-flex;align-items:center;">View all 53 cities →</a>
            </div>

            <!-- Col 4: Contact -->
            <div>
                <h3 class="text-xs font-extrabold uppercase tracking-widest text-gray-600 mb-4">Get In Touch</h3>
                <ul class="space-y-3">
                    <li class="flex items-start gap-2.5">
                        <i class="bi bi-geo-alt text-[#EE483D] text-base mt-0.5 flex-shrink-0"></i>
                        <span class="text-gray-600 text-sm">Sector 15, Flat No. 1277,<br>Gurugram, Haryana — 122001</span>
                    </li>
                    <li>
                        <a href="tel:+919990548795" class="flex items-center gap-2.5 text-gray-600 hover:text-[#EE483D] transition text-sm">
                            <i class="bi bi-telephone text-[#EE483D] text-base flex-shrink-0"></i>
                            +91 9990 548 795
                        </a>
                    </li>
                    <li>
                        <a href="mailto:info@chulbuldesign.com" class="flex items-center gap-2.5 text-gray-600 hover:text-[#EE483D] transition text-sm">
                            <i class="bi bi-envelope text-[#EE483D] text-base flex-shrink-0"></i>
                            info@chulbuldesign.com
                        </a>
                    </li>
                </ul>
                <!-- CTA -->
                <a href="<?= $base ?>/contact-us"
                   class="inline-flex items-center gap-2 mt-5 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition"
                   style="background:#c8231a;">
                    <i class="bi bi-chat-dots-fill text-xs"></i> Free Consultation
                </a>
            </div>

        </div>
    </div>

    <!-- Bottom bar -->
    <style>
        .cbd-footer-cities a,
        footer ul li a {
            min-height: 28px;
            display: inline-flex;
            align-items: center;
        }
        .cbd-footer-bottom-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            gap: 12px 24px;
        }
        @media (min-width: 1024px) {
            .cbd-footer-bottom-inner {
                flex-direction: row;
            }
        }
        .cbd-footer-links {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 8px 18px;
        }
        .cbd-footer-links a,
        .cbd-footer-cookie-btn {
            color: #6b7280;
            font-size: 12.5px;
            line-height: 1.5;
            text-decoration: none;
            transition: color .18s ease;
            white-space: nowrap;
        }
        .cbd-footer-links a:hover,
        .cbd-footer-cookie-btn:hover {
            color: #EE483D;
        }
        .cbd-footer-cookie-btn {
            background: transparent;
            border: 0;
            padding: 0;
            cursor: pointer;
            font-family: inherit;
        }
        .cbd-footer-sep {
            color: #d1d5db;
            font-size: 12px;
            user-select: none;
        }
    </style>
    <div class="border-t border-gray-200 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 cbd-footer-bottom-inner">
            <p class="text-xs" style="margin:0;color:#4b5563;">
                &copy; 2013&ndash;<?php echo date('Y'); ?> Chulbul Design LLP. All rights reserved.
            </p>
            <nav class="cbd-footer-links" aria-label="Footer legal and quick links">
                <a href="<?= $base ?>/about">About</a>
                <a href="<?= $base ?>/blog/">Blog</a>
                <a href="<?= $base ?>/contact-us">Contact</a>
                <a href="<?= $base ?>/cities">Cities</a>
                <span class="cbd-footer-sep" aria-hidden="true">|</span>
                <a href="<?= $base ?>/privacy-policy">Privacy Policy</a>
                <a href="<?= $base ?>/terms-of-service">Terms of Service</a>
                <a href="<?= $base ?>/cookie-policy">Cookie Policy</a>
                <a href="<?= $base ?>/refund-cancellation-policy">Refund Policy</a>
                <a href="<?= $base ?>/disclaimer">Disclaimer</a>
                <button type="button" onclick="window.cbdOpenCookieSettings && window.cbdOpenCookieSettings()" class="cbd-footer-cookie-btn">Cookie Settings</button>
            </nav>
        </div>
    </div>

</footer>

<?php require_once __DIR__ . '/cookie-consent.php'; ?>

<script src="<?= $base ?>/assets/js/main.js" defer></script>
<script src="<?= $base ?>/assets/js/site-analytics.js?v=<?= (int) (@filemtime(__DIR__ . '/../assets/js/site-analytics.js') ?: 1) ?>"
        data-endpoint="<?= $base ?>/analytics-collect.php" defer></script>

<!-- Floating WhatsApp consultation CTA -->
<a href="https://wa.me/919990548795?text=Hi%20Chulbul%20Design%2C%20I%20would%20like%20a%20free%20website%20consultation."
   class="cbd-whatsapp-float"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat with Chulbul Design on WhatsApp for a free consultation">
    <span class="cbd-whatsapp-icon" aria-hidden="true">
        <i class="bi bi-whatsapp"></i>
    </span>
    <span class="cbd-whatsapp-copy">
        <span class="cbd-whatsapp-kicker">Chat with an expert</span>
        <strong>Free Consultation</strong>
    </span>
    <span class="cbd-whatsapp-status" aria-hidden="true"></span>
</a>

<!-- Back to Top -->
<button id="back-to-top" onclick="window.scrollTo({top:0,behavior:'smooth'})" aria-label="Back to top">
    <i class="bi bi-arrow-up"></i>
</button>
<script>
(function(){
    var btn = document.getElementById('back-to-top');
    window.addEventListener('scroll', function(){
        if (window.scrollY > 300) {
            btn.style.opacity = '1';
            btn.style.transform = 'translateY(0)';
            btn.style.pointerEvents = 'auto';
        } else {
            btn.style.opacity = '0';
            btn.style.transform = 'translateY(12px)';
            btn.style.pointerEvents = 'none';
        }
    }, {passive:true});
})();
</script>

</body>
</html>
