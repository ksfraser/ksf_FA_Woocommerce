# UAT-WOO-026 — Push Quotes/Invoices to the WooCommerce Portal

@BABOK Related: UC-WOO-026; BR-WOO-005
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-026-push-invoices-to-woocommerce.md`

## Objective

Verify FA quotes/invoices reach the linked WC customer with correct mapping.

## Preconditions

- Customer linked to WC.

## Test Cases

### TC1 — Push invoice

- **Given** approved FA invoice, linked WC customer
- **When** push runs
- **Then** document attached to WC customer

### TC2 — Quote vs invoice

- **Given** quote and invoice
- **When** both pushed
- **Then** quote draft, invoice invoice; no duplicates

### TC3 — No WC customer

- **Given** customer not linked
- **When** push attempted
- **Then** blocked with clear error

### TC4 — Idempotent reload

- **Given** same invoice pushed twice
- **When** second push runs
- **Then** no duplicate document

## Traceability

- **Use Case:** `UC-WOO-026`
- **Business Requirements:** BR-WOO-005

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-026-push-invoices-to-woocommerce.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-005

## Source & traceability

- **Derived from:** UC-WOO-026, BR-WOO-005
- **Doc:** `UAT-WOO-026-push-invoices-portal.md`
