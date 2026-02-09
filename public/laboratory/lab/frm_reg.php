<?php require_once('Connections/smtlab_conn.php'); 
include_once('functions.php');

if (!isset($_SESSION)) {
  session_start();
}

/*
1 - Administration
2 - Data Entry Operator
3 - Viewer
*/

$MM_authorizedUsers = "1,2";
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




$MM_restrictGoTo = "index.php";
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
	case 2: 
		$usrGrp="2";
	break;
	default:
		die('This user group has no prviliages at this time');
}
$opd = ""; // Initialize to avoid warning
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

$vstDate = "-1";
if (isset($_POST['vstDate'])) {
  $vstDate = (get_magic_quotes_gpc()) ? $_POST['vstDate'] : addslashes($_POST['vstDate']);
}

elseif (isset($_GET['vstDate'])) {
  $vstDate = (get_magic_quotes_gpc()) ? $_GET['vstDate'] : addslashes($_GET['vstDate']);
}
else
{
	$vstDate = date('Y-m-d'); // today is default
}


function mysql2table($date) 
{           
    if(empty($date)) return "0000-00-00";
    // Replace space, slash, dot with hyphen to normalize
    $date = str_replace(array(' ', '/', '.'), '-', $date);
	$new = explode("-",$date);
    if(count($new) < 3) return "0000-00-00"; // fallback
	$a=array ($new[2], $new[1], $new[0]);
	return $n_date=implode("-", $a); 
}

function split_Date($old_date)
{
	//2008-12-07 ---- converted to --> 07-12-2008
	$year1 = substr($old_date, 0, 4); 
	$month1 = substr($old_date, 5, 2); 
	$day1 = substr($old_date, 8, 2); 
	return ($day1 . '-' . $month1 . '-' . $year1);
}

function AddClause(&$isWhere, $varName, $varValue)
{
	$strClause = "";
	if(trim($varValue) != '')
	{
		if($isWhere == FALSE)
		{
			$strClause = " WHERE " . $varName . " LIKE '%". $varValue . "%'";
			$isWhere = TRUE;
		}
		else
		{
			$strClause = " AND " . $varName . " LIKE '%". $varValue . "%'";
		}
	}
	return $strClause;
}

function AddClauseNum(&$isWhere, $varName, $varValue)
{
	$strClause = "";
	if(trim($varValue) != '')
	{
		if($isWhere == FALSE)
		{
			$strClause = " WHERE " . $varName . " = ". $varValue . " ";
			$isWhere = TRUE;
		}
		else
		{
			$strClause = " AND " . $varName . " = ". $varValue . " ";
		}
	}
	return $strClause;
}


$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frmReg") && ($_POST['btnSave']=="REGISTER")) {

$pntAge = 0;
if (isset($_POST['pntAge']) && $_POST['pntAge'] != "") {
  $pntAge = (get_magic_quotes_gpc()) ? $_POST['pntAge'] : addslashes($_POST['pntAge']);
}

$pntMon = 0;
if (isset($_POST['pntMon']) && $_POST['pntMon'] != "") {
  $pntMon = (get_magic_quotes_gpc()) ? $_POST['pntMon'] : addslashes($_POST['pntMon']);
}

$pntDay = 0;
if (isset($_POST['pntDay']) && $_POST['pntDay'] != "") {
  $pntDay = (get_magic_quotes_gpc()) ? $_POST['pntDay'] : addslashes($_POST['pntDay']);
}

$srvyId = 1;
if (isset($_POST['srvyId']) && $_POST['srvyId'] != "") {
  $srvyId = (get_magic_quotes_gpc()) ? $_POST['srvyId'] : addslashes($_POST['srvyId']);
}


$ucId = 0;
if (isset($_POST['ucId']) && $_POST['ucId'] != "") {
  $ucId = (get_magic_quotes_gpc()) ? $_POST['ucId'] : addslashes($_POST['ucId']);
}

$pntDOB = "0000-00-00";
if (isset($_POST['pntDOB']) && $_POST['pntDOB'] != "") {
  // Assuming input is dd-mm-yyyy or similar, convert to yyyy-mm-dd
  $pntDOB = (get_magic_quotes_gpc()) ? $_POST['pntDOB'] : addslashes($_POST['pntDOB']);
  $pntDOB = mysql2table($pntDOB); 
}

$flg = 0;
if($pntAge > 0 || $pntMon > 0 || $pntDay > 0)
{
	$yearVal = date("Y")-$pntAge;
    if($pntAge > 1000) {
        $yearVal = $pntAge; // Assume user entered Year of Birth directly
    }
	$pntDOB = date("Y-m-d", mktime(0,0,0, date("m")-$pntMon, date("d")-$pntDay, $yearVal));
	$flg = 1;
}

if($flg != 1)
{
	$date1 = $pntDOB; // $pntDOB is already YYYY-MM-DD from line 209
	$date2 = date('Y-m-d');
	$pntAge = floor((time() - strtotime($date1)) / 31556926);
	$lastDOB = date("Y-m-d", mktime(0,0,0, substr($date1,5,2), substr($date1,8,2), substr($date1,0,4)+$pntAge));
	$dayz = round(abs(strtotime($lastDOB) - strtotime($date2))/86400);
	
	$pntMon = floor($dayz / 30);
	$pntDay = $dayz - ($pntMon*30);
}	

	$insertSQL = sprintf("INSERT INTO tbl_smt_patient (pntName, pntDOB, pntAge, pntMon, pntDay, pntGender, pntContactNo, pntContactNo2, pntNoK, pntNIC, pntAddress, pntEmail, pntRegDate, srvyId, ucId) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, now(), %s, %s)",
					   GetSQLValueString(isset($_POST['pntName']) ? $_POST['pntName'] : '', "text"),
					   GetSQLValueString($pntDOB, "date"),
					   GetSQLValueString($pntAge, "int"),
					   GetSQLValueString($pntMon, "int"),
					   GetSQLValueString($pntDay, "int"),
                       GetSQLValueString(isset($_POST['pntGender']) ? $_POST['pntGender'] : 'M', "text"),
                       GetSQLValueString(isset($_POST['pntContactNo']) ? $_POST['pntContactNo'] : '', "text"),
                       GetSQLValueString(isset($_POST['pntContactNo2']) ? $_POST['pntContactNo2'] : '', "text"),
                       GetSQLValueString(isset($_POST['pntNoK']) ? $_POST['pntNoK'] : '', "text"),
                       GetSQLValueString(isset($_POST['pntNIC']) ? $_POST['pntNIC'] : '', "text"),					   
                       GetSQLValueString(isset($_POST['pntAddress']) ? $_POST['pntAddress'] : '', "text"), 
                       GetSQLValueString(isset($_POST['pntEmail']) ? $_POST['pntEmail'] : '', "text"), 					   
                       GetSQLValueString($srvyId, "int"),
					   GetSQLValueString($ucId, "int"));
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$Result1 = mysql_query($insertSQL, $smtlab_conn) or die(mysql_error());

	$pntId = mysql_insert_id();
	//$currentVisitFee = 100;

	mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsVT = "SELECT MAX(vstTokenNo) AS newTokenNo FROM tbl_smt_visit where LEFT(vstDate,10) = LEFT(now(), 10)";
	$rsVT = mysql_query($query_rsVT, $smtlab_conn) or die(mysql_error());
	$row_rsVT = mysql_fetch_assoc($rsVT);
	$totalRows_rsVT = mysql_num_rows($rsVT);
		if($totalRows_rsVT<1) {$vstTokenNo = 1;}
			else {$vstTokenNo = $row_rsVT['newTokenNo']+1;}
	
	
$docId = 0;
    if (isset($_POST['docId']) && $_POST['docId'] != "") {
        $docId = (get_magic_quotes_gpc()) ? $_POST['docId'] : addslashes($_POST['docId']);
    }

	$insertVisit = sprintf("INSERT INTO tbl_smt_visit (vstDate, vstTokenNo, pntId, docId) VALUES (now(), %s, %s, %s)",
		   GetSQLValueString($vstTokenNo, "int"),
		   GetSQLValueString($pntId, "int"),
           GetSQLValueString($docId, "int"));
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$Result1 = mysql_query($insertVisit, $smtlab_conn) or die(mysql_error());
	
	

  $insertGoTo = "frm_reg.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  //header(sprintf("Location: %s", $insertGoTo));
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frmReg") && (isset($_POST['btnSearch']) && $_POST['btnSearch']=="SEARCH")) {

	
	if (isset($_POST['pntName'])) 
	{
		$pntName = (get_magic_quotes_gpc()) ? $_POST['pntName'] : addslashes($_POST['pntName']);
		$whereClause .= AddClause($isWhere, 'pntName', $pntName);
	}
	if (isset($_POST['pntGender'])) 
	{
		$pntGender = (get_magic_quotes_gpc()) ? $_POST['pntGender'] : addslashes($_POST['pntGender']);
		$whereClause .= AddClause($isWhere, 'pntGender', $pntGender);
	}
	if (isset($_POST['pntAge'])) 
	{
		$pntAge = (get_magic_quotes_gpc()) ? $_POST['pntAge'] : addslashes($_POST['pntAge']);
		$whereClause .= AddClauseNum($isWhere, 'pntAge', $pntAge);
	}
	if (isset($_POST['pntMon'])) 
	{
		$pntMon = (get_magic_quotes_gpc()) ? $_POST['pntMon'] : addslashes($_POST['pntMon']);
		$whereClause .= AddClauseNum($isWhere, 'pntMon', $pntMon);
	}
	if (isset($_POST['pntDay'])) 
	{
		$pntDay = (get_magic_quotes_gpc()) ? $_POST['pntDay'] : addslashes($_POST['pntDay']);
		$whereClause .= AddClauseNum($isWhere, 'pntDay', $pntDay);
	}
	if (isset($_POST['srvyId'])) 
	{
		$srvyId = (get_magic_quotes_gpc()) ? $_POST['srvyId'] : addslashes($_POST['srvyId']);
		$whereClause .= AddClauseNum($isWhere, 'tbl_smt_patient.srvyId', $srvyId);
	}	
	if (isset($_POST['ucId'])) 
	{
		$ucId = (get_magic_quotes_gpc()) ? $_POST['ucId'] : addslashes($_POST['ucId']);
		$whereClause .= AddClauseNum($isWhere, 'ucId', $ucId);
	}
	if (isset($_POST['pntAddress'])) 
	{
		$pntAddress = (get_magic_quotes_gpc()) ? $_POST['pntAddress'] : addslashes($_POST['pntAddress']);
		$whereClause .= AddClause($isWhere, 'pntAddress', $pntAddress);
	}
	if (isset($_POST['pntEmail'])) 
	{
		$pntEmail = (get_magic_quotes_gpc()) ? $_POST['pntEmail'] : addslashes($_POST['pntEmail']);
		$whereClause .= AddClause($isWhere, 'pntEmail', $pntEmail);
	}
	if (isset($_POST['pntContactNo'])) 
	{
		$pntContactNo = (get_magic_quotes_gpc()) ? $_POST['pntContactNo'] : addslashes($_POST['pntContactNo']);
		$whereClause .= AddClause($isWhere, 'pntContactNo', $pntContactNo);
	}
	if (isset($_POST['pntContactNo2'])) 
	{
		$pntContactNo2 = (get_magic_quotes_gpc()) ? $_POST['pntContactNo2'] : addslashes($_POST['pntContactNo2']);
		$whereClause .= AddClause($isWhere, 'pntContactNo2', $pntContactNo2);
	}
	if (isset($_POST['pntNoK'])) 
	{
		$pntNoK = (get_magic_quotes_gpc()) ? $_POST['pntNoK'] : addslashes($_POST['pntNoK']);
		$whereClause .= AddClause($isWhere, 'pntNoK', $pntNoK);
	}
	if (isset($_POST['pntNIC'])) 
	{
		$pntNIC = (get_magic_quotes_gpc()) ? $_POST['pntNIC'] : addslashes($_POST['pntNIC']);
		$whereClause .= AddClause($isWhere, 'pntNIC', $pntNIC);
	}
	if (isset($_POST['pntId']) && $_POST['pntId'] != "") 
	{
		$whereClause = '';
		$whereClause = " WHERE pntId = " . $_POST['pntId'];
	}	 
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPnt = "SELECT * FROM tbl_smt_patient " . $whereClause . " ORDER BY pntId ASC";
	$rsPnt = mysql_query($query_rsPnt, $smtlab_conn) or die(mysql_error());
	$row_rsPnt = mysql_fetch_assoc($rsPnt);
	$totalRows_rsPnt = mysql_num_rows($rsPnt);  
	$vstId = 0;
}
elseif ((isset($_POST["MM_search"])) && ($_POST["MM_search"] == "frmSearch")) {
	
	$searchQuery = (get_magic_quotes_gpc()) ? $_POST['pntId'] : addslashes($_POST['pntId']); 
    $searchContact = (get_magic_quotes_gpc()) ? $_POST['searchContact'] : addslashes($_POST['searchContact']);

	mysql_select_db($database_smtlab_conn, $smtlab_conn);
    
    $whereLab = "1=0";
    if($searchQuery != "") $whereLab .= " OR pntId = '$searchQuery' OR pntName LIKE '%$searchQuery%'";
    if($searchContact != "") $whereLab .= " OR pntContactNo LIKE '%$searchContact%'";

    $whereHMS = "1=0";
    if($searchQuery != "") $whereHMS .= " OR id = '$searchQuery' OR name LIKE '%$searchQuery%'";
    if($searchContact != "") $whereHMS .= " OR contact LIKE '%$searchContact%'";

	$query_rsPnt = "
    (SELECT pntId, pntName, pntAge, pntGender, pntContactNo, pntAddress, pntDOB, 'LAB' as source 
     FROM tbl_smt_patient 
     WHERE $whereLab LIMIT 20)
    UNION ALL
    (SELECT id as pntId, name as pntName, age as pntAge, gender as pntGender, contact as pntContactNo, address as pntAddress, '0000-00-00' as pntDOB, 'HMS' as source 
     FROM patients 
     WHERE $whereHMS LIMIT 20)
    ";

	$rsPnt = mysql_query($query_rsPnt, $smtlab_conn) or die(mysql_error());
	$row_rsPnt = mysql_fetch_assoc($rsPnt);
	$totalRows_rsPnt = mysql_num_rows($rsPnt);  
	$vstId = 0;
}
else //in by-default case i.e. when searching is not reqiured
{

	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPnt = "SELECT * FROM tbl_smt_patient, tbl_smt_visit, tbl_smt_survey 
	WHERE tbl_smt_patient.pntId = tbl_smt_visit.pntId 
	AND tbl_smt_patient.srvyId = tbl_smt_survey.srvyId 
	
	AND LEFT(vstDate,10) = '$vstDate' ORDER BY vstId DESC";
	$rsPnt = mysql_query($query_rsPnt, $smtlab_conn) or die(mysql_error());
	$row_rsPnt = mysql_fetch_assoc($rsPnt);
	$totalRows_rsPnt = mysql_num_rows($rsPnt);
	$vstId = isset($row_rsPnt['vstId']) ? $row_rsPnt['vstId'] : 0;
}

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsDates = "SELECT DISTINCT LEFT(vstDate,10) AS vstDate FROM tbl_smt_visit ORDER BY vstDate DESC";
$rsDates = mysql_query($query_rsDates, $smtlab_conn) or die(mysql_error());
$row_rsDates = mysql_fetch_assoc($rsDates);
$totalRows_rsDates = mysql_num_rows($rsDates);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsTown = "SELECT * FROM tbl_smt_town";
$rsTown = mysql_query($query_rsTown, $smtlab_conn) or die(mysql_error());
$row_rsTown = mysql_fetch_assoc($rsTown);
$totalRows_rsTown = mysql_num_rows($rsTown);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsSource = "SELECT * FROM tbl_smt_visitsource";
$rsSource = mysql_query($query_rsSource, $smtlab_conn) or die(mysql_error());
$row_rsSource = mysql_fetch_assoc($rsSource);
$totalRows_rsSource = mysql_num_rows($rsSource);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsSurvey = "SELECT * FROM tbl_smt_survey WHERE srvyId NOT IN (2,6,7)";
$rsSurvey = mysql_query($query_rsSurvey, $smtlab_conn) or die(mysql_error());
$row_rsSurvey = mysql_fetch_assoc($rsSurvey);
$totalRows_rsTown = mysql_num_rows($rsSurvey);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsUC = "SELECT * FROM tbl_smt_uc ORDER BY ucName";
$rsUC = mysql_query($query_rsUC, $smtlab_conn) or die(mysql_error());
$row_rsUC = mysql_fetch_assoc($rsUC);
$totalRows_rsUC = mysql_num_rows($rsUC);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
// Fetch doctors from phar_doctors if possible, or fallback to tbl_smt_doctor if populated. Assuming phar_doctors.
$query_rsDocs = "SELECT * FROM phar_doctors ORDER BY name ASC";
$rsDocs = mysql_query($query_rsDocs, $smtlab_conn); // Might fail if table not in same DB? No, verified same DB 'hms'.
if(!$rsDocs) {
    // Fallback or error handling
    $query_rsDocs = "SELECT * FROM tbl_smt_doctor";
    $rsDocs = mysql_query($query_rsDocs, $smtlab_conn) or die(mysql_error());
}
$row_rsDocs = mysql_fetch_assoc($rsDocs);
$totalRows_rsDocs = mysql_num_rows($rsDocs);

if($opd == "")
{
	$opd = isset($row_rsPnt['pntId']) ? $row_rsPnt['pntId'] : 0;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <script src="jquery.min.js"></script>
   <title>SMARTHealth | Patient Registration</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script src="shortcut.js" type="text/javascript"></script>
<script src="calendar_js.js" type="text/javascript"></script>

<script language="javascript">
function cmbChanged()
{
	document.frmMainMenu.action = location.href;
	document.frmMainMenu.submit();
}
function opdDone(fId,pId)
{
	/*if (confirm("Are you sure you want to add OPD")) 
	{
		document.frm_opd.vstId.value = pId;
		document.frm_opd.ftlId.value = fId;	
		document.frm_opd.submit();
	}*/
	return false; //Temporary cancel
}
function pntRegister()
{
	if (confirm("Are you sure to Resister a Patient")) 
	{
		document.frmReg.btnSave.value = 'REGISTER';
		document.frmReg.submit();
	}
	else
		return false;
		//document.frmReg.MM_insert.value = '';
}
function pntSearch()
{
	if (confirm("Are you sure to Search")) 
	{
		document.frmReg.btnSearch.value = 'SEARCH';
		document.frmReg.submit();
	}
	else
		document.frmReg.MM_insert.value = '';
}
/*
shortcut.add("Ctrl+O",function() {

	window.open("saf_pntPrint.php?pntId=<?php //echo $opd;?>");
});
*/
function validate()
{
	if(document.frmReg.pntGender.value == "")
	{
		alert("Please Select Gender....");
		document.frmReg.pntGender.focus();
		return false;
	}
	/*if(document.frmReg.ucId.value == "")
	{
		alert("Please Select UC....");
		document.frmReg.ucId.focus();
		return false;
	}*/
	if(document.frmReg.pntName.value == "")
	{
		alert("Please Enter Name....");
		document.frmReg.pntName.focus();
		return false;
	}
	c1 = document.frmReg.pntContactNo.value;
	c1_chck = c1.search("-");
	if(c1_chck!="-1")
	{
		alert("Remove Dash From the CellNo");
		document.frmReg.pntContactNo.select();
		document.frmReg.pntContactNo.focus();
		return false;
	}
	
	c2 = document.frmReg.pntContactNo2.value;
	c2_chck = c2.search("-");
	if(c2_chck!="-1")
	{
		alert("Remove Dash From the CellNo");
		document.frmReg.pntContactNo2.focus();
		return false;
	}

	nic = document.frmReg.pntNIC.value;
	nic_check = nic.search("-");
	if(nic_check!="-1")
	{
		alert("Remove Dashes From the NIC");
		document.frmReg.pntNIC.focus();
		return false;
	}
	

	return true;
}

</script>
<style type="text/css">


<!--
body {
	background-image: url(images/bg.png);
}
.style5 {font-family: Verdana, Arial, Helvetica, sans-serif; color: #FFFFFF; font-size: 12px; }
.style6 {font-size: 13px; font-family:Arial;}
.style7 {font-family: Verdana, Arial, Helvetica, sans-serif}
.style14 {color: #FFFFFF; font-weight: bold; font-size: 16px; }
.style17 {color: #FFFFFF}
.style2 {font-family: Geneva, Arial, Helvetica, sans-serif}
body {
	background-image: url(images/bg.png);
}
.lookup-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #ddd;
    border-radius: 0 0 4px 4px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    z-index: 1000;
    display: none;
    max-height: 200px;
    overflow-y: auto;
}

.lookup-item {
    padding: 10px;
    cursor: pointer;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
}

.lookup-item:hover {
    background: #f9f9f9;
}

.lookup-item .p-name { font-weight: bold; color: #333; }
.lookup-item .p-info { font-size: 11px; color: #777; }
.lookup-item .p-source { font-size: 9px; background: #eee; padding: 2px 4px; border-radius: 3px; }

-->
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>

<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">
    <?php include_once('hnav.php'); ?>
    </td>
  </tr>
</table>
    <div class="content-wrapper full-width">
        <h2 style="margin-top:0; border-bottom:1px solid #eee; padding-bottom:10px; color:#2c3e50;">Patient Registration & List</h2>
        
        <div class="split-layout-container">
            <!-- LEFT COLUMN: REGISTRATION FORM -->
            <div class="registration-form-side">
                <form action="" method="post" name="frmReg" id="frmReg" onsubmit="return validate()">
                    <div class="reg-form-container">
                        
                        <!-- Personal Info -->
                        <div class="form-section-title">Personal Information</div>
                        
                        <div class="form-group full-width" style="position:relative;">
                            <label class="form-label">Patient Name</label>
                            <input type="text" name="pntName" id="pntName" tabindex="1" placeholder="Enter Full Name" required autocomplete="off" />
                            <div id="lookup-results" class="lookup-dropdown"></div>
                        </div>

                        <div class="form-group full-width">
                            <label class="form-label">Age / Date of Birth</label>
                            <div style="display:flex; gap:10px; align-items:center;">
                                <div class="age-group" style="flex:2; display:flex; gap:5px;">
                                    <!-- Hidden fields for backend compatibility -->
                                    <input type="hidden" name="pntAge" id="pntAge" value="0">
                                    <input type="hidden" name="pntMon" id="pntMon" value="0">
                                    <input type="hidden" name="pntDay" id="pntDay" value="0">

                                    <!-- Visible UI -->
                                    <input type="number" id="ageValue" placeholder="Age" class="form-control" style="flex:1; padding:5px;" oninput="updateAgeFields()" onchange="updateAgeFields()" />
                                    <select id="ageUnit" class="form-control" style="flex:1; padding:5px;" onchange="updateAgeFields()">
                                        <option value="years">Years</option>
                                        <option value="months">Months</option>
                                        <option value="days">Days</option>
                                    </select>

                                    <script>
                                    function updateAgeFields() {
                                        const val = document.getElementById('ageValue').value || 0;
                                        const unit = document.getElementById('ageUnit').value;
                                        
                                        // Reset all
                                        document.getElementById('pntAge').value = 0;
                                        document.getElementById('pntMon').value = 0;
                                        document.getElementById('pntDay').value = 0;

                                        if(unit === 'years') document.getElementById('pntAge').value = val;
                                        else if(unit === 'months') document.getElementById('pntMon').value = val;
                                        else if(unit === 'days') document.getElementById('pntDay').value = val;
                                    }
                                    </script>
                                </div>
                                <!-- DOB input removed as per user request (calculated from age) -->
                                <input type="hidden" name="pntDOB" id="pntDOB" value="" />
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Gender</label>
                             <select name="pntGender" tabindex="5">
                                <option value="">Select</option>
                                <option value="M">Male</option>
                                <option value="F">Female</option>
                              </select>
                        </div>
                        
                        <!-- CNIC removed as per user request -->

                        <div class="form-group full-width">
                             <label class="form-label">Address</label>
                             <textarea name="pntAddress" id="pntAddress" rows="1" tabindex="6" placeholder="Enter Full Address"></textarea>
                        </div>

                        <div class="form-section-title">Contact & Referral</div>

                        <div class="form-group">
                             <label class="form-label">Contact No</label>
                             <input type="text" name="pntContactNo" id="pntContactNo" tabindex="7" />
                        </div>
                        <!-- Source / Reference removed as per user request -->
                        <input type="hidden" name="srvyId" value="1">
                        
                        <div class="form-group full-width">
                             <label class="form-label">Referred By Doctor</label>
                             <div style="display:flex; align-items:center; gap:10px;">
                                <input type="checkbox" id="chkRefer" onclick="if(this.checked){document.getElementById('docId').style.display='block';}else{document.getElementById('docId').style.display='none'; document.getElementById('docId').value='';}" />
                                <label for="chkRefer" style="font-weight:normal; margin:0;">Internal Doctor?</label>
                                <select name="docId" id="docId" style="display:none; flex:1;" tabindex="11">
                                    <option value="">-- Select Doctor --</option>
                                    <?php
                                    if($totalRows_rsDocs > 0) {
                                        do {
                                            ?>
                                            <option value="<?php echo $row_rsDocs['id']; ?>"><?php echo $row_rsDocs['name']; ?></option>
                                            <?php
                                        } while ($row_rsDocs = mysql_fetch_assoc($rsDocs));
                                          $rows = mysql_num_rows($rsDocs);
                                           if($rows > 0) {
                                               mysql_data_seek($rsDocs, 0);
                                               $row_rsDocs = mysql_fetch_assoc($rsDocs);
                                           }
                                    }
                                    ?>
                                </select>
                             </div>
                        </div>

                         <div class="form-group full-width" style="margin-top:10px;">
                             <div style="background:#f9f9f9; padding:10px; border:1px solid #eee; text-align:right; border-radius:4px;">
                                <span style="float:left; font-size:11px; color:#888; line-height:30px;"><?php echo date('d-M-Y h:i A');?></span>
                                <input type="hidden" name="MM_insert" value="frmReg" />
                                <input name="btnSave" type="submit" id="btnSave" tabindex="12" value="REGISTER" class="btn-primary" style="padding:6px 20px;" />
                             </div>
                        </div>

                    </div>
                </form>
            </div>

            <!-- RIGHT COLUMN: SEARCH & PATIENT LIST -->
            <div class="patient-list-side">
                <!-- Search & Filters Row -->
                <div style="display:flex; gap:15px; margin-bottom:15px; align-items: start;">
                    <div style="flex:1;">
                         <form action="" method="post" name="frmSearch" id="frmSearch" style="margin:0;">
                            <div class="search-card" style="padding:10px; display:flex; gap:10px; align-items:flex-end;">
                                <div style="flex:1;">
                                    <label class="form-label" style="font-size:11px;">MR Number / Name</label>
                                    <input type="text" name="pntId" placeholder="ID or Name" style="padding:6px;" />
                                </div>
                                <div style="flex:1;">
                                    <label class="form-label" style="font-size:11px;">Contact No</label>
                                    <input type="text" name="searchContact" placeholder="e.g. 0300..." style="padding:6px;" />
                                </div>
                                <input type="submit" value="SEARCH" class="btn-primary" style="padding:8px 15px;"/>
                                <input type="hidden" name="MM_search" id="MM_search" value="frmSearch" />
                            </div>
                        </form>
                    </div>
                    
                    <div style="background:white; border:1px solid #ddd; padding:10px; border-radius:4px; box-shadow:0 1px 3px rgba(0,0,0,0.1);">
                         <form id="frmMainMenu" name="frmMainMenu" method="post" action="frm_reg.php" style="margin:0; display:flex; align-items:center; gap:10px;">
                            <label style="font-weight:bold; font-size:12px;">VIEW DATE:</label>
                            <select name="vstDate" id="vstDate" onchange="cmbChanged()" style="padding:5px;">
                                <option value="<?php echo date('Y-m-d');?>">Today</option>
                                <?php
                                do {  
                                ?>
                                <option value="<?php echo $row_rsDates['vstDate'];?>" <?php if($row_rsDates['vstDate'] == $vstDate){?>selected="selected" <?php }?>> <?php echo split_Date($row_rsDates['vstDate']);?></option>
                                <?php
                                } while ($row_rsDates = mysql_fetch_assoc($rsDates));
                                  $rows = mysql_num_rows($rsDates);
                                  if($rows > 0) {
                                      mysql_data_seek($rsDates, 0);
                                      $row_rsDates = mysql_fetch_assoc($rsDates);
                                  }
                                ?>
                            </select>
                        </form>
                    </div>
                </div>

                <!-- The List Table -->
                <div style="background:white; border:1px solid #eee; border-radius:4px; max-height: 700px; overflow-y: auto;">
                    <?php if($vstId!=0) { ?>
                        <table class="data-table" id="rpt_table">
                          <thead>
                          <tr>
                            <th>S#</th>
                            <th>MRNo</th>
                            <th>Name</th>
                            <th>Age/Sex</th>
                            <th>Contact</th>
                            <th>Address</th>
                            <th>Actions</th>
                          </tr>
                          </thead>
                          <tbody>
                          <?php 
                          $i=$totalRows_rsPnt;
                          if($totalRows_rsPnt>0) {		  
                              do { 
                                mysql_select_db($database_smtlab_conn, $smtlab_conn);
                                $query_rsFees = "SELECT opdFee FROM tbl_smt_opd where vstId = " . $row_rsPnt['vstId'];
                                $rsFees = mysql_query($query_rsFees, $smtlab_conn) or die(mysql_error());
                                $row_rsFees = mysql_fetch_assoc($rsFees);
                                $opdFee = ($row_rsFees) ? $row_rsFees['opdFee'] : 0;	
                          ?>
                          <tr>
                            <td align="center"><?php echo $i; ?></td>
                            <td align="center"><b><?php echo $row_rsPnt['pntId']; ?></b></td>
                            <td <?php if($opdFee>100) echo 'style="color:red;"'; ?>><?php echo strtoupper ($row_rsPnt['pntName']); ?></td>
                            <td align="center" style="font-size:11px;"><?php findAge($row_rsPnt['pntDOB']); ?> / <?php echo $row_rsPnt['pntGender']; ?></td>
                            <td><?php echo $row_rsPnt['pntContactNo']; ?></td>
                            <td style="font-size:11px;"><?php echo substr($row_rsPnt['pntAddress'], 0, 30); ?>...</td>
                            <td align="center" style="white-space:nowrap;">
                                <a href="frm_investigation.php?vstId=<?php  echo $row_rsPnt['vstId'];?>" title="Investigation" class="action-icon-btn"><i class="fa fa-flask"></i></a>
                                <a href="frm_reg_edit.php?vstId=<?php  echo $row_rsPnt['vstId'];?>&amp;pntId=<?php  echo $row_rsPnt['pntId'];?>" title="Update" class="action-icon-btn"><i class="fa fa-pencil"></i></a>
                            </td>
                          </tr>
                          <?php 
                              $i--;
                              } while ($row_rsPnt = mysql_fetch_assoc($rsPnt)); 
                          }		  
                          ?>
                        </tbody>
                        </table>
                        <div style="padding:8px; background:#f5f5f5; text-align:right; font-size:12px; font-weight:bold; border-top:1px solid #ddd;">
                             Total: <?php echo $totalRows_rsPnt;?>
                        </div>
                    <?php } 
                    if($vstId==0) { ?>
                        <table class="data-table" id="rpt_table">
                          <thead>
                          <tr>
                            <th>S#</th>
                            <th>MRNo</th>
                            <th>Name</th>
                            <th>Age/Sex</th>
                            <th>Contact</th>
                            <th>Visit History</th>
                            <th>Actions</th>
                          </tr>
                          </thead>
                          <tbody>
                          <?php 
                          $i=1;
                          if($totalRows_rsPnt>0) {		  
                              do { 
                                mysql_select_db($database_smtlab_conn, $smtlab_conn);
                                $query_rsVisit = "SELECT vstId, pntId, LEFT(vstDate,10) AS vDate FROM tbl_smt_visit where pntId = " . $row_rsPnt['pntId'] . " ORDER BY vstId DESC LIMIT 3";
                                $rsVisit = mysql_query($query_rsVisit, $smtlab_conn) or die(mysql_error());
                                $row_rsVisit = mysql_fetch_assoc($rsVisit);
                          ?>
                          <tr>
                            <td align="center"><?php echo $i; ?></td>
                            <td align="center"><b><?php echo $row_rsPnt['pntId']; ?></b></td>
                            <td><?php echo strtoupper ($row_rsPnt['pntName']); ?></td>
                            <td align="center" style="font-size:11px;">
                                 <?php 
                                    if(isset($row_rsPnt['pntDOB']) && $row_rsPnt['pntDOB'] != '0000-00-00') {
                                        findAge($row_rsPnt['pntDOB']); 
                                    } else {
                                        echo "<b>" . (isset($row_rsPnt['pntAge']) ? $row_rsPnt['pntAge'] : 0) . "</b><font size=1>Yrs</font>";
                                    }
                                 ?> / <?php echo $row_rsPnt['pntGender']; ?>
                             </td>
                            <td><?php echo $row_rsPnt['pntContactNo']; ?></td>
                            <td><?php do{ ?>
                                <span class="badge" style="background:#eee; padding:1px 4px; border-radius:3px; margin:1px; display:inline-block;"><a href="frm_investigation.php?vstId=<?php  echo $row_rsVisit['vstId'];?>" style="color:#2c3e50; font-size:10px;"><?php echo date('d-M-y',strtotime($row_rsVisit['vDate']));?></a></span>
                              <?php } while($row_rsVisit = mysql_fetch_assoc($rsVisit));?></td>
                            <td align="center" style="white-space:nowrap;">
                                 <?php if(isset($row_rsPnt['source']) && $row_rsPnt['source'] == 'LAB') { ?>
                                    <form method="get" action="re_visit.php" style="display:inline-block; margin:0;">
                                        <input type="hidden" name="pntId" value="<?php echo $row_rsPnt['pntId'];?>" />
                                        <button type="submit" class="btn-revisit" style="padding:2px 5px;">ReVisit</button>
                                    </form>
                                    <a href="frm_reg_edit.php?pntId=<?php  echo $row_rsPnt['pntId'];?>" title="Update" class="action-icon-btn"><i class="fa fa-pencil"></i></a>
                                 <?php } else { ?>
                                    <button type="button" class="btn-primary" style="padding:2px 8px; font-size:10px;" onclick='selectHmsPatient(<?php echo json_encode($row_rsPnt); ?>)'>SELECT</button>
                                 <?php } ?>
                             </td>
                          </tr>
                          <?php 
                              $i++;
                              } while ($row_rsPnt = mysql_fetch_assoc($rsPnt)); 
                          }		  
                          ?>
                        </tbody>
                        </table>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<form name="frm_opd" method="post" action="aims_opd.php">
<input type="hidden" name="vstId" id="vstId" />
<input type="hidden" name="ftlId" id="ftlId" />
</form>

<script src="jquery-latest.min.js"></script>
<script>
$(document).ready(function() {
    var $nameInput = $('#pntName');
    var $results = $('#lookup-results');

    $nameInput.on('keyup', function() {
        var term = $(this).val();
        if (term.length < 2) {
            $results.hide();
            return;
        }

        $.getJSON('api/search_patients_hms.php', { term: term }, function(data) {
            if (data.length > 0) {
                var html = '';
                data.forEach(function(p) {
                    html += '<div class="lookup-item" data-json=\'' + JSON.stringify(p).replace(/'/g, "&apos;") + '\'>';
                    html += '  <div>';
                    html += '    <div class="p-name">' + p.name + '</div>';
                    html += '    <div class="p-info">' + (p.age || '') + 'Y | ' + (p.gender || '') + ' | ' + (p.contact || '') + '</div>';
                    html += '  </div>';
                    html += '  <div class="p-source">' + p.source + '</div>';
                    html += '</div>';
                });
                $results.html(html).show();
            } else {
                $results.hide();
            }
        });
    });

    $(document).on('click', '.lookup-item', function() {
        var p = $(this).data('json');
        $('#pntName').val(p.name);
        $('#pntAge').val(p.age);
        $('select[name="pntGender"]').val(p.gender);
        $('#pntContactNo').val(p.contact);
        $('#pntAddress').val(p.address);
        $results.hide();
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('.form-group').length) {
            $results.hide();
        }
    });

    window.selectHmsPatient = function(p) {
        $('#pntName').val(p.pntName);
        $('#pntAge').val(p.pntAge);
        $('select[name="pntGender"]').val(p.pntGender);
        $('#pntContactNo').val(p.pntContactNo);
        $('#pntAddress').val(p.pntAddress);
        // Scroll to form
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };
});
</script>
</body>

</html>
