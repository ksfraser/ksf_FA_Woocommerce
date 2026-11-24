<?php
declare(strict_types=1);

namespace ksfraser\FrontAccounting\Woocommerce\Dao;

use ksfraser\FrontAccounting\Woocommerce\DatabaseInterface;

/**
 * Stock Item Data Access Object
 *
 * Reads FA stock_master rows for WooCommerce sync. Event listeners re-fetch
 * the full item row through this DAO instead of embedding SQL, so the
 * re-fetch path is testable in isolation and reusable across sync services.
 *
 * @since 1.0.0
 * @BABOK REQ-DAO-001 SyncDao provides CRUD operations for sync mappings
 */
class StockItemDao
{
    /** @var DatabaseInterface */
    private $db;

    /** @var string */
    private $prefix;

    /**
     * @since 1.0.0
     * @BABOK REQ-DAO-001 SyncDao provides CRUD operations for sync mappings
     * @param DatabaseInterface $db Database adapter
     */    /**
     * @since 1.0.0
     * @BABOK REQ-DAO-001 SyncDao provides CRUD operations for sync mappings
     */

    public function __construct(DatabaseInterface $db)
    {
        $this->db = $db;
        $this->prefix = $db->getPrefix();
    }

    /**
     * Get the stock_master row for an item, ready for WooCommerce export.
     *
     * @since 1.0.0
     * @BABOK REQ-DAO-001 SyncDao provides CRUD operations for sync mappings
     * @param string $stockId FA stock_id
     * @return array|null The stock_master row or null when not found
     */    /**
     * @since 1.0.0
     * @BABOK REQ-DAO-001 SyncDao provides CRUD operations for sync mappings
     */

    public function getItemForSync(string $stockId): ?array
    {
        $result = $this->db->query(sprintf(
            "SELECT sm.stock_id, sm.description, sm.long_description, sm.inactive,
                    (SELECT p.price FROM %sprices p
                     WHERE p.stock_id = sm.stock_id
                     ORDER BY p.sales_type_id ASC LIMIT 1) AS price,
                    (SELECT COALESCE(SUM(m.qty), 0) FROM %sstock_moves m
                     WHERE m.stock_id = sm.stock_id) AS instock
             FROM %sstock_master sm
             WHERE sm.stock_id = '%s'",
            $this->prefix,
            $this->prefix,
            $this->prefix,
            $this->db->escape($stockId)
        ));

        return !empty($result) ? $result[0] : null;
    }
}
