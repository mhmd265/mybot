<?php
$token = '8505644650:AAEK42CX59tb1Vk7JPY6aO_4GMTqy-WlXiM';
$content = file_get_contents("php://input");
$update = json_decode($content, true);

if (isset($update["message"])) {
    $chat_id = $update["message"]["chat"]["id"];
    $text = $update["message"]["text"];

    if ($text == "/start") {
        $msg = "تم التشغيل بنجاح على استضافة Render الاحترافية! 🚀";
        file_get_contents("https://api.telegram.org/bot$token/sendMessage?chat_id=$chat_id&text=" . urlencode($msg));
    }
}
?>
