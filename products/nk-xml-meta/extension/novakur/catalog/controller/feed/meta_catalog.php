
    <?php
    namespace Opencart\Catalog\Controller\Extension\Novakur\Feed;

    class MetaCatalog extends \Opencart\System\Engine\Controller {
        public function index(): void {
            if (!(int)$this->config->get('feed_meta_catalog_status')) {
                $this->response->addHeader($this->request->server['SERVER_PROTOCOL'] . ' 404 Not Found');
                $this->response->setOutput('Feed disabled');
                return;
            }

            $cache_hours = (int)$this->config->get('feed_meta_catalog_cache_hours');
            if (!in_array($cache_hours, [1, 6, 12, 24], true)) {
                $cache_hours = 6;
            }

            $cache_file = DIR_CACHE . 'meta_catalog.csv';
            if (is_file($cache_file) && (time() - filemtime($cache_file)) < ($cache_hours * 3600)) {
                $this->response->addHeader('Content-Type: text/csv; charset=utf-8');
                $this->response->setOutput((string)file_get_contents($cache_file));
                return;
            }

            $language_id = (int)$this->config->get('feed_meta_catalog_language_id');
            if (!$language_id) {
                $language_id = (int)$this->config->get('config_language_id');
            }

            $currency_code = (string)$this->config->get('feed_meta_catalog_currency_code');
            if ($currency_code === '') {
                $currency_code = (string)$this->config->get('config_currency');
            }


$rows = $this->db->query("SELECT p.product_id, p.price, p.quantity, p.image, pd.name, pd.description FROM `" . DB_PREFIX . "product` p LEFT JOIN `" . DB_PREFIX . "product_description` pd ON (p.product_id = pd.product_id AND pd.language_id = '" . $language_id . "') WHERE p.status = '1' AND p.date_available <= NOW() GROUP BY p.product_id")->rows;

$fh = fopen('php://temp', 'w+');
fputcsv($fh, ['id','title','description','availability','condition','price','link','image_link','brand']);

foreach ($rows as $product) {
    $link = html_entity_decode($this->url->link('product/product', 'product_id=' . (int)$product['product_id']), ENT_QUOTES, 'UTF-8');
    $image = $product['image'] ? rtrim((string)$this->config->get('config_url'), '/') . '/image/' . ltrim((string)$product['image'], '/') : '';
    $title = html_entity_decode((string)$product['name'], ENT_QUOTES, 'UTF-8');
    $description = trim(strip_tags(html_entity_decode((string)$product['description'], ENT_QUOTES, 'UTF-8')));
    $price = number_format((float)$product['price'], 2, '.', '') . ' ' . $currency_code;
    $availability = (int)$product['quantity'] > 0 ? 'in stock' : 'out of stock';

    fputcsv($fh, [(int)$product['product_id'], $title, mb_substr($description, 0, 9999), $availability, 'new', $price, $link, $image, '']);
}

rewind($fh);
$output = stream_get_contents($fh);
fclose($fh);


            file_put_contents($cache_file, $output);

            $this->response->addHeader('Content-Type: text/csv; charset=utf-8');
            $this->response->setOutput($output);
        }
    }
