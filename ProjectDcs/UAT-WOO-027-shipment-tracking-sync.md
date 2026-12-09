# UAT-WOO-027 — Shipment Tracking Push/Pull

@BABOK Related: UC-WOO-042; BR-WOO-021
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-042-synchronize-shipment-tracking.md`

## Objective

Verify tracking numbers sync both ways between FA shipments and WC orders.

## Preconditions

- Order linked to WC; module enabled.

## Test Cases

### TC1 — Upload tracking

- **Given** shipment with tracking 1Z999
- **When** pushed
- **Then** WC order shows tracking

### TC2 — Download tracking

- **Given** WC has tracking for order
- **When** download runs
- **Then** FA shipment created/updated

### TC3 — Unknown order

- **Given** WC tracking for order not in FA
- **When** download runs
- **Then** quarantined, no orphan

### TC4 — Duplicate event

- **Given** same tracking event twice
- **When** sync re-runs
- **Then** no duplicate event

## Traceability

- **Use Case:** `UC-WOO-042`
- **Business Requirements:** BR-WOO-021

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-042-synchronize-shipment-tracking.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-021

## Source & traceability

- **Derived from:** UC-WOO-042, BR-WOO-021
- **Doc:** `UAT-WOO-027-shipment-tracking-sync.md`
