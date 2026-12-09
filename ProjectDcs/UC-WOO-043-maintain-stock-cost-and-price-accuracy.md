# UC-WOO-043 — Maintain WC Stock, Standard Cost and Price Accuracy

@BABOK Related: BR-WOO-002, BR-WOO-022, BR-WOO-024 — derived from pre-existing BR/FR
Status: Draft (derived from BR/FR)
Module: ksf_FA_Woocommerce

## Primary Actor

Inventory/pricing administrator

## Goal

Ensure WC shows correct in-stock/special-order status and that stock levels, selling prices and ATUM purchase price remain accurate.

## Preconditions

- FA and WC product data exist.
- Pricing/cost rules are configured.

## Main Flow

1. Determine FA stock status and mark special-order products so WC does not show in stock.
2. Push FA standard cost to WC ATUM purchase price.
3. Push/maintain sales price honouring overlap priority, MAP and pricebook floors.
4. Run a scheduled reconciliation of WC stock levels and prices.
5. Compare WC values with FA and report mismatches.
6. Push corrections and update Square if configured.
7. Log the reconciliation report.

## Alternate / Exception Flows

- A1 S/O flag missing: product enhancement required; default in stock.
- A2 Price violates MAP/pricebook: block and report.
- A3 Cron unavailable: allow manual run.
- A4 Woo/Square divergence: report and apply configured source.

## Requirements Covered

- BR-WOO-002
- BR-WOO-022
- BR-WOO-024

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/BR-WOO-002-special-order-products-should-not-show-in-stock-in-woo-comme.md`
**Children:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-029-special-order-stock-status.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-042-push-standard-cost.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-044-validate-stock-and-price.md`
**Related:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-028-push-sales-prices.md`
**Tests:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-013-testplan-1st-rebuild-updates-send-simple-item.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-029-special-order-stock-status.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-042-push-standard-cost.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-044-validate-stock-and-price.md`

## Source & traceability

- **Derived from:** BR-WOO-002, BR-WOO-022, BR-WOO-024
- **Doc:** `UC-WOO-043-maintain-stock-cost-and-price-accuracy.md`
