<?php
/* POMOČ (frontend/pomoc.php): navodila glede na status prijavljenega uporabnika.
   Prikaže se samo tisto, do česar ima uporabnik dostop; navodila za višje statuse se ne izpišejo.
   Najprej so odprte teme njegovega statusa, teme nižjih statusov so spodaj zaprte.

   Dodajanje teme: v ustrezno skupino vpiši  array('od' => najnižji status, 'naslov' => '...', 'html' => '...').
   Neobvezno: 'do' => najvišji status, 'pristop' => najnižji pristop, 'baza' => true (samo, če je uporaba baze vključena).
   Statusi: -1 neprijavljen, 0 nepotrjen, 1 pridruženi, 2 član, 3 vodstvo, 4 admin. */
require_once('../skupne/administrace.php');
require_once('sabloni/vkladane/zahlavi.php');
require_once('../skupne/aktivace.php'); // določi $gdpr (uporaba baze), enako kot začetna stran

$pCasovniLimit = 600; // sekund neaktivnosti (enako kot v skupne/zascita.php)
$pJeSeja = !empty($_SESSION['uporabnikPrihlasen']);
$pSejaPotekla = $pJeSeja && time() - (int)($_SESSION['casova_znamka'] ?? 0) > $pCasovniLimit;
$pPrijavljen = $pJeSeja && !$pSejaPotekla;
if ($pPrijavljen) { $_SESSION['casova_znamka'] = time(); }
$pStatus = $pPrijavljen ? (int)($_SESSION['upstatus'] ?? 0) : -1;
$pPristop = $pPrijavljen ? (int)($_SESSION['pristop'] ?? 0) : 0;
$pBaza = (int)($gdpr ?? 0) === 1;

$pStatusi = array(0 => 'registracija še ni potrjena ali pa je dostop izključen', 1 => 'pridruženi',
	2 => 'član', 3 => 'vodstvo', 4 => 'admin');
$pPristopi = array(0 => 'niste na seznamu pregledovalcev', 1 => 'na seznamu pregledovalcev',
	2 => 'shranjevanje pregledov v bazo', 3 => 'shranjevanje in iskanje pregledov v bazi',
	4 => 'shranjevanje in razširjeno iskanje pregledov v bazi');

// shranjevanje in iskanje bolnikov sta odvisna od pristopa in vključene baze, ne od statusa
$pLahkoShrani = $pBaza && $pPristop >= 2;
if ($pLahkoShrani) {
	$pShrani = '<li>Kliknite <b>shrani</b> in potrdite. Shranjevanje mora biti vključeno tudi za vašo bolnišnico.</li>
<li>Počakajte na sporočilo <b>shranjeno v bazo</b> ali <b>Zapis posodobljen</b>. Ob sporočilu <b>NI SHRANJENO</b> se prijavite znova in ponovite shranjevanje.</li>';
	$pShraniOpomba = '<p>Vprašanje za shranjevanje se pojavi tudi po tiskanju in po izdelavi PDF.</p>';
} else {
	$pShrani = '';
	$pShraniOpomba = '<p>Za shranjevanje v bazo morate biti prijavljeni in imeti pristop 2 ali več, uporaba baze pa mora biti vključena. Pristop dodeli admin. Če vas program po tiskanju vseeno vpraša za shranjevanje, kliknite <b>Prekliči</b>.</p>';
}
$pIskanjePriimek = $pPristop >= 4
	? '<li>Preverite bolnišnico in vpišite matično številko ali priimek. Potrdite z gumbom ob izbranem polju.</li>'
	: '<li>Preverite bolnišnico, vpišite matično številko in potrdite.</li>';

$pSkupine = array(

// ------------------------------------------------------------------ status 4
array('naslov' => 'Admin', 'teme' => array(
	array('od' => 4, 'naslov' => 'Potrditev registracije in pravice uporabnika', 'html' => '
<ol>
<li>Odprite <b>Administracija</b> &gt; <b>Vertikal Menu</b> &gt; <b>uporabniki</b> in kliknite <b>izberi</b>.</li>
<li>Vpišite priimek ali pustite polje prazno za vse uporabnike. Kliknite <b>Submit</b>.</li>
<li>Pri uporabniku kliknite <b>uredi</b>.</li>
<li>Nastavite <b>upstatus</b>, <b>pristop</b> in <b>gdpr</b> ter kliknite <b>submit</b>.</li>
<li>Uporabnika poiščite znova in preverite spremembo.</li>
</ol>
<table>
<tr><th>Vrednost</th><th>upstatus</th><th>pristop</th><th>gdpr</th></tr>
<tr><td>0</td><td>izključen ali še nepotrjen</td><td>ni na seznamu pregledovalcev</td><td>velja nastavitev programa</td></tr>
<tr><td>1</td><td>pridruženi</td><td>na seznamu pregledovalcev</td><td>baza dostopna</td></tr>
<tr><td>2</td><td>član</td><td>shranjevanje v bazo</td><td>baza nedostopna</td></tr>
<tr><td>3</td><td>vodstvo</td><td>shranjevanje in iskanje</td><td></td></tr>
<tr><td>4</td><td>admin</td><td>tudi iskanje po priimku</td><td></td></tr>
</table>
<p>Nov uporabnik se registrira sam. Z <b>odstrani</b> ga trajno izbrišete. Če želite dostop le ustaviti, nastavite upstatus 0.</p>
<p>Nove pravice začnejo veljati, ko se uporabnik znova prijavi.</p>'),
	array('od' => 4, 'naslov' => 'Novo geslo za uporabnika', 'html' => '
<ol>
<li>Ob zahtevi za novo geslo preverite, ali jo je res poslal uporabnik.</li>
<li>Odprite <b>Administracija</b> &gt; <b>Vertikal Menu</b> &gt; <b>reset gesla</b> in kliknite <b>izberi uporabnika</b>.</li>
<li>Pri uporabniku kliknite <b>uredi</b>.</li>
<li>Vpišite začasno geslo (vsaj 8 znakov, med njimi številka in mala črka) in kliknite <b>submit</b>.</li>
<li>Geslo sporočite uporabniku in ga prosite, naj ga po prijavi spremeni.</li>
</ol>'),
	array('od' => 4, 'naslov' => 'Uporaba baze', 'html' => '
<p>Shranjevanje bolnikov in meniji <b>Statistika</b>, <b>Servis</b> in <b>Nastavitve</b> delujejo le, če je uporaba baze vključena.</p>
<ol>
<li>Odprite <b>Administracija</b> &gt; <b>Vertikal Menu</b> &gt; <b>Omejitve</b>, kliknite <b>izberi</b> in nato <b>Submit</b>.</li>
<li>Pri zapisu <b>gdpr</b> kliknite <b>uredi</b>.</li>
<li>Vpišite <b>nivo</b> in kliknite <b>submit</b>.</li>
</ol>
<table>
<tr><th>Nivo</th><th>Pomen</th></tr>
<tr><td>0</td><td>odloča nastavitev gdpr pri posameznem uporabniku (1 = dostopna)</td></tr>
<tr><td>1</td><td>baza je dostopna vsem</td></tr>
<tr><td>2</td><td>baza ni dostopna nikomur</td></tr>
</table>
<p>Zapis <b>gdpr</b> mora biti en sam, zato ne dodajajte drugega.</p>'),
	array('od' => 4, 'naslov' => 'Opravila, bolnišnice in drugi seznami', 'html' => '
<table>
<tr><th>Izbira v Administraciji</th><th>Kaj urejate</th></tr>
<tr><td>upravljanje z opravili</td><td>opravila in šifre, ki se ponudijo v evidenci dela</td></tr>
<tr><td>upravljanje sklepi</td><td>sklepe, ki se ponudijo v obrazcu</td></tr>
<tr><td>upravljanje bolnišnice</td><td>bolnišnice: 0 izključena, 1 vključena, 2 vključena s shranjevanjem v bazo</td></tr>
<tr><td>upravljanje pregledovalci</td><td>seznam pregledovalcev</td></tr>
<tr><td>upravljanje limiti</td><td>mejne vrednosti izvidov</td></tr>
<tr><td>upravljanje premedikacija</td><td>odmerke, koncentracije in navodila za otroško premedikacijo</td></tr>
</table>
<p>Kliknite <b>izberi</b> in <b>potrdi</b>, nato pri zapisu <b>edit</b> ali <b>odstrani</b>. Nov zapis dodate z <b>vlož</b>.</p>
<p><b>Iz tabele premedikacija program računa odmerke za otroke.</b> Vsako spremembo strokovno preverite in nato z nekaj težami preskusite izračun.</p>'),
	array('od' => 4, 'naslov' => 'Posegi v bazo', 'html' => '
<p>Možnosti <b>vnesi in poženi SQL</b>, <b>naredi bazo</b>, <b>naredi tabele</b> in <b>nedeljivi presledek</b> v <b>Vertikal Menu</b> posegajo neposredno v bazo. Uporabljajte jih le, če poznate posledice, in pred posegom naredite varnostno kopijo.</p>'),
)),

// ------------------------------------------------------------------ status 3
array('naslov' => 'Vodstvo', 'teme' => array(
	array('od' => 3, 'baza' => true, 'naslov' => 'Objava dežurstev', 'html' => '
<ol>
<li>Odprite <b>Servis</b> &gt; <b>naloži dežurstva</b>.</li>
<li>Izberite mesec in datoteko PDF, veliko največ 500 KB.</li>
<li>Če razpored za ta mesec že obstaja, tudi lanski, izberite <b>Zamenjaj</b>.</li>
<li>Kliknite <b>Naloži dežurstva</b> in počakajte na sporočilo, da je bila datoteka naložena.</li>
<li>Odprite <b>Dežurstva</b> in preverite objavljeni mesec.</li>
</ol>'),
	array('od' => 3, 'baza' => true, 'naslov' => 'Novo besedilo v Navodilih', 'html' => '
<ol>
<li>Odprite <b>Servis</b> &gt; <b>naloži besedilo</b>.</li>
<li>Vpišite naslov in izberite datoteko PDF, JPG, GIF ali PNG, veliko največ 2 MB.</li>
<li>Kliknite <b>Naloži besedilo</b>.</li>
<li>Odprite <b>Navodila</b> in preverite prikaz. Teme pri nalaganju ni mogoče izbrati. Če besedila ni pod pravo temo, se obrnite na admina.</li>
</ol>
<p>Možnost <b>Zamenjaj</b> prepiše datoteko z istim imenom, vendar v Navodila doda še en vnos.</p>'),
	array('od' => 3, 'baza' => true, 'naslov' => 'Pregledovalci, sklepi in mejne vrednosti', 'html' => '
<table>
<tr><th>Izbira v Nastavitvah</th><th>Kaj urejate</th></tr>
<tr><td>upravljanje z pregledovalci</td><td>zdravnike, ki se ponudijo na začetku pregleda (pregledovalciStatus 1 = prikazan, 0 = skrit)</td></tr>
<tr><td>pripravljeni sklepi</td><td>sklepe, ki se ponudijo v obrazcu</td></tr>
<tr><td>nastavitve mejnih vrednosti</td><td>spodnjo in zgornjo mejo za obarvanje izvidov</td></tr>
</table>
<ol>
<li>Kliknite <b>izberi</b>, izberite bolnišnico ali pustite polje prazno in kliknite <b>potrdi</b>.</li>
<li>Pri zapisu kliknite <b>edit</b>, popravite podatke in kliknite <b>potrdi</b>.</li>
<li>Nov zapis dodate z <b>vlož</b>. Izpolniti morate vsa polja.</li>
</ol>
<p><b>Klik na »odstrani« zapis izbriše takoj, brez vprašanja.</b> V programu ga ni mogoče obnoviti.</p>
<p>Spremembe veljajo za vse uporabnike, zato mejne vrednosti pred shranjevanjem strokovno preverite.</p>'),
	array('od' => 3, 'baza' => true, 'naslov' => 'Opravljeno delo zdravnikov', 'html' => '
<ol>
<li>Odprite <b>Pregled</b> &gt; <b>Statistika</b> &gt; <b>delo Zdravnika</b>.</li>
<li>Pri zdravniku kliknite <b>izberi</b>. Prikažejo se minute dela po dnevih.</li>
<li>Za izbrano obdobje nastavite datuma <b>od</b> in <b>do</b>, po želji izberite opravilo in kliknite <b>Submit</b>.</li>
<li>Posamezna opravila v dnevu vidite s klikom na <b>izberi</b> ob datumu.</li>
</ol>
<p>Na seznamu so samo zdravniki, ki so v profil vpisali številko zdravnika.</p>'),
)),

// ------------------------------------------------------------------ status 2
array('naslov' => 'Član', 'teme' => array(
	array('od' => 2, 'baza' => true, 'naslov' => 'Statistika', 'html' => '
<ol>
<li>Kliknite <b>Pregled</b> in nato <b>Statistika</b>.</li>
<li>Izberite kazalnik, na primer preglede po zdravnikih, ASA, starost ali hb.</li>
<li>Najprej se prikažejo vsi shranjeni pregledi. Za izbrano obdobje nastavite datuma <b>od</b> in <b>do</b> ter kliknite <b>Submit</b>.</li>
<li>Na seznam kazalnikov se vrnete s klikom na <b>Nazaj</b>.</li>
</ol>'),
)),

// ------------------------------------------------------------------ prijavljeni (0, 1)
array('naslov' => $pStatus >= 1 ? 'Dežurstva, delo in profil' : 'Profil', 'teme' => array(
	array('od' => 1, 'naslov' => 'Dežurstva', 'html' => '
<p>Kliknite <b>Dežurstva</b> in izberite mesec. Razpored se odpre kot PDF.</p>'),
	array('od' => 1, 'naslov' => 'Vpis opravljenega dela', 'html' => '
<p>Pred prvim vpisom v <b>Moj profil</b> vpišite svojo številko zdravnika in kliknite <b>pošli</b>. Brez nje evidenca dela ne deluje.</p>
<ol>
<li>Kliknite <b>Delo</b> in nato <b>Vpis</b>.</li>
<li>Vpišite datum opravila.</li>
<li>Opravilo izberite s spustnega seznama. Če ga samo vtipkate, se ne shrani šifra opravila.</li>
<li>Vpišite trajanje v minutah in kliknite <b>Submit</b>.</li>
<li>Počakajte na sporočilo <b>Opravilo vpisano v bazo</b>.</li>
</ol>'),
	array('od' => 1, 'naslov' => 'Ogled in popravek opravljenega dela', 'html' => '
<ol>
<li>Kliknite <b>Delo</b> in nato <b>ogled</b>.</li>
<li>Kliknite <b>izberi datum</b>, nastavite datum in kliknite <b>potrdi</b>. Izpišejo se vaša opravila in skupni čas za ta dan.</li>
<li>Za popravek kliknite <b>edit</b>, spremenite datum ali čas in kliknite <b>potrdi</b>.</li>
<li>Za izbris kliknite <b>odstrani</b> in potrdite.</li>
</ol>
<p>Če ste izbrali napačno opravilo, vnos odstranite in ga vpišite znova, ker se pri popravku šifra opravila ne spremeni.</p>'),
	array('od' => 0, 'naslov' => 'Moj profil in odjava', 'html' => '
<p>V <b>Moj profil</b> vidite svoje podatke, status in pristop. Tu spremenite geslo ali uporabniško ime in vpišete številko zdravnika.</p>
<p>Po končanem delu kliknite <b>Odjava</b>. Po 10 minutah nedejavnosti se morate prijaviti znova.</p>'),
)),

// ------------------------------------------------------------------ za vse
array('naslov' => 'Za vse uporabnike', 'teme' => array(
	array('od' => -1, 'do' => -1, 'naslov' => 'Registracija', 'html' => '
<ol>
<li>Kliknite <b>Prijava</b> in nato <b>Registracija</b>.</li>
<li>Izberite bolnišnico ter vpišite ime, priimek in e-poštni naslov. Številka zdravnika ni obvezna, potrebujete pa jo za evidenco dela.</li>
<li>Vpišite uporabniško ime (<b>uname</b>).</li>
<li>Vpišite in ponovite geslo. Imeti mora vsaj 8 znakov, med njimi številko in malo črko.</li>
<li>Kliknite <b>Sign Up</b>.</li>
</ol>
<p>Dokler admin registracije ne potrdi, v meniju ne vidite dežurstev in evidence dela.</p>'),
	array('od' => -1, 'do' => -1, 'naslov' => 'Prijava in pozabljeno geslo', 'html' => '
<p>V zgornji vrstici kliknite <b>Prijava</b> in nato še zeleni gumb <b>Prijava</b>. Vpišite uporabniško ime in geslo ter kliknite <b>Login</b>. Po preveč napačnih poskusih je prijava zaklenjena 15 minut.</p>
<p>Če ste geslo pozabili, kliknite <b>Prijava</b> in nato <b>Pozabljeno geslo</b>, vpišite e-poštni naslov iz registracije in kliknite <b>Pošlji zahtevo</b>. Novo geslo vam pošlje administrator.</p>'),
	array('od' => -1, 'naslov' => 'Pregled bolnika: izpolnjevanje', 'html' => '
<ol>
<li>Kliknite <b>Pregled</b> in nato <b>Pregled bolnika</b>.</li>
<li>Izberite bolnišnico in zdravnika ter kliknite <b>Naprej</b>.</li>
<li><b>Pred vsakim novim bolnikom kliknite »Nov bolnik«.</b> Sicer lahko ob shranjevanju prepišete zapis prejšnjega bolnika.</li>
<li>Vpišite ime, priimek, datum rojstva in matično številko ter kliknite <b>Naprej</b>.</li>
<li>Izpolnite obvezna polja: oddelek, operativna diagnoza, načrtovana operacija, teža, višina, opiati, izvidi in opombe ter sklep.</li>
<li>Višino vpišite v metrih, na primer 1,75. BMI in starost se izračunata sama.</li>
<li>Vpišite laboratorijske izvide. Vrednosti zunaj nastavljenih mej se obarvajo rdeče.</li>
<li>Vpišite ASA (1 do 5), Mallampati (1 do 4) in alergije. Pri alergijah je vnaprej vpisano »ni znano«.</li>
<li>Pri teži pod 45 kg se po vpisu teže in višine pojavi <b>premedikacija otroka</b>. Izbira zdravila izpolni polje <b>Pred op.</b> in navodila. Odmerek vedno preverite.</li>
</ol>'),
	array('od' => -1, 'naslov' => $pLahkoShrani ? 'Pregled bolnika: tiskanje in shranjevanje' : 'Pregled bolnika: tiskanje', 'html' => '
<ol>
<li>Kliknite <b>predogled</b> in preverite podatke. Popravite jih s klikom na <b>nazaj</b>.</li>
<li>Izberite <b>natisni</b>, <b>naredi PDF</b> ali <b>prenos</b> (besedilo pregleda za kopiranje).</li>
' . $pShrani . '
<li>Ob koncu dela kliknite <b>RESET</b>, da na računalniku ne ostanejo podatki bolnika.</li>
</ol>' . $pShraniOpomba . '
<p>Gumb <b>pomoč</b> v obrazcu pregleda pokaže pot do bolnišnične mape za shranjevanje PDF.</p>'),
	array('od' => -1, 'pristop' => 3, 'baza' => true, 'naslov' => 'Pregled bolnika: iskanje v bazi', 'html' => '
<ol>
<li>V pregledu bolnika najprej kliknite <b>Nov bolnik</b> in nato <b>najdi</b>.</li>
' . $pIskanjePriimek . '
<li>V seznamu kliknite želeni pregled. Podatki se prenesejo v obrazec.</li>
</ol>
<p>Če najdeni pregled spremenite in shranite, nastane nov zapis. Prvotni ostane nespremenjen. To velja le, če ste pred iskanjem kliknili <b>Nov bolnik</b>.</p>'),
	array('od' => -1, 'naslov' => 'Navodila in InterEvropa', 'html' => '
<p>V razdelku <b>Navodila</b> izberite temo in nato besedilo. V razdelku <b>InterEvropa</b> izberite leto. Odpre se preglednica Google z razporedom in dopusti.</p>
<p>Na začetno stran se vrnete s klikom na <b>Domov</b>.</p>'),
	array('od' => -1, 'naslov' => 'Otroška premedikacija', 'html' => '
<p><b>Pripomoček je namenjen zdravstvenemu osebju. Izračunani odmerek pred uporabo vedno preverite.</b></p>
<ol>
<li>Odprite <b>Navodila</b> &gt; <b>premedikacija</b> &gt; <b>otroška premedikacija</b>.</li>
<li>Najprej vpišite otrokovo težo v kilogramih. Polje ima vnaprej vpisano vrednost 2 kg, zato jo vedno zamenjajte. Decimalke pišite s piko, na primer 12.5.</li>
<li>Izberite midazolam, dexmedetomidin ali ketamin. Izpišejo se odmerek, količina v ml in navodila.</li>
<li>Drsnik <b>Sprememba doze</b> pustite na 1 za običajni odmerek. Vrednost 0,5 odmerek prepolovi, 2 ga podvoji.</li>
<li>Po vsaki spremembi preverite, ali se je izpis osvežil. Ob sporočilu <b>za to težo ni navodil</b> na zaslonu ostane prejšnji izpis, ki ga ne uporabite.</li>
</ol>'),
)),
);
?>
<style>
#pomoc { max-width: 760px; margin: 0 auto; padding: 10px 20px 60px 20px; line-height: 1.5; box-sizing: border-box; color: #15231E; }
#pomoc h1 { margin: 10px 0; }
#pomoc h2 { margin: 28px 0 8px 0; font-size: 130%; }
#pomoc .stanje { background: #E1EEE9; border-left: 5px solid #0F6E5C; padding: 10px 14px; }
#pomoc .stanje p { margin: 2px 0; }
#pomoc details { border: 1px solid #D3DED8; border-radius: 8px; margin: 8px 0; padding: 0 14px; }
#pomoc summary { cursor: pointer; font-weight: bold; padding: 10px 0; }
#pomoc li { margin: 5px 0; }
#pomoc table { border-collapse: collapse; margin: 10px 0; }
#pomoc th, #pomoc td { border: 1px solid #D3DED8; padding: 6px 10px; text-align: left; vertical-align: top; }
#pomoc th { background: #E1EEE9; }
#pomoc .gumbi { margin: 14px 0; }
#pomoc .gumbi button { background: #0F6E5C; color: #fff; border: 0; border-radius: 6px; padding: 10px 14px; margin: 0 6px 6px 0; font-size: 100%; cursor: pointer; }
#pomoc .gumbi button:hover { background: #0A4F42; }
@media screen and (max-width: 768px) {
	#pomoc { padding: 10px 12px 40px 12px; }
	#pomoc details { overflow-x: auto; }
	#pomoc th, #pomoc td { padding: 5px 6px; font-size: 90%; }
}
@media print {
	body { height: auto !important; }
	.topnav, #pomoc .gumbi { display: none !important; }
	#pomoc { max-width: none; padding: 0; }
	#pomoc details { border: 0; padding: 0; }
	#pomoc summary { list-style: none; break-after: avoid; }
	#pomoc h2 { break-after: avoid; }
	#pomoc li, #pomoc tr { break-inside: avoid; }
}
</style>
<div id="pomoc">
<h1>Pomoč</h1>
<div class="stanje">
<?php if ($pPrijavljen) { ?>
	<p>Vaš status: <b><?php echo htmlspecialchars($pStatus . (isset($pStatusi[$pStatus]) ? ' – ' . $pStatusi[$pStatus] : '')); ?></b></p>
	<p>Vaš pristop: <b><?php echo htmlspecialchars($pPristop . (isset($pPristopi[$pPristop]) ? ' – ' . $pPristopi[$pPristop] : '')); ?></b></p>
<?php if (!$pBaza && $pStatus >= 2) { ?>
	<p>Uporaba baze je za vas izključena, zato v meniju ni vseh možnosti vašega statusa. Vključi jo admin.</p>
<?php } ?>
<?php } elseif ($pSejaPotekla) { ?>
	<p><b>Seja je potekla.</b> Prikazana je pomoč za neprijavljene. Za pomoč za svoj status se prijavite znova.</p>
<?php } else { ?>
	<p><b>Niste prijavljeni.</b> Po prijavi se prikaže pomoč za vaš status.</p>
<?php } ?>
</div>
<div class="gumbi">
	<button type="button" onclick="pomocVse(true)">Odpri vse</button>
	<button type="button" onclick="pomocVse(false)">Zapri vse</button>
	<button type="button" onclick="window.print()">Natisni</button>
</div>
<?php
$pPrva = true; // teme najvišje vidne skupine so odprte
foreach ($pSkupine as $pSkupina) {
	$pVidne = array_filter($pSkupina['teme'], function ($t) use ($pStatus, $pPristop, $pBaza) {
		return $pStatus >= $t['od'] && (!isset($t['do']) || $pStatus <= $t['do'])
			&& $pPristop >= ($t['pristop'] ?? 0) && ($pBaza || empty($t['baza']));
	});
	if (count($pVidne) === 0) { continue; }
	echo '<h2>' . htmlspecialchars($pSkupina['naslov']) . "</h2>\n";
	foreach ($pVidne as $pTema) {
		echo '<details' . ($pPrva ? ' open' : '') . '><summary>' . htmlspecialchars($pTema['naslov']) . '</summary>' . $pTema['html'] . "\n</details>\n";
	}
	$pPrva = false;
}
$pUname = $pPrijavljen ? (string)($_SESSION['uname'] ?? '') : '';
?>
</div>
<script>
document.getElementById("uname").textContent = <?php echo json_encode($pPrijavljen ? 'prijavljen je: ' . html_entity_decode($pUname, ENT_QUOTES, 'UTF-8') : 'niste prijavljeni', JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;
<?php if ($pPrijavljen) { ?>
document.getElementById("prij").textContent = "Odjava";
<?php } ?>
function pomocVse(odpri) {
	document.querySelectorAll('#pomoc details').forEach(function (d) { d.open = odpri; });
}
// natisnejo se vse teme, tudi zaprte; po tiskanju se vrne prejšnje stanje
window.addEventListener('beforeprint', function () {
	document.querySelectorAll('#pomoc details').forEach(function (d) { d.dataset.prej = d.open ? '1' : ''; d.open = true; });
});
window.addEventListener('afterprint', function () {
	document.querySelectorAll('#pomoc details').forEach(function (d) { d.open = d.dataset.prej === '1'; });
});
</script>
<?php require_once('sabloni/vkladane/zapati.php'); ?>
