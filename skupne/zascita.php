<?php
/* Preverjanje, da stran odpre samo prijavljen administrator (upstatus 4).
   Uporaba na samem vrhu strani, pred kakršnimkoli izpisom:
       require_once __DIR__ . '/../skupne/zascita.php';
       zahtevajAdmina();
*/
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

function preusmeriNaPrijavo($stav) {
	header('Location: ../frontend/prihlaseni.php?stav=' . $stav);
	exit();
}

function zahtevajAdmina() {
	$casovniLimit = 600; // sekund neaktivnosti (enako kot v admin/administrace.php)
	if (empty($_SESSION['uporabnikPrihlasen'])) {
		preusmeriNaPrijavo('odhlasit');
	}
	if (time() - ($_SESSION['casova_znamka'] ?? 0) > $casovniLimit) {
		session_unset();
		session_destroy();
		preusmeriNaPrijavo('neaktivni');
	}
	$_SESSION['casova_znamka'] = time();
	if ((int)($_SESSION['upstatus'] ?? 0) !== 4) {
		http_response_code(403);
		header('Content-Type: text/html; charset=utf-8');
		exit('<h2>Za ta del niste pooblaščeni.</h2>');
	}
}
