# UAT-WOO-045 — Push Variable Products and Variations to WooCommerce

@BABOK Related: UC-WOO-029; BR-WOO-001
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-029-push-variation-products-to-woo.md`

## Objective

Verify FC variable products and their variations are pushed to WooCommerce.

## Preconditions

- Variable product with attributes configured.

## Test Cases

### TC1 — Push variable product

- **Given** variable product with colour/size variations
- **When** push runs
- **Then** parent and all variations created in WC

### TC2 — Simple product unaffected

- **Given** simple product
- **When** push runs
- **Then** sent as simple, no variations

### TC3 — Duplicate reload

- **Given** same variable product pushed twice
- **When** second push runs
- **Then** no duplicate parent/variation

### TC4 — Missing attributes

- **Given** variation lacks an attribute value
- **When** push attempted
- **Then** product flagged, not partially sent

## Traceability

- **Use Case:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-029-push-variation-products-to-woo.md`
- **Business Requirements:** BR-WOO-001

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-029-push-variation-products-to-woo.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-001

## Source & traceability

- **Derived from:** BR-WOO-001
- **Doc:** `UAT-WOO-045-push-variation-products.md`
