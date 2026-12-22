<?php
/* Preverjanje prijave in pravic za zaščitene strani.
   Uporaba na samem vrhu strani, pred kakršnimkoli izpisom:
       require_once __DIR__ . '/../skupne/zascita.php';
       zahtevajAdmina();      // samo admin (upstatus 4)
       zahtevajUpstatus(3);   // vodstvo in admin (upstatus 3 ali več)
*/
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

// URL korena aplikacije: na XAMPP-u "/anestiz", na strežniku "" (aplikacija je v korenu)
function korenAplikacijeUrl() {
	$koren = str_replace('\\', '/', (string)realpath(__DIR__ . '/..'));
	$docRoot = rtrim(str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
	if ($docRoot !== '' && strncasecmp($koren, $docRoot, strlen($docRoot)) === 0) {
		return rtrim(substr($koren, strlen($docRoot)), '/');
	}
	return '';
}

function preusmeriNaPrijavo($stav) {
	header('Location: ' . korenAplikacijeUrl() . '/frontend/prihlaseni.php?stav=' . $stav);
	exit();
}

function zahtevajUpstatus($najnizji) {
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
	if ((int)($_SESSION['upstatus'] ?? 0) < $najnizji) {
		http_response_code(403);
		header('Content-Type: text/html; charset=utf-8');
		exit('<h2>Za ta del niste pooblaščeni.</h2>');
	}
}

function zahtevajAdmina() {
	zahtevajUpstatus(4);
}
