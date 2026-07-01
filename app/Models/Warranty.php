<?php
// app/Models/Warranty.php
require_once __DIR__ . '/../Core/db.php';

class Warranty {
    public static function getAll(int $page = 1, int $perPage = 20, string $q = '', string $status = '') {
        $whereClause = ['1=1'];
        $params = [];

        if ($q) {
            $whereClause[] = '(w.imei_serial LIKE ? OR w.customer_phone LIKE ? OR w.customer_name LIKE ? OR o.order_number LIKE ?)';
            $like = "%$q%";
            $params = array_merge($params, [$like, $like, $like, $like]);
        }

        if ($status) {
            $whereClause[] = 'w.status = ?';
            $params[] = $status;
        }

        $where = implode(' AND ', $whereClause);

        $cnt = DB::queryOne("
            SELECT COUNT(*) as t 
            FROM warranties w 
            LEFT JOIN orders o ON w.order_id = o.id
            WHERE $where
        ", $params);
        
        $pager = paginate((int)($cnt['t'] ?? 0), $page, $perPage);

        $warranties = DB::query("
            SELECT w.*, 
                   o.order_number, 
                   p.name as product_name, p.thumbnail 
            FROM warranties w
            JOIN orders o ON w.order_id = o.id
            JOIN products p ON w.product_id = p.id
            WHERE $where
            ORDER BY w.id DESC 
            LIMIT {$pager['perPage']} OFFSET {$pager['offset']}
        ", $params);

        return ['warranties' => $warranties, 'pager' => $pager];
    }

    public static function getById(int $id) {
        return DB::queryOne("
            SELECT w.*, 
                   o.order_number, o.created_at as order_date,
                   p.name as product_name, p.thumbnail 
            FROM warranties w
            JOIN orders o ON w.order_id = o.id
            JOIN products p ON w.product_id = p.id
            WHERE w.id = ?
        ", [$id]);
    }

    public static function findByImeiOrPhone(string $keyword) {
        $like = "%$keyword%";
        return DB::query("
            SELECT w.*, 
                   o.order_number, 
                   p.name as product_name, p.thumbnail 
            FROM warranties w
            JOIN orders o ON w.order_id = o.id
            JOIN products p ON w.product_id = p.id
            WHERE w.imei_serial LIKE ? OR w.customer_phone LIKE ?
            ORDER BY w.created_at DESC
        ", [$like, $like]);
    }
    
    public static function insert(array $data) {
        return DB::insert(
            "INSERT INTO warranties (order_id, product_id, user_id, customer_name, customer_phone, imei_serial, start_date, end_date, status, issue_description, staff_notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['order_id'],
                $data['product_id'],
                $data['user_id'] ?? null,
                $data['customer_name'],
                $data['customer_phone'],
                $data['imei_serial'],
                $data['start_date'],
                $data['end_date'],
                $data['status'] ?? 'pending',
                $data['issue_description'] ?? '',
                $data['staff_notes'] ?? ''
            ]
        );
    }
    
    public static function update(int $id, array $data) {
        return DB::execute(
            "UPDATE warranties SET customer_name = ?, customer_phone = ?, start_date = ?, end_date = ?, status = ?, issue_description = ?, staff_notes = ? WHERE id = ?",
            [
                $data['customer_name'],
                $data['customer_phone'],
                $data['start_date'],
                $data['end_date'],
                $data['status'],
                $data['issue_description'] ?? '',
                $data['staff_notes'] ?? '',
                $id
            ]
        );
    }
    
    public static function updateStatus(int $id, string $status) {
        return DB::execute("UPDATE warranties SET status = ? WHERE id = ?", [$status, $id]);
    }

    public static function delete(int $id) {
        return DB::execute("DELETE FROM warranties WHERE id = ?", [$id]);
    }
}
