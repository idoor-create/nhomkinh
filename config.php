<?php
// XAMPP: đổi thông tin này nếu MySQL của bạn có mật khẩu.
$db = new mysqli('127.0.0.1', 'root', '', 'nhomkinh_pro');
if ($db->connect_error) { die('Không thể kết nối MySQL: ' . $db->connect_error); }
$db->set_charset('utf8mb4');
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
