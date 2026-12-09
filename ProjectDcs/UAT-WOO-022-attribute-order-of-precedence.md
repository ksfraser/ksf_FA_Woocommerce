# UAT-WOO-022 — Attribute Order of Precedence

@BABOK Related: UC-WOO-001-004; BR-WOO-001
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-004-reqr-variable-products-attributes-order-of-precedence.md`

## Objective

Verify stored attribute order governs combined attribute strings.

## Preconditions

- SHIRT has colour and size linked.

## Test Cases

### TC1 — Order colour then size

- **Given** colour=1, size=2
- **When** combination built
- **Then** Red-XL

### TC2 — Reorder precedence

- **Given** order changed to size=1, colour=2
- **When** combination built
- **Then** XL-Red

### TC3 — Duplicate position

- **Given** two attributes share a position
- **When** user saves
- **Then** order rejected

### TC4 — Missing position

- **Given** linked attribute has no position
- **When** code built
- **Then** generation blocked with missing-order error

## Traceability

- **Use Case:** `UC-WOO-001-004`
- **Business Requirements:** BR-WOO-001

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-004-reqr-variable-products-attributes-order-of-precedence.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-001

## Source & traceability

- **Derived from:** UC-WOO-001-004, BR-WOO-001
- **Doc:** `UAT-WOO-022-attribute-order-of-precedence.md`
