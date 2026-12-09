# UAT-WOO-016 — failed to open stream: Permission denied in file:

@BABOK Related: (imported test — see relationships) — Mantis #0000206
Status: Imported (open / open) — not executed
Module: ksf_FA_Woocommerce
Imported as: User Acceptance Test (Mantis type: AT)

## Cases (from Mantis)

fopen(/var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.eventloop.php_debug_log.txt): failed to open stream: Permission denied in file: /usr/share/pear/Log/file.php at line 216

/usr/share/pear/Log/file.php:216: fopen('/var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.eventloop.php_debug_log.txt','a')

/usr/share/pear/Log/file.php:285: (Log_file Object)->open()

/var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.kfLog.php:25: (Log_file Object)->log('ksf_Log told event_code NOTIFY_LOG_DEBUG','1')

/var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.eventloop.php:169: (kfLog Object)->Log('ksf_Log told event_code NOTIFY_LOG_DEBUG','1')

/var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:492: (eventloop Object)->ObserverNotify((EXPORT_WOO Object),'NOTIFY_LOG_DEBUG','No Match between ::exported-products-rest')

/var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:523: (generic_fa_interface Object)->show_form()

/var/www/html/devel/fhs/frontaccounting/modules/ksf_modules_common/class.generic_fa_interface.php:575: (generic_fa_interface Object)->display()

/var/www/html/devel/fhs/frontaccounting/modules/EXPORT_WOO/EXPORT_WOO.php:50: (generic_fa_interface Object)->run()

## Relationships

**Parent:** _none (root requirement)_

**Children:** _none_

**Related:** _none_
**Use Cases:** `ksf_FA_Woocommerce/ProjectDcs/UC-WOO-001-006-reqr-variable-products-export-data-to-woocommerce.md`
**Requirements tested:** BR-WOO-001

## Source & traceability

- **Mantis:** [#0000206](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=206) (project: FA-WooCommerce Integration)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `UAT-WOO-016-failed-to-open-stream-permission-denied-in-file.md`
- **Original Mantis status:** open / open

## Definition of Done

_All cases pass; to be defined/executed when promoted._
