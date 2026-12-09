# UAT-WOO-017 — Push Gallery Images to WooCommerce

@BABOK Related: (imported test — see relationships) — Mantis #0000233
Status: Imported (new / open) — not executed
Module: ksf_FA_Woocommerce
Imported as: User Acceptance Test (Mantis type: FT)

## Cases (from Mantis)

For each SKU in FA, push related images to WC



If our module XXX is installed FA will allow multiple images for a SKU.



WC has a JSON structure for a gallery of images.



class.woo_images.php to generate the structure.

woo_rest sends the message to WC

WC associates media to product.

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/FR-WOO-007-001-push-images-to-woocommerce.md` ([#0000231](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=231))

**Children:** _none_

**Related:** _none_
**Use Cases:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-035-push-and-refresh-product-images.md`
**Requirements tested:** BR-WOO-007, BR-WOO-008, BR-WOO-009, BR-WOO-010, FR-WOO-007-001

## Source & traceability

- **Mantis:** [#0000233](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=233) (project: FA-WooCommerce Integration)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `UAT-WOO-017-push-gallery-images-to-woocommerce.md`
- **Original Mantis status:** new / open

## Definition of Done

_All cases pass; to be defined/executed when promoted._
