<?php

declare(strict_types=1);

if ($argc < 2) {
    fwrite(STDERR, "Usage: php scripts/validate-package.php <archive.zip|archive.tar.gz>\n");
    exit(2);
}
$archive = realpath($argv[1]);
if ($archive === false || ! is_file($archive)) {
    fwrite(STDERR, "Archive not found.\n");
    exit(2);
}
$temp = sys_get_temp_dir() . '/cde-package-' . bin2hex(random_bytes(6));
mkdir($temp, 0700, true);
$command = str_ends_with($archive, '.zip')
    ? 'unzip -q ' . escapeshellarg($archive) . ' -d ' . escapeshellarg($temp)
    : 'tar -xzf ' . escapeshellarg($archive) . ' -C ' . escapeshellarg($temp);
exec($command . ' 2>&1', $output, $code);
if ($code !== 0) {
    fwrite(STDERR, "Extraction failed:\n" . implode("\n", $output) . "\n");
    exit(1);
}
$root = $temp . '/ConferenceDiscountEligibility';
$required = [
    'index.php',
    'index.yaml',
    'composer.json',
    'vendor/autoload.php',
    'src/ConferenceDiscountEligibilityPlugin.php',
    'src/Support/ReasonForm.php',
    'database/migrations/2026_08_04_000003_add_encrypted_coupon_code_to_conference_discount_coupons.php',
    'RESEARCH.md',
    'ARCHITECTURE.md',
    'SECURITY.md',
    'UPGRADE-1.4.0.md',
    'UPGRADE-1.4.1.md',
    'UPGRADE-1.4.2.md',
    'sample-discount-import.csv',
];
$errors = [];
$entries = array_values(array_diff(scandir($temp) ?: [], ['.','..']));
if ($entries !== ['ConferenceDiscountEligibility']) {
    $errors[] = 'Archive must contain exactly one ConferenceDiscountEligibility root folder.';
}
foreach ($required as $file) {
    if (! is_file($root . '/' . $file)) {
        $errors[] = 'Missing ' . $file;
    }
}
if (is_dir($root . '/ConferenceDiscountEligibility')) {
    $errors[] = 'Duplicate nested root folder detected.';
}
$manifest = (string) file_get_contents($root . '/index.yaml');
if (! preg_match('/^version:\s*"1\.4\.2"\s*$/m', $manifest)) {
    $errors[] = 'Manifest version is not 1.4.2.';
}
if (! str_contains($manifest, 'sitewide: true')) {
    $errors[] = 'Manifest must use sitewide discovery and enablement on supported Leconfe releases.';
}
if ($errors !== []) {
    fwrite(STDERR, implode("\n", $errors) . "\n");
    exit(1);
}
echo "Package structure valid for Conference Discount Eligibility 1.4.2: one root folder; index.php and index.yaml are at the expected level.\n";
