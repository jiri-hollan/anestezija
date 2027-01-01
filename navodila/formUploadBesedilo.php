<?php
require_once __DIR__ . '/../skupne/zascita.php'; // samo vodstvo in admin (upstatus 3 ali 4)
zahtevajUpstatus(3);
require_once 'sabloni/vkladane/zahlavi.php';
require_once('../skupne/home.php');
echo '<a id="buttonDomov" href="' . $home . '" >Domov</a>';
?>
<h1> Nalaganje besedila </h1>
<h2>
<form action="uploadBesedilo.php" method="post" enctype="multipart/form-data">
	<?php
	//"$_GETrazpored" določi, kam se pdf naloži	
	echo '<input type="hidden" name="direktorij" id="direktorij" value="' . $_GET["direktorij"] . '" readonly>';
	?>
  <label for="besediloNaslov">Naslov besedila: </label><br>
  <input type="text" name="naslov" id="besediloNaslov" value="" placeholder="smiselni naslov"  required><br>
  <label for="tematika">Tema (izberi obstoječo ali vpiši novo): </label><br>
  <input type="text" name="tematika" id="tematika" list="teme" value="" placeholder="tema" maxlength="30" pattern="[\p{L}\p{N} .,\-]+" title="Dovoljene so črke, številke, presledek, pika, vejica in vezaj" autocomplete="off" required><br>
  <datalist id="teme">
	<?php
	// teme, ki so že v Navodilih
	require_once '../skupne/database.php';
	$baza = new Database();
	$teme = array_unique(array_column((array)$baza->vyber('besedilaNovaTbl', array('tematika'), array('')), 'tematika'));
	foreach ($teme as $tema) {
		if (trim((string)$tema) !== '') {
			echo '<option value="' . htmlspecialchars((string)$tema, ENT_QUOTES, 'UTF-8', false) . '">';
		}
	}
	?>
  </datalist>
  <br>Izberi pdf ali slikovno datoteko za naložiti:<br>
  <input type="hidden" name="nameTable" id="nameTable" value="besedilaNovaTbl">
  <input type="file" name="fileToUpload" id="fileToUpload" required><br>
  <input type="radio" id="zamenjaj" name="obstojeca" value=1>
  <label for="zamenjaj">Zamenjaj</label><br>
  <input type="radio" id="pusti" name="obstojeca" value=0>
  <label for="pusti">Pusti obstoječo</label><br>
  <input type="submit" value="Naloži besedilo" name="submit">
</form>
</h2>
<?php
require_once '../skupne/sabloni/zapati.php';
?>