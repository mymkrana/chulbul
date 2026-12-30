<?php
require_once __DIR__ . '/database.php';

/** Thrown when one visitor sends too many enquiries in a short time. */
final class CbdLeadLimitException extends RuntimeException {}

const CBD_LEAD_LIMIT = 5;          // enquiries per visitor…
const CBD_LEAD_LIMIT_MINUTES = 10; // …within this many minutes

/** Store every public enquiry in the admin Leads inbox. */
function cbd_save_lead(string $name, string $phone, string $business, string $message, string $source): int
{
    $pdo = cbd_database();
    if (!$pdo) {
        throw new RuntimeException('Database unavailable');
    }

    $pdo->exec("CREATE TABLE IF NOT EXISTS leads (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        name       VARCHAR(120) NOT NULL,
        phone      VARCHAR(20)  NOT NULL,
        business   VARCHAR(160) DEFAULT NULL,
        message    TEXT         DEFAULT NULL,
        source     VARCHAR(80)  DEFAULT NULL,
        ip         VARCHAR(45)  DEFAULT NULL,
        created_at DATETIME     DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // The server is reached directly, so any forwarded-IP header could be faked.
    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '');
    if ($ip !== '') {
        $recent = $pdo->prepare('SELECT COUNT(*) FROM leads WHERE ip = ? AND created_at > NOW() - INTERVAL ' . CBD_LEAD_LIMIT_MINUTES . ' MINUTE');
        $recent->execute([$ip]);
        if ((int)$recent->fetchColumn() >= CBD_LEAD_LIMIT) throw new CbdLeadLimitException('Too many enquiries');
    }

    $pdo->prepare("INSERT INTO leads (name, phone, business, message, source, ip) VALUES (?,?,?,?,?,?)")
        ->execute([$name, $phone, $business, $message, $source, $ip]);

    return (int)$pdo->lastInsertId();
}

function cbd_lead_recipients(bool $contactForm = false): array
{
    $recipients = ['chulbuldesign@gmail.com', 'sales@chulbuldesign.com'];
    if ($contactForm) $recipients[] = 'info@chulbuldesign.com';
    return $recipients;
}
