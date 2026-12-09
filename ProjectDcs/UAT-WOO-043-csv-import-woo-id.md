# UAT-WOO-043 — CSV Import of WooCommerce IDs with Field Mapping

@BABOK Related: UC-WOO-036; BR-WOO-023; BR-WOO-025
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-036-maintain-product-links-and-woo-id.md`

## Objective

Verify CSV field mapping into the Woo-ID table without duplicates.

## Preconditions

- Woo CSV with ID and SKU.

## Test Cases

### TC1 — Bulk rebuild

- **Given** stale woo_ids, matching SKUs
- **When** rebuild runs
- **Then** woo_id updated to new WC id

### TC2 — No WC match

- **Given** FA product has no WC match
- **When** rebuild runs
- **Then** woo_id cleared/flagged, no arbitrary id

### TC3 — Duplicate SKU

- **Given** two WC products share a SKU
- **When** rebuild runs
- **Then** conflict reported, neither linked

### TC4 — CSV import

- **Given** Woo CSV with ID,SKU
- **When** fields mapped and imported
- **Then** rows stored; duplicates rejected

## Traceability

- **Use Case:** `UC-WOO-036`
- **Business Requirements:** BR-WOO-023, BR-WOO-025

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-036-maintain-product-links-and-woo-id.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-023, BR-WOO-025

## Source & traceability

- **Derived from:** UC-WOO-036, BR-WOO-023, BR-WOO-025
- **Doc:** `UAT-WOO-043-csv-import-woo-id.md`
