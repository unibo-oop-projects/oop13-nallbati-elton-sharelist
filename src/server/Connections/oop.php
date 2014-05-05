<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
$hostname_oop = "localhost";
$database_oop = "lionsapp_oop";
$username_oop = "lionsapp_weblist";
$password_oop = "Nccqk_tQ=!nG";
$oop = mysql_pconnect($hostname_oop, $username_oop, $password_oop) or trigger_error(mysql_error(),E_USER_ERROR); 
?>