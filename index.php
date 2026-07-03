<?php
$token = "8643710720:AAEER-YI9bZ99tbOplCel8B9yMxI0z-6HOU";
$api = "https://api.telegram.org/bot$token/";

$update = json_decode(file_get_contents("php://input"), true);

if (!isset($update["message"])) exit;

$chat = $update["message"]["chat"]["id"];
$text = trim($update["message"]["text"]);

if ($text == "/start") {
    kirim($chat, "Selamat datang!\nKirim nomor resi untuk dicek.");
} else {
    kirim($chat, "Nomor resi yang Anda kirim: ".$text);
}

function kirim($chat,$pesan){
    global $api;
    file_get_contents($api."sendMessage?chat_id=".$chat."&text=".urlencode($pesan));
}
