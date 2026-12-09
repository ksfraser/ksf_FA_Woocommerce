# UAT-WOO-002 — TESTPLAN WooCommerce FA Integration - REBUILD

@BABOK Related: (imported test — see relationships) — Mantis #0000148
Status: Imported (open / open) — not executed
Module: ksf_FA_Woocommerce
Imported as: User Acceptance Test (Mantis type: IDEA)

## Cases (from Mantis)

Rebuild a site that has existing products we want to keep.



        *Send Simple Products to WooCommerce

                *Match existing WC item to our item

                        *Match SKU

                        *Update FA Woo table

                        *Send updates (updates tests)

        *Send Variable Products to WooCommerce

                *Match existing WC item to our item

                        *Match SKU

                        *Update FA Woo table

                        *Send updates (updates tests)

        **What happens if product is in wrong type (simple/variable)

        **Can we download the master list from WC and then match

                *what if wc has items we don't? create/stage/warn?

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-001-testplan-woocommerce-fa-integration.md` ([#0000147](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=147))

**Children:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-005-testplan-rebuild-updates-new-item.md` ([#0000151](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=151))

**Related:** _none_
**Use Cases:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-036-maintain-product-links-and-woo-id.md`, `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-006-reqr-variable-products-export-data-to-woocommerce.md`
**Requirements tested:** BR-WOO-001, BR-WOO-011, BR-WOO-025

## Source & traceability

- **Mantis:** [#0000148](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=148) (project: FA-WooCommerce Integration)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `UAT-WOO-002-testplan-woocommerce-fa-integration-rebuild.md`
- **Original Mantis status:** open / open

## Definition of Done

_All cases pass; to be defined/executed when promoted._
