<?php
require_once "config.php";

$id = intval($_POST['id_lapangan']);
$tanggal = $_POST['tanggal'];
$mulai = $_POST['mulai'];
$selesai = $_POST['selesai'];

$stmt = $conn->prepare("
    SELECT 1 FROM booking 
    WHERE id_lapangan=? 
    AND tanggal_booking=? 
    AND status!='cancelled'
    AND (
        (jam_mulai < ? AND jam_selesai > ?) OR
        (jam_mulai < ? AND jam_selesai > ?) OR
        (jam_mulai >= ? AND jam_mulai < ?)
    )
");
$stmt->bind_param("isssssss",$id,$tanggal,$selesai,$mulai,$mulai,$selesai,$mulai,$selesai);
$stmt->execute();
$res = $stmt->get_result();

echo json_encode(["bentrok"=>$res->num_rows > 0]);
