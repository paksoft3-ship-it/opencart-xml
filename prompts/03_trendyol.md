# Prompt: NovaKur Trendyol Feed (nk-xml-trendyol)

[PASTE _oc4_xml_base_context.md HERE BEFORE SENDING]

---

## Your Task

Build **nk-xml-trendyol** — a product feed for Trendyol marketplace integration (Turkey's largest e-commerce platform). Outputs XML in Trendyol's required format.

## Files to Create

```
extension/novakur/admin/controller/feed/trendyol.php
extension/novakur/admin/language/en-gb/feed/trendyol.php
extension/novakur/admin/view/template/feed/trendyol.twig
extension/novakur/catalog/controller/feed/trendyol.php
install.json
```

## Admin Settings (prefix: feed_trendyol_)

- `status` — enable/disable
- `supplier_id` — Trendyol Supplier ID (text input, required)
- `api_key` — Trendyol API Key (password input)
- `api_secret` — Trendyol API Secret (password input)
- `currency_code` — TRY (locked, Trendyol only accepts TRY)
- `language_id` — product language
- `brand_attribute_id` — OC attribute mapping to brand (required for Trendyol)
- `barcode_attribute_id` — OC attribute for barcode/GTIN
- `cargo_company` — default cargo company (select: Yurtiçi / Aras / MNG / PTT / Sürat)
- `vat_rate` — default VAT rate (select: 0 / 1 / 8 / 18, default: 18)
- `shipment_days` — default shipment preparation days (number, default: 2)
- `cache_hours` — 1/6/12/24
- `excluded_categories` — OC categories to exclude

## Feed URL

`https://yourdomain.com/index.php?route=extension/novakur/feed/trendyol`

## XML Output Format (Trendyol)

```xml
<?xml version="1.0" encoding="UTF-8"?>
<Products>
  <Product>
    <StockCode>MODEL-123</StockCode>
    <Barcode>1234567890123</Barcode>
    <Title><![CDATA[Ürün Adı - Renk - Beden]]></Title>
    <ProductMainId>42</ProductMainId>
    <BrandName><![CDATA[Marka Adı]]></BrandName>
    <CategoryName><![CDATA[Elektronik/Telefon ve Aksesuar/Cep Telefonu]]></CategoryName>
    <Quantity>15</Quantity>
    <StockUnitType>Adet</StockUnitType>
    <SalePrice>299.99</SalePrice>
    <ListPrice>349.99</ListPrice>
    <CurrencyType>TRY</CurrencyType>
    <VatRate>18</VatRate>
    <Description><![CDATA[Ürün açıklaması...]]></Description>
    <Image1>https://yourdomain.com/image/product/img.jpg</Image1>
    <Image2>https://yourdomain.com/image/product/img2.jpg</Image2>
    <ShipmentAddressList>
      <ShipmentAddress>İstanbul</ShipmentAddress>
    </ShipmentAddressList>
    <Attributes>
      <Attribute>
        <Name>Renk</Name>
        <Value>Siyah</Value>
      </Attribute>
    </Attributes>
  </Product>
</Products>
```

## Logic Notes

- `StockCode` = product model or SKU
- `ProductMainId` = product_id (for variant grouping)
- Category path must use ` / ` separator and match Trendyol's category tree as closely as possible
- `ListPrice` = normal price, `SalePrice` = special price (or same as ListPrice if no special)
- Include up to 5 product images (Image1...Image5)
- Map OC product attributes to Trendyol attributes (Color, Size, Material, etc.)

## Admin Page Features

- Feed URL with copy button
- API credentials section with test connection button
- Category mapping table: OC Category → Trendyol Category path
- Attribute mapping: OC Attribute → Trendyol Attribute name
- Last sync timestamp
- "Önbelleği Temizle" button

## install.json
```json
{
  "name": "NovaKur Trendyol Feed",
  "version": "1.0.0",
  "author": "NovaKur",
  "type": "feed",
  "code": "trendyol"
}
```

## Deliverable
Complete code for all files. XML must match Trendyol's import specification.
