# UAT-WOO-021 — Attribute and Valid-Value Definition

@BABOK Related: UC-WOO-001-003; BR-WOO-001
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-003-reqr-variable-products-attributes.md`

## Objective

Verify attribute/value definitions and the attribute-to-base-product xref.

## Preconditions

- Base product SHIRT exists.

## Test Cases

### TC1 — Define attribute

- **Given** no size attribute
- **When** user defines size S/M/L
- **Then** attribute and values saved

### TC2 — Extend values

- **Given** size has S/M/L
- **When** user adds XL
- **Then** XL available, existing unchanged

### TC3 — Duplicate value

- **Given** size has M
- **When** user adds M again
- **Then** duplicate rejected

### TC4 — Link xref

- **Given** size defined
- **When** user links size to SHIRT
- **Then** xref persists; unlink removes only xref

## Traceability

- **Use Case:** `UC-WOO-001-003`
- **Business Requirements:** BR-WOO-001

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-003-reqr-variable-products-attributes.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-001

## Source & traceability

- **Derived from:** UC-WOO-001-003, BR-WOO-001
- **Doc:** `UAT-WOO-021-attribute-and-valid-value-definition.md`
