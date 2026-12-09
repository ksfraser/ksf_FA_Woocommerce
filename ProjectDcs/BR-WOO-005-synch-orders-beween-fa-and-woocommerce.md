# BR-WOO-005 — Synch Orders beween FA and WooCommerce

@BABOK Related: BABOK 7.2 (Requirements Analysis) — imported from Mantis #0000192
Status: Imported (new / open) — needs review
Module: ksf_FA_Woocommerce

## Business Requirement

Synch Orders beween FA and WooCommerce

## Detail (from Mantis)

2-way Sync orders between FA and WC.



If a new order is created in native FA screen, push to staging table and then to WC.

*Might need to push customer to WC.



Download orders from WC into staging table. Process staging table to add orders to FA.



Orders downloaded must be associated to customers.

*If customer doesn't exist, must create.

## Relationships

**Parent:** _none (root requirement)_

**Children:** _none_

**Related:** `ksf_FA_Woocommerce/ProjectDcs/BR-WOO-004-push-new-customer-contact-to-woocommerce.md` ([#0000189](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=189)), `ksf_FA_Common/ProjectDcs/BR-COM-003-trigger-integrations-upon-order-status-change.md` ([#0000193](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=193))
**Tests:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-026-push-invoices-portal.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-032-two-way-order-sync.md`

## Source & traceability

- **Mantis:** [#0000192](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=192) (project: FA-WooCommerce Integration)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `BR-WOO-005-synch-orders-beween-fa-and-woocommerce.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived requirement is promoted._
