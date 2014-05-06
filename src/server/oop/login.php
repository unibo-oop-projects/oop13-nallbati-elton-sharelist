<?php
/*
 * Login al servizio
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
	// Se non ricevo le variabili POST: username e password
	if (empty($_POST['username']) || empty($_POST['password'])) {
        // Prepro la risposta al client con un'insuccesso
        $response["success"] = 0;
        $response["message"] = "Inserire tutti i dati, prego!";
		// uccido la pagina e non eseguo nessun altro codice
        die(json_encode($response));
    }
	// Verifico se la variabile username è in formato email corretto
	if (!preg_match("/([\w\-]+\@[\w\-]+\.[\w\-]+)/",$_POST['username'])){
		// Prepro la risposta al client con un'insuccesso
	 	$response["success"] = 0;
     	$response["message"] = "Formato email inserito errato!";
		// uccido la pagina e non eseguo nessun altro codice
     	die(json_encode($response));
	}
	// Preparo query
  	$loginUsername=$_POST['username'];
  	$password=$_POST['password'];
  	mysql_select_db($database_oop, $oop);
  	$LoginRS__query=sprintf("SELECT username, password FROM users WHERE username=%s AND password=%s",
    GetSQLValueString($loginUsername, "text"), GetSQLValueString($password, "text")); 
   	// Realizzo query
  	$LoginRS = mysql_query($LoginRS__query, $oop) or die(mysql_error());
  	$loginFoundUser = mysql_num_rows($LoginRS);
	
  	if ($loginFoundUser) {
		// Prepro la risposta al client con un successo
		$response["success"] = 1;
    	$response["message"] = "Login efettuato con successo.";
		// uccido la pagina e non eseguo nessun altro codice
    	die(json_encode($response));
  	} else {
		// Prepro la risposta al client con un'insuccesso
		$response["success"] = 0;
        $response["message"] = "Username o Password non valida, riprovare prego!";
		// uccido la pagina e non eseguo nessun altro codice
        die(json_encode($response));
  	}
}
?>