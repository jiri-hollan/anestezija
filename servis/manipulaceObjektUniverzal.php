<?php
require_once __DIR__ . '/../skupne/zascita.php'; // samo vodstvo in admin (upstatus 3 ali 4)
zahtevajUpstatus(3);
// ta stran sme delati samo s temi tabelami in akcijami
foreach (array($_GET, $_POST) as $vhod) {
	if (isset($vhod["tabulka"]) && !in_array($vhod["tabulka"], array("pregledovalciTbl", "sklepiTbl", "limitiTbl", "opravilaTbl"), true)) {
		exit('Neznana tabela.');
	}
	if (isset($vhod["akce"]) && !in_array($vhod["akce"], array("vyber", "vloz", "edit", "uredi", "odstrani"), true)) {
		exit('Neznana akcija.');
	}
}
  require_once('../skupne/seznamBolnisnic.php');
 require_once('sabloni/vkladane/zahlavi.php');
/* V tom failu so funkcije za spreminjanje tabele databaze*/
 require_once('sabloni/formBaze.php');
 require_once '../skupne/database.php';

/*********** akce pride iz neke od "manipulace____.js" ****************/
if (isset($_REQUEST["zaUrejat"])) {
	  $zaUrejat = new Test_input($_REQUEST["zaUrejat"]);
	  $zaUrejat = $zaUrejat->get_test();
//var_dump($zaUrejat);
		if($zaUrejat==""){
			$zaUrejat=[];
		}else{
			  $zaUrejat=(explode(',',$zaUrejat));
//var_dump($zaUrejat);
		}
	}else{
		$zaUrejat=[];
	}
if (isset($_REQUEST["akce"])) {
	  $akce = new Test_input($_REQUEST["akce"]);
	  $akce = $akce->get_test();
  if (isset($_REQUEST["bolnisnica"])){
	  $bolnisnica = new Test_input($_REQUEST['bolnisnica']); 
      $bolnisnica = $bolnisnica->get_test();
	  
  }else {
	 $bolnisnica = "";   
  }
  //______________________________________________________
 /*  if (isset($_REQUEST["datumVpisa"])){
	  $datumOpravila = new Test_input($_REQUEST['datumVpisa']); 
      $datumOpravila = $datumOpravila->get_test();
	  
  }else {
	 $datumOpravila = "";   
  }*/
  //------------------------------------------------------
 if (isset($tabulka)){
	  $tabulka= $tabulka; 
  }else if (isset($_REQUEST["tabulka"])){
	  $tabulka= new Test_input($_REQUEST["tabulka"]);
	  $tabulka = $tabulka->get_test();
  }else {
	  echo "ni tabulke v post";
  }
  //var_dump($akce);
    echo strtoupper($akce) .': ';
  echo strtoupper($bolnisnica) .'<br>';
 
  new $akce($bolnisnica, $tabulka);

	  
}//od if
//_________________________________
 
 	class Test_input {
	public $test;	
  function __construct($test) {
	//parent::__construct($test);
   $test = trim($test);
  $test = stripslashes($test);
  $this->test = htmlspecialchars($test);
  }//od construct
  function get_test() {
    return $this->test;
  }  
}//od class Test_input

//____________________________________________________________________________________________
 
 ?>
<?php 
 class DostopPost{
  public $datumOpravila;		 
  public $bolnisnica;		
  public $tabulka;
  public $dataPreg;  
  function __construct($bolnisnica="", $tabulka="",$datumOpravila="") {
	    $bolnisnica=strtolower($bolnisnica); 
        $bolnisnica=ucfirst($bolnisnica); 
	    $this->bolnisnica = $bolnisnica;
        $this->tabulka = $tabulka; 
		//$this->datumOpravila = $datumOpravila;
		 switch($this->tabulka){
	  case "pregledovalciTbl":
	  $this->dataPreg= '["bolnisnica", "ime", "priimek", "pregledovalciStatus"]';
	  break;
	  case "sklepiTbl":
	  $this->dataPreg= '["bolnisnica", "sklep", "sklepiStatus"]';
	  break;
	  
	  case "limitiTbl":
	  $this->dataPreg= '["bolnisnica", "skupina", "ime", "min", "max"]';
	  break;
	  
	   case "opravilaTbl":
	  $this->dataPreg= '[ "opravilo", "sifraOpravila"]';
	  break;
	  
	  default:
	  echo "tabulka ni določena";
  }
		
  } //od construct
}//od class dostopPost
//____________________________________________________________________________________________
	class Uredi extends DostopPost{
  public $datumOpravila;	
  public $id;
  public $ime;
  public $priimek;
  public $podminka; 
  public $dataPreg;  
  //public $status; 
  public function __construct($bolnisnica, $tabulka) {
	parent::__construct($bolnisnica, $tabulka);	
	echo "case uredi <br>";
print_r($_POST);
echo "<br>";
    $id= new test_input($_POST["id"]);
	$this->id = $id->get_test();
	$data=array();
 function array_push_assoc($data, $key, $value){
   $data[$key] = $value;
   return $data;
}
foreach (json_decode($this->dataPreg) as $key) {
 //echo "$key <br>";
    $value= new Test_input($_REQUEST[$key]); 
	$value= $value->get_test();	
    $data =array_push_assoc($data, $key, $value);
}

	
	
    $this->podminka = array("id"=>$this->id);
	//$this->data = array("bolnisnica"=>$this->bolnisnica, "ime"=>$this->ime, "priimek"=>$this->priimek, "status"=>$this->status);
	    $this->data = $data;
    	$aktualizuj = new database();
		$aktualizovano=$aktualizuj->aktualizuj($this->tabulka,$this->data,$this->podminka);
}
}// od class uredi
//_____________________________________________________________________________________

	class Vyber extends DostopPost{
  public $stolpci;
  public $bolnisnica; 
  public $tabulka;
  public $poradi;
  public $podminka;
  function __construct($bolnisnica, $tabulka, $stolpci=["*"], $poradi=NULL) {
	parent::__construct($bolnisnica, $tabulka);
    $this->stolpci = $stolpci;	
	//echo "v class vyber";
	if ($this->bolnisnica == "") {
	$this->podminka = NULL;
   } else {
    $this->podminka = array("bolnisnica"=>$this->bolnisnica);
   }//od else
   $this->poradi=$poradi;
   $this->tabulka=$tabulka;
$vyber = new database();
$vybrano=$vyber->vyber($this->tabulka, $this->stolpci, $this->podminka, $this->poradi );
echo "<br>";
if(count($vybrano)>0){	
	
foreach(new TableRows(new RecursiveArrayIterator($vybrano)) as $k=>$v) {
        echo $v;

}//od foreach
}//od if(cout)
else{
echo "Za izbrano bolnisnico ni zapisa v bazi";	
}//od else
}//od vyberFunction  
}//od class vyber

//________________________________________________________________________________________	
class Vloz extends DostopPost {
	public $tabulka;
	public $data;
	public $dataPreg;
	function __construct($bolnisnica, $tabulka) {
	parent::__construct($bolnisnica, $tabulka);
	  echo $tabulka;
	  $this->tabulka = $tabulka;
	  $data=array();
	function array_push_assoc($data, $key, $value){
	  $data[$key] = $value;
	  return $data;
	}
foreach (json_decode($this->dataPreg) as $key) {
//echo "$key <br>";
    $value= new Test_input($_REQUEST[$key]); 
	$value= $value->get_test();	
    $data =array_push_assoc($data, $key, $value);
}
     $this->data = $data;
     $vloz = new database();
     $vlozeno=$vloz->vloz($this->tabulka,$this->data);
    //echo $vlozeno[1];
     echo "<br>";
     print_r($vlozeno);
     echo "<br>";
     echo count($vlozeno);
     echo "<br>";	 
  }	    
}// od class Vloz

//-------------------------iterator-----------------------------------------------------
class TableRows extends RecursiveIteratorIterator {
	public $tabulka;
    function __construct($vybrano) {
//echo $_REQUEST["tabulka"];
	$this->tabulka=$_REQUEST["tabulka"];
	echo "<table id='osebe' style='border: solid 1px black;'>";
	$glave=(array_keys($vybrano[0]));
	echo '<tr>';
	foreach ($glave as $value) {
		echo "<th>$value </th>";
	}
	echo '</tr>';

	parent::__construct($vybrano, self::LEAVES_ONLY);
    }
    function current():mixed { 
		 return "<td  >"  . parent::current() . "</td>";
    }
    function beginChildren():void {
        echo "<tr>";
    }
    function endChildren():void {
        echo "<td class='urediCls' onclick=" . '"izborFunction('. "'edit','". "$this->tabulka"."'".')"'.'"' . ">edit</td>
		<td class='odstraniCls' onclick=" . '"izborFunction('. "'odstrani','". "$this->tabulka"."'".')"'.'"' . ">odstrani</td>
		
		</tr>" . "\n";
    }
	
} // od class TableRows

//____________________________________________________________________________________________________

    class Edit {
	public $id;	
	public $tabulka;
	 function __construct($tabulka, $id) {
    $id = new test_input($_GET["id"]);
	$this->id = $id->get_test();
//echo "id uporabnika= " .  $id;
	$tabulka = new test_input($_GET["tabulka"]);
	 $this->tabulka = $tabulka->get_test();	 
	 $podminka = array("id"=>$this->id);	
	 $stolpci=["*"];
	 $vyber = new database();
	 $vybrano=$vyber->vyber($this->tabulka, $stolpci, $podminka );
//echo "število izbranih zapisov= " . count($vybrano);
     $dolzina=count($vybrano);
     echo "<form  method='post'>";
     for ($i = 0; $i < $dolzina; $i++) {
       foreach ($vybrano[$i] as $key => $value) {
// echo "$key: $value\n";
	   echo " $key:<br> <input id=$key name=$key value='".$value."'></input><br>";
      }//od foreach	 
	 echo "<input type='hidden' name='akce' value='uredi'></input><button class='submit' type='submit'>potrdi</button><button type='reset'>reset</button> ";
     echo "</form>";
       }//od for	
	 }//od construct	
	}//od class edit
//________________________________________________________________________________________________

    class odstrani {
	public $id;	
	public $tabulka;
	 function __construct($tabulka, $id) {		 
	 $tabulka = new test_input($_GET["tabulka"]);
	 $this->tabulka = $tabulka->get_test();
     $id = new test_input($_GET["id"]);
	 $this->id = $id->get_test();
	// echo "id uporabnika= " .  $id;
	 echo "<br>";
	 $stolpci=["*"];	 
	 $podminka = array("id"=>$this->id);
	 $odstrani = new database();
    $najdeno=$odstrani->vyber($this->tabulka, $stolpci, $podminka );
	print_r($najdeno);
	$odstranjeno=$odstrani->odstrani($this->tabulka, $podminka );
	echo 'Odstranjen je bil '.$odstranjeno.' uporabnik';
	 }//od construct
	 }//od class odstrani
	 
/**************************************** 
tabulka pride od nastavitveMenu.php
***************************************/
if (isset($_REQUEST["tabulka"])){
	  echo '<script src="js/univerzalObjekt.js?'.time().'"></script>';

}
?>
<!--zapati-->
</body>
</html>	