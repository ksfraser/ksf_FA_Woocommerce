# UAT-WOO-046 — Export Product Catalogue CSV for WooCommerce Import

@BABOK Related: UC-WOO-037; BR-WOO-023
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-037-export-product-catalogue-csv.md`

## Objective

Verify the catalogue CSV export matches the WooCommerce import schema.

## Preconditions

- Items with prices exist.

## Test Cases

### TC1 — Generate CSV

- **Given** selected items with prices
- **When** export runs
- **Then** Woo import-schema CSV produced

### TC2 — Missing price

- **Given** item without price
- **When** export runs
- **Then** row flagged/excluded

### TC3 — Variable products

- **Given** variable item selected
- **When** export runs
- **Then** parent/variation rows or deferred

### TC4 — Duplicate SKU

- **Given** two items share SKU
- **When** export runs
- **Then** conflict reported

## Traceability

- **Use Case:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-037-export-product-catalogue-csv.md`
- **Business Requirements:** BR-WOO-023

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-037-export-product-catalogue-csv.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-023

## Source & traceability

- **Derived from:** BR-WOO-023
- **Doc:** `UAT-WOO-046-export-catalogue-csv.md`
