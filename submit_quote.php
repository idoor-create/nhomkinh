<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$stmt=$db->prepare('INSERT INTO quotations(full_name,phone,email,service,message) VALUES(?,?,?,?,?)');
$stmt->bind_param('sssss',$_POST['full_name'],$_POST['phone'],$_POST['email'],$_POST['service'],$_POST['message']); $stmt->execute();
header('Location: index.php?sent=1#lien-he');
