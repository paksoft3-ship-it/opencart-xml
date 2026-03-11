
    <?php
    namespace Opencart\Catalog\Controller\Extension\Novakur\Feed;

    class AmazonTr extends \Opencart\System\Engine\Controller {
        public function index(): void {
            if (!(int)$this->config->get('feed_amazon_tr_status')) {
                $this->response->addHeader($this->request->server['SERVER_PROTOCOL'] . ' 404 Not Found');
                $this->response->setOutput('Feed disabled');
                return;
            }

            $cache_hours = (int)$this->config->get('feed_amazon_tr_cache_hours');
            if (!in_array($cache_hours, [1, 6, 12, 24], true)) {
                $cache_hours = 6;
            }

            $cache_file = DIR_CACHE . 'amazon_tr.txt';
            if (is_file($cache_file) && (time() - filemtime($cache_file)) < ($cache_hours * 3600)) {
                $this->response->addHeader('Content-Type: text/tab-separated-values; charset=utf-8');
                $this->response->setOutput((string)file_get_contents($cache_file));
                return;
            }

            $language_id = (int)$this->config->get('feed_amazon_tr_language_id');
            if (!$language_id) {
                $language_id = (int)$this->config->get('config_language_id');
            }

            $currency_code = (string)$this->config->get('feed_amazon_tr_currency_code');
            if ($currency_code === '') {
                $currency_code = (string)$this->config->get('config_currency');
            }


            $rows = $this->db->query("SELECT p.product_id, p.model, p.sku, p.price, p.quantity FROM `" . DB_PREFIX . "product` p WHERE p.status = '1' AND p.date_available <= NOW() GROUP BY p.product_id")->rows;

            $lines = [];
            $lines[] = "sku	product-id	product-id-type	price	item-condition	quantity	add-delete";
            foreach ($rows as $product) {
                $sku = (string)($product['model'] ?: $product['sku'] ?: ('SKU-' . (int)$product['product_id']));
                $lines[] = implode("	", [
                    $sku,
                    (int)$product['product_id'],
                    'EAN',
                    number_format((float)$product['price'], 2, '.', ''),
                    '11',
                    (int)$product['quantity'],
                    'a'
                ]);
            }
            $output = "\xEF\xBB\xBF" . implode("\n", $lines);


            file_put_contents($cache_file, $output);

            $this->response->addHeader('Content-Type: text/tab-separated-values; charset=utf-8');
            $this->response->setOutput($output);
        }
    }
