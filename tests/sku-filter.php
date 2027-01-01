<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli' && !(defined('SHWC_SYNC_TEST_RUNNER') && SHWC_SYNC_TEST_RUNNER === true)) {
    http_response_code(404);
    exit(2);
}

define('ABSPATH', '/');
function add_action(...$args): void {}
function register_activation_hook(...$args): void {}
function add_filter(...$args): void {}
function plugin_basename(string $path): string { return basename($path); }
function get_bloginfo(string $field): string { return 'Synthetic Store'; }
function sanitize_title(string $name): string { return strtolower(str_replace(' ', '-', $name)); }
function home_url(string $path): string { return 'https://example.invalid' . $path; }
function get_option(string $name, $default = false) {
    return $name === 'shwc_sync_options' ? ['exclude_skus' => $GLOBALS['sku_blacklist']] : $default;
}
function wp_parse_args(array $values, array $defaults): array { return array_replace($defaults, $values); }
function get_post_meta(...$args): string { return ''; }
function wc_get_product_term_ids(...$args): array { return []; }

final class WC_Product {
    public function __construct(private string $sku) {}
    public function get_id(): int { return 123; }
    public function get_sku(): string { return $this->sku; }
    public function is_in_stock(): bool { return true; }
}

$pluginFile = $argv[1] ?? dirname(__DIR__) . '/shooters-hub-woocommerce-sync.php';
if (!is_file($pluginFile)) {
    fwrite(STDERR, 'Plugin file not found: ' . $pluginFile . PHP_EOL);
    exit(2);
}
require $pluginFile;

$plugin = Shooters_Hub_WooCommerce_Sync::instance();
$filter = new ReflectionMethod($plugin, 'should_sync_product');
$cases = [
    ['zero SKU on blacklist', "OTHER\r\n 0 \r\n", '0', false],
    ['zero SKU absent from blacklist', "OTHER\n", '0', true],
    ['ordinary SKU on blacklist', "  ABC-123 \n", 'ABC-123', false],
    ['nonmatching SKU remains eligible', "ABC-123\n", 'ABC', true],
    ['empty SKU remains eligible', " \r\n\t\r\n0\n", '', true],
    ['blacklist matches case exactly', "abc\n", 'ABC', true],
];
$passed = true;
foreach ($cases as [$name, $blacklist, $sku, $expected]) {
    $GLOBALS['sku_blacklist'] = $blacklist;
    $result = $filter->invoke($plugin, new WC_Product($sku));
    $match = $expected === $result;
    $passed = $passed && $match;
    echo ($match ? 'PASS' : 'FAIL') . ' ' . $name . PHP_EOL;
}
echo $passed ? 'SKU_FILTER_PASS' : 'SKU_FILTER_FAIL';
exit($passed ? 0 : 1);
