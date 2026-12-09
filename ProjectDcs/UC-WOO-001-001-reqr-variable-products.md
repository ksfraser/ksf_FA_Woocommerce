# UC-WOO-001-001 — REQR Variable products

@BABOK Related: BR-WOO-001 — imported from Mantis #0000163
Status: Imported (open / open) — needs review
Module: ksf_FA_Woocommerce
Imported as: Use Case (Mantis type: IDEA)

## Primary Actor

_To be determined when promoted (from Mantis #0000163)._

## Flow / Detail (from Mantis)

Woo Commerce allows a product to have variations such as color and size.



Front Accounting doesn't have that concept. It just has a giant list of products.



Using product codes and patterns, we can set a variation.



Need a Screen for designating attributes (ie size) and valid values (small, medium, large)

*need table to store attributes



Need Screen and table for storing valid attributes against a master product



Need a screen and table for storing order of constructing multiple attributes in a product ie Red-XL



Need a screen and table for storing master product base code



Need a screen for generating product codes from attributes.

*Be able to "clone" descriptions with placeholders so that a description can say :this product is %color and %size.



Need a routine to decompose the stock_id taking apart base code, and attributes to generate the product JSON for export.



Need routine to query for these products



Need routine to push products (see simple product

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/BR-WOO-001-reqr-variable-products-push-to-woocommerce.md` ([#0000001](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=1))

**Children:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-002-reqr-variable-products-base-code.md` ([#0000164](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=164)), `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-003-reqr-variable-products-attributes.md` ([#0000165](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=165)), `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-004-reqr-variable-products-attributes-order-of-precedence.md` ([#0000166](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=166)), `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-005-reqr-variable-products-generate-codes.md` ([#0000167](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=167)), `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-006-reqr-variable-products-export-data-to-woocommerce.md` ([#0000168](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=168))

**Related:** _none_
**Tests:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-020-variable-product-base-code.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-021-attribute-and-valid-value-definition.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-022-attribute-order-of-precedence.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-023-generate-codes-and-placeholders.md`, `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-024-decompose-stock-id-export-json.md`

## Source & traceability

- **Mantis:** [#0000163](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=163) (project: FA-WooCommerce Integration)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `UC-WOO-001-001-reqr-variable-products.md`
- **Original Mantis status:** open / open

## Acceptance

_To be defined when this archived use case is promoted._
