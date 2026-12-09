# UC-WOO-039 — Download and Review Customer Product Reviews

@BABOK Related: BR-WOO-013 — derived from pre-existing BR/FR
Status: Draft (derived from BR/FR)
Module: ksf_FA_Woocommerce

## Primary Actor

Product/customer service manager

## Goal

Download WC product reviews, associate them to FA SKUs, and expose rating views on item details.

## Preconditions

- WC reviews exist.
- Products are mapped by SKU.

## Main Flow

1. Retrieve WC reviews via API/export.
2. Match each review to an FA product by SKU.
3. Store review text, rating, customer and date.
4. Show a reviews tab on item details.
5. Provide sort/filter by rating and product average rating.
6. Flag low-rated products for follow-up.

## Alternate / Exception Flows

- A1 SKU not found: stage as unmatched.
- A2 Duplicate review: skip/update.
- A3 Review has no rating: store as unrated.

## Requirements Covered

- BR-WOO-013

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/BR-WOO-013-download-and-track-customer-reviews.md`
**Children:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-036-download-reviews.md`
**Related:** _none_
**Tests:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-036-download-reviews.md`

## Source & traceability

- **Derived from:** BR-WOO-013
- **Doc:** `UC-WOO-039-download-and-review-customer-reviews.md`
