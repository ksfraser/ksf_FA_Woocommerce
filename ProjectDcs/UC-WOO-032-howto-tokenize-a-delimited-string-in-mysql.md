# UC-WOO-032 — HOWTO: tokenize-a-delimited-string-in-mysql

@BABOK Related: (standalone import — no BR ancestor) — imported from Mantis #0003123
Status: Imported (new / open) — needs review
Module: ksf_FA_Woocommerce
Imported as: Use Case (Mantis type: HOWTO)

## Primary Actor

_To be determined when promoted (from Mantis #0003123)._

## Flow / Detail (from Mantis)

https://stackoverflow.com/questions/65158127/tokenize-a-delimited-string-in-mysql



SET @tekst = 'aap,noot,mies,wim,zus,jet';

WITH RECURSIVE abc as (

   SELECT 1 as c 

   UNION ALL 

   SELECT c+1 

   FROM abc WHERE c<=15) 

select c,split(@tekst,',',c) as t

from abc 

where not split(@tekst,',',c) is null;





output:



+------+------+

| c | t |

+------+------+

| 1 | aap |

| 2 | noot |

| 3 | mies |

| 4 | wim |

| 5 | zus |

| 6 | jet |

----------------------------------------------------------------

CREATE DEFINER=`root`@`%` FUNCTION `SPLIT`(s varchar(200), c char, i integer) RETURNS varchar(200) CHARSET utf8mb4

    DETERMINISTIC

BEGIN

  DECLARE retval varchar(200);

  WITH RECURSIVE split as (

    select 1 as x,substring_index(substring_index(s,c,1),c,-1) as y, s 

    union all 

    select x+1,substring_index(substring_index(s,c,x+1),c,-1),s from split where x<= (LENGTH(s) - LENGTH(REPLACE(s,c,''))) 

  )

  SELECT y INTO retval FROM split WHERE x=i ;

  return retval;

END

## Relationships

**Parent:** _none (root requirement)_

**Children:** _none_

**Related:** _none_
**Tests:** `ksf_FA_Woocommerce/ProjectDcs/UAT-WOO-025-tokenizer-integrity.md`

## Source & traceability

- **Mantis:** [#0003123](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3123) (project: FA-WooCommerce Integration)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `UC-WOO-032-howto-tokenize-a-delimited-string-in-mysql.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived use case is promoted._
