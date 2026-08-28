<?php
// Gửi mail bằng PHP mail(). Trên máy local, cấu hình SMTP trong php.ini là bắt buộc.
function send_order_mail(mysqli $db, int $orderId, string $type='order'): bool {
    $s=$db->prepare('SELECT * FROM orders WHERE id=?'); $s->bind_param('i',$orderId); $s->execute(); $o=$s->get_result()->fetch_assoc();
    if(!$o || empty($o['email'])) return false;
    $subject=$type==='paid' ? 'Xác nhận thanh toán '.$o['order_code'] : 'Xác nhận đơn hàng '.$o['order_code'];
    $message="Xin chào {$o['customer_name']},\n\n".($type==='paid'?'Thanh toán của bạn đã được xác nhận.':'Chúng tôi đã nhận đơn hàng của bạn.')."\nMã đơn: {$o['order_code']}\nTổng giá trị: ".number_format((float)$o['total'],0,',','.')."đ\n\nAn Gia Glass sẽ liên hệ với bạn sớm.";
    $headers="From: An Gia Glass <no-reply@localhost>\r\nContent-Type: text/plain; charset=UTF-8";
    return @mail($o['email'], '=?UTF-8?B?'.base64_encode($subject).'?=', $message, $headers);
}
