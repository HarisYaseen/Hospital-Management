<?php require_once('Connections/smtlab_conn.php');

//initialize the session
if (!isset($_SESSION)) {
  session_start();
}

// ** Logout the current user. **
$logoutAction = $_SERVER['PHP_SELF']."?doLogout=true";
if ((isset($_SERVER['QUERY_STRING'])) && ($_SERVER['QUERY_STRING'] != "")){
  $logoutAction .="&". htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_GET['doLogout'])) &&($_GET['doLogout']=="true")){
  //to fully log out a visitor we need to clear the session varialbles
  $_SESSION['MM_Username'] = NULL;
  $_SESSION['MM_UserGroup'] = NULL;
  $_SESSION['PrevUrl'] = NULL;
  unset($_SESSION['MM_Username']);
  unset($_SESSION['MM_UserGroup']);
  unset($_SESSION['PrevUrl']);
	
  $logoutGoTo = "index.php";
  if ($logoutGoTo) {
    header("Location: $logoutGoTo");
    exit;
  }
}

$usrId = $_SESSION['usrId'];



if (isset($_POST['hdnForm']) && $_POST['hdnForm'] == 'frmChPass') 
{
  
  $loginUsername=$_POST['tbUser'];
  $password=$_POST['tbPass'];
  
  $newPass=$_POST['tbNewPass'];
  $newPass2=$_POST['tbNewPass2'];
  
  $MM_redirectLoginSuccess = "index.php";

  mysql_select_db($database_smtlab_conn, $smtlab_conn);
	
  $LoginRS__query = sprintf("SELECT usrId FROM tbl_smt_users WHERE usrUserName='%s' AND usrPassword=PASSWORD('%s')",
  	get_magic_quotes_gpc() ? $loginUsername : addslashes($loginUsername), 
	get_magic_quotes_gpc() ? $password : addslashes($password)); 
   
  $LoginRS = mysql_query($LoginRS__query, $smtlab_conn) or die(mysql_error());
  $loginFoundUser = mysql_num_rows($LoginRS);

  if ($loginFoundUser) 
  {
  	if($newPass == $newPass2)
	{
		$usrId = mysql_result($LoginRS,0,'usrId');
    	$LoginRS_Update=sprintf("
  			UPDATE tbl_smt_users SET usrPassword=PASSWORD('%s') WHERE usrId ='%s'",
			get_magic_quotes_gpc() ? $newPass : addslashes($newPass), 
			$usrId); 
			
		$LoginRS = mysql_query($LoginRS_Update, $smtlab_conn) or die(mysql_error());
		echo "<script language='javascript'>alert('Password Changed Successfully!');";
        echo "window.location.assign('index.php');</script>";
	}
	else
	{
		echo "<script language='javascript'>alert('New Password and Confirm Password do not match. Please try again with correct spellings. Also take care of upper and lower case letters');</script>";
    }
  }
  else 
  {
  	echo "<script language='javascript'>alert('Invalid user name or password, Please try again with correct spellings');</script>";
    //header("Location: ". $MM_redirectLoginFailed );
  }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>SMARTHealth | Change Password</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"><style type="text/css">
<!--
body {
	background-image: url(images/bg.png);
}
.style5 {font-family: Verdana, Arial, Helvetica, sans-serif; color: #FFFFFF; font-size: 12px; }
.style6 {font-size: 12px}
.style7 {font-family: Verdana, Arial, Helvetica, sans-serif}
-->
</style></head>
<body>

<table width="1024" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td><div id='cssmenu'>
      <ul>
        <li class='active has-sub'><a href='#'><span>File</span></a>
              <ul>
                <li><a href='index.php'><span>Log In</span></a></li>
                <li><a href='<?php echo $logoutAction ?>'><span>Logout</span></a> </li>
                <li class='last'><a href='#'><span>Reset Password</span></a></li>
              </ul>
        </li>
      </ul>
    </div></td>
  </tr>
</table>
<div id="container">
<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center"><h1>CHANGE PASSWORD</h1></td>
  </tr>
  
  <tr>
    <td align="center"> 
    	<form id="frmChPass" name="frmChPass" method="post" action="">
      <table align="center" id="box_table">
        <tr>
          <th>User Name</th>
          <td bgcolor="#E1EBF4"><input name="tbUser" type="text" id="tbUser" /></td>
        </tr>
        <tr>
          <th>Current Password</th>
          <td bgcolor="#E1EBF4"><input name="tbPass" type="password" id="tbPass" /></td>
        </tr>
        <tr>
          <th>New Password</th>
          <td bgcolor="#E1EBF4"><input name="tbNewPass" type="password" id="tbNewPass" /></td>
        </tr>
        <tr>
          <th>Confirm New Password</th>
          <td bgcolor="#E1EBF4">
            <input name="tbNewPass2" type="password" id="tbNewPass2" />
            <input name="hdnForm" type="hidden" id="hdnForm" value="frmChPass" />
          </td>
        </tr>
        <tr>
          <th colspan="2" align="center"><input name="Submit" type="submit" value="Change Password" id="submit" /></th>
          </tr>
      </table>
    </form> 
    </td>
  </tr>
  <tr>
    <td align="center">&nbsp;</td>
  </tr>
  <tr>
    <td align="center">&nbsp;</td>
  </tr>
</table>
</div>
<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">&nbsp;</td>
  </tr>
</table>
<p align="center">&nbsp;</p>
</body>

</html>
