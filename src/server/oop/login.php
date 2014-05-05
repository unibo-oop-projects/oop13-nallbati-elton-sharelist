<?php require_once('../Connections/oop.php'); ?>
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
?>
<?php
// *** Validate request to login to this site.
if (!isset($_SESSION)) {
  session_start();
}

$loginFormAction = $_SERVER['PHP_SELF'];
if (isset($_GET['accesscheck'])) {
  $_SESSION['PrevUrl'] = $_GET['accesscheck'];
}

//if (isset($_POST['username'])) {
if (!empty($_POST)) {
	if (empty($_POST['username']) || empty($_POST['password'])) {
        
        
        // Create some data that will be the JSON response 
        $response["success"] = 0;
        $response["message"] = "Inserire tutti i dati, prego!";
        
        //die will kill the page and not execute any code below, it will also
        //display the parameter... in this case the JSON data our Android
        //app will parse
        die(json_encode($response));
    }
	
	//Verifico formato email corretto
	if (!preg_match("/([\w\-]+\@[\w\-]+\.[\w\-]+)/",$_POST['username'])){
	 	$response["success"] = 0;
     	$response["message"] = "Formato email inserito errato!";
     	die(json_encode($response));
	}
	
  $loginUsername=$_POST['username'];
  $password=$_POST['password'];
  $MM_fldUserAuthorization = "";
  $MM_redirectLoginSuccess = "../oop/list/index.php";
  $MM_redirectLoginFailed = "../oop/login.php";
  $MM_redirecttoReferrer = false;
  mysql_select_db($database_oop, $oop);
  
  $LoginRS__query=sprintf("SELECT username, password FROM users WHERE username=%s AND password=%s",
    GetSQLValueString($loginUsername, "text"), GetSQLValueString($password, "text")); 
   
  $LoginRS = mysql_query($LoginRS__query, $oop) or die(mysql_error());
  $loginFoundUser = mysql_num_rows($LoginRS);
  if ($loginFoundUser) {
     $loginStrGroup = "";
    
	if (PHP_VERSION >= 5.1) {session_regenerate_id(true);} else {session_regenerate_id();}
    //declare two session variables and assign them
    $_SESSION['MM_Username'] = $loginUsername;
    $_SESSION['MM_UserGroup'] = $loginStrGroup;	      

    if (isset($_SESSION['PrevUrl']) && false) {
      $MM_redirectLoginSuccess = $_SESSION['PrevUrl'];	
    }
	
	
	$response["success"] = 1;
        $response["message"] = "Login efettuato con successo.";
        die(json_encode($response));
	
	
    header("Location: " . $MM_redirectLoginSuccess );
  }
  else {
	  $response["success"] = 0;
        $response["message"] = "Username o Password non valida, riprovare prego!";
        die(json_encode($response));
		
		
    header("Location: ". $MM_redirectLoginFailed );
  }
}

else {
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<title>LionsApp - Lions Panel</title>
</head>

<body leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <th scope="col">&nbsp;</th>
  </tr>
  <tr>
    <th scope="col"><form id="login" name="login" method="POST" action="<?php echo $loginFormAction; ?>">
      <table width="400" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <th width="2%" bgcolor="#CCCCCC" scope="col">&nbsp;</th>
          <th width="20%" align="left" bgcolor="#CCCCCC" scope="col">Login</th>
          <th bgcolor="#CCCCCC" scope="col">&nbsp;</th>
          <th width="2%" bgcolor="#CCCCCC" scope="col">&nbsp;</th>
        </tr>
        <tr>
          <td bgcolor="#CCCCCC">&nbsp;</td>
          <td align="left" bgcolor="#CCCCCC">username</td>
          <td height="25" align="left" bgcolor="#CCCCCC"><label for="username"></label>
            <input type="text" name="username" id="username" /></td>
          <td bgcolor="#CCCCCC">&nbsp;</td>
        </tr>
        <tr>
          <td bgcolor="#CCCCCC">&nbsp;</td>
          <td align="left" bgcolor="#CCCCCC">pssword</td>
          <td height="25" align="left" bgcolor="#CCCCCC"><label for="password"></label>
            <input type="password" name="password" id="password" /></td>
          <td bgcolor="#CCCCCC">&nbsp;</td>
        </tr>
        <tr>
          <td bgcolor="#CCCCCC">&nbsp;</td>
          <td bgcolor="#CCCCCC">&nbsp;</td>
          <td height="25" align="left" bgcolor="#CCCCCC"><input type="submit" name="button" id="button" value="login" /></td>
          <td bgcolor="#CCCCCC">&nbsp;</td>
        </tr>
        <tr>
          <td bgcolor="#CCCCCC">&nbsp;</td>
          <td bgcolor="#CCCCCC">&nbsp;</td>
          <td bgcolor="#CCCCCC"><a href="../oop/register.php">Register</a></td>
          <td bgcolor="#CCCCCC">&nbsp;</td>
        </tr>
      </table>
    </form></th>
  </tr>
</table>
</body>
</html>
<?php
}

?> 