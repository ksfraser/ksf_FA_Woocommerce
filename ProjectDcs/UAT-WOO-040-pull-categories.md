# UAT-WOO-040 — Pull Categories and Repair woo_id by Slug

@BABOK Related: UC-WOO-041; BR-WOO-019
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-041-synchronize-categories-and-tags.md`

## Objective

Verify missing categories are created and stale woo_ids repaired by slug.

## Preconditions

- WC category new to FA and a stale-match category.

## Test Cases

### TC1 — Push new category

- **Given** FA Shirts absent in WC
- **When** push runs
- **Then** Shirts created; WC id stored

### TC2 — Existing category

- **Given** WC already has Shoes
- **When** push runs
- **Then** no duplicate; mapped

### TC3 — Pull create

- **Given** WC Shirts absent in FA
- **When** pull runs
- **Then** FA category created

### TC4 — Slug repair

- **Given** FA woo_id stale, slug matches
- **When** pull runs
- **Then** woo_id updated to WC id

## Traceability

- **Use Case:** `UC-WOO-041`
- **Business Requirements:** BR-WOO-019

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-041-synchronize-categories-and-tags.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-019

## Source & traceability

- **Derived from:** UC-WOO-041, BR-WOO-019
- **Doc:** `UAT-WOO-040-pull-categories.md`
