<?php
require_once __DIR__ . '/../config/config.php';

class Stock {
    private $db;
    public function __construct(){ $this->db = getDB(); }

    public function getStockAlerts($status='active'){
        $sql="SELECT sa.*,p.sku,p.name AS product_name,l.name AS location_name
              FROM stock_alerts sa
              JOIN products p ON sa.product_id=p.product_id
              JOIN locations l ON sa.location_id=l.location_id
              WHERE sa.status=? ORDER BY sa.created_at DESC";
        $stmt=$this->db->prepare($sql); $stmt->bind_param('s',$status); $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getStockSummary($page=1,$per_page=20){
        $offset=($page-1)*$per_page;
        $sql="SELECT p.product_id,p.sku,p.name AS product_name,p.minimum_stock,p.unit_of_measure,
                     l.location_id,l.name AS location_name,l.code AS location_code,
                     COALESCE(s.quantity,0) AS current_stock,COALESCE(s.reserved_quantity,0) AS reserved_stock,
                     CASE WHEN COALESCE(s.quantity,0)=0 THEN 'Out of Stock'
                          WHEN COALESCE(s.quantity,0)<=p.minimum_stock THEN 'Low Stock'
                          ELSE 'In Stock' END AS stock_status
              FROM products p
              CROSS JOIN locations l
              LEFT JOIN stock s ON p.product_id=s.product_id AND l.location_id=s.location_id
              WHERE p.status='active' AND l.status='active'
              ORDER BY p.name,l.name LIMIT ? OFFSET ?";
        $stmt=$this->db->prepare($sql); $stmt->bind_param('ii',$per_page,$offset); $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
