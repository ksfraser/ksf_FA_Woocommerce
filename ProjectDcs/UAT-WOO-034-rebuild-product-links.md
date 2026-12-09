# UAT-WOO-034 — Rebuild Product Links after Server Migration

@BABOK Related: UC-WOO-036; BR-WOO-011
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-036-maintain-product-links-and-woo-id.md`

## Objective

Verify FA products are rematched to WC after post IDs change.

## Preconditions

- Stale woo_ids and matching SKUs.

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
- **Business Requirements:** BR-WOO-011

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-036-maintain-product-links-and-woo-id.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-011

## Source & traceability

- **Derived from:** UC-WOO-036, BR-WOO-011
- **Doc:** `UAT-WOO-034-rebuild-product-links.md`
