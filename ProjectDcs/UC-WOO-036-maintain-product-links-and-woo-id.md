# UC-WOO-036 — Maintain WC-FA Product Links and woo_id

@BABOK Related: BR-WOO-011, BR-WOO-025 — derived from pre-existing BR/FR
Status: Draft (derived from BR/FR)
Module: ksf_FA_Woocommerce

## Primary Actor

Integration administrator

## Goal

Keep the FA-to-WC product identifier accurate after server moves, manual corrections or CSV imports of WooCommerce IDs.

## Preconditions

- Products exist in FA and WC.
- User has integration manage permission.

## Main Flow

1. Choose a manual single-item edit, a bulk rebuild, or a CSV import.
2. Bulk rebuild cycles FA products and queries WC by SKU/description.
3. Update the FA woo_id when a match is found.
4. For CSV import, upload the WooCommerce export and map CSV fields to woo table fields.
5. Validate mappings, duplicates and conflicts; preview changes.
6. Apply updates and log unmatched or ambiguous items.

## Alternate / Exception Flows

- A1 SKU absent in WC: leave old id, flag unmatched.
- A2 Fuzzy/description match: require confirmation.
- A3 Invalid/duplicate CSV mapping: reject the row.
- A4 Manual edit conflict: require confirmation.

## Requirements Covered

- BR-WOO-011
- BR-WOO-025

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/BR-WOO-011-rebuild-links-between-products-in-wc-and-fa.md`
**Children:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-034-rebuild-product-links.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-043-csv-import-woo-id.md`
**Related:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-031-reqr-set-change-woo-id-for-stock-id-in-woo-table.md`
**Tests:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-001-testplan-woocommerce-fa-integration.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-002-testplan-woocommerce-fa-integration-rebuild.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-013-testplan-1st-rebuild-updates-send-simple-item.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-015-test-set-change-woo-id-for-stock-id-in-woo-table.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-034-rebuild-product-links.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-043-csv-import-woo-id.md`

## Source & traceability

- **Derived from:** BR-WOO-011, BR-WOO-025
- **Doc:** `UC-WOO-036-maintain-product-links-and-woo-id.md`
