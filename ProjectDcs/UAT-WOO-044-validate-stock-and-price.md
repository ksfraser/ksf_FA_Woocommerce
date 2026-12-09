# UAT-WOO-044 — Validate Stock Levels and Prices, then Push Corrections

@BABOK Related: UC-WOO-043; BR-WOO-024
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-043-maintain-stock-cost-and-price-accuracy.md`

## Objective

Verify comparison, correction, CRON and Square paths.

## Preconditions

- FA and WC stock/price deliberately differ.

## Test Cases

### TC1 — Special order status

- **Given** S/O product
- **When** pushed
- **Then** WC shows out of stock/backorder

### TC2 — Standard cost

- **Given** product has standard cost
- **When** pushed
- **Then** ATUM purchase price equals cost

### TC3 — Price mismatch correction

- **Given** WC stock/price differs from FA
- **When** validation with correction
- **Then** corrective update pushed, before/after logged

### TC4 — Cron idempotency

- **Given** correction already pushed
- **When** CRON re-runs
- **Then** no duplicate correction

## Traceability

- **Use Case:** `UC-WOO-043`
- **Business Requirements:** BR-WOO-024

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-043-maintain-stock-cost-and-price-accuracy.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-024

## Source & traceability

- **Derived from:** UC-WOO-043, BR-WOO-024
- **Doc:** `UAT-WOO-044-validate-stock-and-price.md`
