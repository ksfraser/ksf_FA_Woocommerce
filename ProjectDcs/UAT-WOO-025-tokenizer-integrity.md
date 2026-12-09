# UAT-WOO-025 — Delimited Attribute-String Tokenization Integrity

@BABOK Related: UC-WOO-032
Status: Draft — not executed
Module: ksf_FA_Woocommerce

## Use Case

`ksf_FA_Woocommerce/ProjectDcs/UC-WOO-032-howto-tokenize-a-delimited-string-in-mysql.md`

## Objective

Verify the SPLIT/tokenizer handles edge cases used by decomposition.

## Preconditions

- SPLIT function installed.

## Test Cases

### TC1 — Tokenize

- **Given** aap,noot,mies and comma
- **When** tokens requested
- **Then** tokens in order

### TC2 — Out of range

- **Given** same string
- **When** token 7 requested
- **Then** NULL, no error

### TC3 — Trailing delimiter

- **Given** red,blue,
- **When** tokens requested
- **Then** empty final token handled deterministically

### TC4 — Empty input

- **Given** empty string
- **When** tokens requested
- **Then** no spurious tokens

## Traceability

- **Use Case:** `UC-WOO-032`

## Relationships

**Parent:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-032-howto-tokenize-a-delimited-string-in-mysql.md`
**Children:** _none_
**Related:** _none_
**Requirements tested:** BR-WOO-001

## Source & traceability

- **Derived from:** UC-WOO-032
- **Doc:** `UAT-WOO-025-tokenizer-integrity.md`
