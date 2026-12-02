<?php
// Общий обработчик. Настройки доставки задаются на сервере, не в публичном репозитории.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function reply($status, $message, $extra = []) {
    http_response_code($status);
    echo json_encode(array_merge(['ok'=>$status===200,'message'=>$message],$extra), JSON_UNESCAPED_UNICODE);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') reply(405,'Используйте форму сайта.');
function field($key) { return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : ''; }
$phone = preg_replace('/[\s()+-]/u','',field('phone'));
if (preg_match('/^375[0-9]{9}$/D',$phone)) $phone=substr($phone,3);
elseif (preg_match('/^80[0-9]{9}$/D',$phone)) $phone=substr($phone,2);
if (!preg_match('/^(25|29|33|44)[0-9]{7}$/D',$phone)) reply(422,'Укажите белорусский мобильный номер с кодом 25, 29, 33 или 44.');
if (!in_array(field('consent'),['on','1'],true)) reply(422,'Подтвердите согласие на обработку данных.');
$type=field('form_type');
if (!in_array($type,['callback','photo','calculator'],true)) reply(422,'Неизвестная форма.');
if ($type==='photo' && field('service')==='') reply(422,'Выберите услугу.');
if ($type==='calculator') {
    $calc=json_decode(field('calculation_json'),true);
    if (!is_array($calc) || ($calc['valid']??false)!==true) reply(422,'Проверьте расчёт.');
}
$path=field('page_url');
if (!preg_match('~^/(?:[a-z0-9-]+/)*$~D',$path) || !is_file(__DIR__.$path.'index.php') || $path==='/spasibo/') $path='/';
$files=[];
if (isset($_FILES['photos'])) {
    $upload=$_FILES['photos'];
    if (!is_array($upload['error'])) reply(422,'Некорректная загрузка.');
    $mimeMap=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif','image/heic'=>'heic','image/heif'=>'heif','image/avif'=>'avif'];
    foreach ($upload['error'] as $i=>$error) {
        if ($error===UPLOAD_ERR_NO_FILE) continue;
        if ($error!==UPLOAD_ERR_OK || !is_uploaded_file($upload['tmp_name'][$i])) reply(422,'Не удалось загрузить фото. Проверьте размер файлов.');
        $tmp=$upload['tmp_name'][$i];
        $mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        if (!isset($mimeMap[$mime])) reply(422,'Прикрепите фотографии в поддерживаемом формате.');
        $bytes=file_get_contents($tmp);
        if ($bytes===false) reply(422,'Не удалось прочитать фото.');
        $files[]=['mime'=>$mime,'name'=>'photo-'.($i+1).'.'.$mimeMap[$mime],'bytes'=>$bytes];
    }
}
$to=getenv('PROCLEANING_MAIL_TO');
$from=getenv('PROCLEANING_MAIL_FROM');
if (!filter_var($to,FILTER_VALIDATE_EMAIL) || !filter_var($from,FILTER_VALIDATE_EMAIL)) reply(503,'Отправка временно недоступна. Позвоните мастеру.');
$fields=$_POST;
$fields['phone']='+375'.$phone;
$fields['page_url']=$path;
$fields['calculation_note']='Расчёт клиента предварительный, не подтверждён сервером.';
$body="Новая заявка ProCleaning\n\n".json_encode($fields,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT|JSON_INVALID_UTF8_SUBSTITUTE);
$boundary=bin2hex(random_bytes(20));
$headers="From: ".$from."\r\nMIME-Version: 1.0\r\nContent-Type: multipart/mixed; boundary=\"".$boundary."\"";
$message="--".$boundary."\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n".chunk_split(base64_encode($body));
foreach($files as $file) {
    $message.="--".$boundary."\r\nContent-Type: ".$file['mime']."\r\nContent-Disposition: attachment; filename=\"".$file['name']."\"\r\nContent-Transfer-Encoding: base64\r\n\r\n".chunk_split(base64_encode($file['bytes']));
}
$message.="--".$boundary."--\r\n";
if (!@mail($to,'ProCleaning: new request',$message,$headers)) reply(503,'Не удалось отправить заявку. Попробуйте позже или позвоните.');
session_start();
$_SESSION['lead_success']=['path'=>$path,'scroll'=>max(0,(int)field('return_scroll'))];
session_write_close();
reply(200,'Заявка отправлена.',['redirect'=>'/spasibo/']);
