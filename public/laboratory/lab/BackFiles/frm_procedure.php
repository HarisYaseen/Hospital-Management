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
  
    $plName 	= $_POST["plName"]; 
		
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_dplct_procedure = "SELECT   plName
				   FROM tbl_smt_procedurelookup   			   
				   WHERE 	plName = '$plName'";
	$dplct_procedure = mysql_query($query_dplct_procedure, $smtlab_conn) or die(mysql_error());
	$row_dplct_procedure = mysql_fetch_assoc($dplct_procedure);
	$totalRows_dplct_procedure = mysql_num_rows($dplct_procedure);
	
  	if($totalRows_dplct_procedure<1)
	{
		$insertSQL = sprintf("INSERT INTO tbl_smt_procedurelookup (plName, plPrice, srvlId) VALUES (%s, %s, %s)",
						   GetSQLValueString($_POST['plName'], "text"),
						   GetSQLValueString($_POST['plPrice'], "int"),
   						   GetSQLValueString($_POST['srvlId'], "int"));
	
	  mysql_select_db($database_smtlab_conn, $smtlab_conn);
	  $Result1 = mysql_query($insertSQL, $smtlab_conn) or die(mysql_error());
	}
	else
		echo "**********************  Procedure Already Exists  **********************";
  
  
  
}



if ((isset($_POST["MM_UpdateProcedure"])) && ($_POST["MM_UpdateProcedure"] == "Update")) 
{
	
	$plName 	 = $_POST["plName"]; 
	$plPrice	 = $_POST["plPrice"];
	$plId	 = $_POST["plId"];		
	$srvlId	 = $_POST["srvlId"];	
			
	
  	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_dplct_procedure = "SELECT   plName
				   FROM tbl_smt_procedurelookup   			   
				   WHERE 	plName = '$plName' 
				   AND 		plId <> '$plId'";
	$dplct_procedure = mysql_query($query_dplct_procedure, $smtlab_conn) or die(mysql_error());
	$row_dplct_procedure = mysql_fetch_assoc($dplct_procedure);
	$totalRows_dplct_procedure = mysql_num_rows($dplct_procedure);
	
  	if($totalRows_dplct_procedure<1)
	{
	
		$updateProcedure = sprintf("
			UPDATE tbl_smt_procedurelookup
			SET  plName = '%s',						
			plPrice = %s, 
			srvlId = %s    
			WHERE plId = %s",
			$plName, $plPrice, $srvlId, $plId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result1 = mysql_query($updateProcedure, $smtlab_conn) or die(mysql_error());
	}
}

if ((isset($_GET["delId"])) && ($_GET["delId"] <> "")) 
{
	$plId		= $_GET["delId"]; 
	
	 $DeleteProcedure = sprintf("
		DELETE FROM tbl_smt_procedurelookup
		WHERE plId = %s",
		$plId);
  	mysql_select_db($database_smtlab_conn, $smtlab_conn);
  	$Result1 = mysql_query($DeleteProcedure, $smtlab_conn) or die(mysql_error());

}

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsProcedure = "SELECT * FROM tbl_smt_procedurelookup ORDER BY plName ASC";
$rsProcedure = mysql_query($query_rsProcedure, $smtlab_conn) or die(mysql_error());
$row_rsProcedure = mysql_fetch_assoc($rsProcedure);
$totalRows_rsProcedure = mysql_num_rows($rsProcedure);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsSrvcLkp = "SELECT * FROM tbl_smt_servicelookup";
$rsSrvcLkp = mysql_query($query_rsSrvcLkp, $smtlab_conn) or die(mysql_error());
$row_rsSrvcLkp = mysql_fetch_assoc($rsSrvcLkp);
$totalRows_rsSrvcLkp = mysql_num_rows($rsSrvcLkp);
?>
<!doctype html>
<html lang=''>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>

<title>AIMS | New Procedure</title>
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
    <td align="center"><h1>NEW PROCEDURE</h1></td>
  </tr>
  <tr>
    <td align="center"><form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
      <table align="center" id="box_table">
        <tr valign="baseline">
          <th align="right" nowrap="nowrap" bgcolor="#ABA476" class="style2">Procedure Name</th>
          <td bgcolor="#DAD3C0"><input type="text" name="plName" value="" size="32" /></td>
        </tr>
        <tr valign="baseline">
          <th align="right" nowrap="nowrap" bgcolor="#ABA476" class="style2">Price</th>
          <td bgcolor="#DAD3C0"><input type="text" name="plPrice" value="" size="32" /></td>
        </tr>
        <tr valign="baseline">
          <th align="right" nowrap="nowrap" bgcolor="#ABA476" class="style2">Department</th>
          <td bgcolor="#DAD3C0"><select name="srvlId" id="srvlId">
            <?php
do {  
?>
            <option value="<?php echo $row_rsSrvcLkp['srvlId']?>"><?php echo $row_rsSrvcLkp['srvlName']?></option>
            <?php
} while ($row_rsSrvcLkp = mysql_fetch_assoc($rsSrvcLkp));
  $rows = mysql_num_rows($rsSrvcLkp);
  if($rows > 0) {
      mysql_data_seek($rsSrvcLkp, 0);
	  $row_rsSrvcLkp = mysql_fetch_assoc($rsSrvcLkp);
  }
?>
          </select></td>
        </tr>
        <tr valign="baseline" bgcolor="#ABA476">
          <th colspan="2" align="center" nowrap="nowrap"><input type="submit" value="Insert Procedure" /></th>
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
    <th bgcolor="#ABA476" class="style2">Procedure Name</th>
    <th align="center" bgcolor="#ABA476" class="style2">Price</th>
    <th align="center" bgcolor="#ABA476" class="style2" id="last_th">Department</th>
    <th align="center" bgcolor="#ABA476" class="style2" id="last_th"><strong>Action</strong></th>
  </tr>
  <?php 
        $i = 1;		
        do { ?>
  <form name="frmProcedure" id="frmProcedure" method="post" action="frm_procedure.php">
    <tr bgcolor="#ABCDEF">
      <td align="center" bgcolor="#DAD3C0"><?php echo $i; ?></td>
      <td bgcolor="#DAD3C0"><input name="plName" type="text" id="plName" style="font-size:16px;" value="<?php echo $row_rsProcedure['plName']; ?>" size="25" /></td>
      <td bgcolor="#DAD3C0"><input name="plPrice" type="text" id="plPrice" value="<?php echo $row_rsProcedure['plPrice']; ?>" size="10" /></td>
      <td align="center" valign="middle" bgcolor="#DAD3C0"><select name="srvlId" id="srvlId">
          <?php
do {  
?>
          <option value="<?php echo $row_rsSrvcLkp['srvlId'];?>" <?php if($row_rsProcedure['srvlId']==$row_rsSrvcLkp['srvlId']) echo "selected=selected"; ?>><?php echo $row_rsSrvcLkp['srvlName'];?></option>
          <?php
} while ($row_rsSrvcLkp = mysql_fetch_assoc($rsSrvcLkp));
  $rows = mysql_num_rows($rsSrvcLkp);
  if($rows > 0) {
      mysql_data_seek($rsSrvcLkp, 0);
	  $row_rsSrvcLkp = mysql_fetch_assoc($rsSrvcLkp);
  }
?>
      </select></td>
      <td align="center" valign="middle" bgcolor="#DAD3C0"><input type="submit" name="btn_Procedure_Update" id="btn_Procedure_Update" value="Update"/></td>
      <input type="hidden" name="plId" id="plId" value="<?php echo $row_rsProcedure['plId'];?>" />
      <input type="hidden" name="MM_UpdateProcedure" id="MM_UpdateProcedure" value="Update"/>
      <input type="hidden" name="MM_DeleteProcedure" id="MM_DeleteProcedure"/>
    </tr>
  </form>
  <?php
	$i++;
	}while ($row_rsProcedure = mysql_fetch_assoc($rsProcedure)); ?>
</table>
<br>
</body>
</html>
<?php

?>
