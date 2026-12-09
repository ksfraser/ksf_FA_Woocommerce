# BR-WOO-011 — Rebuild links between Products in WC and FA

@BABOK Related: BABOK 7.2 (Requirements Analysis) — imported from Mantis #0000219
Status: Imported (new / open) — needs review
Module: ksf_FA_Woocommerce

## Business Requirement

Rebuild links between Products in WC and FA

## Detail (from Mantis)

If we migrate from a webserver to another, there is no guarantee that the 'post' number (i.e. WC's id) will be the same if we use export/import (vice DB copy).



cycle through the list of products in FA and query to match in WC. Update the woo_id in FA as required.

## Relationships

**Parent:** _none (root requirement)_

**Children:** _none_

**Related:** _none_
**Tests:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-001-testplan-woocommerce-fa-integration.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-002-testplan-woocommerce-fa-integration-rebuild.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-013-testplan-1st-rebuild-updates-send-simple-item.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-015-test-set-change-woo-id-for-stock-id-in-woo-table.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-034-rebuild-product-links.md`

## Source & traceability

- **Mantis:** [#0000219](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=219) (project: FA-WooCommerce Integration)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `BR-WOO-011-rebuild-links-between-products-in-wc-and-fa.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived requirement is promoted._
