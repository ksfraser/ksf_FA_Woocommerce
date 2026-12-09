# UAT-WOO-020 — Variable Product Base-Code Management

@BABOK Related: UC-WOO-001-002; BR-WOO-001
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-002-reqr-variable-products-base-code.md`

## Objective

Verify base codes can be stored, prefix-searched and checked for duplicates.

## Preconditions

- Base-code screen available.

## Test Cases

### TC1 — Create base code

- **Given** no base code SHIRT exists
- **When** user creates SHIRT
- **Then** record saved and listed

### TC2 — Duplicate base code

- **Given** SHIRT exists
- **When** user creates SHIRT again
- **Then** duplicate reported, no second record

### TC3 — Prefix search

- **Given** SHIRT, SHIRTEEVE, PANT exist
- **When** user searches SHIR
- **Then** SHIRT and SHIRTEEVE returned, PANT not

### TC4 — Blank base code

- **Given** blank/whitespace code
- **When** user saves
- **Then** validation rejects, nothing written

## Traceability

- **Use Case:** `UC-WOO-001-002`
- **Business Requirements:** BR-WOO-001

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-002-reqr-variable-products-base-code.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-001

## Source & traceability

- **Derived from:** UC-WOO-001-002, BR-WOO-001
- **Doc:** `UAT-WOO-020-variable-product-base-code.md`
