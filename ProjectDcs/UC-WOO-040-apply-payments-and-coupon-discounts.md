# UC-WOO-040 — Apply WooCommerce Payments and Coupon Discounts in FA

@BABOK Related: BR-WOO-014, BR-WOO-016 — derived from pre-existing BR/FR
Status: Draft (derived from BR/FR)
Module: ksf_FA_Woocommerce

## Primary Actor

Accounts receivable clerk

## Goal

Download WC payment records and post them as FA customer payments, and represent WC coupon discounts as FA dimensions/payments tied to the order.

## Preconditions

- WC orders/payments/coupons exist.
- FA customers and dimensions are available.

## Main Flow

1. Download WC payment and coupon/discount records.
2. Match each record to an FA customer/order.
3. Create/apply the customer payment in FA.
4. Create/reuse a dimension per WC coupon.
5. Apply the coupon discount as a payment/discount against the order.
6. Reconcile totals and report unmatched or duplicate entries.

## Alternate / Exception Flows

- A1 Payment already posted: skip duplicate.
- A2 Coupon dimension missing: create first.
- A3 Order/customer unmatched: hold.
- A4 Partial/refund: post adjusted amount.

## Requirements Covered

- BR-WOO-014
- BR-WOO-016

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/BR-WOO-014-download-payment-records.md`
**Children:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-037-download-payments.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-038-coupon-sync.md`
**Related:** _none_
**Tests:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-037-download-payments.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-038-coupon-sync.md`

## Source & traceability

- **Derived from:** BR-WOO-014, BR-WOO-016
- **Doc:** `UC-WOO-040-apply-payments-and-coupon-discounts.md`
