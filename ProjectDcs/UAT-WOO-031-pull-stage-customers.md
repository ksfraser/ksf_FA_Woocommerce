# UAT-WOO-031 — Pull and Stage Customers; Match Company/Branch

@BABOK Related: UC-WOO-033; BR-WOO-006; BR-WOO-015
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-033-synchronize-customers-companies-contacts.md`

## Objective

Verify WC customers are staged and matched to a new or existing company.

## Preconditions

- Unknown WC customer and existing FA company.

## Test Cases

### TC1 — Push new company

- **Given** new FA company ACME
- **When** push runs
- **Then** WC company created

### TC2 — Push contact

- **Given** contact Jane under ACME
- **When** push runs
- **Then** WC contact created and linked

### TC3 — Supplier excluded

- **Given** supplier contact Bob
- **When** push runs
- **Then** Bob not sent

### TC4 — Pull and associate

- **Given** unknown WC customer matches ACME
- **When** user chooses associate
- **Then** becomes branch/contact, no duplicate company

## Traceability

- **Use Case:** `UC-WOO-033`
- **Business Requirements:** BR-WOO-006, BR-WOO-015

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-033-synchronize-customers-companies-contacts.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-006, BR-WOO-015

## Source & traceability

- **Derived from:** UC-WOO-033, BR-WOO-006, BR-WOO-015
- **Doc:** `UAT-WOO-031-pull-stage-customers.md`
