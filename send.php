<?php
// Настройки Telegram: редактировать здесь. Не публиковать исходник с действующим токеном.
$botToken = '8910135892:AAFm0Pia0Flivx6lZI3Zv0OLU4Oygz5CT18';
$chatId = '-1003990193786';
// Общий обработчик заявок.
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
$token=$botToken;
$chat=$chatId;
if (!$token || !preg_match('/^[0-9]+:[A-Za-z0-9_-]+$/D',$token) || !function_exists('curl_init')) reply(503,'Отправка временно недоступна. Позвоните мастеру.');
function telegram($method,$data) {
    global $token;
    $curl=curl_init('https://api.telegram.org/bot'.$token.'/'.$method);
    curl_setopt_array($curl,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>$data,CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>45]);
    $raw=curl_exec($curl);
    $status=curl_getinfo($curl,CURLINFO_HTTP_CODE);
    curl_close($curl);
    $result=is_string($raw)?json_decode($raw,true):null;
    return $status===200 && is_array($result) && !empty($result['ok']) ? $result['result'] : false;
}
$labels=['form_type'=>'Тип формы','name'=>'Имя','phone'=>'Телефон','service'=>'Услуга','comment'=>'Комментарий','page_name'=>'Страница','page_url'=>'URL','service_source'=>'Источник','consent'=>'Согласие','estimated_total'=>'Предварительная стоимость, BYN','calculation_json'=>'Состав расчёта'];
$fields=$_POST;
$fields['phone']='+375'.$phone;
$fields['page_url']='https://procleaning.by'.$path;
unset($fields['return_scroll']);
$leadId=bin2hex(random_bytes(6));
$body="Новая заявка ProCleaning № ".$leadId."\n";
foreach($fields as $key=>$value) {
    if($key==='calculation_json') {
        $decoded=json_decode(is_string($value)?$value:'',true);
        if(is_array($decoded)) $value=json_encode($decoded,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT|JSON_INVALID_UTF8_SUBSTITUTE);
    }
    if(!is_string($value)) $value=json_encode($value,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);
    if($value!=='') $body.="\n".($labels[$key]??$key).": ".$value;
}
$body.="\n\nРасчёт предварительный. Фото: ".count($files);
if(!function_exists('mb_str_split')) reply(503,'Отправка временно недоступна.');
$first=null;
foreach(mb_str_split($body,1800,'UTF-8') as $part) {
    $data=['chat_id'=>$chat,'text'=>$part];
    if($first!==null) $data['reply_to_message_id']=$first;
    $sent=telegram('sendMessage',$data);
    if($sent===false) reply(503,'Не удалось полностью отправить заявку. Позвоните мастеру.');
    if($first===null) $first=$sent['message_id'];
}
foreach($files as $file) {
    $tmp=tempnam(sys_get_temp_dir(),'pc_');
    if($tmp===false) reply(503,'Не удалось подготовить фото.');
    try {
        if(file_put_contents($tmp,$file['bytes'])===false) reply(503,'Не удалось подготовить фото.');
        $sent=telegram('sendDocument',['chat_id'=>$chat,'document'=>new CURLFile($tmp,$file['mime'],$file['name']),'caption'=>'Фото к заявке № '.$leadId,'reply_to_message_id'=>$first]);
    } finally { @unlink($tmp); }
    if($sent===false) reply(503,'Заявка отправлена частично: не удалось передать фото. Позвоните мастеру.');
}
session_start();
$_SESSION['lead_success']=['path'=>$path,'scroll'=>max(0,(int)field('return_scroll'))];
session_write_close();
reply(200,'Заявка отправлена.',['redirect'=>'/spasibo/']);
