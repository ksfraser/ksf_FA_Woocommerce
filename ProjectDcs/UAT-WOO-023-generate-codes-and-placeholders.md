# UAT-WOO-023 — Generate Product Codes and Description Placeholders

@BABOK Related: UC-WOO-001-005; BR-WOO-001
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-005-reqr-variable-products-generate-codes.md`

## Objective

Verify code generation and %attribute description cloning.

## Preconditions

- Base code SHIRT configured.

## Test Cases

### TC1 — Generate code

- **Given** base SHIRT, colour Red, size XL
- **When** codes generated
- **Then** SHIRT-Red-XL

### TC2 — Clone description

- **Given** template "This is %colour and %size"
- **When** description cloned
- **Then** "This is Red and XL"

### TC3 — Unknown placeholder

- **Given** template contains %material
- **When** cloning runs
- **Then** row rejected/flagged

### TC4 — Duplicate code

- **Given** SHIRT-Red-XL exists
- **When** generation runs again
- **Then** existing skipped/flagged

## Traceability

- **Use Case:** `UC-WOO-001-005`
- **Business Requirements:** BR-WOO-001

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-005-reqr-variable-products-generate-codes.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-001

## Source & traceability

- **Derived from:** UC-WOO-001-005, BR-WOO-001
- **Doc:** `UAT-WOO-023-generate-codes-and-placeholders.md`
