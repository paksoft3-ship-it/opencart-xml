# Prompt: NovaKur GittiGidiyor Feed (nk-xml-gittigidiyor)

[PASTE _oc4_xml_base_context.md HERE BEFORE SENDING]

---

## Your Task

Build **nk-xml-gittigidiyor** — product XML feed for GittiGidiyor (eBay Turkey) marketplace.

## Files to Create

```
extension/novakur/admin/controller/feed/gittigidiyor.php
extension/novakur/admin/language/en-gb/feed/gittigidiyor.php
extension/novakur/admin/view/template/feed/gittigidiyor.twig
extension/novakur/catalog/controller/feed/gittigidiyor.php
install.json
```

## Admin Settings (prefix: feed_gittigidiyor_)

- `status` — enable/disable
- `api_key` — GittiGidiyor API Key
- `api_secret` — GittiGidiyor API Secret
- `role_username` — API Role Username
- `role_password` — API Role Password
- `language_id` — product language
- `brand_attribute_id` — OC attribute for brand
- `barcode_attribute_id` — OC attribute for barcode
- `listing_type` — listing type (select: fixedPrice / auction)
- `currency_code` — TRY
- `vat_rate` — VAT (0/8/18)
- `cargo_company` — default cargo company
- `cargo_price` — shipping cost (number, 0 for free)
- `cache_hours` — cache duration
- `excluded_categories` — categories to exclude

## Feed URL
`https://yourdomain.com/index.php?route=extension/novakur/feed/gittigidiyor`

## XML Output Format (GittiGidiyor)

```xml
<?xml version="1.0" encoding="UTF-8"?>
<gittigidiyorItems>
  <item>
    <productCode>SKU-001</productCode>
    <productName><![CDATA[Ürün Adı - Özellik]]></productName>
    <description><![CDATA[Ürün açıklaması...]]></description>
    <categoryId></categoryId>
    <categoryPath><![CDATA[Elektronik > Telefon ve Aksesuarlar]]></categoryPath>
    <brand><![CDATA[Samsung]]></brand>
    <barcode>1234567890123</barcode>
    <price>299.99</price>
    <currencyCode>TRY</currencyCode>
    <stockQuantity>15</stockQuantity>
    <listingType>fixedPrice</listingType>
    <images>
      <image order="1">https://yourdomain.com/image/product.jpg</image>
      <image order="2">https://yourdomain.com/image/product2.jpg</image>
    </images>
    <attributes>
      <attribute name="Renk" value="Siyah"/>
      <attribute name="Garanti Süresi" value="24 Ay"/>
    </attributes>
    <cargoCompany><![CDATA[Yurtiçi Kargo]]></cargoCompany>
    <cargoPrice>0</cargoPrice>
    <taxRate>18</taxRate>
    <productCondition>Sıfır</productCondition>
  </item>
</gittigidiyorItems>
```

## Admin Page Features

- Feed URL copy button
- Category mapping: OC category → GittiGidiyor category ID
- Attribute mapping
- API credentials test button
- Last generated timestamp
- Note about GittiGidiyor sunset (platform announced closure — add a notice in admin)

## install.json
```json
{
  "name": "NovaKur GittiGidiyor Feed",
  "version": "1.0.0",
  "author": "NovaKur",
  "type": "feed",
  "code": "gittigidiyor"
}
```

## Deliverable
Complete code for all files.
