<?php

$host = "sql110.infinityfree.com";      // اسم السيرفر (Hostname)
$user = "if0_42470262";                // اسم المستخدم
$pass = "5O2lAA8NVN";           // كلمة المرور
$dbname = "if0_42470262_control";   // اسم قاعدة البيانات

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "فشل الاتصال: " . $conn->connect_error]));
}
?>
