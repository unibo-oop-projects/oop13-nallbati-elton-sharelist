<?php
/*
 * Registrazione al servizio
 * 
 * @author Elton Nallbati
 * @version 1.0
 */
require_once('../Connections/oop.php');

if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  if (PHP_VERSION < 6) {
    $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
  }

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? doubleval($theValue) : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}
// Se ricevo variabili di tipo POST
if (!empty($_POST)) {
	// Se non ricevo le variabili POST: username, password, name, surname
	if (empty($_POST['username']) || empty($_POST['password']) || empty($_POST['name']) || empty($_POST['surname'])) {
        // Prepro la risposta al client con un'insuccesso
        $response["success"] = 0;
        $response["message"] = "Inserire tutti i dati, prego!";
        // uccido la pagina e non eseguo nessun altro codice
        die(json_encode($response));
    }
	// Verifico se la variabile username è in formato email corretto
	$colname_esiste = "-1";
	if (isset($_POST['username'])){
  		$colname_esiste = $_POST['username'];
	}
	if (!preg_match("/([\w\-]+\@[\w\-]+\.[\w\-]+)/",$colname_esiste)){
		// Prepro la risposta al client con un'insuccesso
	 	$response["success"] = 0;
     	$response["message"] = "Formato email inserito errato!";
		// uccido la pagina e non eseguo nessun altro codice
     	die(json_encode($response));
	}
	// Prima di registrare il nuovo utente, verifico se username è già esistente
	mysql_select_db($database_oop, $oop);
	$query_esiste = sprintf("SELECT * FROM users WHERE username = %s", GetSQLValueString($colname_esiste, "text"));
	$esiste = mysql_query($query_esiste, $oop) or die(mysql_error());
	$row_esiste = mysql_fetch_assoc($esiste);
	$totalRows_esiste = mysql_num_rows($esiste);
	// Se username esiste già in database
	if ($totalRows_esiste) {
		// Prepro la risposta al client con un'insuccesso
        $response["success"] = 0;
        $response["message"] = "Spiacente, username non disponibile!";
		// uccido la pagina e non eseguo nessun altro codice
        die(json_encode($response));
    }
	// Utente nuovo, quindi proseguo con la registrazione
  	$insertSQL = sprintf("INSERT INTO users (username, password, name, surname) VALUES (%s, %s, %s, %s)",
                 	GetSQLValueString($_POST['username'], "text"),
                    GetSQLValueString($_POST['password'], "text"),
					GetSQLValueString($_POST['name'], "text"),
                    GetSQLValueString($_POST['surname'], "text"));
  	mysql_select_db($database_oop, $oop);
  	$Result1 = mysql_query($insertSQL, $oop) or die(mysql_error());
  	// Prepro la risposta al client con un successo
    $response["success"] = 1;
    $response["message"] = "Registrazione avvenuta con successo. Adesso puoi effettuare il Login.";
	// uccido la pagina e non eseguo nessun altro codice
    echo json_encode($response);
}
?>
