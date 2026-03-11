# OpenCart 4 XML/Feed Integration Base Context
# Include this at the top of every XML prompt

## Platform
- OpenCart 4.0 / 4.1
- PHP 8.1+, MySQL 5.7+
- OCMOD installer format (.ocmod.zip)

## Extension Architecture (OC4 Feed Module)
```
extension/novakur/
  admin/
    controller/feed/{feed_name}.php      ← Admin settings page
    language/en-gb/feed/{feed_name}.php
    view/template/feed/{feed_name}.twig
  catalog/
    controller/feed/{feed_name}.php      ← Actual feed URL endpoint
  install.json
```

## Admin Controller Namespace
```php
namespace Opencart\Admin\Controller\Extension\Novakur\Feed;
class {FeedName} extends \Opencart\System\Engine\Controller {
    public function index(): void { }
    public function save(): \Opencart\System\Library\Response { }
    public function install(): void { }
    public function uninstall(): void { }
}
```

## Catalog Feed Controller (the actual XML output)
```php
namespace Opencart\Catalog\Controller\Extension\Novakur\Feed;
class {FeedName} extends \Opencart\System\Engine\Controller {
    public function index(): void {
        // Set correct Content-Type header
        // Query all published products
        // Build XML string
        // Output XML
    }
}
```

## Feed URL Pattern
The feed will be accessible at:
`https://yourdomain.com/index.php?route=extension/novakur/feed/{feed_name}`

## install.json
```json
{
  "name": "Feed Name",
  "version": "1.0.0",
  "author": "NovaKur",
  "type": "feed",
  "code": "{feed_code}"
}
```

## Product Data Available (from OpenCart DB)
```sql
-- Core product data
oc_product: product_id, model, sku, price, quantity, status, image, date_added
oc_product_description: product_id, language_id, name, description, meta_title, meta_description
oc_product_to_category: product_id, category_id
oc_category_description: category_id, language_id, name
-- Specials/sales
oc_product_special: product_id, price (discounted), date_start, date_end
-- Manufacturer/brand
oc_manufacturer: manufacturer_id, name
-- Images
oc_product_image: product_id, image (additional images)
```

## Standard Product SQL Query Pattern
```php
$query = $this->db->query("
    SELECT
        p.product_id, p.model, p.sku, p.price, p.quantity, p.image,
        pd.name, pd.description, pd.meta_title,
        m.name AS manufacturer,
        GROUP_CONCAT(DISTINCT cd.name SEPARATOR ' > ') AS categories
    FROM oc_product p
    LEFT JOIN oc_product_description pd ON (p.product_id = pd.product_id AND pd.language_id = '" . (int)$this->config->get('config_language_id') . "')
    LEFT JOIN oc_manufacturer m ON p.manufacturer_id = m.manufacturer_id
    LEFT JOIN oc_product_to_category p2c ON p.product_id = p2c.product_id
    LEFT JOIN oc_category_description cd ON (p2c.category_id = cd.category_id AND cd.language_id = '" . (int)$this->config->get('config_language_id') . "')
    WHERE p.status = 1 AND p.date_available <= NOW()
    GROUP BY p.product_id
");
```

## Rules
- Never modify OpenCart core
- Feed must be cacheable (generate to file or use OC cache)
- Admin page must have: Enable/Disable toggle, cache duration, category filter
- Output proper XML content-type header: `text/xml; charset=utf-8`
- URL-encode all product URLs
- Escape XML special characters in product names/descriptions
- Support image URL with full domain via $this->config->get('config_url')
