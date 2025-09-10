<?php
require_once __DIR__ . '/../config/config.php';

class Product {
    private $db;
    public function __construct(){ $this->db = getDB(); }

    public function getCount(): int {
        $res = $this->db->query("SELECT COUNT(*) AS cnt FROM products WHERE status='active'");
        $row = $res->fetch_assoc(); return (int)($row['cnt'] ?? 0);
    }

    public function getAll($page=1,$per_page=10){
        $offset = ($page-1)*$per_page;
        $sql = "SELECT p.product_id,p.sku,p.name,p.unit_price,p.cost_price,p.unit_of_measure,
                       p.minimum_stock,p.status,c.name AS category_name,COALESCE(SUM(s.quantity),0) AS total_stock
                FROM products p
                LEFT JOIN categories c ON p.category_id=c.category_id
                LEFT JOIN stock s ON p.product_id=s.product_id
                WHERE p.status='active'
                GROUP BY p.product_id,p.sku,p.name,p.unit_price,p.cost_price,p.unit_of_measure,p.minimum_stock,p.status,c.name
                ORDER BY p.name ASC LIMIT ? OFFSET ?";
        $stmt=$this->db->prepare($sql); $stmt->bind_param('ii',$per_page,$offset); $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getLowStock(){
        $sql="SELECT t.product_id,t.sku,t.name,t.category_name,t.minimum_stock,t.total_stock
              FROM (
                 SELECT p.product_id,p.sku,p.name,p.minimum_stock,COALESCE(SUM(s.quantity),0) AS total_stock,c.name AS category_name
                 FROM products p
                 LEFT JOIN stock s ON p.product_id=s.product_id
                 LEFT JOIN categories c ON p.category_id=c.category_id
                 WHERE p.status='active'
                 GROUP BY p.product_id,p.sku,p.name,p.minimum_stock,c.name
              ) t
              WHERE t.total_stock <= t.minimum_stock
              ORDER BY CASE WHEN t.minimum_stock=0 THEN 1 ELSE t.total_stock/t.minimum_stock END ASC";
        $res=$this->db->query($sql); return $res->fetch_all(MYSQLI_ASSOC);
    }
}
