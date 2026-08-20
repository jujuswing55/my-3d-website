<?php
header('Content-Type: application/json; charset=utf-8');

$data = [
    "status" => "success",
    "department" => "แผนกช่างก่อสร้าง",
    "college" => "วิทยาลัยเทคนิคกำแพงเพชร",
    "description" => "มุ่งเน้นการปฏิบัติงานจริง สร้างสรรค์ผลงานคุณภาพ สู่การเป็นนายช่างมืออาชีพ",
];

echo json_encode($data);
?>
