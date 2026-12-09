# UC-WOO-042 — Synchronize Shipment Tracking Data

@BABOK Related: BR-WOO-021 — derived from pre-existing BR/FR
Status: Draft (derived from BR/FR)
Module: ksf_FA_Woocommerce

## Primary Actor

Shipping/order administrator

## Goal

Create FA shipment records tied to orders and exchange tracking numbers/status with WC shipment-tracking modules.

## Preconditions

- Order is linked to WC.
- Shipment module is enabled.

## Main Flow

1. Create/update a shipment record for an FA order.
2. Capture carrier, tracking number and shipping cost.
3. Push shipment/tracking data to the WC order.
4. Download WC shipment/tracking updates into FA.
5. Optionally associate a shipping-cost JE and show shipments on customer screens.
6. Report sync failures and unmatched orders.

## Alternate / Exception Flows

- A1 Order not linked to WC: queue.
- A2 Unknown carrier: store raw provider and number.
- A3 WC tracking module absent: skip gracefully.
- A4 Shipping-cost JE missing: flag accounting.

## Requirements Covered

- BR-WOO-021

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/BR-WOO-021-shipment-tracking-sync-data.md`
**Children:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-027-shipment-tracking-sync.md`
**Related:** _none_
**Tests:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-027-shipment-tracking-sync.md`

## Source & traceability

- **Derived from:** BR-WOO-021
- **Doc:** `UC-WOO-042-synchronize-shipment-tracking.md`
