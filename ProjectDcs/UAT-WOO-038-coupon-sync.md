# UAT-WOO-038 — Coupon Synchronisation and Discount Posting

@BABOK Related: UC-WOO-040; BR-WOO-016
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-040-apply-payments-and-coupon-discounts.md`

## Objective

Verify coupon dimension creation and idempotent discount posting.

## Preconditions

- WC coupon SAVE10 and an order using it.

## Test Cases

### TC1 — Apply payment

- **Given** captured WC payment
- **When** download runs
- **Then** FA customer payment created/allocated

### TC2 — Coupon dimension

- **Given** WC coupon SAVE10
- **When** sync runs
- **Then** FA dimension created

### TC3 — Duplicate transaction

- **Given** same transaction id twice
- **When** re-run
- **Then** second skipped

### TC4 — Unknown customer

- **Given** payment has no matching customer
- **When** processed
- **Then** quarantined, not posted

## Traceability

- **Use Case:** `UC-WOO-040`
- **Business Requirements:** BR-WOO-016

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-040-apply-payments-and-coupon-discounts.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-016

## Source & traceability

- **Derived from:** UC-WOO-040, BR-WOO-016
- **Doc:** `UAT-WOO-038-coupon-sync.md`
