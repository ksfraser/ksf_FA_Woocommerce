# UC-WOO-038 — Synchronize Affiliates, Commissions and Rewards

@BABOK Related: BR-WOO-012 — derived from pre-existing BR/FR
Status: Draft (derived from BR/FR)
Module: ksf_FA_Woocommerce

## Primary Actor

Affiliate/commission administrator

## Goal

Keep affiliate contacts, commission rates, sales and reward balances aligned, with FA authoritative for commissions earned.

## Preconditions

- Affiliate records exist in WC.
- Reward/minimum rules are configured.

## Main Flow

1. Register or match the affiliate customer between FA and WC.
2. Sync the affiliate contact and WC commission rate.
3. Download affiliate sales and commissions into FA.
4. Post sales/commissions to FA tracking; never push FA earned totals to WC.
5. Apply reward/minimum rules and raise reward-available alerts.
6. Report commission/reward discrepancies.

## Alternate / Exception Flows

- A1 Affiliate not a customer: create/link first.
- A2 Reward minimum not met: no reward.
- A3 WC/FA commission differs: FA wins, log variance.
- A4 Outbound commission sync disabled: skip.

## Requirements Covered

- BR-WOO-012

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/BR-WOO-012-syncronize-affiliates-between-fa-and-wc.md`
**Children:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-035-affiliate-sync.md`
**Related:** _none_
**Tests:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-035-affiliate-sync.md`

## Source & traceability

- **Derived from:** BR-WOO-012
- **Doc:** `UC-WOO-038-synchronize-affiliates-commissions-rewards.md`
