<?php require_once('Connections/smtlab_conn.php'); 
if (!isset($_SESSION)) {
  session_start();
}

/*
1 - Administration
2 - Data Entry Operator
3 - Viewer
*/

$MM_authorizedUsers = "1";
$MM_donotCheckaccess = "false";

// *** Restrict Access To Page: Grant or deny access to this page
function isAuthorized($strUsers, $strGroups, $UserName, $UserGroup) { 
  // For security, start by assuming the visitor is NOT authorized. 
  $isValid = False; 

  // When a visitor has logged into this site, the Session variable MM_Username set equal to their username. 
  // Therefore, we know that a user is NOT logged in if that Session variable is blank. 
  if (!empty($UserName)) { 
    // Besides being logged in, you may restrict access to only certain users based on an ID established when they login. 
    // Parse the strings into arrays. 
    $arrUsers = Explode(",", $strUsers); 
    $arrGroups = Explode(",", $strGroups); 
    if (in_array($UserName, $arrUsers)) { 
      $isValid = true; 
    } 
    // Or, you may restrict access to only certain users based on their username. 
    if (in_array($UserGroup, $arrGroups)) { 
      $isValid = true; 
    } 
    if (($strUsers == "") && false) { 
      $isValid = true; 
    } 
  } 
  return $isValid; 
}

$MM_restrictGoTo = "home.php";
if (!((isset($_SESSION['MM_Username'])) && (isAuthorized("",$MM_authorizedUsers, $_SESSION['MM_Username'], $_SESSION['MM_UserGroup'])))) {   
  $MM_qsChar = "?";
  $MM_referrer = $_SERVER['PHP_SELF'];
  if (strpos($MM_restrictGoTo, "?")) $MM_qsChar = "&";
  if (isset($QUERY_STRING) && strlen($QUERY_STRING) > 0) 
  $MM_referrer .= "?" . $QUERY_STRING;
  $MM_restrictGoTo = $MM_restrictGoTo. $MM_qsChar . "accesscheck=" . urlencode($MM_referrer);
  header("Location: ". $MM_restrictGoTo);
  
  exit;
}



$menuFormAction = $_SERVER['PHP_SELF'];

switch($_SESSION['MM_UserGroup'])
{

	case 1: 
		$usrGrp="1";	
	break;


	default:
		die('This user group has no prviliages at this time');
}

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
?>
<?php
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;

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
      $theValue = ($theValue != "") ? "'" . doubleval($theValue) . "'" : "NULL";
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

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) 
{
  
    $vsrcName 	= $_POST["vsrcName"]; 
		
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_dplct_dept = "SELECT   vsrcName
				   FROM tbl_smt_visitsource   			   
				   WHERE 	vsrcName = '$vsrcName'";
	$dplct_dept = mysql_query($query_dplct_dept, $smtlab_conn) or die(mysql_error());
	$row_dplct_dept = mysql_fetch_assoc($dplct_dept);
	$totalRows_dplct_dept = mysql_num_rows($dplct_dept);
	
  	if($totalRows_dplct_dept<1)
	{
		$insertSQL = sprintf("INSERT INTO tbl_smt_visitsource (vsrcName) VALUES (%s)",
						   GetSQLValueString($_POST['vsrcName'], "text"));
	
	  mysql_select_db($database_smtlab_conn, $smtlab_conn);
	  $Result1 = mysql_query($insertSQL, $smtlab_conn) or die(mysql_error());
	}
	else
		echo "**********************  Source Already Exists  **********************";
  
  
  
}



if ((isset($_POST["MM_UpdateSrvy"])) && ($_POST["MM_UpdateSrvy"] == "Update")) 
{
	
	$vsrcName 	 = $_POST["vsrcName"]; 
	$vsrcId	 = $_POST["vsrcId"];				
	
  	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_dplct_dept = "SELECT   vsrcName
				   FROM tbl_smt_visitsource   			   
				   WHERE 	vsrcName = '$vsrcName' 
				   AND 		vsrcId <> '$vsrcId'";
	$dplct_dept = mysql_query($query_dplct_dept, $smtlab_conn) or die(mysql_error());
	$row_dplct_dept = mysql_fetch_assoc($dplct_dept);
	$totalRows_dplct_dept = mysql_num_rows($dplct_dept);
	
  	if($totalRows_dplct_dept<1)
	{
	
		$updateSrvy = sprintf("
			UPDATE tbl_smt_visitsource
			SET  vsrcName = '%s' 					
			WHERE vsrcId = %s",
			$vsrcName, $vsrcId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result1 = mysql_query($updateSrvy, $smtlab_conn) or die(mysql_error());
	}
}

if ((isset($_GET["delId"])) && ($_GET["delId"] <> "")) 
{
	$vsrcId		= $_GET["delId"]; 
	
	 $DeleteSrvy = sprintf("
		DELETE FROM tbl_smt_visitsource
		WHERE vsrcId = %s",
		$vsrcId);
  	mysql_select_db($database_smtlab_conn, $smtlab_conn);
  	$Result1 = mysql_query($DeleteSrvy, $smtlab_conn) or die(mysql_error());

}

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsSrvy = "SELECT * FROM tbl_smt_visitsource";
$rsSrvy = mysql_query($query_rsSrvy, $smtlab_conn) or die(mysql_error());
$row_rsSrvy = mysql_fetch_assoc($rsSrvy);
$totalRows_rsSrvy = mysql_num_rows($rsSrvy);
?>
<!doctype html>
<html lang=''>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>

<title>AIMS | New Visit Source</title>
<style type="text/css">
<!--
a:link {
	color: #000099;
}
a:visited {
	color: #000099;
}
a:hover {
	color: #000099;
}
a:active {
	color: #000099;
}
body {
	background-image: url(images/bg.png);
}
.style6 {font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 12px; color: #FFFFFF;}
.style9 {font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 12px; }
.style2 {color: #FFFFFF}
-->
</style><meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"></head>

<body>
<table width="90%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">
    <?php include_once('hnav.php'); ?>
    </td>
  </tr>
</table>
<table width="90%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center"><h1>NEW VISIT SOURCE </h1></td>
  </tr>
  <tr>
    <td align="center"><form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
      <table align="center" id="box_table">
        <tr valign="baseline">
          <th align="right" nowrap="nowrap" bgcolor="#ABA476" class="style2">Source Name</th>
          <td bgcolor="#DAD3C0"><input type="text" name="vsrcName" value="" size="32" /></td>
        </tr>
        <tr valign="baseline" bgcolor="#ABA476">
          <th colspan="2" align="center" nowrap="nowrap"><input type="submit" value="Insert Survey" /></th>
        </tr>
      </table>
      <input type="hidden" name="MM_insert" value="form1" />
    </form></td>
  </tr>
</table>
<br>
<table border="0" align="center" id="rpt_table">
  <tr bgcolor="#E45255">
    <th align="center" bgcolor="#ABA476" class="style2"><strong>S.No</strong></th>
    <th bgcolor="#ABA476" class="style2">Source Name</th>
    <th colspan="2" align="center" bgcolor="#ABA476" class="style2" id="last_th"><strong>Action</strong></th>
  </tr>
  <?php 
        $i = 1;		
        do { ?>
  <form name="frmSrvy" id="frmSrvy" method="post" action="frm_source.php">
    <tr bgcolor="#ABCDEF">
      <td align="center" bgcolor="#DAD3C0"><?php echo $i; ?></td>
      <td bgcolor="#DAD3C0"><input name="vsrcName" type="text" id="vsrcName" style="font-size:16px;" value="<?php echo $row_rsSrvy['vsrcName']; ?>" size="25" /></td>
      <td align="center" valign="middle" bgcolor="#DAD3C0"><input type="submit" name="btn_Srvy_Update" id="btn_Srvy_Update" value="Update"/></td>
      <td align="center" valign="middle" bgcolor="#DAD3C0" id="last_th"><a href="frm_source.php?delId=<?php echo $row_rsSrvy['vsrcId'];?>"><img src="images/delete.jpg" width="19" height="19" hspace="0" vspace="0" onClick="return delConfirm();" /></a></td>
      <input type="hidden" name="vsrcId" id="vsrcId" value="<?php echo $row_rsSrvy['vsrcId'];?>" />
      <input type="hidden" name="MM_UpdateSrvy" id="MM_UpdateSrvy" value="Update"/>
      <input type="hidden" name="MM_DeleteSrvy" id="MM_DeleteSrvy"/>
    </tr>
  </form>
  <?php
	$i++;
	}while ($row_rsSrvy = mysql_fetch_assoc($rsSrvy)); ?>
</table>
<br>
</body>
</html>
<?php

?>
