# UAT-WOO-033 — Forced Picture Refresh, Removal and Config Toggle

@BABOK Related: UC-WOO-035; BR-WOO-007; BR-WOO-008; BR-WOO-009; BR-WOO-010; FR-WOO-007-001
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-035-push-and-refresh-product-images.md`

## Objective

Verify forced refresh, deletion toggle, unreadable-file and idempotency paths.

## Preconditions

- Product with primary and gallery images.

## Test Cases

### TC1 — Refresh images

- **Given** 3 FA images
- **When** forced refresh
- **Then** primary featured, others gallery

### TC2 — Deletion OFF

- **Given** image removed, config OFF
- **When** refresh runs
- **Then** old WC image remains

### TC3 — Deletion ON

- **Given** image removed, config ON
- **When** refresh runs
- **Then** WC image disassociated

### TC4 — Unreadable file

- **Given** image unreadable
- **When** product pushed
- **Then** update continues, image error logged

## Traceability

- **Use Case:** `UC-WOO-035`
- **Business Requirements:** BR-WOO-007, BR-WOO-008, BR-WOO-009, BR-WOO-010
- **Functional Requirements:** FR-WOO-007-001

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-035-push-and-refresh-product-images.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-007, BR-WOO-008, BR-WOO-009, BR-WOO-010, FR-WOO-007-001

## Source & traceability

- **Derived from:** UC-WOO-035, BR-WOO-007, BR-WOO-008, BR-WOO-009, BR-WOO-010, FR-WOO-007-001
- **Doc:** `UAT-WOO-033-forced-image-refresh.md`
