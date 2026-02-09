<?php require_once('Connections/smtlab_conn.php'); ?>
<?php
// *** Validate request to login to this site.
if (!isset($_SESSION)) {
  session_start();
}

$loginFormAction = $_SERVER['PHP_SELF'];
if (isset($_GET['accesscheck'])) {
  $_SESSION['PrevUrl'] = $_GET['accesscheck'];
}

if (isset($_POST['txtUser'])) {
  $loginUsername=$_POST['txtUser'];
  $password=$_POST['txtPassword'];
  $MM_fldUserAuthorization = "grpId";
  $MM_redirectLoginSuccess = "home.php";
  $MM_redirectLoginFailed = "index.php";
  $MM_redirecttoReferrer = false;
  mysql_select_db($database_smtlab_conn, $smtlab_conn);
  	
  $LoginRS__query=sprintf("SELECT usrId, usrName, usrUserName, usrPassword, grpId FROM tbl_smt_users WHERE usrUserName='%s' AND usrPassword=PASSWORD('%s')",
  get_magic_quotes_gpc() ? $loginUsername : addslashes($loginUsername), get_magic_quotes_gpc() ? $password : addslashes($password)); 
   
  $LoginRS = mysql_query($LoginRS__query, $smtlab_conn) or die(mysql_error());
  $loginFoundUser = mysql_num_rows($LoginRS);
  if ($loginFoundUser) {
    
    $loginStrGroup  = mysql_result($LoginRS,0,'grpId');
		$usrName				= mysql_result($LoginRS,0,'usrName');
		$usrId					= mysql_result($LoginRS,0,'usrId');
    
    //declare two session variables and assign them
    $_SESSION['MM_Username'] = $loginUsername;
    $_SESSION['MM_UserGroup'] = $loginStrGroup;	      
		$_SESSION['usrName'] = $usrName;	      
		$_SESSION['usrId'] = $usrId;	      
		

    if (isset($_SESSION['PrevUrl']) && false) {
      $MM_redirectLoginSuccess = $_SESSION['PrevUrl'];	
    }
    header("Location: " . $MM_redirectLoginSuccess );
  }
  else {
    header("Location: ". $MM_redirectLoginFailed );
  }
}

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
?>
<!doctype html>
<html lang=''>
<head>
   <meta charset='utf-8'>
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="stylesheet" href="styles.css">
   
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>SMART Health MIS - Authentication</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"><style type="text/css">
<!--
body {
	background-image: url(images/bg.png);
}
.style1 {font-family: Verdana, Arial, Helvetica, sans-serif}
.style2 {font-weight: bold}
.style3 {font-family: Verdana, Arial, Helvetica, sans-serif; font-weight: bold; }
-->
</style></head>
<body>

<table width="90%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td colspan="2"><div id='cssmenu'>
      <ul>
        <li class='active has-sub'><a href='#'><span>File</span></a>
              <ul>
                <li class='last'><a href='frm_chpass.php'><span>Reset Password</span></a></li>
              </ul>
        </li>
      </ul>
    </div></td>
    <td width="34%" align="center" valign="middle">
    <form action="" method="post" name="frmLogin" id="frmLogin">
      <table width="40%" border="0" align="right" cellpadding="7" cellspacing="7">
        <tr>
          <td width="51%" align="right" nowrap="nowrap"><span style="font-size:24px; font-family:Courier; color:#FFFFFF;"><img src="images/user_lock.png" width="35" height="35" /></span></td>
          <td width="51%" align="right" nowrap="nowrap" bgcolor="#006699" style="border-radius:7px;"><input name="txtUser" type="text" class="style8" id="txtUser" style="font-size:15px;" value="admin" size="15"/></td>
          <td align="center" nowrap="nowrap" bgcolor="#006699" style="border-radius:7px;"><input name="txtPassword" type="password" class="style8" id="txtPassword" style="font-size:15px;" value="123" size="15" /></td>
          <td align="center" nowrap="nowrap" bgcolor="#006699" style="border-radius:7px;"><span class="style2">
            <input type="submit" name="button" id="button" value="L O G I N" style="font-size:19px; padding:2px;" />
            <input type="hidden" name="MM_insert" id="MM_insert" value="frm_login" />
            <?php echo "$MM_redirectLoginFailed" ?></span></td>
        </tr>
        <?php if($MM_redirectLoginFailed<>"")
			  {
			  ?>
        <?php } ?>
      </table>
    </form></td>
  </tr>
  <tr>
    <td colspan="3" align="center"><img src="images/hms.png" width="1185" height="266"></td>
  </tr>
  <tr>
    <td colspan="3" align="center" bgcolor="#FFFFFF">&nbsp;</td>
  </tr>
  <tr>
    <td width="8%" align="left" bgcolor="#FFFFFF">&nbsp;</td>
    <td width="58%" align="left" bgcolor="#FFFFFF"><span class="style3">User Instructions:</span></td>
    <td align="left" bgcolor="#FFFFFF">&nbsp;</td>
  </tr>
  <tr>
    <td align="center" bgcolor="#FFFFFF">&nbsp;</td>
    <td colspan="2" align="center" bgcolor="#FFFFFF"><div align="left">
      <ol style="line-height:30px;">
        <li class="style1">Login with your username and password which is provided to you by system admin.</li>
        <li class="style1">Do not share your password with anyone else.</li>
        <li class="style1">After the work finished, properly logout the system.</li>
      </ol>
    </div></td>
  </tr>
</table>
<p align="center">&nbsp;</p>
</body>

</html>
