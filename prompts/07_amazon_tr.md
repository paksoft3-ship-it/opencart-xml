# Prompt: NovaKur Amazon Turkey Feed (nk-xml-amazon-tr)

[PASTE _oc4_xml_base_context.md HERE BEFORE SENDING]

---

## Your Task

Build **nk-xml-amazon-tr** — product feed for Amazon Turkey (amazon.com.tr) in Amazon's flat-file/XML format for Seller Central.

## Files to Create

```
extension/novakur/admin/controller/feed/amazon_tr.php
extension/novakur/admin/language/en-gb/feed/amazon_tr.php
extension/novakur/admin/view/template/feed/amazon_tr.twig
extension/novakur/catalog/controller/feed/amazon_tr.php
install.json
```

## Admin Settings (prefix: feed_amazon_tr_)

- `status` — enable/disable
- `seller_id` — Amazon Seller ID
- `marketplace_id` — Amazon Turkey Marketplace ID (fixed: A33AVAJ2PDY3EV)
- `mws_auth_token` — MWS Auth Token or SP-API credentials
- `language_id` — product language
- `brand_attribute_id` — OC attribute for brand
- `asin_attribute_id` — OC attribute for existing ASIN (if relisting)
- `ean_attribute_id` — OC attribute for EAN/barcode
- `product_type` — default Amazon product type (text: e.g., APPAREL, ELECTRONICS)
- `fulfillment_channel` — MFN (Merchant) or AFN (FBA)
- `cache_hours` — cache duration
- `excluded_categories` — categories to skip

## Feed URL
`https://yourdomain.com/index.php?route=extension/novakur/feed/amazon_tr`

Output: Tab-separated values (Amazon flat file format) with UTF-8 BOM

## Output Format (Amazon Flat File — Inventory Loader)

Headers row + data rows, tab-separated:
```
sku	product-id	product-id-type	price	minimum-seller-allowed-price	maximum-seller-allowed-price	item-condition	quantity	add-delete	will-ship-internationally	expedited-shipping	standard-plus	item-note	fulfillment-center-id	product-tax-code
MODEL-001	1234567890123	EAN	299.99			11	25	a	n	n	n		DEFAULT	A_GEN_TAX
```

Also output a separate Listings XML:
```xml
<AmazonEnvelope>
  <Header>
    <DocumentVersion>1.01</DocumentVersion>
    <MerchantIdentifier>SELLER_ID</MerchantIdentifier>
  </Header>
  <MessageType>Product</MessageType>
  <Message>
    <MessageID>1</MessageID>
    <OperationType>Update</OperationType>
    <Product>
      <SKU>MODEL-001</SKU>
      <StandardProductID>
        <Type>EAN</Type>
        <Value>1234567890123</Value>
      </StandardProductID>
      <DescriptionData>
        <Title><![CDATA[Ürün Adı]]></Title>
        <Brand><![CDATA[Marka]]></Brand>
        <Description><![CDATA[Açıklama]]></Description>
        <BulletPoint><![CDATA[Özellik 1]]></BulletPoint>
        <Manufacturer><![CDATA[Üretici]]></Manufacturer>
      </DescriptionData>
    </Product>
  </Message>
</AmazonEnvelope>
```

## Admin Page

Provides two download links:
1. "Stok Dosyasını İndir" — flat file for inventory/price upload
2. "Ürün Listesini İndir" — XML for product detail upload
Plus feed URL for automated fetching.

## install.json
```json
{
  "name": "NovaKur Amazon TR Feed",
  "version": "1.0.0",
  "author": "NovaKur",
  "type": "feed",
  "code": "amazon_tr"
}
```

## Deliverable
Complete code for all files.
