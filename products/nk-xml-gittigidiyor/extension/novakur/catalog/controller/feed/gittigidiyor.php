
    <?php
    namespace Opencart\Catalog\Controller\Extension\Novakur\Feed;

    class Gittigidiyor extends \Opencart\System\Engine\Controller {
        public function index(): void {
            if (!(int)$this->config->get('feed_gittigidiyor_status')) {
                $this->response->addHeader($this->request->server['SERVER_PROTOCOL'] . ' 404 Not Found');
                $this->response->setOutput('Feed disabled');
                return;
            }

            $cache_hours = (int)$this->config->get('feed_gittigidiyor_cache_hours');
            if (!in_array($cache_hours, [1, 6, 12, 24], true)) {
                $cache_hours = 6;
            }

            $cache_file = DIR_CACHE . 'gittigidiyor.xml';
            if (is_file($cache_file) && (time() - filemtime($cache_file)) < ($cache_hours * 3600)) {
                $this->response->addHeader('Content-Type: application/xml; charset=utf-8');
                $this->response->setOutput((string)file_get_contents($cache_file));
                return;
            }

            $language_id = (int)$this->config->get('feed_gittigidiyor_language_id');
            if (!$language_id) {
                $language_id = (int)$this->config->get('config_language_id');
            }

            $currency_code = (string)$this->config->get('feed_gittigidiyor_currency_code');
            if ($currency_code === '') {
                $currency_code = (string)$this->config->get('config_currency');
            }


            $rows = $this->db->query("SELECT p.product_id, p.model, p.sku, p.price, p.quantity, p.image, pd.name, pd.description FROM `" . DB_PREFIX . "product` p LEFT JOIN `" . DB_PREFIX . "product_description` pd ON (p.product_id = pd.product_id AND pd.language_id = '" . $language_id . "') WHERE p.status = '1' AND p.date_available <= NOW() GROUP BY p.product_id")->rows;

            $xml = [];
            $xml[] = '<?xml version="1.0" encoding="UTF-8"?>';
            $xml[] = '<Products>';
            foreach ($rows as $product) {
                $name = html_entity_decode((string)$product['name'], ENT_QUOTES, 'UTF-8');
                $description = trim(strip_tags(html_entity_decode((string)$product['description'], ENT_QUOTES, 'UTF-8')));
                $price = number_format((float)$product['price'], 2, '.', '');
                $image = $product['image'] ? rtrim((string)$this->config->get('config_url'), '/') . '/image/' . ltrim((string)$product['image'], '/') : '';

                $xml[] = '<Product>';
                $xml[] = '<Id>' . (int)$product['product_id'] . '</Id>';
                $xml[] = '<StockCode>' . htmlspecialchars((string)($product['model'] ?: $product['sku']), ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</StockCode>';
                $xml[] = '<Name><![CDATA[' . str_replace(']]>', ']]]]><![CDATA[>', $name) . ']]></Name>';
                $xml[] = '<Description><![CDATA[' . str_replace(']]>', ']]]]><![CDATA[>', mb_substr($description, 0, 5000)) . ']]></Description>';
                $xml[] = '<Price>' . $price . '</Price>';
                $xml[] = '<Currency>' . htmlspecialchars($currency_code, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</Currency>';
                $xml[] = '<Quantity>' . (int)$product['quantity'] . '</Quantity>';
                if ($image !== '') {
                    $xml[] = '<Image>' . htmlspecialchars($image, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</Image>';
                }
                $xml[] = '</Product>';
            }
            $xml[] = '</Products>';
            $output = implode("\n", $xml);


            file_put_contents($cache_file, $output);

            $this->response->addHeader('Content-Type: application/xml; charset=utf-8');
            $this->response->setOutput($output);
        }
    }
