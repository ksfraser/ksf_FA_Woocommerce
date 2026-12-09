# UC-WOO-041 — Synchronize Categories and Secondary Category Tags

@BABOK Related: BR-WOO-017, BR-WOO-018, BR-WOO-019, BR-WOO-020, FR-WOO-017-001, FR-WOO-017-002 — derived from pre-existing BR/FR
Status: Draft (derived from BR/FR)
Module: ksf_FA_Woocommerce

## Primary Actor

Catalogue administrator

## Goal

Maintain a 1:1 FA/WC category mapping, push missing FA categories, pull WC categories for rebuilds, and attach secondary categories on push.

## Preconditions

- FA and WC category lists exist.
- User has catalogue manage permission.

## Main Flow

1. Compare the FA category list with the WC category list.
2. Push FA categories that WC lacks.
3. Store the returned WC category id.
4. Pull WC categories and create missing FA categories.
5. If ids differ but slugs match, update the category woo_id.
6. Maintain secondary-category tags and include them in product pushes.
7. Report unmatched or duplicate categories.

## Alternate / Exception Flows

- A1 Duplicate term: reuse existing.
- A2 Slug collision: manual resolution.
- A3 Product has only a primary category: push only that.
- A4 WC-only category: create/stage/warn per rebuild policy.

## Requirements Covered

- BR-WOO-017
- BR-WOO-018
- BR-WOO-019
- BR-WOO-020
- FR-WOO-017-001
- FR-WOO-017-002

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/BR-WOO-017-have-categories-match-from-fa-to-wc.md`
**Children:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-039-push-categories.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-040-pull-categories.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-041-secondary-categories.md`
**Related:** _none_
**Tests:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-019-have-fa-push-new-categories-to-wc.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-039-push-categories.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-040-pull-categories.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-041-secondary-categories.md`

## Source & traceability

- **Derived from:** BR-WOO-017, BR-WOO-018, BR-WOO-019, BR-WOO-020, FR-WOO-017-001, FR-WOO-017-002
- **Doc:** `UC-WOO-041-synchronize-categories-and-tags.md`
