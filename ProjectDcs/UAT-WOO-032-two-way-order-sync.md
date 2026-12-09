# UAT-WOO-032 — Two-Way Order Synchronisation

@BABOK Related: UC-WOO-034; BR-WOO-005
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-034-synchronize-orders.md`

## Objective

Verify FA->WC and WC->FA order flow incl. customer creation and duplicates.

## Preconditions

- One FA order and one WC order.

## Test Cases

### TC1 — Upload order

- **Given** new FA order
- **When** push runs
- **Then** staged then sent to WC; WC id stored

### TC2 — Download order

- **Given** WC order for existing customer
- **When** download runs
- **Then** FA sales order created and linked

### TC3 — Missing customer

- **Given** WC order customer absent in FA
- **When** processed
- **Then** customer created first, then order

### TC4 — Duplicate download

- **Given** same WC order downloaded again
- **When** processed
- **Then** no duplicate FA order

## Traceability

- **Use Case:** `UC-WOO-034`
- **Business Requirements:** BR-WOO-005

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-034-synchronize-orders.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-005

## Source & traceability

- **Derived from:** UC-WOO-034, BR-WOO-005
- **Doc:** `UAT-WOO-032-two-way-order-sync.md`
