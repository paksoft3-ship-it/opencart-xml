# Prompt: NovaKur Meta/Facebook Catalog Feed (nk-xml-meta)

[PASTE _oc4_xml_base_context.md HERE BEFORE SENDING]

---

## Your Task

Build **nk-xml-meta** — a Facebook/Meta Product Catalog feed for OpenCart 4. Outputs CSV format (Meta prefers CSV over XML for dynamic ads).

## Files to Create

```
extension/novakur/admin/controller/feed/meta_catalog.php
extension/novakur/admin/language/en-gb/feed/meta_catalog.php
extension/novakur/admin/view/template/feed/meta_catalog.twig
extension/novakur/catalog/controller/feed/meta_catalog.php
install.json
```

## Admin Settings (prefix: feed_meta_catalog_)

- `status` — enable/disable
- `currency_code` — currency (default: TRY)
- `language_id` — product language
- `brand_attribute_id` — OC attribute for brand
- `color_attribute_id` — OC attribute for color (for variant products)
- `size_attribute_id` — OC attribute for size
- `material_attribute_id` — OC attribute for material
- `gender_attribute_id` — OC attribute for gender (Kadın/Erkek/Unisex)
- `age_group_attribute_id` — OC attribute for age group
- `include_out_of_stock` — boolean
- `cache_hours` — 1/6/12/24

## Feed URL

`https://yourdomain.com/index.php?route=extension/novakur/feed/meta_catalog`

Content-Type: `text/csv; charset=utf-8`

## CSV Output Format

Required Meta columns (tab-separated or comma-separated with proper quoting):

```
id,title,description,availability,condition,price,link,image_link,additional_image_link,brand,google_product_category,product_type,sale_price,sale_price_effective_date,item_group_id,color,size,gender,age_group,material
```

Example row:
```
42,"Pamuklu T-Shirt","Yumuşak pamuklu erkek t-shirt...","in stock","new","299.00 TRY","https://domain.com/tshirt","https://domain.com/image/tshirt.jpg","","BrandName","Apparel & Accessories > Clothing > Shirts","Erkek > Üst Giyim > T-Shirt","249.00 TRY","2024-01-01T00:00+03:00/2024-01-31T23:59+03:00","","Beyaz","M","male","adult","Pamuk"
```

## Logic Notes

- `id`: product_id (use model/sku if available)
- `item_group_id`: for product variants, group them by parent (use manufacturer model)
- `sale_price_effective_date`: format as ISO 8601 interval from oc_product_special date_start/date_end
- `availability`: "in stock" / "out of stock" / "preorder"
- Properly escape commas in product descriptions with CSV quoting rules
- Truncate descriptions at 9999 characters

## Admin Page

- Feed URL with copy button
- "Önbelleği Temizle" button
- Instructions for Facebook Business Manager pixel setup
- Last generated timestamp

## install.json
```json
{
  "name": "NovaKur Meta Catalog Feed",
  "version": "1.0.0",
  "author": "NovaKur",
  "type": "feed",
  "code": "meta_catalog"
}
```

## Deliverable
Complete code. CSV output must be valid for Meta's catalog import tool.
