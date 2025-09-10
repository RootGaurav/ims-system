<?php
require_once __DIR__ . '/../config/config.php';

class User {
    private $db;
    public function __construct(){ $this->db=getDB(); }

    public function login($username,$password){
        $sql="SELECT user_id,username,email,password,role,full_name,status FROM users WHERE (username=? OR email=?) AND status='active'";
        $stmt=$this->db->prepare($sql); $stmt->bind_param('ss',$username,$username); $stmt->execute();
        $row=$stmt->get_result()->fetch_assoc();
        if($row && password_verify($password,$row['password'])){
            $_SESSION['user_id']=$row['user_id']; $_SESSION['username']=$row['username']; $_SESSION['user_role']=$row['role']; $_SESSION['full_name']=$row['full_name'];
            log_activity($row['user_id'],'login','User logged in');
            return ['success'=>true];
        }
        return ['success'=>false,'message'=>'Invalid credentials'];
    }
}
