<?php
require_once __DIR__ . '/../skupne/zascita.php'; // samo prijavljen admin (upstatus 4)
zahtevajAdmina();
require_once '../skupne/sabloni/zahlavi.php';
$nazaj="../admin1/vertikalMenu.php";
?>

<h2>kompetence uporabnikov</h2>
<button onclick="izborFunction('vyber')">izberi</button>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
 <input type="hidden" id="akceId" name="akce" value="">
 <input type="hidden" id="nazaj" name="nazaj" value="<?php echo $nazaj;?>">
 <p id="demo"></p>
 <p id="posli"></p><!--submit prek JS -->
</form>
 <br>
<p id="demo3"></p>
<?php
/* V tom failu so funkcije za spreminjanje tabele databaze*/
require_once '../skupne/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $akce = test_input($_POST["akce"]);
  $priimek = test_input($_POST["priimek"]);

  echo strtoupper($akce) .': ';
  echo strtoupper($priimek) .'<br>';
  
switch ($akce) {
 case "vyber":
   // echo "to je vyber.<br>";
   if ($priimek == "") {
	$podminka = NULL;
} else {
    $podminka = array("priimek"=>$priimek);
}
    vyberFunction($podminka);
  break; 	 
case "vloz":
     echo "ni dovoljeno";
   break; 
case "uredi":
    $tabulka="uporabnikiTbl";
    $id=test_input($_POST["id"]);
    //$email=test_input($_POST["email"]);
    //$uname=test_input($_POST["uname"]);	
    $bolnisnica = test_input($_POST["bolnisnica"]);	
    $ime = test_input($_POST["ime"]);
	$priimek = test_input($_POST["priimek"]);
	$upstatus = test_input($_POST["upstatus"]);
	$pristop = test_input($_POST["pristop"]);
	$gdpr = test_input($_POST["gdpr"]);
	$stevilkaZdravnika = test_input($_POST["stevilkaZdravnika"]);	
	// upstatus, pristop in gdpr: shranijo se samo dovoljene vrednosti
	$napaka = "";
	foreach (array("upstatus"=>$upstatus, "pristop"=>$pristop, "gdpr"=>$gdpr) as $polje => $vrednost) {
		if (!jeDovoljenaVrednost($polje, $vrednost)) {
			$napaka .= "<br><b>Ni shranjeno:</b> $polje je lahko samo: " . implode('; ', dovoljeneVrednosti($polje)) . ".";
		}
	}
	if ($napaka != "") {
		echo $napaka;
		break;
	}
	$podminka = array("id"=>$id);
    $data= array("bolnisnica"=>$bolnisnica, "ime"=>$ime, "priimek"=>$priimek, "stevilkaZdravnika"=>$stevilkaZdravnika , "pristop"=>$pristop, "gdpr"=>$gdpr, "upstatus"=>$upstatus);	
	$aktualizuj = new database($tabulka,$data,$podminka);
	$aktualizovano=$aktualizuj->aktualizuj($tabulka,$data,$podminka);
   break;
default:
    echo "ni izvelo case";	
}//od switch 
}//od if

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["akce"])) {
  $akce = test_input($_GET["akce"]);
switch ($akce) {
case "uredi":
     $id = test_input($_GET["id"]);
	 echo "id uporabnika= " .  $id;
	 echo "<br>";
	// var_dump($id);
	// echo "<br>"; 
	 $podminka = array("id"=>$id);
     editFunction($podminka);
   break;
case "odstrani":
      $id = test_input($_GET["id"]);
	 echo "id uporabnika= " .  $id;
	echo "<br>";
    $podminka = array("id"=>$id);
	odstraniFunction($podminka);
    // odstraniFunction();
    break;	
 default:
    echo "ni izvelo get case"; 
  }//od switch	  
}//od if

// edine dovoljene vrednosti polj upstatus, pristop in gdpr
function dovoljeneVrednosti($polje){
	switch ($polje) {
	case "upstatus":
		return array('0'=>'0 izključen', '1'=>'1 pridruženi', '2'=>'2 član', '3'=>'3 vodstvo', '4'=>'4 admin');
	case "pristop":
		return array('0'=>'0 ni na seznamu pregledovalcev', '1'=>'1 na seznamu', '2'=>'2 vlaganje v bazo', '3'=>'3 pogled v bazo', '4'=>'4 razširjeni pogled v bazo');
	case "gdpr":
		return array('0'=>'0 prevzame nastavitev programa', '1'=>'1 baza vedno dostopna', '2'=>'2 baza nedostopna');
	}
	return array();
}//od dovoljeneVrednosti

function jeDovoljenaVrednost($polje, $vrednost){
	return array_key_exists((string)$vrednost, dovoljeneVrednosti($polje));
}//od jeDovoljenaVrednost

function vyberFunction($podminka){
   $tabulka="uporabnikiTbl";
//$stolpci določi,kateri stolpci bodo prikazani
   $stolpci=["id", "email", "uname", "geslo", "bolnisnica", "ime", "priimek", "stevilkaZdravnika", "upstatus", "pristop", "gdpr"];
   $vyber = new database();
   $vybrano=$vyber->vyber($tabulka, $stolpci, $podminka );
//echo $vybrano[1];
//echo var_dump($vybrano);
   echo "<br>";
   echo count($vybrano);
//$dolzina=count($vybrano);
//echo $vybrano[1];
echo "<br>";
if(count($vybrano)>0){
  echo'<P><b>upstatus:</b> 0=izključen 1=pridruženi 2=član 3=vodstvo 4=admin</P>';
  echo'<P><b>pristop:</b>0=ni na seznamu pregledovalcev 1=na seznamu 2=vlaganje v bazo 3=pogled v bazo 4=razširjeni pogled v bazo</P>';
  echo'<P><b>GDPR:</b>0=prevzame nastavitev programa(0 ali 1) 1=baza vedno dostopna 2=baza nedostopna</P>';
  echo "<table id='osebe' style='border: solid 1px black;'>";
  echo "<tr class='glavaTable'><th>Id</th><th>e-mail</><th>uporabnik</th><th>geslo</th><th>bolnisnica</th><th>ime</th><th>priimek</th><th>stevilkaZdravnika</th><th>upstatus</th><th>pristop</th><th>GDPR</th></tr>";

class TableRows extends RecursiveIteratorIterator {
    function __construct($it) {
        parent::__construct($it, self::LEAVES_ONLY);
    }
    function current():mixed { 
		 return "<td  >"  . parent::current() . "</td>";
    }
    function beginChildren():void {
        echo "<tr>";
    }
    function endChildren():void {
		$a = 'onclick="' . "izborFunction('uredi')" . '"';
		$b = 'onclick="' . "izborFunction('odstrani')" . '"';
        echo "<td onclick=" . '"izborFunction('. "'uredi'".')"'.'"' . ">uredi</td>
		<td onclick=" . '"izborFunction('. "'odstrani'".')"'.'"' . ">odstrani</td>		
		</tr>" . "\n";
}//od endChildren
}// od class TableRows

foreach(new TableRows(new RecursiveArrayIterator($vybrano)) as $k=>$v) {
        echo $v;

}//od foreach
}//od if(cout)
else{
   echo "Za izbrano bolnisnico ni zapisa v bazi";	
}//od else
}//od vyberFunction  

function vlozFunction($data){
   $tabulka="uporabnikiTbl";
   $vloz = new database($tabulka,$data);
   $vlozeno=$vloz->vloz($tabulka,$data );
//echo $vlozeno[1];
   echo "<br>";
   echo var_dump($vlozeno);
   echo "<br>";
   echo count($vlozeno);
   echo "<br>";
}//od vlozFunction

function editFunction($podminka){
//	echo 'editFunction pošalje podatke v urediFunction';
   $tabulka="uporabnikiTbl";
   $stolpci=["*"];
   $vyber = new database($tabulka, $stolpci, $podminka );
   $vyber->vyber($tabulka, $stolpci, $podminka);
   $vybrano=$vyber->vyber($tabulka, $stolpci, $podminka );
//echo $vybrano[1];
//echo var_dump($vybrano);
   echo "<br>";
   echo "število izbranih zapisov= " . count($vybrano);
   $dolzina=count($vybrano);
//echo $vybrano[1];
   echo "<br>";
   echo "<form  method='post'>";
   for ($i = 0; $i < $dolzina; $i++) {
     foreach ($vybrano[$i] as $key => $value) {
	  // vrednost je v narekovajih, da se besedilo s presledkom (npr. ime bolnišnice) ne odreže
	  $prikaz = htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8', false);
      if($key=="id"){
		  echo " $key: <input name='$key' value='$prikaz' readonly>";
	  }
      if($key=="bolnisnica"||$key=="ime"||$key=="priimek"){
		  echo " $key: <input name='$key' value='$prikaz' style='background-color:ivory;'>";
	  }
      if($key=="stevilkaZdravnika"){
		  echo "<br>$key: <input name='$key' value='$prikaz'>";
	  }
	  // upstatus, pristop in gdpr se izberejo s seznama; če je v bazi nedovoljena vrednost, je treba izbrati novo
      if($key=="upstatus"||$key=="pristop"||$key=="gdpr"){
		  echo "<br>$key: <select name='$key' required>";
		  if (!jeDovoljenaVrednost($key, $value)) {
			  echo "<option value='' selected>izberi (zdaj: $prikaz)</option>";
		  }
		  foreach (dovoljeneVrednosti($key) as $dovoljena => $opis) {
			  $izbran = ((string)$dovoljena === (string)$value) ? ' selected' : '';
			  echo "<option value='$dovoljena'$izbran>$opis</option>";
		  }
		  echo "</select>";
	  }
}//od foreach
   echo "<input type='hidden' name='akce' value='uredi'></input><br><br><button type='submit'>submit</button><button type='reset'>reset</button> ";
   echo "</form>";
}//od for		
}//od editFunction

function odstraniFunction($podminka){
//odstrani zapis
	$tabulka="uporabnikiTbl";
	$odstrani = new database();
	$odstranjeno=$odstrani->odstrani($tabulka, $podminka );
	echo 'Odstranjen je bil '.$odstranjeno.' uporabnik';
}//od odstraniFunction
echo'
<script src="js/manipulaceUporabniki.js?'.time().'"></script>';
require_once '../skupne/sabloni/zapati.php';
?>