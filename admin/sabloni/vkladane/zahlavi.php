<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
// v administracijo pride samo prijavljen uporabnik: namesto "Prijava" izpišemo "Odjava" in ime uporabnika
$jePrijavljen = !empty($_SESSION['uporabnikPrihlasen']);
$prijavaNapis = $jePrijavljen ? 'Odjava' : 'Prijava';
$unameNapis = (!empty($_SESSION['uname']))
	? 'prijavljen je: ' . htmlspecialchars((string)$_SESSION['uname'], ENT_QUOTES, 'UTF-8')
	: 'niste prijavljeni';
echo'
<!DOCTYPE html>
<html lang="cs-SI">
<head>
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin</title>
<link rel="shortcut icon" href="../favicon.ico?'.time().'">
<link rel="stylesheet" href="../admin/css/zahlavi.css?'.time().'">
<link rel="stylesheet" href="../admin/css/menuFile.css?'.time().'">
<link rel="stylesheet" href="../admin/css/uporabnikiNov.css?'.time().'">
<link rel="stylesheet" href="../servis/css/pregledovalci.css?'.time().'">
<script src="../admin/js/manipulacePogoj.js?'.time().'"></script> 
</head>
<body>
<div class="topnav">
  <a id="dom" class="active" href="../frontend/menuFile1.php">Domov</a>
  <a id="prij" href="../frontend/prihlaseni.php?r=logout&stav=odhlasit">'.$prijavaNapis.'</a>
  <a href="../frontend/prihlaseni.php?r=profil">Moj profil</a>
  <span id="uname">'.$unameNapis.'</span>
</div>';

 function test_input($test) {
  $test = trim($test);
  $test = stripslashes($test);
  $test = htmlspecialchars($test);
  return $test;
} 
 ?> 


