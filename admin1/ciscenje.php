<?php
require_once __DIR__ . '/../skupne/zascita.php'; // samo prijavljen admin (upstatus 4)
zahtevajAdmina();
require_once '../skupne/database.php';
$ciscenje = new database();
   $vybrano=$ciscenje->ciscenje();
?>