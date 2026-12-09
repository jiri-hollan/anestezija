<?php
 $this->servername = $_SERVER['SERVER_NAME'];	  
      $this->username = "xxxxxx";
      $this->password = "xxxxxxxx";
      $this->dbname = "xxxxxxxx";
          if ( $_SERVER['SERVER_NAME']=="localhost") {
              $this->username = "root";
              $this->password = "";
              $this->dbname = "navodila";
            }
?>