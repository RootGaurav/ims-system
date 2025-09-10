<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!defined('IMS_ROOT')) define('IMS_ROOT', dirname(__DIR__));
if (!defined('BASE_URL')) define('BASE_URL', 'http://localhost/ims-system/');

require_once IMS_ROOT . '/config/database.php';

define('APP_NAME', 'Inventory Management System');
define('APP_VERSION', '1.0.0');

error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set('Asia/Kolkata');

function sanitize_input($d){ return is_array($d)?array_map('sanitize_input',$d):htmlspecialchars(stripslashes(trim((string)$d)),ENT_QUOTES,'UTF-8'); }
function generate_csrf_token(){ if(empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32)); return $_SESSION['csrf_token']; }
function verify_csrf_token($t){ return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$t); }

function is_logged_in(){ return !empty($_SESSION['user_id']); }
function get_current_user_id(){ return $_SESSION['user_id'] ?? null; }
function get_current_user_role(){ return $_SESSION['user_role'] ?? 'viewer'; }
function has_permission($role){ $r=['viewer'=>1,'staff'=>2,'manager'=>3,'admin'=>4]; return ($r[get_current_user_role()]??0) >= ($r[$role]??0); }
function require_login(){ if(!is_logged_in()) redirect(BASE_URL.'auth/login.php'); }
function require_permission($role){ require_login(); if(!has_permission($role)) die('Access denied'); }

function redirect($url){ if(!headers_sent()){ header('Location: '.$url); exit; } echo "<script>location.href=".json_encode($url).";</script>"; exit; }
function format_currency($a,$c='₹'){ return $c.number_format((float)$a,2); }

function execute_query($sql,$params=[]){
    $db=getDB(); $stmt=$db->prepare($sql);
    if($params){ $types=''; foreach($params as $p){ $types.= is_int($p)?'i':(is_float($p)?'d':'s'); } $stmt->bind_param($types, ...$params); }
    $stmt->execute(); return $stmt;
}
function fetch_all($sql,$params=[]){ $res=execute_query($sql,$params)->get_result(); return $res->fetch_all(MYSQLI_ASSOC); }
function fetch_one($sql,$params=[]){ $rows=fetch_all($sql,$params); return $rows[0]??null; }

if (!function_exists('log_activity')) {
    function log_activity($user_id,$action,$details=''){
        try{
            $ip=$_SERVER['REMOTE_ADDR']??''; $ua=$_SERVER['HTTP_USER_AGENT']??'';
            execute_query("INSERT INTO activity_logs (user_id,action,details,ip_address,user_agent,created_at) VALUES (?,?,?,?,?,NOW())",
                [(int)$user_id,$action,$details,$ip,$ua]);
        }catch(Throwable $e){}
    }
}
