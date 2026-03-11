# Prompt: NovaKur Çiçeksepeti Feed (nk-xml-ciceksepeti)

[PASTE _oc4_xml_base_context.md HERE BEFORE SENDING]

---

## Your Task

Build **nk-xml-ciceksepeti** — product XML feed for Çiçeksepeti marketplace.

## Files to Create

```
extension/novakur/admin/controller/feed/ciceksepeti.php
extension/novakur/admin/language/en-gb/feed/ciceksepeti.php
extension/novakur/admin/view/template/feed/ciceksepeti.twig
extension/novakur/catalog/controller/feed/ciceksepeti.php
install.json
```

## Admin Settings (prefix: feed_ciceksepeti_)

- `status` — enable/disable
- `api_key` — Çiçeksepeti API Key
- `supplier_id` — Supplier ID
- `language_id` — product language
- `brand_attribute_id` — OC attribute for brand
- `barcode_attribute_id` — OC attribute for barcode/EAN
- `delivery_option` — default delivery (select: Standart / Hızlı / Aynı Gün)
- `vat_rate` — VAT rate (0/8/18)
- `cache_hours` — cache duration

## Feed URL
`https://yourdomain.com/index.php?route=extension/novakur/feed/ciceksepeti`

## XML Output Format

```xml
<?xml version="1.0" encoding="UTF-8"?>
<ciceksepeti>
  <products>
    <product>
      <stockCode>SKU-001</stockCode>
      <categoryId></categoryId>
      <categoryName><![CDATA[Ev & Yaşam / Mutfak]]></categoryName>
      <productName><![CDATA[Ürün Adı]]></productName>
      <productDescription><![CDATA[Açıklama]]></productDescription>
      <barcode>1234567890123</barcode>
      <marketPrice>399.99</marketPrice>
      <salePrice>299.99</salePrice>
      <stockQuantity>10</stockQuantity>
      <brand><![CDATA[Marka]]></brand>
      <images>
        <image>https://yourdomain.com/image/product.jpg</image>
      </images>
      <attributes>
        <attribute>
          <name>Renk</name>
          <value>Mavi</value>
        </attribute>
      </attributes>
      <deliveryOption><![CDATA[Standart]]></deliveryOption>
      <taxRate>18</taxRate>
    </product>
  </products>
</ciceksepeti>
```

## install.json
```json
{
  "name": "NovaKur Çiçeksepeti Feed",
  "version": "1.0.0",
  "author": "NovaKur",
  "type": "feed",
  "code": "ciceksepeti"
}
```

## Deliverable
Complete code for all files. Valid UTF-8 XML with proper Turkish character handling.
