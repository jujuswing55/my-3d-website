<?php
// ตั้งค่า CORS เพื่ออนุญาตให้ Frontend (Port 8080) เข้าถึงข้อมูลจาก Backend (Port 8081) ได้
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

$data = [
    "status" => "success",
    "department" => "แผนกช่างก่อสร้าง",
    "college" => "วิทยาลัยเทคนิคกำแพงเพชร",
    "description" => "มุ่งเน้นการปฏิบัติงานจริง สร้างสรรค์ผลงานคุณภาพ สู่การเป็นนายช่างมืออาชีพ",
];

echo json_encode($data);
?>
