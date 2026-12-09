# BR-WOO-025 — Import WooCommerce ID into FA

@BABOK Related: BABOK 7.2 (Requirements Analysis) — imported from Mantis #0002673
Status: Imported (new / open) — needs review
Module: ksf_FA_Woocommerce

## Business Requirement

Import WooCommerce ID into FA

## Detail (from Mantis)

To update a product in Woo, we can use ID or SKU.



generate_catalogue has the ID field.



I've created woocommerce_token to store the ID.



Need a way to import a CSV export from Woocommerce into this table, so that I don't have to manually do it through phpMyAdmin and CSV manipulation.



Ensure there is a way to map CSV fields to Table fields

*This would make a generic importer that can then be re-used for other tables.

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/BR-WOO-023-import-items-into-woocommerce-by-csv.md` ([#0002563](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2563))

**Children:** _none_

**Related:** _none_
**Tests:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-001-testplan-woocommerce-fa-integration.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-002-testplan-woocommerce-fa-integration-rebuild.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-013-testplan-1st-rebuild-updates-send-simple-item.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-015-test-set-change-woo-id-for-stock-id-in-woo-table.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-043-csv-import-woo-id.md`

## Source & traceability

- **Mantis:** [#0002673](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2673) (project: FA-WooCommerce Integration)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `BR-WOO-025-import-woocommerce-id-into-fa.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived requirement is promoted._
