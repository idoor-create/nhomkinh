<?php
declare(strict_types=1);
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax']);session_start();
require __DIR__.'/config.php';
header('X-Frame-Options: SAMEORIGIN');header('X-Content-Type-Options: nosniff');header('Referrer-Policy: strict-origin-when-cross-origin');
function url(string $p=''):string{return '/nhomkinh/'.ltrim($p,'/');}
function csrf():string{if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function verify_csrf():void{if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(419);exit('Phiên làm việc không hợp lệ.');}}
function current_user():?array{global $db;if(empty($_SESSION['user_id']))return null;$s=$db->prepare('SELECT id,full_name,email,phone,role FROM users WHERE id=? AND active=1');$s->bind_param('i',$_SESSION['user_id']);$s->execute();return $s->get_result()->fetch_assoc()?:null;}
function require_login():array{$u=current_user();if(!$u){header('Location: '.url('login.php?next='.urlencode($_SERVER['REQUEST_URI']??'/')));exit;}return $u;}
function require_admin():array{$u=require_login();if($u['role']!=='admin'){http_response_code(403);exit('Không có quyền.');}return $u;}
function cart_count():int{return array_sum($_SESSION['cart']??[]);}
function money(float $n):string{return number_format($n,0,',','.').'đ';}
function layout_start(string $title,string $description='Nhôm kính An Gia Glass',array $seo=[]):void{
 $h=chr(60);$site='An Gia Glass';$metaTitle=$seo['title']??$title.' | '.$site;$metaDescription=$seo['description']??$description;$robots=$seo['robots']??'index,follow';$canonical=$seo['canonical']??('http://localhost'.url(ltrim($_SERVER['SCRIPT_NAME']??'','/')));
 $u=current_user();$account=$u?$h.'a href="'.url('orders.php').'">Đơn hàng'.$h.'/a> · '.$h.'a href="'.url('logout.php').'">Đăng xuất'.$h.'/a>':$h.'a href="'.url('login.php').'">Đăng nhập'.$h.'/a>';
 echo $h.'!doctype html>'.$h.'html lang="vi">'.$h.'head>'.$h.'meta charset="utf-8">'.$h.'meta name="viewport" content="width=device-width,initial-scale=1">'.$h.'meta name="description" content="'.e($metaDescription).'">'.$h.'meta name="robots" content="'.e($robots).'">'.$h.'link rel="canonical" href="'.e($canonical).'">'.$h.'meta property="og:type" content="website">'.$h.'meta property="og:title" content="'.e($metaTitle).'">'.$h.'meta property="og:description" content="'.e($metaDescription).'">'.$h.'title>'.e($metaTitle).$h.'/title>'.$h.'link rel="stylesheet" href="'.url('assets/style.css').'">'.$h.'/head>'.$h.'body>';
 echo $h.'header>'.$h.'a class="logo" href="'.url().'">'.$h.'span>AN'.$h.'/span> GIA '.$h.'i>GLASS'.$h.'/i>'.$h.'/a>'.$h.'nav>'.$h.'a href="'.url('categories.php').'">Sản phẩm'.$h.'/a>'.$h.'a href="'.url('projects.php').'">Dự án'.$h.'/a>'.$h.'a href="'.url('process.php').'">Quy trình'.$h.'/a>'.$h.'a href="'.url('contact.php').'">Liên hệ'.$h.'/a>'.$h.'/nav>'.$h.'div class="nav-tools">'.$account.' '.$h.'a class="cart-link" href="'.url('cart.php').'">Giỏ '.$h.'b>'.cart_count().$h.'/b>'.$h.'/a>'.$h.'/div>'.$h.'/header>';
}
function layout_end():void{$h=chr(60);echo $h.'footer class="site-footer">'.$h.'p>© '.date('Y').' An Gia Glass · Nhôm kính kiến trúc'.$h.'/p>'.$h.'/footer>'.$h.'script src="'.url('assets/app.js').'" defer>'.$h.'/script>'.$h.'/body>'.$h.'/html>';}
if(basename($_SERVER['SCRIPT_NAME']??'')==='checkout.php')require_login();
if(basename($_SERVER['SCRIPT_NAME']??'')==='order_success.php'&&!empty($_GET['code'])){require_once __DIR__.'/mail.php';$code=(string)$_GET['code'];$key='receipt_'.$code;if(empty($_SESSION[$key])){$s=$db->prepare('SELECT id FROM orders WHERE order_code=?');$s->bind_param('s',$code);$s->execute();$o=$s->get_result()->fetch_assoc();if($o){send_order_mail($db,(int)$o['id']);$_SESSION[$key]=1;}}}
