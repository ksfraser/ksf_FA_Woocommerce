# UC-WOO-034 — Synchronize Orders between FA and WooCommerce

@BABOK Related: BR-WOO-005 — derived from pre-existing BR/FR
Status: Draft (derived from BR/FR)
Module: ksf_FA_Woocommerce

## Primary Actor

Integration administrator / order processing clerk

## Goal

Exchange orders two ways: push FA orders to WC through staging, and download WC orders into FA with customer association enforced.

## Preconditions

- A sales order and WC API access exist.
- Staging tables are available.

## Main Flow

1. Write a new native FA order to the order staging table.
2. Validate the customer link; create/push the WC customer if missing.
3. Send the order header/lines to WC and store the returned WC order id.
4. Download WC orders into staging on schedule or on demand.
5. Match each WC order to an FA customer, creating it if none exists.
6. Convert the staged order to an FA sales order and record payment/status references.
7. Reconcile the batch and report duplicates, unmatched customers and failures.

## Alternate / Exception Flows

- A1 WC order customer missing: create or hold.
- A2 Order already imported: skip as duplicate.
- A3 Unmapped status: hold and log.
- A4 Push failure: leave staging row with an error for retry.

## Requirements Covered

- BR-WOO-005

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/BR-WOO-005-synch-orders-beween-fa-and-woocommerce.md`
**Children:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-032-two-way-order-sync.md`
**Related:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-026-push-invoices-to-woocommerce.md`
**Tests:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-032-two-way-order-sync.md`

## Source & traceability

- **Derived from:** BR-WOO-005
- **Doc:** `UC-WOO-034-synchronize-orders.md`
