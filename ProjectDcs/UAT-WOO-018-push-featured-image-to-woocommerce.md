# UAT-WOO-018 — Push Featured Image to WooCommerce

@BABOK Related: (imported test — see relationships) — Mantis #0000234
Status: Imported (new / open) — not executed
Module: ksf_FA_Woocommerce
Imported as: User Acceptance Test (Mantis type: FT)

## Cases (from Mantis)

For each SKU in FA, push the primary image as the Featured Image.



WC has a JSON structure for sending an image to WC.



class.woo_images.php to generate the appropriate structure.

structure passed along to woo_rest to send.

Image sent.

WC has image associated.

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/FR-WOO-007-001-push-images-to-woocommerce.md` ([#0000231](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=231))

**Children:** `ksf_FA_Woocommerce/ProjectDcs/UT-WOO-007-001-001-push-featured-image-to-woocommerce.md` ([#0000232](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=232))

**Related:** _none_
**Use Cases:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-035-push-and-refresh-product-images.md`
**Requirements tested:** BR-WOO-007, BR-WOO-008, BR-WOO-009, BR-WOO-010, FR-WOO-007-001

## Source & traceability

- **Mantis:** [#0000234](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=234) (project: FA-WooCommerce Integration)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `UAT-WOO-018-push-featured-image-to-woocommerce.md`
- **Original Mantis status:** new / open

## Definition of Done

_All cases pass; to be defined/executed when promoted._
