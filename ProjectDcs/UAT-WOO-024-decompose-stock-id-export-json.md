# UAT-WOO-024 — Decompose stock_id and Build Variable Export JSON

@BABOK Related: UC-WOO-001-006; BR-WOO-001
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-006-reqr-variable-products-export-data-to-woocommerce.md`

## Objective

Verify stock_id decomposition, selection and JSON generation incl. failures.

## Preconditions

- Variable product configured.

## Test Cases

### TC1 — Decompose stock_id

- **Given** SHIRT-Red-XL exists
- **When** export builds JSON
- **Then** parent SHIRT, variation colour=Red size=XL

### TC2 — Missing SKU

- **Given** stock_id not in FA
- **When** query runs
- **Then** excluded/logged, nothing sent

### TC3 — Wrong product type

- **Given** simple code contains hyphens
- **When** export classifies
- **Then** exported as simple, not variable

### TC4 — Reload idempotency

- **Given** product already has WC id
- **When** export re-runs
- **Then** updates/matches, no duplicate

## Traceability

- **Use Case:** `UC-WOO-001-006`
- **Business Requirements:** BR-WOO-001

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-006-reqr-variable-products-export-data-to-woocommerce.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-001

## Source & traceability

- **Derived from:** UC-WOO-001-006, BR-WOO-001
- **Doc:** `UAT-WOO-024-decompose-stock-id-export-json.md`
