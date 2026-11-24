<?php
namespace ksfraser\FrontAccounting\Woocommerce;

/**
 * Customer Exporter
 * 
 * Handles exporting customers from FrontAccounting to WooCommerce.
 * 
 * @since 1.0.0
 * @BABOK REQ-ARCH-010 CustomerExporter exports customers to WooCommerce
 */
class CustomerExporter
{
    /**
     * WooCommerce REST Client
     * 
     * @since 1.0.0
     * @BABOK REQ-ARCH-010 CustomerExporter exports customers to WooCommerce
     * @var WooRestClientInterface
     */
    private $restClient;

    /**
     * Logger instance
     * 
     * @since 1.0.0
     * @BABOK REQ-ARCH-010 CustomerExporter exports customers to WooCommerce
     * @var LoggerInterface
     */
    private $logger;

    /**
     * Database instance
     * 
     * @since 1.0.0
     * @BABOK REQ-ARCH-010 CustomerExporter exports customers to WooCommerce
     * @var DatabaseInterface
     */
    private $db;

    /**
     * Table prefix
     * 
     * @since 1.0.0
     * @var string
     */
    private $prefix;

    /**
     * Constructor
     * 
     * @since 1.0.0
     * @BABOK REQ-ARCH-003 Module uses Dependency Injection for service dependencies
     * @BABOK REQ-ARCH-010 CustomerExporter exports customers to WooCommerce
     * @param WooRestClientInterface $restClient
     * @param LoggerInterface $logger
     * @param DatabaseInterface $db
     */
    public function __construct(
        WooRestClientInterface $restClient,
        LoggerInterface $logger,
        DatabaseInterface $db
    ) {
        $this->restClient = $restClient;
        $this->logger = $logger;
        $this->db = $db;
        $this->prefix = $db->getPrefix();
    }

    /**
     * Export a single customer to WooCommerce
     * 
     * @since 1.0.0
     * @BABOK REQ-ARCH-010 CustomerExporter exports customers to WooCommerce
     * @param array $customerData
     * @return array
     */
    public function exportCustomer(array $customerData): array
    {
        $this->logger->info(sprintf('Exporting customer: %s', $customerData['email'] ?? 'unknown'));
        
        try {
            $result = $this->restClient->post('customers', $customerData);
            return $result;
        } catch (\Exception $e) {
            $this->logger->error('Failed to export customer: ' . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Get a single customer by ID
     * 
     * @since 1.0.0
     * @BABOK REQ-ARCH-010 CustomerExporter exports customers to WooCommerce
     * @param int $customerId
     * @return array|null
     */
    public function getCustomer(int $customerId): ?array
    {
        $this->logger->info(sprintf('Fetching customer ID: %d', $customerId));
        
        try {
            $customer = $this->restClient->get('customers/' . $customerId, []);
            return $customer;
        } catch (\Exception $e) {
            $this->logger->error(sprintf('Failed to get customer %d: %s', $customerId, $e->getMessage()));
            return null;
        }
    }

    /**
     * Find customer by email
     * 
     * @since 1.0.0
     * @BABOK REQ-ARCH-010 CustomerExporter exports customers to WooCommerce
     * @param string $email
     * @return array|null
     */
    public function findCustomerByEmail(string $email): ?array
    {
        $this->logger->info(sprintf('Searching for customer with email: %s', $email));
        
        try {
            $customer = $this->restClient->get('customers/email/' . $email, []);
            return $customer;
        } catch (\Exception $e) {
            $this->logger->error(sprintf('Failed to find customer by email %s: %s', $email, $e->getMessage()));
            return null;
        }
    }

    /**
     * Update a customer
     * 
     * @since 1.0.0
     * @BABOK REQ-ARCH-010 CustomerExporter exports customers to WooCommerce
     * @param int $customerId
     * @param array $data
     * @return array|null
     */
    public function updateCustomer(int $customerId, array $data): ?array
    {
        $this->logger->info(sprintf('Updating customer ID: %d', $customerId));
        
        try {
            $result = $this->restClient->put('customers/' . $customerId, $data);
            return $result;
        } catch (\Exception $e) {
            $this->logger->error(sprintf('Failed to update customer %d: %s', $customerId, $e->getMessage()));
            return null;
        }
    }

    /**
     * List customers
     * 
     * @since 1.0.0
     * @BABOK REQ-ARCH-010 CustomerExporter exports customers to WooCommerce
     * @param array $filters
     * @return array
     */
    public function listCustomers(array $filters = []): array
    {
        $this->logger->info('Listing customers from WooCommerce');
        
        $params = array_merge(['per_page' => 100], $filters);
        
        try {
            $customers = $this->restClient->get('customers', $params);
            return $customers;
        } catch (\Exception $e) {
            $this->logger->error('Failed to list customers: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Export all customers from FA to WooCommerce
     * 
     * Queries debtors_master. For each debtor, tries the NativeResponder
     * capability contract first (FETCH_CUSTOMER via hook_invoke_first),
     * which joins through cust_branch → crm_persons → crm_contacts for
     * complete contact data including email from lookup tables.
     * Falls back to direct debtor_master query if the hook is unavailable.
     * 
     * @since 1.0.0
     * @BABOK REQ-ARCH-010 CustomerExporter exports customers to WooCommerce
     * @param int $limit Max customers to export (0 = all)
     * @return array Result statistics
     */
    public function exportAllCustomers(int $limit = 0): array
    {
        $this->logger->info('Starting customer export');
        
        $prefix = $this->db->getPrefix();
        $this->ensureMappingTable();
        
        // Query all debtors. The branches table may not exist in all FA
        // installations; if it doesn't, export debtor data without branch info.
        $tablesResult = $this->db->query(sprintf(
            "SHOW TABLES LIKE '%sbranches'",
            $prefix
        ));
        $hasBranchesTable = !empty($tablesResult);
        
        if ($hasBranchesTable) {
            $sql = "SELECT dm.debtor_no, dm.name, dm.email, dm.curr_code, dm.tax_group_id,
                           bm.branch_ref, bm.br_name, bm.contact_name,
                           bm.phone, bm.email AS branch_email,
                           bm.br_address
                    FROM {$prefix}debtors_master dm
                    LEFT JOIN {$prefix}branches bm ON dm.debtor_no = bm.debtor_ref
                    ORDER BY dm.name";
        } else {
            $sql = "SELECT dm.debtor_no, dm.name, dm.email, dm.curr_code, dm.notes,
                           NULL AS branch_ref, NULL AS br_name, NULL AS contact_name,
                           NULL AS phone, NULL AS branch_email, NULL AS br_address
                    FROM {$prefix}debtors_master dm
                    ORDER BY dm.name";
        }

        if ($limit > 0) {
            $sql .= " LIMIT " . (int)$limit;
        }
        
        $rows = $this->db->query($sql);
        
        $grouped = [];
        foreach ($rows as $row) {
            $debtorNo = $row['debtor_no'];
            if (!isset($grouped[$debtorNo])) {
                $grouped[$debtorNo] = $row;
            }
        }
        
        $exported = 0;
        $updated = 0;
        $errors = 0;
        
        foreach ($grouped as $debtorNo => $customer) {
            try {
                $mappedWooId = $this->getMappedWooId($debtorNo);
                
                // Try NativeResponder capability contract first for
                // full contact data via debtor → branch → crm_persons → crm_contacts join.
                $hookData = ['stock_id' => $debtorNo];
                $hookResult = hook_invoke_first('FETCH_CUSTOMER', $hookData);
                
                if ($hookResult !== null && is_array($hookResult)) {
                    // Hook returned data - use it (includes email from lookup join)
                    $customerData = $hookResult;
                } else {
                    // Fall back to direct SQL row data
                    $customerData = $customer;
                }
                
                $email = $customerData['email'] ?? '';
                
                // WooCommerce requires a valid email address; skip debtors without one.
                if (empty($email)) {
                    $this->logger->warning(sprintf(
                        'Skipping debtor %d: no email address', $debtorNo
                    ));
                    continue;
                }
                
                if ($mappedWooId) {
                    $wooData = $this->buildCustomerData($customerData);
                    $result = $this->updateCustomer($mappedWooId, $wooData);
                    if ($result && !isset($result['error'])) {
                        $updated++;
                        $this->saveMapping($debtorNo, $mappedWooId, $customerData);
                    } else {
                        $errors++;
                    }
                } else {
                    $existingWooId = null;
                    if (!empty($email)) {
                        $existing = $this->findCustomerByEmail($email);
                        if ($existing && isset($existing['id'])) {
                            $existingWooId = (int)$existing['id'];
                        }
                    }
                    
                    $wooData = $this->buildCustomerData($customerData);
                    
                    if ($existingWooId) {
                        $result = $this->updateCustomer($existingWooId, $wooData);
                        if ($result && !isset($result['error'])) {
                            $updated++;
                            $this->saveMapping($debtorNo, $existingWooId, $customerData);
                        } else {
                            $errors++;
                        }
                    } else {
                        $result = $this->exportCustomer($wooData);
                        if (isset($result['id'])) {
                            $exported++;
                            $this->saveMapping($debtorNo, (int)$result['id'], $customerData);
                        } else {
                            $errors++;
                        }
                    }
                }
            } catch (\Exception $e) {
                $this->logger->error(sprintf('Failed to export debtor %d: %s', $debtorNo, $e->getMessage()));
                $errors++;
            }
        }
        
        return [
            'exported' => $exported,
            'updated' => $updated,
            'errors' => $errors,
            'total' => count($grouped)
        ];
    }

    /**
     * Build customer data from FA format
     * 
     * Splits name into first/last, maps branch address and phone.
     * 
     * @since 1.0.0
     * @BABOK REQ-ARCH-010 CustomerExporter exports customers to WooCommerce
     * @param array $faData
     * @return array
     */
    public function buildCustomerData(array $faData): array
    {
        $fullName = $faData['name'] ?? '';
        $contactName = $faData['contact_name'] ?? '';
        $company = $faData['br_name'] ?? '';
        $email = $faData['email'] ?? $faData['branch_email'] ?? '';
        $phone = $faData['phone'] ?? '';
        $address = $faData['br_address'] ?? '';
        
        if (!empty($contactName)) {
            $parts = explode(' ', $contactName, 2);
            $firstName = $parts[0] ?? '';
            $lastName = $parts[1] ?? '';
        } else {
            $parts = explode(' ', $fullName, 2);
            $firstName = $parts[0] ?? '';
            $lastName = $parts[1] ?? '';
        }
        
        // WooCommerce requires non-empty billing first_name and last_name.
        // If only a single name is available, use it for both fields.
        if (empty($firstName) && !empty($lastName)) {
            $firstName = $lastName;
            $lastName = '';
        }
        if (empty($lastName) && !empty($firstName)) {
            $lastName = $firstName;
        }
        if (empty($firstName) && empty($lastName)) {
            $firstName = $fullName ?: 'Customer';
            $lastName = $fullName ?: 'Customer';
        }
        
        // Build billing/shipping only when there is meaningful data.
        // WooCommerce rejects empty billing/shipping fields.
        $hasBillingData = !empty($firstName) || !empty($lastName) || !empty($company)
            || !empty($address) || !empty($phone) || !empty($email);
        
        $result = [
            'email' => $email,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'company' => $company,
        ];
        
        if ($hasBillingData) {
            $billing = [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'company' => $company,
                'address_1' => $address,
                'city' => '',
                'state' => '',
                'postcode' => '',
                'country' => 'US',
            ];
            if (!empty($phone)) {
                $billing['phone'] = $phone;
            }
            if (!empty($email)) {
                $billing['email'] = $email;
            }
            
            $shipping = [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'company' => $company,
                'address_1' => $address,
                'city' => '',
                'state' => '',
                'postcode' => '',
                'country' => 'US',
            ];
            if (!empty($phone)) {
                $shipping['phone'] = $phone;
            }
            if (!empty($email)) {
                $shipping['email'] = $email;
            }
            
            $result['billing'] = $billing;
            $result['shipping'] = $shipping;
        }
        
        return $result;
    }

    /**
     * Get table name with prefix
     * 
     * @since 1.0.0
     * @BABOK REQ-ARCH-004 Module avoids code duplication (DRY principle)
     * @param string $table
     * @return string
     */
    private function getTableName(string $table): string
    {
        return $this->db->getPrefix() . $table;
    }

    /**
     * Ensure the staging mapping table exists
     * 
     * @since 1.0.0
     * @BABOK REQ-ARCH-001 SyncDao provides CRUD operations for sync mappings
     */
    private function ensureMappingTable(): void
    {
        $this->db->execute(sprintf(
            "CREATE TABLE IF NOT EXISTS %swoo_customer_map (
                stock_id VARCHAR(20) PRIMARY KEY,
                woo_customer_id INT NOT NULL,
                woo_customer_url VARCHAR(500),
                last_synced DATETIME DEFAULT NULL,
                sync_status ENUM('pending', 'synced', 'error') DEFAULT 'pending',
                INDEX idx_woo_id (woo_customer_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            $this->prefix
        ));
    }

    /**
     * Get mapped WooCommerce customer ID for a stock_id
     * 
     * @since 1.0.0
     * @BABOK REQ-ARCH-010 CustomerExporter exports customers to WooCommerce
     * @param string $stockId
     * @return int|null
     */
    private function getMappedWooId(string $stockId): ?int
    {
        $result = $this->db->query(sprintf(
            "SELECT woo_customer_id FROM %swoo_customer_map WHERE stock_id = '%s'",
            $this->prefix,
            $this->db->escape($stockId)
        ));
        
        return $result[0]['woo_customer_id'] ?? null;
    }

    /**
     * Save mapping between FA stock_id and WooCommerce customer ID
     * 
     * @since 1.0.0
     * @BABOK REQ-ARCH-010 CustomerExporter exports customers to WooCommerce
     * @param string $stockId
     * @param int $wooCustomerId
     * @param array $customerData
     * @return bool
     */
    private function saveMapping(string $stockId, int $wooCustomerId, array $customerData): bool
    {
        $this->db->execute(sprintf(
            "INSERT INTO %swoo_customer_map (stock_id, woo_customer_id, last_synced, sync_status)
             VALUES ('%s', %d, NOW(), 'synced')
             ON DUPLICATE KEY UPDATE 
                woo_customer_id = VALUES(woo_customer_id),
                last_synced = NOW(),
                sync_status = 'synced'",
            $this->prefix,
            $this->db->escape($stockId),
            $wooCustomerId
        ));
        
        return true;
    }
}
