<?php
function upload_product_image(array $file): ?string {
    if(($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if(($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) throw new RuntimeException('Không thể tải ảnh lên.');
    if(($file['size'] ?? 0) > 5 * 1024 * 1024) throw new RuntimeException('Ảnh tối đa 5MB.');
    $info=@getimagesize($file['tmp_name']); if(!$info) throw new RuntimeException('File tải lên không phải ảnh hợp lệ.');
    $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];$mime=$info['mime']??'';
    if(!isset($allowed[$mime])) throw new RuntimeException('Chỉ chấp nhận JPG, PNG hoặc WebP.');
    $dir=__DIR__.'/uploads/products';if(!is_dir($dir)&&!mkdir($dir,0755,true))throw new RuntimeException('Không tạo được thư mục ảnh.');
    $name=bin2hex(random_bytes(16)).'.'.$allowed[$mime];$target=$dir.'/'.$name;
    if(!move_uploaded_file($file['tmp_name'],$target))throw new RuntimeException('Không lưu được ảnh tải lên.');
    return 'uploads/products/'.$name;
}
