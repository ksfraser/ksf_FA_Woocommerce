# UAT-WOO-028 — Push Sales Prices with Priority and Floors

@BABOK Related: UC-WOO-028; BR-WOO-022; BR-WOO-024
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-028-push-sales-prices.md`

## Objective

Verify price push, overlap priority and MAP/pricebook floors.

## Preconditions

- Product with price and overlapping sales.

## Test Cases

### TC1 — Push price

- **Given** product has current sales price
- **When** pushed
- **Then** WC price matches

### TC2 — Overlapping sales

- **Given** two overlapping sales with priorities
- **When** price calculated
- **Then** higher priority wins

### TC3 — MAP floor

- **Given** sale below MAP/pricebook floor
- **When** pushed
- **Then** price floored, warning logged

### TC4 — Expired sale

- **Given** sale expires
- **When** next push
- **Then** WC reverts to base price

## Traceability

- **Use Case:** `UC-WOO-028`
- **Business Requirements:** BR-WOO-022, BR-WOO-024

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-028-push-sales-prices.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-022, BR-WOO-024

## Source & traceability

- **Derived from:** UC-WOO-028, BR-WOO-022, BR-WOO-024
- **Doc:** `UAT-WOO-028-push-sales-prices-priority.md`
