# UC-WOO-037 — Export Product Catalogue CSV for WooCommerce Import

@BABOK Related: BR-WOO-023 — derived from pre-existing BR/FR
Status: Draft (derived from BR/FR)
Module: ksf_FA_Woocommerce

## Primary Actor

Catalogue administrator

## Goal

Produce a WooCommerce-importable CSV of FA items for Woo's native CSV importer.

## Preconditions

- Items and prices exist in FA.
- Woo CSV schema is known.

## Main Flow

1. Select company, item range and categories to export.
2. Map FA fields to Woo CSV columns.
3. Generate the CSV in Woo's import schema.
4. Validate required fields and duplicate SKUs.
5. Upload/import the CSV into Woo.
6. Reconcile imported products and record row-level results.

## Alternate / Exception Flows

- A1 Missing required field/price: flag and exclude or default.
- A2 SKU already exists in Woo: apply update-vs-skip policy.
- A3 Variable products: emit parent/variation rows or defer to API.
- A4 Woo import errors: report per-row.

## Requirements Covered

- BR-WOO-023

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/BR-WOO-023-import-items-into-woocommerce-by-csv.md`
**Children:** _none_
**Related:** _none_
**Tests:** _none_

## Source & traceability

- **Derived from:** BR-WOO-023
- **Doc:** `UC-WOO-037-export-product-catalogue-csv.md`
