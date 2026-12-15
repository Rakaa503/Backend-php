<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;
use PDO;

final class DashboardController
{
    public function __construct(private readonly PDO $db)
    {
    }

    public function summary(array $user): void
    {
        $today = date('Y-m-d');

        $inventory = $this->db->query("
            SELECT
                COUNT(*) AS total_items,
                COALESCE(SUM(quantity), 0) AS total_quantity,
                COALESCE(SUM(quantity * price), 0) AS inventory_value,
                COALESCE(SUM(CASE WHEN quantity <= minimum_stock THEN 1 ELSE 0 END), 0) AS low_stock
            FROM items
        ")->fetch(PDO::FETCH_ASSOC);

        $categoryCount = (int) $this->db
            ->query("SELECT COUNT(*) FROM categories")
            ->fetchColumn();

        $sales = $this->db->prepare("
            SELECT
                COALESCE(SUM(CASE WHEN DATE(created_at) = :today THEN total ELSE 0 END), 0) AS today_sales,
                COALESCE(SUM(CASE WHEN YEAR(created_at) = YEAR(CURDATE())
                    AND MONTH(created_at) = MONTH(CURDATE())
                    THEN total ELSE 0 END), 0) AS month_sales,
                COUNT(CASE WHEN DATE(created_at) = :today_count THEN 1 END) AS today_orders
            FROM orders
            WHERE status = 'paid'
        ");
        $sales->execute([
            'today' => $today,
            'today_count' => $today
        ]);
        $salesData = $sales->fetch(PDO::FETCH_ASSOC);

        $dailySales = $this->db->query("
            SELECT
                DATE(created_at) AS sale_date,
                COALESCE(SUM(total), 0) AS total
            FROM orders
            WHERE status = 'paid'
              AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
            GROUP BY DATE(created_at)
            ORDER BY sale_date ASC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $lowStock = $this->db->query("
            SELECT
                i.id,
                i.item_code,
                i.name,
                i.quantity,
                i.minimum_stock,
                c.name AS category_name
            FROM items i
            LEFT JOIN categories c ON c.id = i.category_id
            WHERE i.quantity <= i.minimum_stock
            ORDER BY i.quantity ASC
            LIMIT 8
        ")->fetchAll(PDO::FETCH_ASSOC);

        $recentTransactions = $this->db->query("
            SELECT
                t.id,
                t.transaction_type,
                t.quantity,
                t.notes,
                t.created_at,
                i.name AS item_name,
                i.item_code,
                u.name AS user_name
            FROM transactions t
            INNER JOIN items i ON i.id = t.item_id
            LEFT JOIN users u ON u.id = t.user_id
            ORDER BY t.created_at DESC
            LIMIT 8
        ")->fetchAll(PDO::FETCH_ASSOC);

        $recentLogs = $this->db->query("
            SELECT
                a.id,
                a.action,
                a.entity_type,
                a.entity_id,
                a.created_at,
                u.name AS user_name
            FROM audit_logs a
            LEFT JOIN users u ON u.id = a.user_id
            ORDER BY a.created_at DESC
            LIMIT 6
        ")->fetchAll(PDO::FETCH_ASSOC);

        Response::json([
            'success' => true,
            'data' => [
                'admin' => [
                    'name' => $user['name'] ?? 'Admin',
                    'username' => $user['username'] ?? ''
                ],
                'inventory' => [
                    'total_items' => (int) $inventory['total_items'],
                    'total_quantity' => (int) $inventory['total_quantity'],
                    'inventory_value' => (float) $inventory['inventory_value'],
                    'low_stock' => (int) $inventory['low_stock'],
                    'total_categories' => $categoryCount
                ],
                'sales' => [
                    'today' => (float) $salesData['today_sales'],
                    'this_month' => (float) $salesData['month_sales'],
                    'today_orders' => (int) $salesData['today_orders'],
                    'daily' => $dailySales
                ],
                'low_stock_items' => $lowStock,
                'recent_transactions' => $recentTransactions,
                'recent_logs' => $recentLogs
            ]
        ]);
    }
}