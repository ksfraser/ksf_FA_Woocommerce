# UAT-WOO-036 — Download and Track Customer Reviews

@BABOK Related: UC-WOO-039; BR-WOO-013
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-039-download-and-review-customer-reviews.md`

## Objective

Verify reviews download, SKU association and rating sort.

## Preconditions

- Reviews for a known SKU and an unknown SKU.

## Test Cases

### TC1 — Download reviews

- **Given** reviews for SHIRT
- **When** download runs
- **Then** stored and associated to SKU

### TC2 — Rating sort

- **Given** mixed ratings
- **When** sorted ascending
- **Then** 1-star before 5-star

### TC3 — Missing SKU

- **Given** review SKU absent in FA
- **When** downloaded
- **Then** quarantined

### TC4 — Duplicate review

- **Given** same review downloaded twice
- **When** sync re-runs
- **Then** no duplicate stored

## Traceability

- **Use Case:** `UC-WOO-039`
- **Business Requirements:** BR-WOO-013

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-039-download-and-review-customer-reviews.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-013

## Source & traceability

- **Derived from:** UC-WOO-039, BR-WOO-013
- **Doc:** `UAT-WOO-036-download-reviews.md`
