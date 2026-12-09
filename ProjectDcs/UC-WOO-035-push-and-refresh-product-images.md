# UC-WOO-035 — Push and Refresh Product Images

@BABOK Related: BR-WOO-007, BR-WOO-008, BR-WOO-009, BR-WOO-010, FR-WOO-007-001 — derived from pre-existing BR/FR
Status: Draft (derived from BR/FR)
Module: ksf_FA_Woocommerce

## Primary Actor

Catalogue administrator

## Goal

Send FA product pictures to WC with the primary picture as featured image and the rest in the gallery, supporting new, update and forced-refresh paths.

## Preconditions

- Product exists in FA and WC.
- Images are readable.

## Main Flow

1. Select a product/SKU or launch a picture refresh.
2. Read the FA primary image and additional images.
3. Build WC featured-image and gallery JSON.
4. Send the structure and associate media to the WC product.
5. On product updates, resend the current image set.
6. On forced refresh, reconcile all pictures and optionally disassociate images no longer linked in FA.
7. Record media ids and report per-product results.

## Alternate / Exception Flows

- A1 Deletion config OFF (default): add/update only.
- A2 Multi-image module absent: send primary only.
- A3 WC appends rather than replaces: apply configured policy.
- A4 Media/API failure: report and retain prior link for retry.

## Requirements Covered

- BR-WOO-007
- BR-WOO-008
- BR-WOO-009
- BR-WOO-010
- FR-WOO-007-001

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/BR-WOO-007-push-images-to-woocommerce.md`
**Children:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-033-forced-image-refresh.md`
**Related:** _none_
**Tests:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-001-testplan-woocommerce-fa-integration.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-003-testplan-woocommerce-fa-integration-1st-use.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-004-testplan-woocommerce-fa-integration-update.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-009-testplan-update-item-modify-existing-details.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-010-testplan-update-item-change-photo.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-011-testplan-update-item-add-photo.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-012-testplan-update-item-delete-photo.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-017-push-gallery-images-to-woocommerce.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-018-push-featured-image-to-woocommerce.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-033-forced-image-refresh.md`, `ksf_FA_Woocommerce/ProjectDcs/UT-WOO-007-001-001-push-featured-image-to-woocommerce.md`

## Source & traceability

- **Derived from:** BR-WOO-007, BR-WOO-008, BR-WOO-009, BR-WOO-010, FR-WOO-007-001
- **Doc:** `UC-WOO-035-push-and-refresh-product-images.md`
