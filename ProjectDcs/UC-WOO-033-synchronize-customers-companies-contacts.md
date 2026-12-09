# UC-WOO-033 — Synchronize Customers, Companies and Contacts

@BABOK Related: BR-WOO-003, BR-WOO-004, BR-WOO-006, BR-WOO-015 — derived from pre-existing BR/FR
Status: Draft (derived from BR/FR)
Module: ksf_FA_Woocommerce

## Primary Actor

Integration administrator / CRM data steward

## Goal

Keep FA customer companies, contacts and branch/ship-to structures aligned with WooCommerce customer records in both directions.

## Preconditions

- FA and WC customer data exist for the scope.
- User has integration manage permission.

## Main Flow

1. Detect a new or changed FA company/contact.
2. Build the WC customer payload and submit via REST/native path.
3. Store the returned WC id against the FA debtor/contact.
4. Download new WC customers into the staging table.
5. Match each WC customer to an existing FA debtor/branch; prompt to create a company or attach as a branch/contact.
6. Map WC ship-to addresses to FA branches and log unmatched records.

## Alternate / Exception Flows

- A1 Supplier contact changed: do not push.
- A2 WC customer already exists by email/company: update, do not duplicate.
- A3 Multiple ship-to addresses: create multiple branches or flag for manual mapping.
- A4 Ambiguous company match: stage for manual association.

## Requirements Covered

- BR-WOO-003
- BR-WOO-004
- BR-WOO-006
- BR-WOO-015

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/BR-WOO-003-push-new-company-to-woocommerce.md`
**Children:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-030-push-company-contact.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-031-pull-stage-customers.md`
**Related:** _none_
**Tests:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-030-push-company-contact.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-031-pull-stage-customers.md`

## Source & traceability

- **Derived from:** BR-WOO-003, BR-WOO-004, BR-WOO-006, BR-WOO-015
- **Doc:** `UC-WOO-033-synchronize-customers-companies-contacts.md`
