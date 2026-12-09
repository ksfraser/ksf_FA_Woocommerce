# UAT-WOO-013 — TESTPLAN 1st/REBUILD/Updates - send SIMPLE item

@BABOK Related: (imported test — see relationships) — Mantis #0000159
Status: Imported (resolved / fixed) — not executed
Module: ksf_FA_Woocommerce
Imported as: User Acceptance Test (Mantis type: IDEA)

## Cases (from Mantis)

Send unsent ITEM to Woo



This applies to ALL workflows.



Run WOO EXPORT Prep

*Generates list of skus into staging table

*determines QOH for items

run EXPORT

*find list of items that DO NOT have a Woo id, OR have a changed date in staging table newer than last send.

*Buiild list of skus to run

*Search WOO for a match on:

**SKU

**Description

*If no match, send item

**Woo will return an article ID

**Update our table with new ID

Compare items between FA and WOO.

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-004-testplan-woocommerce-fa-integration-update.md` ([#0000150](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=150))

**Children:** _none_

**Related:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-006-testplan-rebuild-updates-new-simple-item.md` ([#0000152](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=152))
**Use Cases:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-006-reqr-variable-products-export-data-to-woocommerce.md`, `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-036-maintain-product-links-and-woo-id.md`, `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-043-maintain-stock-cost-and-price-accuracy.md`
**Requirements tested:** BR-WOO-001, BR-WOO-002, BR-WOO-011, BR-WOO-022, BR-WOO-024, BR-WOO-025

## Source & traceability

- **Mantis:** [#0000159](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=159) (project: FA-WooCommerce Integration)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `UAT-WOO-013-testplan-1st-rebuild-updates-send-simple-item.md`
- **Original Mantis status:** resolved / fixed

## Definition of Done

_All cases pass; to be defined/executed when promoted._
