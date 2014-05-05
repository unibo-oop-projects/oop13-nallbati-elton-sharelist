<?php
/*
Our "config.inc.php" file connects to database every time we include or require
it within a php script.  Since we want this script to add a new user to our db,
we will be talking with our database, and therefore,
let's require the connection to happen:
*/
require_once('../Connections/oop.php'); ?>
<?php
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

//if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form")) {
if (!empty($_POST)) {
	//
	if (empty($_POST['username']) || empty($_POST['password']) || empty($_POST['username_new_person']) || empty($_POST['id_list']) || empty($_POST['list'])) {
        
        
        // Create some data that will be the JSON response 
        $response["success"] = 0;
        $response["message"] = "Inserire tutti i dati, prego!";
        
        //die will kill the page and not execute any code below, it will also
        //display the parameter... in this case the JSON data our Android
        //app will parse
        die(json_encode($response));
    }
	
	
	
	
$colname_access = "-1";
if (isset($_POST['username'])) {
  $colname_access = $_POST['username'];
}
$colname2_access = "-1";
if (isset($_POST['password'])) {
  $colname2_access = $_POST['password'];
}
mysql_select_db($database_oop, $oop);
$query_access = sprintf("SELECT * FROM users WHERE username = %s AND password = %s", GetSQLValueString($colname_access, "text"),GetSQLValueString($colname2_access, "text"));
$access = mysql_query($query_access, $oop) or die(mysql_error());
$row_access = mysql_fetch_assoc($access);
$totalRows_access = mysql_num_rows($access);

if($totalRows_access){
	
	
	
	
	
	
$colname_esiste = "-1";
if (isset($_POST['username'])) {
  $colname_esiste = $_POST['username'];
}
$colname_newlist = "-1";
if (isset($_POST['id_list'])) {
  $colname_newlist = $_POST['id_list'];
}
mysql_select_db($database_oop, $oop);
$query_esiste = sprintf("SELECT * FROM list WHERE username = %s AND id = %s", GetSQLValueString($colname_esiste, "text"), GetSQLValueString($colname_newlist, "int"));
$esiste = mysql_query($query_esiste, $oop) or die(mysql_error());
$row_esiste = mysql_fetch_assoc($esiste);
$totalRows_esiste = mysql_num_rows($esiste);

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}
	
	 if ($totalRows_esiste) {
			$insertSQL = sprintf("INSERT INTO member (username, id_list, state, owner) VALUES (%s, %s, %s, %s)",
                       GetSQLValueString($_POST['username_new_person'], "text"),
					   GetSQLValueString($_POST['id_list'], "text"),
					   GetSQLValueString(0, "int"),
                       GetSQLValueString(0, "int"));

  			mysql_select_db($database_oop, $oop);
  			$Result1 = mysql_query($insertSQL, $oop) or die(mysql_error());
			
			
			
			$description = $_POST['username']." ti ha invitato a partecipare alla sua lista ".$_POST['list'];
			$insertSQL = sprintf("INSERT INTO notification (username, username_owner, readed, action, id_action, id_list, description) VALUES (%s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['username_new_person'], "text"),
					   GetSQLValueString($_POST['username'], "text"),
					   GetSQLValueString(0, "int"),
					   GetSQLValueString(1, "int"),
					   GetSQLValueString(1, "int"),
					   GetSQLValueString($_POST['id_list'], "int"),
					   GetSQLValueString($description, "text"));

  			mysql_select_db($database_oop, $oop);
  			$Result1 = mysql_query($insertSQL, $oop) or die(mysql_error());
			
	
			
			
			
			
			
			$response["success"] = 1;
    		$response["message"] = "Persona invitata con successo.";
    		echo json_encode($response);
       
    }
	
	
	
	 $response["success"] = 0;
        $response["message"] = "Spiacente, solo il proprietario della lista può invitare persone!";
        die(json_encode($response));
	
	
	
	
	
	
	
} else {
	$response["success"] = 0;
    $response["message"] = "Sessione scaduta!";
    die(json_encode($response));
}
	
	
	
	
	
} else {
?>

	<h1>Add Member</h1> 
	<form name="form" action="<?php echo $editFormAction; ?>" method="POST"> 
	    <p>Username:<br /> 
	    <input type="text" name="username" value="" /> 
	    <br /><br /> 
	    Password:<br /> 
	    <input type="password" name="password" value="" /> 
	    </p>
	    <p>Username Member:<br />
          <input type="text" name="username_new_person" value="" id="username_new_person" />
</p>
	    <p>Id List:<br />
          <input type="text" name="id_list" value="" id="id_list" />
</p>
	    <p>List:<br />
          <input type="text" name="list" value="" id="list" />
<br />
	      <br /> 
	      <input type="submit" value="Agiungi Persona" />
	      <input type="hidden" name="MM_insert" value="form" />
      </p> 
	</form>
    <?php
}


//mysql_free_result($esiste);
?>
