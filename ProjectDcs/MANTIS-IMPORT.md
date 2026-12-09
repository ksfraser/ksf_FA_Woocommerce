# MANTIS-IMPORT — Imported Mantis items for ksf_FA_Woocommerce

**Repo:** `ksf_FA_Woocommerce`  
**Source:** Mantis — https://fhsws002.ksfraser.com/infra/software-devel/mantis/  
**Source project(s):** FA-WooCommerce Integration, Frontaccounting  
**Imported:** 2026-12-08 by opencode  
**Items:** 80 total (75 active, 5 resolved historical) — Business Requirement 25, Functional Requirement 3, Idea 35, Defect 10, HOWTO / Note 1, Unit Test 1, Functional Test 3, Acceptance Test 1, Module / Architecture 1

> **Import log, not a spec.** Each entry preserves the original Mantis id for traceability (source of truth). Items may be stale and/or superseded by newer requirements or code — verify before implementing, then mint a formal `BR-/FR-/UT-` doc (see AGENTS_ARCH.md) and link it back here.

**Legend:** BR=Business Requirement · FR=Functional Requirement · IDEA=idea/proposal · BUG=defect · HOWTO=developer note · UT/FT/AT=tests · MOD=module/architecture.  
**Disposition:** *Active* = needs assessment · *Historical* = resolved in Mantis · *Already documented* = existing ProjectDcs file(s) cover it.

## Business Requirements

### Mantis #0000001 — REQR Variable products push to Woocommerce
- **Type:** Business Requirement (BR)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000001 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=1
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Push the master variable product to WooCommerce. 
> 
> Push the attributes.
> 
> Push the combinations.


### Mantis #0000185 — [BREQ] Special Order products should not show IN STOCK in woo commerce
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000185 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=185
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Woocommerce has an in-stock indicator.
> 
> Default setting we send from FrontAccounting is In Stock. 
> 
> We want to be able to indicate S/O products (probably need a table/product enhancement)
> 
> Once we can indicate S/O, enhanve woo2woocommerce to set the status appropriately.


### Mantis #0000188 — [BREQ] Push new Company to WooCommerce
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000188 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=188
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Push new Company to WooCommerce.
> 
> This needs to occur whether native code or through REST API.


### Mantis #0000189 — [BREQ] Push new Customer Contact to WooCommerce
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000189 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=189
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Push new Customer Contact to WooCommerce. Supplier Contacts should not (as opposed to must not) be pushed!
> 
> This needs to occur whether native code or through REST API.


### Mantis #0000192 — [BREQ] Synch Orders beween FA and WooCommerce
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000192 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=192
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> 2-way Sync orders between FA and WC.
> 
> If a new order is created in native FA screen, push to staging table and then to WC.
> 
> *Might need to push customer to WC.
> 
> Download orders from WC into staging table. Process staging table to add orders to FA.
> 
> Orders downloaded must be associated to customers.
> 
> *If customer doesn't exist, must create.


### Mantis #0000194 — [BREQ] Pull new Customer Company / Contact from WooCommerce
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000194 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=194
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Pull new Customer Contact from WooCommerce. 
> 
> *Stage customer
> 
> *Prompt for new company or associate to existing as new branch/contact


### Mantis #0000215 — [BREQ] Push Images to WooCommerce
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000215 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=215
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> For each picture in FA, push to WC.


### Mantis #0000216 — [BREQ] Push Images to WooCommerce - New Product
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000216 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=216
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> For each picture in FA, push to WC.
> 
> For each "New" product in FA being sent to WC, include images.


### Mantis #0000217 — [BREQ] Push Images to WooCommerce - Updates on product
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000217 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=217
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> For each picture in FA, push to WC.
> 
> Every time we send an update for a product in FA, we want to ensure the current pictures are also sent.


### Mantis #0000218 — [BREQ] Push Images to WooCommerce - Forced Refresh
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000218 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=218
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> For each picture in FA, push to WC.
> 
> Be able to launch a Picture Refresh for products.
> 
> -Have primary picture in FA be featured image.
> 
> -Have pictures added to gallery.


### Mantis #0000219 — [BREQ] Rebuild links between Products in WC and FA
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000219 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=219
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> If we migrate from a webserver to another, there is no guarantee that the 'post' number (i.e. WC's id) will be the same if we use export/import (vice DB copy).
> 
> cycle through the list of products in FA and query to match in WC. Update the woo_id in FA as required.


### Mantis #0000220 — Syncronize Affiliates between FA and WC
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000220 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=220
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> An Affiliate is a registered customer.
> 
> WC allows people to register as an affiliate and share an affiliate link.
> 
> We can set in WC a commission rate.
> 
> Track affiliate contact records in FA.
> 
> Track commission rates in FA.
> 
> Sync contact records to WC Affiliate record
> 
> Sync affililate sales to FA sales.
> 
> Sync commissions earned in WC and in FA.
> 
> Have rules around reward usage, minimums.
> 
> Trigger alerts on Purchases by the affiliate in FA about rewards available.
> 
> DO NOT push FA commissions earned amounts to WC. FA is record of source. (have config?)


### Mantis #0000221 — Download and track Customer Reviews
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000221 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=221
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> WC allows a customer to review a product.
> 
> Download reviews. Associate to SKU.
> 
> Have tab on item details to view reviews.
> 
> Have ability to sort by rating so we can see feedback for bad.
> 
> Have generic rating sort so we can see products that get bad reviews.


### Mantis #0000222 — [BREQ] download payment records
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000222 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=222
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Download WC payment records and apply as customer payments in FA.


### Mantis #0000223 — [BREQ] Sync Customers between FA and WC
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000223 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=223
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Regularly download customers from WC and match them up to customers in FA.
> 
> Customers can have multiple branches in FA. They can have multiple ship to addresses in WC.


### Mantis #0000224 — [BREQ] Sync coupons between WC and FA
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000224 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=224
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Coupons are a discount.
> 
> Create a dimension for each coupon in WC.
> 
> Track discounts received in WC orders against the Dimension in FA.
> 
> Apply the discount as a payment in FA. Associate to the Purchase (order).


### Mantis #0000236 — [BREQ] Have categories match from FA to WC
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000236 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=236
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Products in FA can have 1 category.
> 
> Products in WC can have multiple categories.
> 
> Add the ability to tag extra categories in FA?
> 
> Have FA sync its category list to/from WC
> 
> -Pulling the list from WC is especially important for rebuilding stores.


### Mantis #0000237 — [BREQ] Have FA push categories to WC
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000237 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=237
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Products in FA can have 1 category.


### Mantis #0000238 — [BREQ] Have FA pull categories from WC
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000238 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=238
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Have a master table in FA that matches 1 for 1 the list of categories in FA to the list in WC.
> 
> -create categories in FA if they don't exist.
> 
> -Update Category woo_id if they don't match but slug matches (case of rebuilding a store).


### Mantis #0000239 — [BREQ] Tag products with secondary categories
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000239 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=239
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Products in FA can have 1 category. Products in WC can have multiple categories.
> 
> Have a table where secondary categories can be tagged against a product.
> 
> -have an ability in the item screen to tag?
> 
> -have a second screen to associate products and tags?
> 
> -will need to attach these tagged categories in our pushes to WC.


### Mantis #0000257 — [BREQ] Shipment Tracking - Sync data
- **Type:** Business Requirement (BR)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000257 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=257
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> There are a number of shipment tracking modules for WooCommerce.
> 
> FA does not have a native shipment tracking module. 
> 
> Create a FA Shipment tracking module related to an order.
> 
> *update customer screens to show shipments?
> 
> *associate a JE for the shipping costs to the shipment?
> 
> Download shipment info
> 
> Upload shipment info.


### Mantis #0002188 — [BReq] FA to push Standard Cost to Woocommerce ATUM - Purchase Price
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002188 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2188
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> ATUM provides reports such as dollar value of stock on hand using Purchase Price. Push Standard Cost.


### Mantis #0002563 — [BReq] Import Items into WooCommerce by CSV
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002563 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2563
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Similar to Square, Woo can import and export products through CSV.
> 
> Produce a CSV that Woo can import.


### Mantis #0002578 — [BReq] Validate Stock Levels and Pricing
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002578 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2578
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Query WooCommerce from FA to check that the stock levels and prices are accurate.
> 
> Can this be a CRON job?
> 
> Can we push updates on items that are wrong?
> 
> *If we have the sync to square set, we need to update Square...Report.
> 
> *Is there a REST interface to square? Probably (WC integration) so we might be able to push to square.


### Mantis #0002673 — [BReq] Import WooCommerce ID into FA
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002673 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2673
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> To update a product in Woo, we can use ID or SKU.
> 
> generate_catalogue has the ID field.
> 
> I've created woocommerce_token to store the ID.
> 
> Need a way to import a CSV export from Woocommerce into this table, so that I don't have to manually do it through phpMyAdmin and CSV manipulation.
> 
> Ensure there is a way to map CSV fields to Table fields
> 
> *This would make a generic importer that can then be re-used for other tables.



## Functional Requirements

### Mantis #0000231 — [FREQ] Push Images to WooCommerce
- **Type:** Functional Requirement (FR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000231 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=231
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> For each picture in FA, push to WC.
> 
> Be able to launch a Picture Refresh for products.
> 
> -Have primary picture in FA be featured image.
> 
> -Have pictures added to gallery.
> 
> -Have ability to delete (disassociate?) pictures from WC that are no longer associated to the product in FA.
> 
> --Have a config item that turns this on or off. Default OFF?
> 
> ---How does WC treat pictures added? Does it replace the list or add to it. Affects the (need for) default setting.


### Mantis #0000242 — [FREQ] Have FA push NEW categories to WC
- **Type:** Functional Requirement (FR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000242 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=242
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Products in FA can have 1 category.
> 
> Categories can change, but do they often?
> 
> FA to push any categories to WC that WC doesn't already have.


### Mantis #0000243 — [FREQ] Update woo_category with WC ID
- **Type:** Functional Requirement (FR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000243 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=243
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Upon successful push, update model_woo with WC ID of category.



## Ideas / Proposals

### Mantis #0000002 — Fuzzy Match inefficient
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000002 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> There might be better ways to do the match


### Mantis #0000009 — Push invoices to WooCommerce
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000009 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=9
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> When a Quote or Invoice is created in FA, push to customer record in WooCommerce. (Related to push to SuiteCRM). WooCommerce acts as our Customer Portal?
> 
> push document to CRM
> 
> *Customer == Account
> 
> *Branch == Contact
> 
> Update CRM CASL details
> 
> *Can we use a CRM workflow to track the new invoice?


### Mantis #0000049 — Shipment Tracking
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000049 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=49
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Push tracking number to/from WooCommerce and Frontaccounting.
> 
> Use Aftership module in WooCommerce?


### Mantis #0000059 — Push Sales Prices
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000059 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=59
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Take Sales Price pricing and push to WooCommerce.
> 
> In Overlapping sales, check priority.
> 
> Also should consider rules such as MAP pricing, published sales price must be greater than _pricebook_, etc


### Mantis #0000082 — Push variation products to WOO
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000082 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=82
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Code doesn't push variable products


### Mantis #0000083 — Variations
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000083 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=83
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Need variations to pass to WC


### Mantis #0000084 — client loosing SKU setting so no matching
- **Type:** Idea (IDEA)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0000084 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=84
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Historical — resolved (fixed)

> woo_product had event NOTIFY_LOG_WARN with message woo_product::woo2wooproduct:573 SETTING Sku to Stock_IDU-HT-B-L^M
> 
> woo_product had event NOTIFY_LOG_WARN with message woo_product::woo2wooproduct:575 Sku: U-HT-B-L^M
> 
> woo_product had event NOTIFY_LOG_WARN with message woo_product::woo2wooproduct:577 Exiting woo_product::woo2wooproduct^M
> 
> woo_product had event NOTIFY_LOG_WARN with message woo_product::update_simple_products:687 TRACE ***ID=woo_id::279^M
> 
> woo_product had event NOTIFY_LOG_WARN with message woo_product::update_simple_products:688 TRACE ***ID=MODEL_woo_id::279^M
> 
> woo_product had event NOTIFY_LOG_WARN with message woo_product::update_simple_products:692 Calling update PRODUCT for U-HT-B-L^M
> 
> woo_product had event NOTIFY_LOG_WARN with message woo_product::update_product:408 Entering woo_product::update_product^M
> 
> woo_product had event NOTIFY_LOG_WARN with message woo_rest::send:54 Entering woo_rest::send^M
> 
> woo_product had event NOTIFY_LOG_WARN with message woo_rest::get:152 Entering woo_rest::get^M
> 
> woo_product had event NOTIFY_LOG_ERROR with message woo_rest::get:161 USING endpoint: products/279^M
> 
> woo_product had event NOTIFY_LOG_WARN with message woo_rest::get:170 Leaving woo_rest::get^M
> 
> woo_product had event NOTIFY_LOG_WARN with message woo_rest::send:68 Now we need to match the returned item on the CLIENT:Array
> 
> woo_product had event NOTIFY_LOG_WARN with message woo_rest::send:69 Client SKU: ^M
> 
> woo_product had event NOTIFY_LOG_WARN with message woo_interface::fuzzy_match:307 Entering woo_interface::fuzzy_match^M
> 
> woo_product had event NOTIFY_LOG_DEBUG with message woo_interface::fuzzy_match:327 Match on THIS Field :sku: IMPOSSIBLE. Not Set^M


### Mantis #0000128 — refactor class inheritance and MVC
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000128 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=128
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Many classes deep; not all classes need table actions (should only be model).
> 
> Use decorator/adapter patterns.
> 
> Refactor classes to only use what is needed.
> 
> Controller (Observer/Subject)


### Mantis #0000147 — TESTPLAN WooCommerce FA Integration
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000147 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=147
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Three streams for testplan:
> 
> 1st time use of integration
> 
> Update of existing
> 
> Rebuild a site that has existing products we want to keep.


### Mantis #0000148 — TESTPLAN WooCommerce FA Integration - REBUILD
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000148 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=148
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Rebuild a site that has existing products we want to keep.
> 
>         *Send Simple Products to WooCommerce
> 
>                 *Match existing WC item to our item
> 
>                         *Match SKU
> 
>                         *Update FA Woo table
> 
>                         *Send updates (updates tests)
> 
>         *Send Variable Products to WooCommerce
> 
>                 *Match existing WC item to our item
> 
>                         *Match SKU
> 
>                         *Update FA Woo table
> 
>                         *Send updates (updates tests)
> 
>         **What happens if product is in wrong type (simple/variable)
> 
>         **Can we download the master list from WC and then match
> 
>                 *what if wc has items we don't? create/stage/warn?


### Mantis #0000149 — TESTPLAN WooCommerce FA Integration - 1st Use
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000149 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=149
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> 1st time ever
> 
>         *Send Simple Products to WooCommerce
> 
>                 *Product Created on WooCommerce
> 
>                 *Woo ID updated into FA table
> 
>                 *SKU sent/set in WC
> 
>                 *Image sent/set in WC
> 
>                         *Add-on handling multiple Images
> 
>         *Send Variable Products to WooCommerce
> 
>                 *BASE Product Created on WooCommerce
> 
>                 *Woo ID updated into FA table
> 
>                 *Variation Attributes Sent to WC
> 
>                         *IDs set in FA tables
> 
>                 *Variation sent to WC
> 
>                         *SKU sent/set in WC
> 
>                         *Image sent/set in WC
> 
>                                 *Add-on handling multiple Images


### Mantis #0000150 — TESTPLAN WooCommerce FA Integration - Update
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000150 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=150
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Updates
> 
>         *Send Simple Products to WooCommerce
> 
>                 *Update Description
> 
>                 *Update Price
> 
>                 *Update Image
> 
>         *Send Variable Products to WooCommerce
> 
>                 *Add Attributes
> 
>                         *Add variations
> 
>                 *Update Variations
> 
>                         *Update Description
> 
>                         *Update Price
> 
>                         *Update Image


### Mantis #0000151 — TESTPLAN REBUILD/Updates - New item
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000151 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=151
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> On an existing site, create a NEW item in FA and submit to Woo.
> 
> This test applies to Updates and Rebuild. It doesn't apply to 1st time since you can't create a new item in the middle of a new site standup (multiuser you could but after the launch of the send, it effectively becomes an update).
> 
> Create New item.
> 
> Send to Woo.
> 
> Compare items between the two.


### Mantis #0000152 — TESTPLAN REBUILD/Updates - New SIMPLE item
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000152 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=152
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> On an existing site, create a NEW item in FA and submit to Woo.
> 
> This test applies to Updates and Rebuild. It doesn't apply to 1st time since you can't create a new item in the middle of a new site standup (multiuser you could but after the launch of the send, it effectively becomes an update).
> 
> Create New SIMPLE item.
> 
> Send to Woo.
> 
> Compare items between the two.


### Mantis #0000153 — TESTPLAN REBUILD/Updates - New Variable item
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000153 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=153
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> On an existing site, create a NEW item in FA and submit to Woo.
> 
> This test applies to Updates and Rebuild. It doesn't apply to 1st time since you can't create a new item in the middle of a new site standup (multiuser you could but after the launch of the send, it effectively becomes an update).
> 
> Create New Variable item.
> 
> Send to Woo.
> 
> Compare items between the two.


### Mantis #0000154 — TESTPLAN REBUILD/Updates - New Variable item VARIATION
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000154 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=154
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> On an existing site, create a NEW item in FA and submit to Woo.
> 
> This test applies to Updates and Rebuild. It doesn't apply to 1st time since you can't create a new item in the middle of a new site standup (multiuser you could but after the launch of the send, it effectively becomes an update).
> 
> Create New Variable item VARIATION.
> 
> *Create new variable option such as size/color/...
> 
> *Create new item having that variation
> 
> Send to Woo.
> 
> Compare items between the two.


### Mantis #0000155 — TESTPLAN Update Item - Modify Existing details
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000155 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=155
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Updates
> 
>         *Send Simple Products to WooCommerce
> 
>                 *Update Description
> 
>                 *Update Price
> 
>                 *Update Image
> 
>         *Send Variable Products to WooCommerce
> 
>                 *Add Attributes
> 
>                         *Add variations
> 
>                 *Update Variations
> 
>                         *Update Description
> 
>                         *Update Price
> 
>                         *Update Image


### Mantis #0000156 — TESTPLAN Update Item - Change Photo
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000156 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=156
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Updates
> 
>         *Send Simple Products to WooCommerce
> 
>                 *Update Description
> 
>                 *Update Price
> 
>                 *Update Image
> 
>         *Send Variable Products to WooCommerce
> 
>                 *Add Attributes
> 
>                         *Add variations
> 
>                 *Update Variations
> 
>                         *Update Description
> 
>                         *Update Price
> 
>                         *Update Image


### Mantis #0000157 — TESTPLAN Update Item - Add Photo
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000157 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=157
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Updates
> 
>         *Send Simple Products to WooCommerce
> 
>                 *Update Description
> 
>                 *Update Price
> 
>                 *Update Image
> 
>         *Send Variable Products to WooCommerce
> 
>                 *Add Attributes
> 
>                         *Add variations
> 
>                 *Update Variations
> 
>                         *Update Description
> 
>                         *Update Price
> 
>                         *Update Image


### Mantis #0000158 — TESTPLAN Update Item - Delete Photo
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000158 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=158
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Updates
> 
>         *Send Simple Products to WooCommerce
> 
>                 *Update Description
> 
>                 *Update Price
> 
>                 *Update Image
> 
>         *Send Variable Products to WooCommerce
> 
>                 *Add Attributes
> 
>                         *Add variations
> 
>                 *Update Variations
> 
>                         *Update Description
> 
>                         *Update Price
> 
>                         *Update Image


### Mantis #0000159 — TESTPLAN 1st/REBUILD/Updates - send SIMPLE item
- **Type:** Idea (IDEA)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0000159 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=159
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Historical — resolved (fixed)

> Send unsent ITEM to Woo
> 
> This applies to ALL workflows.
> 
> Run WOO EXPORT Prep
> 
> *Generates list of skus into staging table
> 
> *determines QOH for items
> 
> run EXPORT
> 
> *find list of items that DO NOT have a Woo id, OR have a changed date in staging table newer than last send.
> 
> *Buiild list of skus to run
> 
> *Search WOO for a match on:
> 
> **SKU
> 
> **Description
> 
> *If no match, send item
> 
> **Woo will return an article ID
> 
> **Update our table with new ID
> 
> Compare items between FA and WOO.


### Mantis #0000160 — TESTPLAN REBUILD Update Item - Modify Existing details
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000160 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=160
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Updates
> 
>         *Send Simple Products to WooCommerce
> 
>                 *Update Description
> 
>                 *Update Price
> 
>                 *Update Image
> 
>         *Send Variable Products to WooCommerce
> 
>                 *Add Attributes
> 
>                         *Add variations
> 
>                 *Update Variations
> 
>                         *Update Description
> 
>                         *Update Price
> 
>                         *Update Image


### Mantis #0000161 — REQR Set/Change Woo_ID for stock_id in woo table
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000161 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=161
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Provide a UI to edit the woo_id for a given stock item


### Mantis #0000162 — TEST Set/Change Woo_ID for stock_id in woo table
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000162 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=162
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Provide a UI to edit the woo_id for a given stock item


### Mantis #0000163 — REQR Variable products
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000163 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=163
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Woo Commerce allows a product to have variations such as color and size.
> 
> Front Accounting doesn't have that concept. It just has a giant list of products.
> 
> Using product codes and patterns, we can set a variation.
> 
> Need a Screen for designating attributes (ie size) and valid values (small, medium, large)
> 
> *need table to store attributes
> 
> Need Screen and table for storing valid attributes against a master product
> 
> Need a screen and table for storing order of constructing multiple attributes in a product ie Red-XL
> 
> Need a screen and table for storing master product base code
> 
> Need a screen for generating product codes from attributes.
> 
> *Be able to "clone" descriptions with placeholders so that a description can say :this product is %color and %size.
> 
> Need a routine to decompose the stock_id taking apart base code, and attributes to generate the product JSON for export.
> 
> Need routine to query for these products
> 
> Need routine to push products (see simple product


### Mantis #0000164 — REQR Variable products - BASE CODE
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000164 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=164
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Need a screen and table for storing master product base code
> 
> Queries to search against like base_code%
> 
> Find duplicates/existing


### Mantis #0000165 — REQR Variable products - Attributes
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000165 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=165
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Need a Screen for designating attributes (ie size) and valid values (small, medium, large)
> 
> *need table to store attributes
> 
> *need table to store xref between attributes and base products


### Mantis #0000166 — REQR Variable products - Attributes Order of Precedence
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000166 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=166
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Need a screen and table for storing order of constructing multiple attributes in a product ie Red-XL


### Mantis #0000167 — REQR Variable products - Generate Codes
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000167 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=167
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Need a screen for generating product codes from attributes.
> 
> *Be able to "clone" descriptions with placeholders so that a description can say :this product is %color and %size.


### Mantis #0000168 — REQR Variable products - Export Data to WooCommerce
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000168 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=168
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Need a routine to decompose the stock_id taking apart base code, and attributes to generate the product JSON for export.
> 
> Need routine to query for these products
> 
> Need routine to push products (see simple product


### Mantis #0000208 — class.write_file.php sanity checking
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000208 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=208
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> fwrite() expects parameter 1 to be resource, boolean given in file: /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.write_file.php at line 38
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.write_file.php:38: fwrite('','eventloop had event NOTIFY_TABS_LOADED ')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.kfLog.php:50: (write_file Object)->write_line('eventloop had event NOTIFY_TABS_LOADED')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.eventloop.php:148: (kfLog Object)->Log('eventloop had event NOTIFY_TABS_LOADED','1')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.eventloop.php:241: (eventloop Object)->ObserverNotify((eventloop Object),'NOTIFY_TABS_LOADED',(Array[1]))
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:151: (eventloop Object)->load_modules()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.EXPORT_WOO.php:107: (generic_fa_interface Object)->add_submodules('/var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/modules')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/EXPORT_WOO.php:45: (EXPORT_WOO Object)->__construct('mickey.ksfraser.com','fhs','fhs','fhs','EXPORT_WOO_prefs')
> 
> fflush() expects parameter 1 to be resource, boolean given in file: /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.write_file.php at line 39
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.write_file.php:39: fflush('')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.kfLog.php:50: (write_file Object)->write_line('eventloop had event NOTIFY_TABS_LOADED')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.eventloop.php:148: (kfLog Object)->Log('eventloop had event NOTIFY_TABS_LOADED','1')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.eventloop.php:241: (eventloop Object)->ObserverNotify((eventloop Object),'NOTIFY_TABS_LOADED',(Array[1]))
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:151: (eventloop Object)->load_modules()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.EXPORT_WOO.php:107: (generic_fa_interface Object)->add_submodules('/var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/modules')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/EXPORT_WOO.php:45: (EXPORT_WOO Object)->__construct('mickey.ksfraser.com','fhs','fhs','fhs','EXPORT_WOO_prefs')


### Mantis #0000209 — More Sanity checking
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000209 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=209
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> fopen(./class.kfLog.php_debug_log.txt): failed to open stream: Permission denied in file: /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.write_file.php at line 15
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.write_file.php:15: fopen('./class.kfLog.php_debug_log.txt','w')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.kfLog.php:35: (write_file Object)->__construct('.','class.kfLog.php_debug_log.txt')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.eventloop.php:55: (kfLog Object)->__construct()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:85: (eventloop Object)->__construct('',(EXPORT_WOO Object))
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.EXPORT_WOO.php:37: (generic_fa_interface Object)->__construct('mickey.ksfraser.com','fhs','fhs','fhs','EXPORT_WOO_prefs')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/EXPORT_WOO.php:45: (EXPORT_WOO Object)->__construct('mickey.ksfraser.com','fhs','fhs','fhs','EXPORT_WOO_prefs')


### Mantis #0000210 — help_url??
- **Type:** Idea (IDEA)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0000210 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=210
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Historical — resolved (fixed)

> Cannot redeclare help_url() (previously declared in /var/www/html/devel/fhs/frontaccounting/includes/page/header.inc:15) in /var/www/html/devel/fhs/frontaccounting/includes/page/header.inc on line 15


### Mantis #0000214 — include_once(/var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/modules/products/controller.woo_product.php): fa
- **Type:** Idea (IDEA)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0000214 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=214
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Historical — resolved (fixed)

> include_once(/var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/modules/products/controller.woo_product.php): failed to open stream: No such file or directory in file: /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.eventloop.php at line 204
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.eventloop.php:204: eventloop::load_modules()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.eventloop.php:66: (eventloop Object)->load_modules()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:85: (eventloop Object)->__construct('',(ksf_qoh Object))
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_qoh/class.ksf_qoh.php:17: (generic_fa_interface Object)->__construct('','','','','ksf_qoh_prefs')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.EXPORT_WOO.php:573: (ksf_qoh Object)->__construct('ksf_qoh_prefs')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:444: (EXPORT_WOO Object)->populate_qoh()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:518: (generic_fa_interface Object)->show_form()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:570: (generic_fa_interface Object)->display()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/EXPORT_WOO.php:50: (generic_fa_interface Object)->run()


### Mantis #0000235 — Send/Put mixes data for different products
- **Type:** Idea (IDEA)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000235 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=235
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Sending data based upon woo_id. We have the woo_id stored from in the past. But we have from time to time changed servers. This means the woo_id doesn't line up anymore. We have the fuzzy_match procedure for this case. However, we are still over-writing data so there is a logic error in there somewhere.



## Defects

### Mantis #0000085 — WooCommerce returns HTML tags on certain fields. Matching (fuzzy) fails
- **Type:** Defect (BUG)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000085 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=85
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)
- **Action:** open defect — see GitHub issue cross-ref in master MANTIS_XREF.md

> woo_product had event NOTIFY_LOG_DEBUG with message woo_interface::fuzzy_match:353 Match on Field :slug: FAILED: bubble-top-hose-black-large-10::Bubble Top Hose Black Large^M
> 
> woo_product had event NOTIFY_LOG_DEBUG with message woo_interface::fuzzy_match:353 Match on Field :description: FAILED: Bubble top Black hose.
> 
> These bubble top hose come in different colors and multiple sizes. These hose are machine washable. Depending on the Tartan you are wearing the correct choice of hose color can really help accent the kilt for you.
> 
> ::Bubble top Black hose.^M
> 
> ^M
> 
> These bubble top hose come in different colors and multiple sizes. These hose are machine washable. Depending on the Tartan you are wearing the correct choice of hose color can really help accent the kilt for you.^M
> 
> woo_product had event NOTIFY_LOG_DEBUG with message woo_interface::fuzzy_match:353 Match on Field :short_description: FAILED: Bubble Top Hose Black Large


### Mantis #0000211 — ERROR 401:Error: Consumer key is invalid. [woocommerce_rest_authentication_error]
- **Type:** Defect (BUG)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000211 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=211
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)
- **Action:** open defect — see GitHub issue cross-ref in master MANTIS_XREF.md

> woo_rest::post:298 ERROR 401:Error: Consumer key is invalid. [woocommerce_rest_authentication_error]
> 
> /var/www/html/devel/fhs/frontaccounting/includes/ui/ui_msgs.inc:14: trigger_error('woo_rest::post:298 ERROR 401:Error: Consumer key is invalid. [woocommerce_rest_authentication_error]','256')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_interface.php:530: display_error('woo_rest::post:298 ERROR 401:Error: Consumer key is invalid. [woocommerce_rest_authentication_error]')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_rest.php:51: (woo_interface Object)->notify('woo_rest::post:298 ERROR 401:Error: Consumer key is invalid. [woocommerce_rest_authentication_error]','ERROR')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_rest.php:298: (woo_rest Object)->notify('woo_rest::post:298 ERROR 401:Error: Consumer key is invalid. [woocommerce_rest_authentication_error]','ERROR')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_rest.php:179: (woo_rest Object)->post('products/categories',(Array[4]),(model_woo_category Object))
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_rest.php:72: (woo_rest Object)->send_new('products/categories',(Array[4]))
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.model_woo_category.php:492: (woo_rest Object)->send('products/categories',(Array[4]),(model_woo_category Object))
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.model_woo_category.php:667: (model_woo_category Object)->create_category()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_category.php:336: (model_woo_category Object)->send_categories_to_woo()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.EXPORT_WOO.php:640: (woo_category Object)->send_categories_to_woo('1_')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:439: (EXPORT_WOO Object)->sent_categories_form()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:503: (generic_fa_interface Object)->show_form()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:555: (generic_fa_interface Object)->display()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/EXPORT_WOO.php:50: (generic_fa_interface Object)->run()


### Mantis #0000212 — ERROR 401:Error: Invalid signature - provided signature does not match. [woocommerce_rest_authentication_error]
- **Type:** Defect (BUG)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000212 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=212
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)
- **Action:** open defect — see GitHub issue cross-ref in master MANTIS_XREF.md

> woo_rest::post:298 ERROR 401:Error: Invalid signature - provided signature does not match. [woocommerce_rest_authentication_error]
> 
> /var/www/html/devel/fhs/frontaccounting/includes/ui/ui_msgs.inc:14: trigger_error('woo_rest::post:298 ERROR 401:Error: Invalid signature - provided signature does not match. [woocommerce_rest_authentication_error]','256')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_interface.php:530: display_error('woo_rest::post:298 ERROR 401:Error: Invalid signature - provided signature does not match. [woocommerce_rest_authentication_error]')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_rest.php:51: (woo_interface Object)->notify('woo_rest::post:298 ERROR 401:Error: Invalid signature - provided signature does not match. [woocommerce_rest_authentication_error]','ERROR')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_rest.php:298: (woo_rest Object)->notify('woo_rest::post:298 ERROR 401:Error: Invalid signature - provided signature does not match. [woocommerce_rest_authentication_error]','ERROR')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_rest.php:179: (woo_rest Object)->post('products/categories',(Array[4]),(model_woo_category Object))
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_rest.php:72: (woo_rest Object)->send_new('products/categories',(Array[4]))
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.model_woo_category.php:492: (woo_rest Object)->send('products/categories',(Array[4]),(model_woo_category Object))
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.model_woo_category.php:667: (model_woo_category Object)->create_category()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_category.php:336: (model_woo_category Object)->send_categories_to_woo()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.EXPORT_WOO.php:640: (woo_category Object)->send_categories_to_woo('1_')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:439: (EXPORT_WOO Object)->sent_categories_form()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:503: (generic_fa_interface Object)->show_form()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:555: (generic_fa_interface Object)->display()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/EXPORT_WOO.php:50: (generic_fa_interface Object)->run()


### Mantis #0000213 — 400:Error: A term with the name provided already exists with this parent. [term_exists]
- **Type:** Defect (BUG)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000213 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=213
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)
- **Action:** open defect — see GitHub issue cross-ref in master MANTIS_XREF.md

> woo_rest::post:298 ERROR 400:Error: A term with the name provided already exists with this parent. [term_exists]
> 
> /var/www/html/devel/fhs/frontaccounting/includes/ui/ui_msgs.inc:14: trigger_error('woo_rest::post:298 ERROR 400:Error: A term with the name provided already exists with this parent. [term_exists]','256')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_interface.php:530: display_error('woo_rest::post:298 ERROR 400:Error: A term with the name provided already exists with this parent. [term_exists]')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_rest.php:51: (woo_interface Object)->notify('woo_rest::post:298 ERROR 400:Error: A term with the name provided already exists with this parent. [term_exists]','ERROR')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_rest.php:298: (woo_rest Object)->notify('woo_rest::post:298 ERROR 400:Error: A term with the name provided already exists with this parent. [term_exists]','ERROR')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_rest.php:179: (woo_rest Object)->post('products/categories',(Array[4]),(model_woo_category Object))
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_rest.php:72: (woo_rest Object)->send_new('products/categories',(Array[4]))
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.model_woo_category.php:492: (woo_rest Object)->send('products/categories',(Array[4]),(model_woo_category Object))
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.model_woo_category.php:667: (model_woo_category Object)->create_category()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_category.php:336: (model_woo_category Object)->send_categories_to_woo()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.EXPORT_WOO.php:640: (woo_category Object)->send_categories_to_woo('1_')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:439: (EXPORT_WOO Object)->sent_categories_form()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:503: (generic_fa_interface Object)->show_form()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:555: (generic_fa_interface Object)->display()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/EXPORT_WOO.php:50: (generic_fa_interface Object)->run()


### Mantis #0000240 — Curl Times out
- **Type:** Defect (BUG)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000240 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=240
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)
- **Action:** open defect — see GitHub issue cross-ref in master MANTIS_XREF.md

> woo_rest::put:579 ERROR 0:cURL Error: Operation timed out after 15000 milliseconds with 0 bytes received
> 
> /var/www/html/devel/fhs/frontaccounting/includes/ui/ui_msgs.inc:14: trigger_error('woo_rest::put:579 ERROR 0:cURL Error: Operation timed out after 15000 milliseconds with 0 bytes received','256')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_interface.php:597: display_error('woo_rest::put:579 ERROR 0:cURL Error: Operation timed out after 15000 milliseconds with 0 bytes received')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_rest.php:181: (woo_interface Object)->notify('woo_rest::put:579 ERROR 0:cURL Error: Operation timed out after 15000 milliseconds with 0 bytes received','ERROR')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_rest.php:579: (woo_rest Object)->notify('woo_rest::put:579 ERROR 0:cURL Error: Operation timed out after 15000 milliseconds with 0 bytes received','ERROR')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_product.php:1033: (woo_rest Object)->put('products',(Array[1]),(woo_product Object))
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_product.php:1009: (woo_product Object)->send2woo('update')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_product.php:462: (woo_product Object)->send_images('',(woo_product Object))
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_product.php:790: (woo_product Object)->update_product()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_product.php:283: (woo_product Object)->update_simple_products()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.EXPORT_WOO.php:874: (woo_product Object)->send_products()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:452: (EXPORT_WOO Object)->exported_rest_products_form()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:526: (generic_fa_interface Object)->show_form()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:578: (generic_fa_interface Object)->display()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/EXPORT_WOO.php:50: (generic_fa_interface Object)->run()


### Mantis #0000241 — Undefined property: woo_product::$b_woo_has_sku
- **Type:** Defect (BUG)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000241 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=241
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)
- **Action:** open defect — see GitHub issue cross-ref in master MANTIS_XREF.md

> Undefined property: woo_product::$b_woo_has_sku in file: /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_product.php at line 1151
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_product.php:463: (woo_product Object)->send_sku('',(woo_product Object))
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_product.php:790: (woo_product Object)->update_product()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.woo_product.php:283: (woo_product Object)->update_simple_products()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/class.EXPORT_WOO.php:874: (woo_product Object)->send_products()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:452: (EXPORT_WOO Object)->exported_rest_products_form()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:526: (generic_fa_interface Object)->show_form()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:578: (generic_fa_interface Object)->display()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/EXPORT_WOO.php:50: (generic_fa_interface Object)->run()


### Mantis #0000244 — HTTP Status Code 500
- **Type:** Defect (BUG)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0000244 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=244
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Historical — resolved (fixed)

> Server can't handle request


### Mantis #0000343 — FA Variation attribute tables EDIT and DELETE not functional
- **Type:** Defect (BUG)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000343 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=343
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)
- **Action:** open defect — see GitHub issue cross-ref in master MANTIS_XREF.md

> When trying to edit or delete an item within the Variable Products Variables/Variable Products Variables Values/Variable Products SKU Combos screens the button takes us back to the CONFIG screen (hover shows that as the URL).
> 
> Looks like woo_interface is the provider of the edit form, so this is a fix once fix all case.


### Mantis #0000344 — Variable Products ALL SKU Combos not functional
- **Type:** Defect (BUG)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000344 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=344
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)
- **Action:** open defect — see GitHub issue cross-ref in master MANTIS_XREF.md

> No items displayed.


### Mantis #0000345 — overloaded eventloop::observers has no effect
- **Type:** Defect (BUG)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000345 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=345
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)
- **Action:** open defect — see GitHub issue cross-ref in master MANTIS_XREF.md

> Indirect modification of overloaded property eventloop::$observers has no effect in file: C:\Bitnami\redmine-3.0.3-0\apache2\htdocs\fhs\frontaccounting\modules\ksf_modules_common\class.eventloop.php at line 114
> 
> C:\Bitnami\redmine-3.0.3-0\apache2\htdocs\fhs\frontaccounting\modules\EXPORT_WOO\class.woo_interface.php:185: (eventloop Object)->ObserverRegister((woo_prod_variable_sku_combos Object),'0')
> 
> C:\Bitnami\redmine-3.0.3-0\apache2\htdocs\fhs\frontaccounting\modules\EXPORT_WOO\class.woo_interface.php:139: (woo_interface Object)->register_with_eventloop()
> 
> C:\Bitnami\redmine-3.0.3-0\apache2\htdocs\fhs\frontaccounting\modules\EXPORT_WOO\class.woo_prod_variable_master.php:54: (woo_interface Object)->__construct('','','','','')
> 
> C:\Bitnami\redmine-3.0.3-0\apache2\htdocs\fhs\frontaccounting\modules\EXPORT_WOO\class.woo_prod_variable_sku_full.php:398: (woo_prod_variable_master Object)->__construct('','','','','')
> 
> C:\Bitnami\redmine-3.0.3-0\apache2\htdocs\fhs\frontaccounting\modules\EXPORT_WOO\class.woo_prod_variable_sku_full.php:411: (woo_prod_variable_sku_full Object)->get_minmax_attributes()
> 
> C:\Bitnami\redmine-3.0.3-0\apache2\htdocs\fhs\frontaccounting\modules\EXPORT_WOO\class.woo_prod_variable_sku_full.php:91: (woo_prod_variable_sku_full Object)->create_full()
> 
> C:\Bitnami\redmine-3.0.3-0\apache2\htdocs\fhs\frontaccounting\modules\EXPORT_WOO\class.EXPORT_WOO.php:282: (woo_prod_variable_sku_full Object)->master_form()
> 
> C:\Bitnami\redmine-3.0.3-0\apache2\htdocs\fhs\frontaccounting\modules\ksf_modules_common\class.generic_fa_interface.php:392: (EXPORT_WOO Object)->create_woo_product_variable_sku_full_form()
> 
> C:\Bitnami\redmine-3.0.3-0\apache2\htdocs\fhs\frontaccounting\modules\ksf_modules_common\class.generic_fa_interface.php:426: (generic_fa_interface Object)->show_form()
> 
> C:\Bitnami\redmine-3.0.3-0\apache2\htdocs\fhs\frontaccounting\modules\ksf_modules_common\class.generic_fa_interface.php:477: (generic_fa_interface Object)->display()
> 
> C:\Bitnami\redmine-3.0.3-0\apache2\htdocs\fhs\frontaccounting\modules\EXPORT_WOO\EXPORT_WOO.php:50: (generic_fa_interface Object)->run()



## HOWTOs / Developer Notes

### Mantis #0003123 — HOWTO: tokenize-a-delimited-string-in-mysql
- **Type:** HOWTO / Note (HOWTO)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003123 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3123
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> https://stackoverflow.com/questions/65158127/tokenize-a-delimited-string-in-mysql
> 
> SET @tekst = 'aap,noot,mies,wim,zus,jet';
> 
> WITH RECURSIVE abc as (
> 
>    SELECT 1 as c 
> 
>    UNION ALL 
> 
>    SELECT c+1 
> 
>    FROM abc WHERE c<=15) 
> 
> select c,split(@tekst,',',c) as t
> 
> from abc 
> 
> where not split(@tekst,',',c) is null;
> 
> output:
> 
> +------+------+
> 
> | c | t |
> 
> +------+------+
> 
> | 1 | aap |
> 
> | 2 | noot |
> 
> | 3 | mies |
> 
> | 4 | wim |
> 
> | 5 | zus |
> 
> | 6 | jet |
> 
> ----------------------------------------------------------------
> 
> CREATE DEFINER=`root`@`%` FUNCTION `SPLIT`(s varchar(200), c char, i integer) RETURNS varchar(200) CHARSET utf8mb4
> 
>     DETERMINISTIC
> 
> BEGIN
> 
>   DECLARE retval varchar(200);
> 
>   WITH RECURSIVE split as (
> 
>     select 1 as x,substring_index(substring_index(s,c,1),c,-1) as y, s 
> 
>     union all 
> 
>     select x+1,substring_index(substring_index(s,c,x+1),c,-1),s from split where x<= (LENGTH(s) - LENGTH(REPLACE(s,c,''))) 
> 
>   )
> 
>   SELECT y INTO retval FROM split WHERE x=i ;
> 
>   return retval;
> 
> END



## Unit Tests

### Mantis #0000232 — [UT] Push Featured Image to WooCommerce
- **Type:** Unit Test (UT)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000232 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=232
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> For each SKU in FA, push the primary image as the Featured Image.
> 
> WC has a JSON structure for sending an image to WC.
> 
> class.woo_images.php to generate the appropriate structure.
> 
> structure passed along to woo_rest to send.
> 
> Image sent.
> 
> WC has image associated.



## Functional Tests

### Mantis #0000233 — [FT] Push Gallery Images to WooCommerce
- **Type:** Functional Test (FT)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000233 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=233
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> For each SKU in FA, push related images to WC
> 
> If our module XXX is installed FA will allow multiple images for a SKU.
> 
> WC has a JSON structure for a gallery of images.
> 
> class.woo_images.php to generate the structure.
> 
> woo_rest sends the message to WC
> 
> WC associates media to product.


### Mantis #0000234 — [FT] Push Featured Image to WooCommerce
- **Type:** Functional Test (FT)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000234 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=234
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> For each SKU in FA, push the primary image as the Featured Image.
> 
> WC has a JSON structure for sending an image to WC.
> 
> class.woo_images.php to generate the appropriate structure.
> 
> structure passed along to woo_rest to send.
> 
> Image sent.
> 
> WC has image associated.


### Mantis #0000256 — [FT] Have FA push NEW categories to WC
- **Type:** Functional Test (FT)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000256 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=256
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> Products in FA can have 1 category. Categories can change, but do they often? FA to push any categories to WC that WC doesn't already have.



## Acceptance Tests

### Mantis #0000206 — failed to open stream: Permission denied in file:
- **Type:** Acceptance Test (AT)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000206 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=206
- **Source project:** FA-WooCommerce Integration
- **Disposition:** Active — verify against current code (may be superseded)

> fopen(/var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.eventloop.php_debug_log.txt): failed to open stream: Permission denied in file: /usr/share/pear/Log/file.php at line 216
> 
> /usr/share/pear/Log/file.php:216: fopen('/var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.eventloop.php_debug_log.txt','a')
> 
> /usr/share/pear/Log/file.php:285: (Log_file Object)->open()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.kfLog.php:25: (Log_file Object)->log('ksf_Log told event_code NOTIFY_LOG_DEBUG','1')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.eventloop.php:169: (kfLog Object)->Log('ksf_Log told event_code NOTIFY_LOG_DEBUG','1')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:492: (eventloop Object)->ObserverNotify((EXPORT_WOO Object),'NOTIFY_LOG_DEBUG','No Match between ::exported-products-rest')
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:523: (generic_fa_interface Object)->show_form()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:575: (generic_fa_interface Object)->display()
> 
> /var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/EXPORT_WOO.php:50: (generic_fa_interface Object)->run()



## Module / Architecture

### Mantis #0001003 — Module Export Woo (ksf_qoh) has incorrect totals.
- **Type:** Module / Architecture (MOD)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0001003 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=1003
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Ran update qoh from Export Woo - prep export. The QOH module doesn't have the correct inventory levels.
> 
> Only half a dozen items were created into the table, and their inventories set to 0. All other sku's are from 2020.

## Promoted requirement docs (individual files)

Minted per AGENTS.md (one requirement per file). Each doc carries the
Mantis source link and points back to this import log.

| Mantis | Type | Doc |
|---|---|---|
| [#0000001](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=1) | BR | [`BR-WOO-001-reqr-variable-products-push-to-woocommerce.md`](BR-WOO-001-reqr-variable-products-push-to-woocommerce.md) |
| [#0000009](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=9) | UC | [`UC-WOO-026-push-invoices-to-woocommerce.md`](UC-WOO-026-push-invoices-to-woocommerce.md) |
| [#0000049](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=49) | UC | [`UC-WOO-027-shipment-tracking.md`](UC-WOO-027-shipment-tracking.md) |
| [#0000059](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=59) | UC | [`UC-WOO-028-push-sales-prices.md`](UC-WOO-028-push-sales-prices.md) |
| [#0000082](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=82) | UC | [`UC-WOO-029-push-variation-products-to-woo.md`](UC-WOO-029-push-variation-products-to-woo.md) |
| [#0000083](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=83) | UC | [`UC-WOO-030-variations.md`](UC-WOO-030-variations.md) |
| [#0000147](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=147) | UAT | [`UAT-WOO-001-testplan-woocommerce-fa-integration.md`](UAT-WOO-001-testplan-woocommerce-fa-integration.md) |
| [#0000148](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=148) | UAT | [`UAT-WOO-002-testplan-woocommerce-fa-integration-rebuild.md`](UAT-WOO-002-testplan-woocommerce-fa-integration-rebuild.md) |
| [#0000149](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=149) | UAT | [`UAT-WOO-003-testplan-woocommerce-fa-integration-1st-use.md`](UAT-WOO-003-testplan-woocommerce-fa-integration-1st-use.md) |
| [#0000150](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=150) | UAT | [`UAT-WOO-004-testplan-woocommerce-fa-integration-update.md`](UAT-WOO-004-testplan-woocommerce-fa-integration-update.md) |
| [#0000151](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=151) | UAT | [`UAT-WOO-005-testplan-rebuild-updates-new-item.md`](UAT-WOO-005-testplan-rebuild-updates-new-item.md) |
| [#0000152](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=152) | UAT | [`UAT-WOO-006-testplan-rebuild-updates-new-simple-item.md`](UAT-WOO-006-testplan-rebuild-updates-new-simple-item.md) |
| [#0000153](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=153) | UAT | [`UAT-WOO-007-testplan-rebuild-updates-new-variable-item.md`](UAT-WOO-007-testplan-rebuild-updates-new-variable-item.md) |
| [#0000154](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=154) | UAT | [`UAT-WOO-008-testplan-rebuild-updates-new-variable-item-variation.md`](UAT-WOO-008-testplan-rebuild-updates-new-variable-item-variation.md) |
| [#0000155](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=155) | UAT | [`UAT-WOO-009-testplan-update-item-modify-existing-details.md`](UAT-WOO-009-testplan-update-item-modify-existing-details.md) |
| [#0000156](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=156) | UAT | [`UAT-WOO-010-testplan-update-item-change-photo.md`](UAT-WOO-010-testplan-update-item-change-photo.md) |
| [#0000157](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=157) | UAT | [`UAT-WOO-011-testplan-update-item-add-photo.md`](UAT-WOO-011-testplan-update-item-add-photo.md) |
| [#0000158](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=158) | UAT | [`UAT-WOO-012-testplan-update-item-delete-photo.md`](UAT-WOO-012-testplan-update-item-delete-photo.md) |
| [#0000159](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=159) | UAT | [`UAT-WOO-013-testplan-1st-rebuild-updates-send-simple-item.md`](UAT-WOO-013-testplan-1st-rebuild-updates-send-simple-item.md) |
| [#0000160](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=160) | UAT | [`UAT-WOO-014-testplan-rebuild-update-item-modify-existing-details.md`](UAT-WOO-014-testplan-rebuild-update-item-modify-existing-details.md) |
| [#0000161](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=161) | UC | [`UC-WOO-031-reqr-set-change-woo-id-for-stock-id-in-woo-table.md`](UC-WOO-031-reqr-set-change-woo-id-for-stock-id-in-woo-table.md) |
| [#0000162](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=162) | UAT | [`UAT-WOO-015-test-set-change-woo-id-for-stock-id-in-woo-table.md`](UAT-WOO-015-test-set-change-woo-id-for-stock-id-in-woo-table.md) |
| [#0000163](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=163) | UC | [`UC-WOO-001-001-reqr-variable-products.md`](UC-WOO-001-001-reqr-variable-products.md) |
| [#0000164](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=164) | UC | [`UC-WOO-001-002-reqr-variable-products-base-code.md`](UC-WOO-001-002-reqr-variable-products-base-code.md) |
| [#0000165](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=165) | UC | [`UC-WOO-001-003-reqr-variable-products-attributes.md`](UC-WOO-001-003-reqr-variable-products-attributes.md) |
| [#0000166](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=166) | UC | [`UC-WOO-001-004-reqr-variable-products-attributes-order-of-precedence.md`](UC-WOO-001-004-reqr-variable-products-attributes-order-of-precedence.md) |
| [#0000167](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=167) | UC | [`UC-WOO-001-005-reqr-variable-products-generate-codes.md`](UC-WOO-001-005-reqr-variable-products-generate-codes.md) |
| [#0000168](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=168) | UC | [`UC-WOO-001-006-reqr-variable-products-export-data-to-woocommerce.md`](UC-WOO-001-006-reqr-variable-products-export-data-to-woocommerce.md) |
| [#0000185](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=185) | BR | [`BR-WOO-002-special-order-products-should-not-show-in-stock-in-woo-comme.md`](BR-WOO-002-special-order-products-should-not-show-in-stock-in-woo-comme.md) |
| [#0000188](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=188) | BR | [`BR-WOO-003-push-new-company-to-woocommerce.md`](BR-WOO-003-push-new-company-to-woocommerce.md) |
| [#0000189](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=189) | BR | [`BR-WOO-004-push-new-customer-contact-to-woocommerce.md`](BR-WOO-004-push-new-customer-contact-to-woocommerce.md) |
| [#0000192](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=192) | BR | [`BR-WOO-005-synch-orders-beween-fa-and-woocommerce.md`](BR-WOO-005-synch-orders-beween-fa-and-woocommerce.md) |
| [#0000194](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=194) | BR | [`BR-WOO-006-pull-new-customer-company-contact-from-woocommerce.md`](BR-WOO-006-pull-new-customer-company-contact-from-woocommerce.md) |
| [#0000206](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=206) | UAT | [`UAT-WOO-016-failed-to-open-stream-permission-denied-in-file.md`](UAT-WOO-016-failed-to-open-stream-permission-denied-in-file.md) |
| [#0000215](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=215) | BR | [`BR-WOO-007-push-images-to-woocommerce.md`](BR-WOO-007-push-images-to-woocommerce.md) |
| [#0000216](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=216) | BR | [`BR-WOO-008-push-images-to-woocommerce-new-product.md`](BR-WOO-008-push-images-to-woocommerce-new-product.md) |
| [#0000217](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=217) | BR | [`BR-WOO-009-push-images-to-woocommerce-updates-on-product.md`](BR-WOO-009-push-images-to-woocommerce-updates-on-product.md) |
| [#0000218](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=218) | BR | [`BR-WOO-010-push-images-to-woocommerce-forced-refresh.md`](BR-WOO-010-push-images-to-woocommerce-forced-refresh.md) |
| [#0000219](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=219) | BR | [`BR-WOO-011-rebuild-links-between-products-in-wc-and-fa.md`](BR-WOO-011-rebuild-links-between-products-in-wc-and-fa.md) |
| [#0000220](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=220) | BR | [`BR-WOO-012-syncronize-affiliates-between-fa-and-wc.md`](BR-WOO-012-syncronize-affiliates-between-fa-and-wc.md) |
| [#0000221](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=221) | BR | [`BR-WOO-013-download-and-track-customer-reviews.md`](BR-WOO-013-download-and-track-customer-reviews.md) |
| [#0000222](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=222) | BR | [`BR-WOO-014-download-payment-records.md`](BR-WOO-014-download-payment-records.md) |
| [#0000223](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=223) | BR | [`BR-WOO-015-sync-customers-between-fa-and-wc.md`](BR-WOO-015-sync-customers-between-fa-and-wc.md) |
| [#0000224](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=224) | BR | [`BR-WOO-016-sync-coupons-between-wc-and-fa.md`](BR-WOO-016-sync-coupons-between-wc-and-fa.md) |
| [#0000231](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=231) | FR | [`FR-WOO-007-001-push-images-to-woocommerce.md`](FR-WOO-007-001-push-images-to-woocommerce.md) |
| [#0000232](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=232) | UT | [`UT-WOO-007-001-001-push-featured-image-to-woocommerce.md`](UT-WOO-007-001-001-push-featured-image-to-woocommerce.md) |
| [#0000233](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=233) | UAT | [`UAT-WOO-017-push-gallery-images-to-woocommerce.md`](UAT-WOO-017-push-gallery-images-to-woocommerce.md) |
| [#0000234](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=234) | UAT | [`UAT-WOO-018-push-featured-image-to-woocommerce.md`](UAT-WOO-018-push-featured-image-to-woocommerce.md) |
| [#0000236](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=236) | BR | [`BR-WOO-017-have-categories-match-from-fa-to-wc.md`](BR-WOO-017-have-categories-match-from-fa-to-wc.md) |
| [#0000237](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=237) | BR | [`BR-WOO-018-have-fa-push-categories-to-wc.md`](BR-WOO-018-have-fa-push-categories-to-wc.md) |
| [#0000238](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=238) | BR | [`BR-WOO-019-have-fa-pull-categories-from-wc.md`](BR-WOO-019-have-fa-pull-categories-from-wc.md) |
| [#0000239](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=239) | BR | [`BR-WOO-020-tag-products-with-secondary-categories.md`](BR-WOO-020-tag-products-with-secondary-categories.md) |
| [#0000242](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=242) | FR | [`FR-WOO-017-001-have-fa-push-new-categories-to-wc.md`](FR-WOO-017-001-have-fa-push-new-categories-to-wc.md) |
| [#0000243](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=243) | FR | [`FR-WOO-017-002-update-woo-category-with-wc-id.md`](FR-WOO-017-002-update-woo-category-with-wc-id.md) |
| [#0000256](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=256) | UAT | [`UAT-WOO-019-have-fa-push-new-categories-to-wc.md`](UAT-WOO-019-have-fa-push-new-categories-to-wc.md) |
| [#0000257](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=257) | BR | [`BR-WOO-021-shipment-tracking-sync-data.md`](BR-WOO-021-shipment-tracking-sync-data.md) |
| [#0002188](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2188) | BR | [`BR-WOO-022-fa-to-push-standard-cost-to-woocommerce-atum-purchase-price.md`](BR-WOO-022-fa-to-push-standard-cost-to-woocommerce-atum-purchase-price.md) |
| [#0002563](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2563) | BR | [`BR-WOO-023-import-items-into-woocommerce-by-csv.md`](BR-WOO-023-import-items-into-woocommerce-by-csv.md) |
| [#0002578](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2578) | BR | [`BR-WOO-024-validate-stock-levels-and-pricing.md`](BR-WOO-024-validate-stock-levels-and-pricing.md) |
| [#0002673](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2673) | BR | [`BR-WOO-025-import-woocommerce-id-into-fa.md`](BR-WOO-025-import-woocommerce-id-into-fa.md) |
| [#0003123](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3123) | UC | [`UC-WOO-032-howto-tokenize-a-delimited-string-in-mysql.md`](UC-WOO-032-howto-tokenize-a-delimited-string-in-mysql.md) |

## Archive / merges

- Mantis #49 (`UC-WOO-027`) archived and merged into `BR-WOO-021` — Shipment tracking sync (two-way); Aftership module retained as an implementation option.
- Mantis #83 (`UC-WOO-030`) archived and merged into `UC-WOO-029` — Variations must pass to WooCommerce; merged into the canonical variation-push use case.
- Mantis #160 (`UAT-WOO-014`) archived and merged into `UAT-WOO-009` — Rebuild update of existing details; body identical to UAT-WOO-009.
