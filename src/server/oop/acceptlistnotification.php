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
	if (empty($_POST['username']) || empty($_POST['password']) || empty($_POST['id']) || empty($_POST['id_list'])) {
        
        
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
if (isset($_POST['id'])) {
  $colname_esiste = $_POST['id'];
}
mysql_select_db($database_oop, $oop);
$query_esiste = sprintf("SELECT * FROM notification WHERE id = %s", GetSQLValueString($colname_esiste, "text"));
$esiste = mysql_query($query_esiste, $oop) or die(mysql_error());
$row_esiste = mysql_fetch_assoc($esiste);
$totalRows_esiste = mysql_num_rows($esiste);

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}
	
	 if ($totalRows_esiste) {
		 //
		 	$updateSQL = sprintf("UPDATE notification SET readed=%s, action=%s, id_action=%s WHERE id=%s",
                       GetSQLValueString(1, "int"),
					   GetSQLValueString(0, "int"),
                       GetSQLValueString(0, "int"),
					   GetSQLValueString($colname_esiste, "text"));

  				mysql_select_db($database_oop, $oop);
  				$Result1 = mysql_query($updateSQL, $oop) or die(mysql_error());
				
				
		 	//
		 	mysql_select_db($database_oop, $oop);
			$query_access = sprintf("SELECT * FROM list WHERE id = %s",
			GetSQLValueString($_POST['id_list'], "int"));
			$access = mysql_query($query_access, $oop) or die(mysql_error());
			
			$username_owner;
			$list;
			while ($row = mysql_fetch_assoc($access)) {
				$username_owner = $row["username"];
				$list = $row["list"];
   			}
			
		    //
			$description = $_POST['username']." ha accettato a partecipare alla tua lista ".$list;
			$insertSQL = sprintf("INSERT INTO notification (username, username_owner, readed, action, id_action, id_list, description) VALUES (%s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($username_owner, "text"),
					   GetSQLValueString($_POST['username'], "text"),
					   GetSQLValueString(0, "int"),
					   GetSQLValueString(0, "int"),
					   GetSQLValueString(0, "int"),
					   GetSQLValueString($_POST['id_list'], "int"),
					   GetSQLValueString($description, "text"));

  			mysql_select_db($database_oop, $oop);
  			$Result1 = mysql_query($insertSQL, $oop) or die(mysql_error());
			
	
			//
			$updateSQL = sprintf("UPDATE member SET state=%s WHERE username=%s AND id_list=%s",
					   GetSQLValueString(1, "int"),
                       GetSQLValueString($_POST['username'], "text"),
					   GetSQLValueString($_POST['id_list'], "int"));

  				mysql_select_db($database_oop, $oop);
  				$Result1 = mysql_query($updateSQL, $oop) or die(mysql_error());
			
			
			
			
			$response["success"] = 1;
    		$response["message"] = "Persona invitata con successo.";
    		echo json_encode($response);
       
    } else {
	
	
	
	 $response["success"] = 1;
        $response["message"] = "Spiacente, impossibile trovare la persone da invitare!";
        die(json_encode($response));
	
	
	}
	
	
	
	
} else {
	$response["success"] = 0;
    $response["message"] = "Sessione scaduta!";
    die(json_encode($response));
}
	
	
	
	
	
} else {
?>

	<h1>Accept List Notification</h1> 
	<form name="form" action="<?php echo $editFormAction; ?>" method="POST"> 
	    <p>Username:<br /> 
	    <input type="text" name="username" value="" /> 
	    <br /><br /> 
	    Password:<br /> 
	    <input type="password" name="password" value="" /> 
	    </p>
	    <p>Id:<br />
          <input type="text" name="id" value="" id="id" />
</p>
	    <p>Id List:<br />
          <input type="text" name="id_list" value="" id="id_list" />
          <br />
	      <br /> 
	      <input type="submit" value="Accept" />
	      <input type="hidden" name="MM_insert" value="form" />
      </p> 
	</form>
    <?php
}


//mysql_free_result($esiste);
?>
