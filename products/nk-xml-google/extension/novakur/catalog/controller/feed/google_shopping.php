<?php
namespace Opencart\Catalog\Controller\Extension\Novakur\Feed;

class GoogleShopping extends \Opencart\System\Engine\Controller {
    public function index(): void {
        if (!(int)$this->config->get('feed_google_shopping_status')) {
            $this->response->addHeader($this->request->server['SERVER_PROTOCOL'] . ' 404 Not Found');
            $this->response->setOutput('Feed disabled');

            return;
        }

        $cache_file = DIR_CACHE . 'google_shopping.xml';
        $cache_hours = (int)$this->config->get('feed_google_shopping_cache_hours');

        if (!in_array($cache_hours, [1, 6, 12, 24], true)) {
            $cache_hours = 6;
        }

        if (is_file($cache_file) && (time() - filemtime($cache_file)) < ($cache_hours * 3600)) {
            $this->response->addHeader('Content-Type: application/xml; charset=utf-8');
            $this->response->setOutput((string)file_get_contents($cache_file));

            return;
        }

        $currency_code = (string)$this->config->get('feed_google_shopping_currency_code');

        if ($currency_code === '') {
            $currency_code = (string)$this->config->get('config_currency');
        }

        $language_id = (int)$this->config->get('feed_google_shopping_language_id');

        if (!$language_id) {
            $language_id = (int)$this->config->get('config_language_id');
        }

        $store_id = (int)$this->config->get('feed_google_shopping_store_id');
        $include_out_of_stock = (int)$this->config->get('feed_google_shopping_include_out_of_stock');
        $condition = (string)$this->config->get('feed_google_shopping_condition');

        if (!in_array($condition, ['new', 'used', 'refurbished'], true)) {
            $condition = 'new';
        }

        $brand_attribute_id = (int)$this->config->get('feed_google_shopping_brand_attribute_id');
        $gtin_attribute_id = (int)$this->config->get('feed_google_shopping_gtin_attribute_id');
        $mpn_attribute_id = (int)$this->config->get('feed_google_shopping_mpn_attribute_id');

        $excluded_categories = $this->config->get('feed_google_shopping_excluded_categories');

        if (!is_array($excluded_categories)) {
            $excluded_categories = $excluded_categories !== '' ? explode(',', (string)$excluded_categories) : [];
        }

        $excluded_categories = array_filter(array_map('intval', $excluded_categories));

        $sql = "
            SELECT
                p.product_id,
                p.model,
                p.sku,
                p.price,
                p.quantity,
                p.image,
                pd.name,
                pd.description,
                m.name AS manufacturer,
                MIN(p2c.category_id) AS category_id,
                GROUP_CONCAT(DISTINCT pi.image SEPARATOR '||') AS additional_images,
                (
                    SELECT ps.price
                    FROM `" . DB_PREFIX . "product_special` ps
                    WHERE ps.product_id = p.product_id
                    AND ps.customer_group_id = '" . (int)$this->config->get('config_customer_group_id') . "'
                    AND (ps.date_start = '0000-00-00' OR ps.date_start < NOW())
                    AND (ps.date_end = '0000-00-00' OR ps.date_end > NOW())
                    ORDER BY ps.priority ASC, ps.price ASC
                    LIMIT 1
                ) AS special
            FROM `" . DB_PREFIX . "product` p
            LEFT JOIN `" . DB_PREFIX . "product_description` pd ON (p.product_id = pd.product_id AND pd.language_id = '" . $language_id . "')
            LEFT JOIN `" . DB_PREFIX . "manufacturer` m ON (p.manufacturer_id = m.manufacturer_id)
            LEFT JOIN `" . DB_PREFIX . "product_to_category` p2c ON (p.product_id = p2c.product_id)
            LEFT JOIN `" . DB_PREFIX . "product_image` pi ON (p.product_id = pi.product_id)
            LEFT JOIN `" . DB_PREFIX . "product_to_store` p2s ON (p.product_id = p2s.product_id)
            WHERE p.status = '1'
            AND p.date_available <= NOW()
            AND p2s.store_id = '" . $store_id . "'
        ";

        if (!$include_out_of_stock) {
            $sql .= " AND p.quantity > 0 ";
        }

        if ($excluded_categories) {
            $sql .= "
                AND p.product_id NOT IN (
                    SELECT product_id
                    FROM `" . DB_PREFIX . "product_to_category`
                    WHERE category_id IN (" . implode(',', $excluded_categories) . ")
                )
            ";
        }

        $sql .= " GROUP BY p.product_id ";

        $products = $this->db->query($sql)->rows;

        $store_name = html_entity_decode((string)$this->config->get('config_name'), ENT_QUOTES, 'UTF-8');
        $store_description = html_entity_decode((string)$this->config->get('config_meta_description'), ENT_QUOTES, 'UTF-8');
        $store_link = rtrim((string)$this->config->get('config_url'), '/');

        $xml = [];
        $xml[] = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml[] = '<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">';
        $xml[] = '<channel>';
        $xml[] = '<title>' . $this->xmlEscape($store_name) . '</title>';
        $xml[] = '<link>' . $this->xmlEscape($store_link) . '</link>';
        $xml[] = '<description>' . $this->xmlEscape($store_description) . '</description>';

        foreach ($products as $product) {
            $attributes = $this->getProductAttributes((int)$product['product_id'], $language_id, [$brand_attribute_id, $gtin_attribute_id, $mpn_attribute_id]);

            $brand = '';

            if ($brand_attribute_id && isset($attributes[$brand_attribute_id])) {
                $brand = trim($attributes[$brand_attribute_id]);
            }

            if ($brand === '') {
                $brand = trim((string)$product['manufacturer']);
            }

            $gtin = $gtin_attribute_id && isset($attributes[$gtin_attribute_id]) ? trim($attributes[$gtin_attribute_id]) : '';
            $mpn = $mpn_attribute_id && isset($attributes[$mpn_attribute_id]) ? trim($attributes[$mpn_attribute_id]) : trim((string)$product['model']);

            $price = $this->currency->convert((float)$product['price'], (string)$this->config->get('config_currency'), $currency_code);
            $price_text = number_format((float)$price, 2, '.', '') . ' ' . $currency_code;

            $special_price_text = '';

            if ($product['special'] !== null && (float)$product['special'] > 0) {
                $special = $this->currency->convert((float)$product['special'], (string)$this->config->get('config_currency'), $currency_code);

                if ((float)$special < (float)$price) {
                    $special_price_text = number_format((float)$special, 2, '.', '') . ' ' . $currency_code;
                }
            }

            $availability = (int)$product['quantity'] > 0 ? 'in_stock' : 'out_of_stock';

            $title = trim(html_entity_decode((string)$product['name'], ENT_QUOTES, 'UTF-8'));
            $description = trim(strip_tags(html_entity_decode((string)$product['description'], ENT_QUOTES, 'UTF-8')));
            $description = mb_substr(preg_replace('/\s+/', ' ', $description), 0, 5000);

            $product_link = html_entity_decode($this->url->link('product/product', 'product_id=' . (int)$product['product_id']), ENT_QUOTES, 'UTF-8');
            $image_link = $product['image'] ? $store_link . '/image/' . ltrim((string)$product['image'], '/') : '';

            $additional_images = [];

            if (!empty($product['additional_images'])) {
                foreach (explode('||', (string)$product['additional_images']) as $additional_image) {
                    $additional_image = trim($additional_image);

                    if ($additional_image !== '') {
                        $additional_images[] = $store_link . '/image/' . ltrim($additional_image, '/');
                    }

                    if (count($additional_images) >= 10) {
                        break;
                    }
                }
            }

            $category_path = $this->getCategoryPath((int)$product['category_id'], $language_id);

            $identifier_exists = ($brand !== '' || $gtin !== '' || $mpn !== '') ? 'yes' : 'no';

            $xml[] = '<item>';
            $xml[] = '<g:id>' . (int)$product['product_id'] . '</g:id>';
            $xml[] = '<g:title><![CDATA[' . $this->cdata($title) . ']]></g:title>';
            $xml[] = '<g:description><![CDATA[' . $this->cdata($description) . ']]></g:description>';
            $xml[] = '<g:link>' . $this->xmlEscape($product_link) . '</g:link>';

            if ($image_link !== '') {
                $xml[] = '<g:image_link>' . $this->xmlEscape($image_link) . '</g:image_link>';
            }

            foreach ($additional_images as $additional_image_link) {
                $xml[] = '<g:additional_image_link>' . $this->xmlEscape($additional_image_link) . '</g:additional_image_link>';
            }

            $xml[] = '<g:price>' . $this->xmlEscape($price_text) . '</g:price>';

            if ($special_price_text !== '') {
                $xml[] = '<g:sale_price>' . $this->xmlEscape($special_price_text) . '</g:sale_price>';
            }

            $xml[] = '<g:availability>' . $availability . '</g:availability>';
            $xml[] = '<g:condition>' . $condition . '</g:condition>';

            if ($brand !== '') {
                $xml[] = '<g:brand><![CDATA[' . $this->cdata($brand) . ']]></g:brand>';
            }

            if ($gtin !== '') {
                $xml[] = '<g:gtin>' . $this->xmlEscape($gtin) . '</g:gtin>';
            }

            if ($mpn !== '') {
                $xml[] = '<g:mpn>' . $this->xmlEscape($mpn) . '</g:mpn>';
            }

            if ($category_path !== '') {
                $xml[] = '<g:product_type><![CDATA[' . $this->cdata($category_path) . ']]></g:product_type>';
            }

            $xml[] = '<g:google_product_category>Apparel &amp; Accessories</g:google_product_category>';
            $xml[] = '<g:identifier_exists>' . $identifier_exists . '</g:identifier_exists>';
            $xml[] = '</item>';
        }

        $xml[] = '</channel>';
        $xml[] = '</rss>';

        $output = implode("\n", $xml);

        file_put_contents($cache_file, $output);

        $this->response->addHeader('Content-Type: application/xml; charset=utf-8');
        $this->response->setOutput($output);
    }

    private function getProductAttributes(int $product_id, int $language_id, array $attribute_ids): array {
        $attribute_ids = array_values(array_filter(array_map('intval', $attribute_ids)));

        if (!$attribute_ids) {
            return [];
        }

        $query = $this->db->query(
            "SELECT attribute_id, text FROM `" . DB_PREFIX . "product_attribute` WHERE product_id = '" . $product_id . "' AND language_id = '" . $language_id . "' AND attribute_id IN (" . implode(',', $attribute_ids) . ")"
        );

        $result = [];

        foreach ($query->rows as $row) {
            $result[(int)$row['attribute_id']] = (string)$row['text'];
        }

        return $result;
    }

    private function getCategoryPath(int $category_id, int $language_id): string {
        if ($category_id <= 0) {
            return '';
        }

        $path = [];

        while ($category_id > 0) {
            $query = $this->db->query(
                "SELECT c.parent_id, cd.name FROM `" . DB_PREFIX . "category` c LEFT JOIN `" . DB_PREFIX . "category_description` cd ON (c.category_id = cd.category_id AND cd.language_id = '" . $language_id . "') WHERE c.category_id = '" . $category_id . "'"
            );

            if (!$query->num_rows) {
                break;
            }

            $path[] = $query->row['name'];
            $category_id = (int)$query->row['parent_id'];
        }

        $path = array_filter(array_reverse($path));

        return implode(' > ', $path);
    }

    private function xmlEscape(string $value): string {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function cdata(string $value): string {
        return str_replace(']]>', ']]]]><![CDATA[>', $value);
    }
}
