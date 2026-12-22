<?php
require_once __DIR__ . '/../skupne/zascita.php'; // samo prijavljen admin (upstatus 4)
zahtevajAdmina();
require_once '../skupne/sabloni/zahlavi.php';
$conn = null;
require_once '../skupne/sabloni/zapati.php';
?>