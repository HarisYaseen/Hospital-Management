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

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frm_lab_test"))
{
	$tstName= "-1";
			if (isset($_POST['tstName'])) {
			$tstName = (get_magic_quotes_gpc()) ? $_POST['tstName'] : addslashes($_POST['tstName']);
		}
	
	$tstDueTime= "-1";
			if (isset($_POST['tstDueTime'])) {
			$tstDueTime = (get_magic_quotes_gpc()) ? $_POST['tstDueTime'] : addslashes($_POST['tstDueTime']);
		}
		
	$tstPrice= "-1";
			if (isset($_POST['tstPrice'])) {
			$tstPrice = (get_magic_quotes_gpc()) ? $_POST['tstPrice'] : addslashes($_POST['tstPrice']);
		}

	$tstUnits= "-1";
			if (isset($_POST['tstUnits'])) {
			$tstUnits = (get_magic_quotes_gpc()) ? $_POST['tstUnits'] : addslashes($_POST['tstUnits']);
		}
				
	$tstNrmlVal= "-1";
			if (isset($_POST['tstNrmlVal'])) {
			$tstNrmlVal = (get_magic_quotes_gpc()) ? $_POST['tstNrmlVal'] : addslashes($_POST['tstNrmlVal']);
		}

	$tstGrpId= "-1";
			if (isset($_POST['tstGrpId'])) {
			$tstGrpId = (get_magic_quotes_gpc()) ? $_POST['tstGrpId'] : addslashes($_POST['tstGrpId']);
		}
	
	$tstIsGroup= "-1";
			if (isset($_POST['tstIsGroup'])) {
			$tstIsGroup = (get_magic_quotes_gpc()) ? $_POST['tstIsGroup'] : addslashes($_POST['tstIsGroup']);
		}
		
	$tstListNo= "-1";
			if (isset($_POST['tstListNo'])) {
			$tstListNo = (get_magic_quotes_gpc()) ? $_POST['tstListNo'] : addslashes($_POST['tstListNo']);
		}
		
	$tstIsHaveVal= "-1";
			if (isset($_POST['tstIsHaveVal'])) {
			$tstIsHaveVal = (get_magic_quotes_gpc()) ? $_POST['tstIsHaveVal'] : addslashes($_POST['tstIsHaveVal']);
		}	
	
	$tstIsHeading= "-1";
		if (isset($_POST['tstIsHeading'])) {
	  $tstIsHeading = (get_magic_quotes_gpc()) ? $_POST['tstIsHeading'] : addslashes($_POST['tstIsHeading']);
	}
		 
	
	$tstIsShow= "-1";
			if (isset($_POST['tstIsShow'])) {
			$tstIsShow = (get_magic_quotes_gpc()) ? $_POST['tstIsShow'] : addslashes($_POST['tstIsShow']);
		}	
	
	$tstCostPrice= "-1";
			if (isset($_POST['tstCostPrice'])) {
			$tstCostPrice = (get_magic_quotes_gpc()) ? $_POST['tstCostPrice'] : addslashes($_POST['tstCostPrice']);
		}			 
	
		
	$insertSQL = sprintf("
		  INSERT INTO tbl_smt_testlookup 
 (tstName, tstDueTime, tstPrice, tstUnits, tstNrmlVal, tstGrpId, tstIsGroup, tstListNo, tstIsHeading, tstIsHaveVal, tstIsShow, tstCostPrice)
		 VALUES('%s', '%s', %s, '%s', '%s', %s, %s, %s, %s, %s, %s, %s)", 
		 $tstName, $tstDueTime, $tstPrice, $tstUnits, $tstNrmlVal, $tstGrpId, $tstIsGroup, $tstListNo, $tstIsHeading, $tstIsHaveVal, $tstIsShow, $tstCostPrice);
	
		 mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result1 = mysql_query($insertSQL, $smtlab_conn) or die(mysql_error());

}?>
<?php
mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rs_GroupTest = "SELECT * FROM tbl_smt_testlookup  WHERE tstIsGroup = 1 ORDER BY tbl_smt_testlookup.tstName";
$rs_GroupTest = mysql_query($query_rs_GroupTest, $smtlab_conn) or die(mysql_error());
$row_rs_GroupTest = mysql_fetch_assoc($rs_GroupTest);
$totalRows_rs_GroupTest = mysql_num_rows($rs_GroupTest);
?>
<?php 



/*mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rs_test = "
	SELECT tstId, tstName, tstDueTime, tstPrice, tstNrmlVal
	FROM tbl_smt_testlookup 
	WHERE tstIsGroup = 1
	ORDER BY tstName";
$rs_test = mysql_query($query_rs_test, $smtlab_conn) or die(mysql_error());
$row_rs_test = mysql_fetch_assoc($rs_test);
$totalRows_rs_test = mysql_num_rows($rs_test);*/

?>
<!doctype html>
<html lang=''>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   
   <script src="jquery-latest.min.js" type="text/javascript"></script>

<title>New Tests</title>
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
-->
</style><meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"></head>

<body>
<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">
    <?php include_once('hnav.php'); ?>
    </td>
  </tr>
</table>
<table width="90%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center"><h1>NEW TEST</h1></td>
  </tr>
  <tr>
    <td align="center"><form action="" method="post" name="frm_lab_test">
      <table border="0" align="center" cellpadding="7" cellspacing="1" id="box_table">
        <tr>
          <th align="right" ><span >Test</span></th>
          <td ><input name="tstName" type="text" id="tstName" size="50" /></td>
        </tr>
        <tr>
          <th align="right" ><span >Due Time </span></th>
          <td ><input name="tstDueTime" type="text" id="tstDueTime" value="90 min" size="25" /></td>
        </tr>
        <tr>
          <th align="right" ><span >Units</span></th>
          <td ><input name="tstUnits" type="text" id="tstUnits" size="25" /></td>
        </tr>
        <tr>
          <th align="right" ><span >Normal Values</span></th>
          <td ><input name="tstNrmlVal" type="text" id="tstNrmlVal4" size="25" /></td>
        </tr>
        <tr>
          <th align="right" ><span >Price (Rs.) </span></th>
          <td ><input name="tstPrice" type="text" id="tstPrice" value="0" size="12.5" /></td>
        </tr>
        <tr>
          <th align="right" ><span >Is this a Group Test?</span></th>
          <td ><span class="style9">
            <select name="tstIsGroup" id="tstIsGroup">
              <option value="1">Yes</option>
              <option value="0">No</option>
            </select>
          </span> </td>
        </tr>
        <tr>
          <th align="right" ><span >(Name of its Head Group)</span></th>
          <td ><span class="style9">
            <select name="tstGrpId" id="tstGrpId">
              <option value=0>None</option>
              <?php
do {  
?>
              <option value="<?php echo $row_rs_GroupTest['tstId']?>"><?php echo $row_rs_GroupTest['tstName']?></option>
              <?php
} while ($row_rs_GroupTest = mysql_fetch_assoc($rs_GroupTest));
  $rows = mysql_num_rows($rs_GroupTest);
  if($rows > 0) {
      mysql_data_seek($rs_GroupTest, 0);
	  $row_rs_GroupTest = mysql_fetch_assoc($rs_GroupTest);
  }
?>
              </select>
          </span></td>
        </tr>
        <tr>
          <th align="right" ><span >List Number</span></th>
          <td ><input name="tstListNo" type="text" id="tstListNo" value="1" /></td>
        </tr>
        <tr>
          <th align="right" ><span >Heading Bold?</span></th>
          <td ><span class="style9">
            <select name="tstIsHeading" id="tstIsHeading">
              <option value="1">Yes</option>
              <option value="0">No</option>
            </select>
          </span> </td>
        </tr>
        <tr>
          <th align="right" ><span >Is Have Value?<br />
  (&#1705;&#1740;&#1575; &#1575;&#1587;&#1705;&#1575; &#1585;&#1740;&#1586;&#1604;&#1657; &#1575;&#1606;&#1657;&#1585; &#1729;&#1608; &#1711;&#1575;)</span></th>
          <td ><span class="style9">
            <select name="tstIsHaveVal" id="tstIsHaveVal">
              <option value="1">Yes</option>
              <option value="0">No</option>
            </select>
          </span> </td>
        </tr>
        <tr>
          <th align="right" ><span >Test Show?<br />
  (&#1705;&#1740;&#1575; &#1657;&#1740;&#1587;&#1657; &#1705;&#1740; &#1604;&#1587;&#1657; &#1605;&#1740;&#1722; &#1606;&#1592;&#1585; &#1570;&#1574;&#1746;)</span></th>
          <td ><span class="style9">
            <select name="tstIsShow" id="tstIsShow">
              <option value="1">Yes</option>
              <option value="0">No</option>
            </select>
          </span> </td>
        </tr>
        <tr>
          <th align="right" >Cost Price (Rs.) </th>
          <td ><input name="tstCostPrice" type="text" id="tstCostPrice" value="0" size="12.5" /></td>
        </tr>
        <tr>
          <th colspan="2" align="center" ><input type="submit" name="Submit" value="Submit" /></th>
        </tr>
        <input type="hidden" name="MM_insert" value="frm_lab_test">
      </table>
    </form></td>
  </tr>
</table>
<br>
</body>
</html>
<?php
mysql_free_result($rs_GroupTest);
?>
