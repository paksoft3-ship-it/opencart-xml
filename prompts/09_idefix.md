# Prompt: NovaKur İdefix Feed (nk-xml-idefix)

[PASTE _oc4_xml_base_context.md HERE BEFORE SENDING]

---

## Your Task

Build **nk-xml-idefix** — product XML feed for İdefix marketplace (books, music, film, culture products in Turkey).

## Files to Create

```
extension/novakur/admin/controller/feed/idefix.php
extension/novakur/admin/language/en-gb/feed/idefix.php
extension/novakur/admin/view/template/feed/idefix.twig
extension/novakur/catalog/controller/feed/idefix.php
install.json
```

## Admin Settings (prefix: feed_idefix_)

- `status` — enable/disable
- `seller_code` — İdefix Seller Code
- `api_key` — İdefix API Key
- `language_id` — product language (Turkish)
- `isbn_attribute_id` — OC attribute for ISBN (books)
- `author_attribute_id` — OC attribute for author/artist
- `publisher_attribute_id` — OC attribute for publisher/label
- `barcode_attribute_id` — OC attribute for barcode
- `product_type` — product type (select: Kitap / Müzik / Film / Oyun / Kırtasiye)
- `vat_rate` — VAT (0/8/18)
- `cache_hours` — cache duration

## Feed URL
`https://yourdomain.com/index.php?route=extension/novakur/feed/idefix`

## XML Output Format (İdefix)

```xml
<?xml version="1.0" encoding="UTF-8"?>
<IdefixProducts>
  <Product>
    <SellerStockCode>SKU-001</SellerStockCode>
    <Barcode>9789750719387</Barcode>
    <ISBN>9789750719387</ISBN>
    <ProductName><![CDATA[Kitap Adı]]></ProductName>
    <Author><![CDATA[Yazar Adı]]></Author>
    <Publisher><![CDATA[Yayınevi Adı]]></Publisher>
    <Category><![CDATA[Kitap / Türk Edebiyatı / Roman]]></Category>
    <ListPrice>89.00</ListPrice>
    <SalePrice>75.00</SalePrice>
    <StockQuantity>30</StockQuantity>
    <TaxRate>0</TaxRate>
    <Description><![CDATA[Ürün açıklaması]]></Description>
    <Image>https://yourdomain.com/image/book.jpg</Image>
    <ProductType>Kitap</ProductType>
    <Language>Türkçe</Language>
    <PageCount>320</PageCount>
    <Attributes>
      <Attribute>
        <Name>Dil</Name>
        <Value>Türkçe</Value>
      </Attribute>
    </Attributes>
  </Product>
</IdefixProducts>
```

## Notes
- Books: use ISBN as Barcode
- Include PageCount, Language, Binding type attributes for books
- Include Duration, Label for music
- Books in Turkey have 0% VAT

## install.json
```json
{
  "name": "NovaKur İdefix Feed",
  "version": "1.0.0",
  "author": "NovaKur",
  "type": "feed",
  "code": "idefix"
}
```

## Deliverable
Complete code for all files.
