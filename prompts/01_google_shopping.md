# Prompt: NovaKur Google Shopping Feed (nk-xml-google)

[PASTE _oc4_xml_base_context.md HERE BEFORE SENDING]

---

## Your Task

Build **nk-xml-google** — a Google Merchant Center product feed for OpenCart 4 that outputs a valid Google Shopping XML (RSS 2.0 + g: namespace).

## Files to Create

```
extension/novakur/admin/controller/feed/google_shopping.php
extension/novakur/admin/language/en-gb/feed/google_shopping.php
extension/novakur/admin/view/template/feed/google_shopping.twig
extension/novakur/catalog/controller/feed/google_shopping.php
install.json
```

## Admin Settings (prefix: feed_google_shopping_)

- `status` — enable/disable
- `store_id` — which store to generate for
- `currency_code` — currency (default: TRY)
- `language_id` — language for product descriptions
- `include_out_of_stock` — include unavailable products (boolean)
- `brand_attribute_id` — which OC product attribute maps to brand (select from attributes)
- `gtin_attribute_id` — which attribute maps to GTIN/barcode (select)
- `mpn_attribute_id` — which attribute maps to MPN (select)
- `condition` — product condition (select: new / used / refurbished, default: new)
- `cache_hours` — cache duration (select: 1 / 6 / 12 / 24, default: 6)
- `excluded_categories` — category IDs to exclude from feed (multi-select)

## Feed URL

`https://yourdomain.com/index.php?route=extension/novakur/feed/google_shopping`

## XML Output Format (Google Shopping RSS)

```xml
<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">
  <channel>
    <title>Store Name</title>
    <link>https://yourdomain.com</link>
    <description>Store Description</description>
    <item>
      <g:id>42</g:id>
      <g:title><![CDATA[Product Name]]></g:title>
      <g:description><![CDATA[Short description, max 5000 chars]]></g:description>
      <g:link>https://yourdomain.com/product-slug</g:link>
      <g:image_link>https://yourdomain.com/image/product/img.jpg</g:image_link>
      <g:additional_image_link>https://...</g:additional_image_link>
      <g:price>299.00 TRY</g:price>
      <g:sale_price>249.00 TRY</g:sale_price>
      <g:availability>in_stock</g:availability>
      <g:condition>new</g:condition>
      <g:brand><![CDATA[Brand Name]]></g:brand>
      <g:gtin>1234567890123</g:gtin>
      <g:mpn>MODEL-123</g:mpn>
      <g:product_type><![CDATA[Category > Subcategory]]></g:product_type>
      <g:google_product_category>Apparel &amp; Accessories</g:google_product_category>
      <g:identifier_exists>yes</g:identifier_exists>
    </item>
  </channel>
</rss>
```

## Catalog Controller Logic

1. Check `feed_google_shopping_status` — return 404 if disabled
2. Check file cache at `system/storage/cache/google_shopping.xml` — serve if fresh
3. Query all active products with descriptions, prices, specials, images, attributes, categories
4. For each product:
   - Build full product URL via `$this->url->link('product/product', 'product_id=' . $product_id)`
   - Build full image URL via `$this->config->get('config_url') . 'image/' . $product['image']`
   - Get category breadcrumb path (Category > Subcategory)
   - Get special price if active (check date_start, date_end)
   - Get attributes for brand/gtin/mpn
   - Set availability: `in_stock` if quantity > 0, else `out_of_stock`
5. Build XML string with SimpleXML or manual concatenation
6. Write to cache file
7. Output with `Content-Type: application/xml; charset=utf-8`

## Admin Page Features

- Feed URL display with copy button
- "Önbelleği Temizle" (Clear Cache) button
- Feed status indicator (last generated time)
- Link to Google Merchant Center

## install.json
```json
{
  "name": "NovaKur Google Shopping Feed",
  "version": "1.0.0",
  "author": "NovaKur",
  "type": "feed",
  "code": "google_shopping"
}
```

## Deliverable
Complete working code for all files. The XML must validate against Google's feed specifications.
