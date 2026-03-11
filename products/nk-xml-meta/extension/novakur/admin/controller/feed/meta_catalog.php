
<?php
namespace Opencart\Admin\Controller\Extension\Novakur\Feed;

class MetaCatalog extends \Opencart\System\Engine\Controller {
    public function index(): void {
        $this->load->language('extension/novakur/feed/meta_catalog');
        $this->document->setTitle($this->language->get('heading_title'));

        $store_id = isset($this->request->get['store_id']) ? (int)$this->request->get['store_id'] : 0;
        $this->load->model('setting/setting');
        $setting_info = $this->model_setting_setting->getSetting('feed_meta_catalog', $store_id);

        $defaults = [
            'feed_meta_catalog_status' => '0',
            'feed_meta_catalog_language_id' => (string)$this->config->get('config_language_id'),
            'feed_meta_catalog_currency_code' => (string)$this->config->get('config_currency'),
            'feed_meta_catalog_cache_hours' => '6',
            'feed_meta_catalog_excluded_categories' => []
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

        if (!is_array($data['feed_meta_catalog_excluded_categories'])) {
            $data['feed_meta_catalog_excluded_categories'] = $data['feed_meta_catalog_excluded_categories'] !== '' ? explode(',', (string)$data['feed_meta_catalog_excluded_categories']) : [];
        }

        $data['heading_title'] = $this->language->get('heading_title');
        $data['text_edit'] = $this->language->get('text_edit');
        $data['text_enabled'] = $this->language->get('text_enabled');
        $data['text_disabled'] = $this->language->get('text_disabled');
        $data['entry_status'] = $this->language->get('entry_status');
        $data['entry_language_id'] = $this->language->get('entry_language_id');
        $data['entry_currency_code'] = $this->language->get('entry_currency_code');
        $data['entry_cache_hours'] = $this->language->get('entry_cache_hours');
        $data['entry_excluded_categories'] = $this->language->get('entry_excluded_categories');
        $data['help_feed_url'] = $this->language->get('help_feed_url');

        $this->load->model('localisation/language');
        $data['languages'] = $this->model_localisation_language->getLanguages();

        $this->load->model('localisation/currency');
        $data['currencies'] = array_values($this->model_localisation_currency->getCurrencies());

        $this->load->model('catalog/category');
        $data['categories'] = $this->model_catalog_category->getCategories(['filter_parent_id' => 0]);

        $cache_file = DIR_CACHE . 'meta_catalog.csv';
        $data['last_generated'] = is_file($cache_file) ? date('Y-m-d H:i:s', filemtime($cache_file)) : $this->language->get('text_not_generated');

        $data['feed_url'] = html_entity_decode($this->config->get('config_url') . 'index.php?route=extension/novakur/feed/meta_catalog', ENT_QUOTES, 'UTF-8');
        $data['save'] = $this->url->link('extension/novakur/feed/meta_catalog.save', 'user_token=' . $this->session->data['user_token'] . '&store_id=' . $store_id);
        $data['clear_cache'] = $this->url->link('extension/novakur/feed/meta_catalog.clearCache', 'user_token=' . $this->session->data['user_token'] . '&store_id=' . $store_id);
        $data['back'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=feed');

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
            'href' => $this->url->link('extension/novakur/feed/meta_catalog', 'user_token=' . $this->session->data['user_token'] . '&store_id=' . $store_id)
        ];

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/novakur/feed/meta_catalog', $data));
    }

    public function save(): void {
        $this->load->language('extension/novakur/feed/meta_catalog');
        $json = [];
        $store_id = isset($this->request->get['store_id']) ? (int)$this->request->get['store_id'] : 0;

        if (!$this->user->hasPermission('modify', 'extension/novakur/feed/meta_catalog')) {
            $json['error'] = $this->language->get('error_permission');
        }

        if (!isset($json['error'])) {
            $save = $this->request->post;
            $save['feed_meta_catalog_status'] = isset($save['feed_meta_catalog_status']) ? (string)(int)$save['feed_meta_catalog_status'] : '0';
            $save['feed_meta_catalog_language_id'] = isset($save['feed_meta_catalog_language_id']) ? (string)(int)$save['feed_meta_catalog_language_id'] : (string)$this->config->get('config_language_id');
            $save['feed_meta_catalog_currency_code'] = (string)($save['feed_meta_catalog_currency_code'] ?? $this->config->get('config_currency'));
            $save['feed_meta_catalog_cache_hours'] = in_array((string)($save['feed_meta_catalog_cache_hours'] ?? '6'), ['1','6','12','24'], true) ? (string)$save['feed_meta_catalog_cache_hours'] : '6';
            $save['feed_meta_catalog_excluded_categories'] = isset($save['feed_meta_catalog_excluded_categories']) && is_array($save['feed_meta_catalog_excluded_categories']) ? array_map('intval', $save['feed_meta_catalog_excluded_categories']) : [];

            $this->load->model('setting/setting');
            $this->model_setting_setting->editSetting('feed_meta_catalog', $save, $store_id);

            $json['success'] = $this->language->get('text_success');
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function clearCache(): void {
        $this->load->language('extension/novakur/feed/meta_catalog');
        $json = [];

        if (!$this->user->hasPermission('modify', 'extension/novakur/feed/meta_catalog')) {
            $json['error'] = $this->language->get('error_permission');
        }

        if (!isset($json['error'])) {
            $cache_file = DIR_CACHE . 'meta_catalog.csv';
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
        $this->model_setting_setting->editSetting('feed_meta_catalog', [
            'feed_meta_catalog_status' => '0',
            'feed_meta_catalog_language_id' => (string)$this->config->get('config_language_id'),
            'feed_meta_catalog_currency_code' => (string)$this->config->get('config_currency'),
            'feed_meta_catalog_cache_hours' => '6',
            'feed_meta_catalog_excluded_categories' => []
        ]);
    }

    public function uninstall(): void {
        $this->load->model('setting/setting');
        $this->model_setting_setting->deleteSetting('feed_meta_catalog');
    }
}
