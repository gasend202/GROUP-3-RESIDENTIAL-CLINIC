<?php // Shared setup: errors, session, database, security helpers
ini_set('display_errors','0'); ini_set('log_errors','1');
$https = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
    || strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
session_set_cookie_params(['httponly'=>true,'secure'=>$https,'samesite'=>'Lax']);
session_start();
$sessionExpired=isset($_SESSION['seen'])&&time()-$_SESSION['seen']>1800;
if ($sessionExpired) { $_SESSION=[]; session_regenerate_id(true); }
$_SESSION['seen']=time(); $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
set_exception_handler(function($x){ error_log($x); http_response_code(500); exit('Something went wrong. Please try again.'); });
$c = require __DIR__ . '/../config/db.php';
$opts = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
if (!empty($c['ssl'])) { $opts[PDO::MYSQL_ATTR_SSL_CA] = '/etc/ssl/certs/ca-certificates.crt'; $opts[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false; }
$pdo = new PDO("mysql:host={$c['host']};port={$c['port']};dbname={$c['name']};charset=utf8mb4", $c['user'], $c['pass'], $opts);function q($sql,$p=[]){ global $pdo; $s=$pdo->prepare($sql); $s->execute($p); return $s; }
function e($v){ return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8'); }
function go($to){ header("Location: ".BASE.$to); exit; }
function post($k){ return is_string($_POST[$k]??null)?trim($_POST[$k]):''; }
function is_post(){ global $sessionExpired; if ($_SERVER['REQUEST_METHOD']!=='POST') return false;
 if ($sessionExpired) go('login.php?expired=1');
 if (!isset($_SESSION['csrf'])||!hash_equals($_SESSION['csrf'],post('csrf'))) { http_response_code(403); exit('This form expired or is invalid. Reload the page and try again.'); } return true; }
function csrf(){ return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
function require_login(){ if (empty($_SESSION['user'])) go('login.php'); }
function require_role($r){ require_login(); if ($_SESSION['user']['role']!==$r) go('403.php'); }
function view($name,$data=[]){ extract($data); $v=__DIR__.'/../../frontend/views/'; require $v.'header.php'; require $v."$name.php"; require $v.'footer.php'; }
define('BASE',preg_replace('#/backend/.*$#','/backend/',$_SERVER['SCRIPT_NAME']));
function paginate($cols,$from,$p,$order){ $pages=max(1,(int)ceil(q("SELECT COUNT(*) $from",$p)->fetchColumn()/8));
 $page=min($pages,max(1,(int)($_GET['page']??1)));
 return [q("SELECT $cols $from ORDER BY $order LIMIT 8 OFFSET ".(($page-1)*8),$p)->fetchAll(),$page,$pages]; }
function term(){ return is_string($_GET['s']??null)?trim($_GET['s']):''; }
function pager($page,$pages){ for($i=1;$i<=$pages;$i++) echo '<a class="btn" href="'.e($_SERVER['SCRIPT_NAME'].'?'.http_build_query(['s'=>term(),'page'=>$i])).'"'.($i===$page?' aria-current="page"':'').">$i</a> "; }
