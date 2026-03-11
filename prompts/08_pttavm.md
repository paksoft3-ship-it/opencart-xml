# Prompt: NovaKur PTT AVM Feed (nk-xml-pttavm)

[PASTE _oc4_xml_base_context.md HERE BEFORE SENDING]

---

## Your Task

Build **nk-xml-pttavm** — product XML feed for PTT AVM marketplace.

## Files to Create

```
extension/novakur/admin/controller/feed/pttavm.php
extension/novakur/admin/language/en-gb/feed/pttavm.php
extension/novakur/admin/view/template/feed/pttavm.twig
extension/novakur/catalog/controller/feed/pttavm.php
install.json
```

## Admin Settings (prefix: feed_pttavm_)

- `status` — enable/disable
- `username` — PTT AVM API username
- `password` — PTT AVM API password
- `language_id` — product language
- `brand_attribute_id` — OC attribute for brand
- `barcode_attribute_id` — OC attribute for barcode
- `vat_rate` — VAT (0/8/18, default: 18)
- `cargo_company` — default cargo company
- `cache_hours` — cache duration

## Feed URL
`https://yourdomain.com/index.php?route=extension/novakur/feed/pttavm`

## XML Output Format (PTT AVM)

```xml
<?xml version="1.0" encoding="UTF-8"?>
<Products>
  <Product>
    <Id>SKU-001</Id>
    <Name><![CDATA[Ürün Adı]]></Name>
    <Description><![CDATA[Ürün açıklaması]]></Description>
    <Category><![CDATA[Elektronik > Telefon]]></Category>
    <Brand><![CDATA[Marka Adı]]></Brand>
    <Barcode>1234567890123</Barcode>
    <Price>299.99</Price>
    <SalePrice>249.99</SalePrice>
    <TaxRate>18</TaxRate>
    <StockQuantity>15</StockQuantity>
    <ImageUrl>https://yourdomain.com/image/product.jpg</ImageUrl>
    <ImageUrl2>https://yourdomain.com/image/product2.jpg</ImageUrl2>
    <CargoCompany><![CDATA[PTT Kargo]]></CargoCompany>
    <PreparationTime>2</PreparationTime>
    <Attributes>
      <Attribute Name="Renk" Value="Siyah"/>
    </Attributes>
  </Product>
</Products>
```

## install.json
```json
{
  "name": "NovaKur PTT AVM Feed",
  "version": "1.0.0",
  "author": "NovaKur",
  "type": "feed",
  "code": "pttavm"
}
```

## Deliverable
Complete code for all files.
