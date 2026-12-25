<?php
require_once __DIR__ . '/../skupne/zascita.php'; // samo prijavljen admin (upstatus 4)
zahtevajAdmina();
require_once('../admin/administrace.php');
require_once('../koren.php');
 new Administrace($koren);