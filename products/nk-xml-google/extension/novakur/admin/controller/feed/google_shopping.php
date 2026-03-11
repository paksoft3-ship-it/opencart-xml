<?php
namespace Opencart\Admin\Controller\Extension\Novakur\Feed;

class GoogleShopping extends \Opencart\System\Engine\Controller {
    private array $error = [];

    public function index(): void {
        $this->load->language('extension/novakur/feed/google_shopping');

        $this->document->setTitle($this->language->get('heading_title'));

        $store_id = isset($this->request->get['store_id']) ? (int)$this->request->get['store_id'] : 0;

        $data['breadcrumbs'] = [];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
        ];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_extension'),
            'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=feed')
        ];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('extension/novakur/feed/google_shopping', 'user_token=' . $this->session->data['user_token'] . '&store_id=' . $store_id)
        ];

        $data['save'] = $this->url->link('extension/novakur/feed/google_shopping.save', 'user_token=' . $this->session->data['user_token'] . '&store_id=' . $store_id);
        $data['clear_cache'] = $this->url->link('extension/novakur/feed/google_shopping.clearCache', 'user_token=' . $this->session->data['user_token'] . '&store_id=' . $store_id);
        $data['back'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=feed');

        $data['feed_url'] = html_entity_decode($this->config->get('config_url') . 'index.php?route=extension/novakur/feed/google_shopping', ENT_QUOTES, 'UTF-8');
        $data['merchant_center_url'] = 'https://merchants.google.com/';

        $this->load->model('setting/setting');
        $setting_info = $this->model_setting_setting->getSetting('feed_google_shopping', $store_id);

        $defaults = [
            'feed_google_shopping_status' => '0',
            'feed_google_shopping_store_id' => (string)$store_id,
            'feed_google_shopping_currency_code' => 'TRY',
            'feed_google_shopping_language_id' => (string)$this->config->get('config_language_id'),
            'feed_google_shopping_include_out_of_stock' => '0',
            'feed_google_shopping_brand_attribute_id' => '0',
            'feed_google_shopping_gtin_attribute_id' => '0',
            'feed_google_shopping_mpn_attribute_id' => '0',
            'feed_google_shopping_condition' => 'new',
            'feed_google_shopping_cache_hours' => '6',
            'feed_google_shopping_excluded_categories' => []
        ];

        foreach ($defaults as $key => $default) {
            if (isset($this->request->post[$key])) {
                $data[$key] = $this->request->post[$key];
            } elseif (isset($setting_info[$key])) {
                $data[$key] = $setting_info[$key];
            } else {
                $data[$key] = $default;
            }
        }

        if (!is_array($data['feed_google_shopping_excluded_categories'])) {
            $data['feed_google_shopping_excluded_categories'] = $data['feed_google_shopping_excluded_categories'] !== '' ? explode(',', (string)$data['feed_google_shopping_excluded_categories']) : [];
        }

        $data['feed_google_shopping_excluded_categories'] = array_map('intval', $data['feed_google_shopping_excluded_categories']);

        $this->load->model('setting/store');
        $data['stores'] = [
            [
                'store_id' => 0,
                'name' => $this->language->get('text_default_store')
            ]
        ];

        foreach ($this->model_setting_store->getStores() as $store) {
            $data['stores'][] = [
                'store_id' => (int)$store['store_id'],
                'name' => $store['name']
            ];
        }

        $this->load->model('localisation/language');
        $data['languages'] = $this->model_localisation_language->getLanguages();

        $this->load->model('localisation/currency');
        $data['currencies'] = array_values(array_filter(
            $this->model_localisation_currency->getCurrencies(),
            static function(array $currency): bool {
                return !isset($currency['status']) || (int)$currency['status'] === 1;
            }
        ));

        $this->load->model('catalog/attribute');
        $data['attributes'] = $this->model_catalog_attribute->getAttributes();

        $this->load->model('catalog/category');
        $data['categories'] = $this->getCategoryTree(0);

        $cache_file = DIR_CACHE . 'google_shopping.xml';

        if (is_file($cache_file)) {
            $data['last_generated'] = date('Y-m-d H:i:s', filemtime($cache_file));
        } else {
            $data['last_generated'] = $this->language->get('text_not_generated');
        }

        $language_keys = [
            'heading_title',
            'text_edit',
            'text_enabled',
            'text_disabled',
            'text_success',
            'text_home',
            'text_extension',
            'text_new',
            'text_used',
            'text_refurbished',
            'text_default_store',
            'text_clear_cache',
            'text_feed_url',
            'text_feed_status',
            'text_last_generated',
            'text_not_generated',
            'text_google_merchant_center',
            'entry_status',
            'entry_store',
            'entry_currency',
            'entry_language',
            'entry_include_out_of_stock',
            'entry_brand_attribute',
            'entry_gtin_attribute',
            'entry_mpn_attribute',
            'entry_condition',
            'entry_cache_hours',
            'entry_excluded_categories',
            'help_excluded_categories',
            'help_feed_url',
            'button_save',
            'button_back',
            'button_copy',
            'button_clear_cache',
            'button_open_merchant_center',
            'error_permission'
        ];

        foreach ($language_keys as $language_key) {
            $data[$language_key] = $this->language->get($language_key);
        }

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/novakur/feed/google_shopping', $data));
    }

    public function save(): void {
        $this->load->language('extension/novakur/feed/google_shopping');

        $json = [];
        $store_id = isset($this->request->get['store_id']) ? (int)$this->request->get['store_id'] : 0;

        if (!$this->user->hasPermission('modify', 'extension/novakur/feed/google_shopping')) {
            $json['error']['warning'] = $this->language->get('error_permission');
        }

        if (!isset($json['error'])) {
            $save = $this->request->post;

            $save['feed_google_shopping_status'] = isset($save['feed_google_shopping_status']) ? (string)(int)$save['feed_google_shopping_status'] : '0';
            $save['feed_google_shopping_store_id'] = isset($save['feed_google_shopping_store_id']) ? (string)(int)$save['feed_google_shopping_store_id'] : '0';
            $save['feed_google_shopping_language_id'] = isset($save['feed_google_shopping_language_id']) ? (string)(int)$save['feed_google_shopping_language_id'] : (string)$this->config->get('config_language_id');
            $save['feed_google_shopping_include_out_of_stock'] = isset($save['feed_google_shopping_include_out_of_stock']) ? (string)(int)$save['feed_google_shopping_include_out_of_stock'] : '0';
            $save['feed_google_shopping_brand_attribute_id'] = isset($save['feed_google_shopping_brand_attribute_id']) ? (string)(int)$save['feed_google_shopping_brand_attribute_id'] : '0';
            $save['feed_google_shopping_gtin_attribute_id'] = isset($save['feed_google_shopping_gtin_attribute_id']) ? (string)(int)$save['feed_google_shopping_gtin_attribute_id'] : '0';
            $save['feed_google_shopping_mpn_attribute_id'] = isset($save['feed_google_shopping_mpn_attribute_id']) ? (string)(int)$save['feed_google_shopping_mpn_attribute_id'] : '0';
            $save['feed_google_shopping_condition'] = in_array($save['feed_google_shopping_condition'] ?? '', ['new', 'used', 'refurbished'], true) ? $save['feed_google_shopping_condition'] : 'new';
            $save['feed_google_shopping_cache_hours'] = in_array((string)($save['feed_google_shopping_cache_hours'] ?? '6'), ['1', '6', '12', '24'], true) ? (string)$save['feed_google_shopping_cache_hours'] : '6';

            if (isset($save['feed_google_shopping_excluded_categories']) && is_array($save['feed_google_shopping_excluded_categories'])) {
                $save['feed_google_shopping_excluded_categories'] = array_map('intval', $save['feed_google_shopping_excluded_categories']);
            } else {
                $save['feed_google_shopping_excluded_categories'] = [];
            }

            $this->load->model('setting/setting');
            $this->model_setting_setting->editSetting('feed_google_shopping', $save, $store_id);

            $json['success'] = $this->language->get('text_success');
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function clearCache(): void {
        $this->load->language('extension/novakur/feed/google_shopping');

        $json = [];

        if (!$this->user->hasPermission('modify', 'extension/novakur/feed/google_shopping')) {
            $json['error'] = $this->language->get('error_permission');
        }

        if (!isset($json['error'])) {
            $cache_file = DIR_CACHE . 'google_shopping.xml';

            if (is_file($cache_file)) {
                unlink($cache_file);
            }

            $json['success'] = $this->language->get('text_cache_cleared');
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function install(): void {
        $this->load->model('setting/setting');

        $this->model_setting_setting->editSetting('feed_google_shopping', [
            'feed_google_shopping_status' => '0',
            'feed_google_shopping_store_id' => '0',
            'feed_google_shopping_currency_code' => 'TRY',
            'feed_google_shopping_language_id' => (string)$this->config->get('config_language_id'),
            'feed_google_shopping_include_out_of_stock' => '0',
            'feed_google_shopping_brand_attribute_id' => '0',
            'feed_google_shopping_gtin_attribute_id' => '0',
            'feed_google_shopping_mpn_attribute_id' => '0',
            'feed_google_shopping_condition' => 'new',
            'feed_google_shopping_cache_hours' => '6',
            'feed_google_shopping_excluded_categories' => []
        ]);
    }

    public function uninstall(): void {
        $this->load->model('setting/setting');
        $this->model_setting_setting->deleteSetting('feed_google_shopping');
    }

    private function getCategoryTree(int $parent_id = 0, string $prefix = ''): array {
        $this->load->model('catalog/category');

        $results = [];
        $categories = $this->model_catalog_category->getCategories(['filter_parent_id' => $parent_id]);

        foreach ($categories as $category) {
            $name = $prefix === '' ? $category['name'] : $prefix . ' > ' . $category['name'];

            $results[] = [
                'category_id' => (int)$category['category_id'],
                'name' => $name
            ];

            $children = $this->getCategoryTree((int)$category['category_id'], $name);

            if ($children) {
                $results = array_merge($results, $children);
            }
        }

        return $results;
    }
}
