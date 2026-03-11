# Prompt: NovaKur Hepsiburada Feed (nk-xml-hepsiburada)

[PASTE _oc4_xml_base_context.md HERE BEFORE SENDING]

---

## Your Task

Build **nk-xml-hepsiburada** — product feed for Hepsiburada marketplace (Turkey's second largest marketplace).

## Files to Create

```
extension/novakur/admin/controller/feed/hepsiburada.php
extension/novakur/admin/language/en-gb/feed/hepsiburada.php
extension/novakur/admin/view/template/feed/hepsiburada.twig
extension/novakur/catalog/controller/feed/hepsiburada.php
install.json
```

## Admin Settings (prefix: feed_hepsiburada_)

- `status` — enable/disable
- `merchant_id` — Hepsiburada Merchant ID
- `username` — Hepsiburada API username
- `password` — Hepsiburada API password (password input)
- `language_id` — product language
- `brand_attribute_id` — OC attribute for brand
- `barcode_attribute_id` — OC attribute for barcode
- `color_attribute_id` — OC attribute for color
- `vat_rate` — default VAT (select: 0 / 8 / 18)
- `cache_hours` — cache duration
- `excluded_categories` — exclude from feed

## Feed URL

`https://yourdomain.com/index.php?route=extension/novakur/feed/hepsiburada`

## XML Output Format (Hepsiburada)

```xml
<?xml version="1.0" encoding="UTF-8"?>
<products>
  <product>
    <merchantSku>SKU-123</merchantSku>
    <hepsiburadaSku></hepsiburadaSku>
    <productName><![CDATA[Ürün Adı]]></productName>
    <description><![CDATA[Açıklama metni...]]></description>
    <categoryId></categoryId>
    <categoryName><![CDATA[Elektronik > Cep Telefonu]]></categoryName>
    <brand><![CDATA[Marka]]></brand>
    <barcode>1234567890123</barcode>
    <listingPrice>299.99</listingPrice>
    <salePrice>249.99</salePrice>
    <stock>25</stock>
    <taxRate>18</taxRate>
    <images>
      <image>https://yourdomain.com/image/product.jpg</image>
      <image>https://yourdomain.com/image/product2.jpg</image>
    </images>
    <attributes>
      <attribute>
        <name>Renk</name>
        <value>Siyah</value>
      </attribute>
    </attributes>
    <cargoCompany>Yurtiçi Kargo</cargoCompany>
    <preparationDay>2</preparationDay>
  </product>
</products>
```

## Admin Page Features

- Feed URL copy button
- Category mapping: OC category → Hepsiburada category ID
- Attribute mapping table
- Test credentials button
- Last generated timestamp

## install.json
```json
{
  "name": "NovaKur Hepsiburada Feed",
  "version": "1.0.0",
  "author": "NovaKur",
  "type": "feed",
  "code": "hepsiburada"
}
```

## Deliverable
Complete code for all files.
