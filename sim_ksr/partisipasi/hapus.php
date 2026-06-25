<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require '../config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $koneksi->prepare("DELETE FROM partisipasi WHERE id_partisipasi = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header("Location: index.php");
exit;
?>