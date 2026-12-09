# UAT-WOO-035 — Affiliate Synchronisation (no commission push)

@BABOK Related: UC-WOO-038; BR-WOO-012
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-038-synchronize-affiliates-commissions-rewards.md`

## Objective

Verify affiliate contact/rate/sales sync and the no-commission-push rule.

## Preconditions

- WC affiliate with rate and one sale.

## Test Cases

### TC1 — Sync contact/rate

- **Given** WC affiliate AFF1
- **When** sync runs
- **Then** FA contact and rate stored

### TC2 — Sync sales/commission

- **Given** affiliate sale in WC
- **When** sync runs
- **Then** sale and commission recorded in FA

### TC3 — No commission push

- **Given** FA earned commission
- **When** sync runs
- **Then** not pushed to WC

### TC4 — Reward minimum

- **Given** purchase below minimum
- **When** evaluated
- **Then** no reward alert

## Traceability

- **Use Case:** `UC-WOO-038`
- **Business Requirements:** BR-WOO-012

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-038-synchronize-affiliates-commissions-rewards.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-012

## Source & traceability

- **Derived from:** UC-WOO-038, BR-WOO-012
- **Doc:** `UAT-WOO-035-affiliate-sync.md`
