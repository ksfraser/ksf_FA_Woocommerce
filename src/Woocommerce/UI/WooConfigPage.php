<?php
declare(strict_types=1);

namespace ksfraser\FrontAccounting\Woocommerce\UI;

use ksfraser\FrontAccounting\Woocommerce\WooRestClientInterface;
use ksfraser\FrontAccounting\Woocommerce\LoggerInterface;

/**
 * WooCommerce Admin — configuration page.
 *
 * Single Responsibility: render and persist the WooCommerce connection
 * settings (URL, consumer key/secret, SSL, CA bundle, timeout) held as FA
 * company preferences, and offer an authenticated round-trip test.
 *
 * This is an SRP UI class routed to by the module front controller
 * (index.php). It replaces the old read-only pages/admin.php.
 *
 * @since 1.1.0
 * @package ksf_FA_Woocommerce
 */
class WooConfigPage
{
    public const PAGE_SECURITY = 'SA_WOOCOMMERCE_STAGING';

    private $hooks;
    private $restClient;
    private $logger;

    /**
     * @param mixed                    $hooks       hooks_ksf_FA_Woocommerce instance
     * @param WooRestClientInterface|null $restClient
     * @param LoggerInterface|null     $logger
     */
    public function __construct($hooks, WooRestClientInterface $restClient = null, LoggerInterface $logger = null)
    {
        $this->hooks = $hooks;
        $this->restClient = $restClient;
        $this->logger = $logger;
    }

    /**
     * Security area required before the session boots.
     *
     * @return string
     */
    public function getSecurityArea(): string
    {
        return self::PAGE_SECURITY;
    }

    /**
     * Run the request: handle POST save/test, then render.
     *
     * @return void
     */
    public function run(): void
    {
        $message = '';
        $error = '';

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (isset($_POST['save_config'])) {
                    $result = $this->saveConfig();
                    if (isset($result['error'])) {
                        $error = $result['error'];
                    } else {
                        $message = _('WooCommerce settings saved.');
                    }
                } elseif (isset($_POST['test_connection'])) {
                    $result = $this->testConnection();
                    if (isset($result['error'])) {
                        $error = $result['error'];
                    } else {
                        $message = $result['message'];
                    }
                }
            }
        } catch (\Throwable $e) {
            $error = _('Save failed: ') . $e->getMessage();
            if ($this->logger) {
                $this->logger->error('WooConfigPage save failed: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            }
        }

        $this->render($message, $error);
    }

    /**
     * Persist submitted WooCommerce settings as company preferences.
     *
     * @return array
     */
    private function saveConfig(): array
    {
        $fields = [
            'woocommerce_url'        => $_POST['woocommerce_url'] ?? '',
            'woocommerce_key'        => $_POST['woocommerce_key'] ?? '',
            'woocommerce_secret'     => $_POST['woocommerce_secret'] ?? '',
            'woocommerce_verify_ssl' => !empty($_POST['woocommerce_verify_ssl']) ? '1' : '',
            'woocommerce_ca_bundle'  => $_POST['woocommerce_ca_bundle'] ?? '',
            'woocommerce_timeout'    => (int)($_POST['woocommerce_timeout'] ?? 30),
        ];

        foreach ($fields as $pref => $value) {
            $type = $pref === 'woocommerce_timeout' ? 'int' : 'text';
            $length = $pref === 'woocommerce_timeout' ? 10 : 255;
            set_company_pref($pref, 'setup', $type, $length, $value);
        }

        // Bust the config cache so the next service build picks up new values.
        if (isset($GLOBALS['woo_sync_config_cache'])) {
            unset($GLOBALS['woo_sync_config_cache']);
        }

        return [];
    }

    /**
     * Run an authenticated system_status call against WooCommerce.
     *
     * @return array
     */
    private function testConnection(): array
    {
        if ($this->restClient === null) {
            return ['error' => _('REST client not available.')];
        }

        try {
            $status = $this->restClient->get('system_status');
            $environment = isset($status['environment']) ? $status['environment'] : [];
            $version = isset($environment['version']) ? $environment['version'] : '?';
            $siteUrl = isset($environment['site_url']) ? $environment['site_url'] : '';

            if ($this->logger) {
                $this->logger->info(sprintf(
                    'WooCommerce connection test OK: %s at %s',
                    $version,
                    $siteUrl
                ));
            }

            return [
                'message' => sprintf(
                    _('Connected to WooCommerce %s at %s'),
                    $version,
                    $siteUrl
                ),
            ];
        } catch (\Exception $e) {
            if ($this->logger) {
                $this->logger->error('WooCommerce connection test failed: ' . $e->getMessage());
            }
            return ['error' => _('Connection failed: ') . $e->getMessage()];
        }
    }

    /**
     * Render the configuration form.
     *
     * @param string $message
     * @param string $error
     * @return void
     */
    private function render(string $message = '', string $error = ''): void
    {
        $config = $this->hooks->get_woo_config();

        $title = _('WooCommerce Admin');

        $ajax = in_ajax();
        if (!$ajax) {
            page($title);
        }

        if ($message) {
            display_notification($message);
        }
        if ($error) {
            display_error($error);
        }
        ?>
        <div class="woo-config-container" style="max-width: 700px; margin: 20px auto;">
            <h1><?php echo $title; ?></h1>

            <form method="POST" action="">
                <table class="table">
                    <tr>
                        <td class="label"><?php echo _('WooCommerce URL'); ?></td>
                        <td>
                            <input type="text" name="woocommerce_url" size="60"
                                   value="<?php echo htmlspecialchars($config['wc_url'] ?? ''); ?>"/>
                            <br/><span class="small">
                                <?php echo _('Example: https://store.example.com'); ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label"><?php echo _('Consumer Key'); ?></td>
                        <td>
                            <input type="text" name="woocommerce_key" size="60"
                                   value="<?php echo htmlspecialchars($config['wc_key'] ?? ''); ?>"/>
                        </td>
                    </tr>
                    <tr>
                        <td class="label"><?php echo _('Consumer Secret'); ?></td>
                        <td>
                            <input type="text" name="woocommerce_secret" size="60"
                                   value="<?php echo htmlspecialchars($config['wc_secret'] ?? ''); ?>"/>
                        </td>
                    </tr>
                    <tr>
                        <td class="label"><?php echo _('Verify SSL Certificate'); ?></td>
                        <td>
                            <input type="checkbox" name="woocommerce_verify_ssl" value="1"
                                   <?php echo !empty($config['verify_ssl']) ? 'checked' : ''; ?>/>
                        </td>
                    </tr>
                    <tr>
                        <td class="label"><?php echo _('CA Bundle Path'); ?></td>
                        <td>
                            <input type="text" name="woocommerce_ca_bundle" size="60"
                                   value="<?php echo htmlspecialchars($config['ca_bundle'] ?? ''); ?>"/>
                            <br/><span class="small">
                                <?php echo _('Path to a CA bundle file readable by the FA container.'); ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label"><?php echo _('API Timeout (seconds)'); ?></td>
                        <td>
                            <input type="number" name="woocommerce_timeout" size="6"
                                   value="<?php echo (int)($config['timeout'] ?? 30); ?>"/>
                        </td>
                    </tr>
                </table>
                <br/>
                <input type="submit" name="save_config" value="<?php echo _('Save Settings'); ?>" class="button"/>
                <input type="submit" name="test_connection" value="<?php echo _('Test Connection'); ?>" class="button"/>
            </form>

            <div style="margin-top: 20px; padding: 10px; background: #f5f5f5;">
                <strong><?php echo _('Status'); ?></strong><br/>
                <?php echo _('URL:'); ?> 
                <?php echo $config['wc_url'] !== '' ? htmlspecialchars($config['wc_url']) : _('Not configured'); ?><br/>
                <?php echo _('Consumer Key:'); ?> 
                <?php echo $config['wc_key'] !== '' ? _('Configured') : _('Not configured'); ?><br/>
                <?php echo _('Consumer Secret:'); ?> 
                <?php echo $config['wc_secret'] !== '' ? _('Configured') : _('Not configured'); ?><br/>
                <?php echo _('SSL Verification:'); ?> 
                <?php echo !empty($config['verify_ssl']) ? _('Enabled') : _('Disabled'); ?><br/>
            </div>
        </div>
        <?php
        if (!$ajax) {
            end_page();
        }
    }
}
