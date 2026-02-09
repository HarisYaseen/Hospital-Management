<?php require_once('Connections/smtlab_conn.php'); 
require_once('functions.php'); 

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

$pntId = "-1";
if (isset($_GET['pntId'])) {
  $pntId = (get_magic_quotes_gpc()) ? $_GET['pntId'] : addslashes($_GET['pntId']);
}

$vstId = "-1";
if (isset($_GET['vstId'])) {
  $vstId = (get_magic_quotes_gpc()) ? $_GET['vstId'] : addslashes($_GET['vstId']);
}



function split_Date($old_date)
{
	//2008-12-07 ---- converted to --> 07-12-2008
	$year1 = substr($old_date, 0, 4); 
	$month1 = substr($old_date, 5, 2); 
	$day1 = substr($old_date, 8, 2); 
	return ($day1 . '-' . $month1 . '-' . $year1);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frmReg")) {
 $UPDATESQL = sprintf("UPDATE tbl_smt_patient SET pntName = %s, pntAge = %s, pntMon = %s, pntDay = %s, survey = %s, pntGender = %s, pntContactNo = %s, pntContactNo2 = %s, pntNoK = %s, pntNIC = %s, pntAddress = %s, ucId = %s WHERE pntId = %s",
					   GetSQLValueString($_POST['pntName'], "text"), 
                       GetSQLValueString($_POST['pntAge'], "int"),
					   GetSQLValueString($_POST['pntMon'], "int"),
					   GetSQLValueString($_POST['pntDay'], "int"),
					   GetSQLValueString($_POST['survey'], "int"),					   
                       GetSQLValueString($_POST['pntGender'], "text"),
                       GetSQLValueString($_POST['pntContactNo'], "text"),
                       GetSQLValueString($_POST['pntContactNo2'], "text"),
                       GetSQLValueString($_POST['pntNoK'], "text"),
                       GetSQLValueString($_POST['pntNIC'], "text"),					   
                       GetSQLValueString($_POST['pntAddress'], "text"),					   					   
					   GetSQLValueString($_POST['ucId'], "int"),					   					   
					   GetSQLValueString($_POST['pntId'], "int"));

  mysql_select_db($database_smtlab_conn, $smtlab_conn);
  $Result1 = mysql_query($UPDATESQL, $smtlab_conn) or die(mysql_error());
	
	
  /*$insertGoTo = "aims_reg.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }*/
  //header(sprintf("Location: %s", $insertGoTo));
}

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsOrgId = "SELECT orgId FROM tbl_smt_visit WHERE vstId = $vstId";
$rsOrgId = mysql_query($query_rsOrgId, $smtlab_conn) or die(mysql_error());
$row_rsOrgId = mysql_fetch_assoc($rsOrgId);
$totalRows_rsOrgId = mysql_num_rows($rsOrgId);
$orgId = $row_rsOrgId['orgId'];
	
if ((isset($_POST["MM_Test"])) && ($_POST["MM_Test"] == "frmTest"))
{
	$vstId = $_POST['vstId'];
	$tstId = $_POST['tstId'];
	
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsOpdDP = "SELECT opdId FROM tbl_smt_opd WHERE vstId = " . $vstId;
	$rsOpdDP = mysql_query($query_rsOpdDP, $smtlab_conn) or die(mysql_error());
	$row_rsOpdDP = mysql_fetch_assoc($rsOpdDP);
	$totalRows_rsOpdDP = mysql_num_rows($rsOpdDP);
	
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsDPT = "SELECT labtPrice FROM tbl_smt_labtest, tbl_smt_lab  
	WHERE tbl_smt_labtest.labId = tbl_smt_lab.labId  
	AND tstId IN (59,60) 
	AND labtPrice = 0 
	AND vstId = " . $vstId; //Blood Sugar (R / F)
	$rsDPT = mysql_query($query_rsDPT, $smtlab_conn) or die(mysql_error());
	$row_rsDPT = mysql_fetch_assoc($rsDPT);
	$totalRows_rsDPT = mysql_num_rows($rsDPT);


	if($totalRows_rsDPT<1 && $totalRows_rsOpdDP>0)
	{
		mysql_select_db($database_smtlab_conn, $smtlab_conn);		
		$insertLab = sprintf("
		INSERT INTO tbl_smt_lab (labDateIn, labFeeDone, labTestIdz, vstId)
		VALUES(now(), 1, '$tstId', %s)", $vstId);
		$Result6 = mysql_query($insertLab, $smtlab_conn) or die(mysql_error());
		$labId = mysql_insert_id();
		
		$feeTimeNo = getNextFeeTimeNo($vstId);
	
		$insertOPDLabTestFee = sprintf("
		INSERT INTO tbl_smt_fees (feeFee, ftlId, feeTimeNo, feeDate, feeIsDebit, vstId, forgId, usrId)
		VALUES(0, 4, %s, now(), 1, %s, %s, %s)", $feeTimeNo, $vstId, $orgId, $usrId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result = mysql_query($insertOPDLabTestFee, $smtlab_conn) or die(mysql_error());	
		$feeId = mysql_insert_id();
		
		$insertLabTestDetail = sprintf("
		INSERT INTO tbl_smt_labtest (tstId, labtPrice, labId, feeId)
		VALUES(%s, 0, %s, %s)", $tstId, $labId, $feeId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result4 = mysql_query($insertLabTestDetail, $smtlab_conn) or die(mysql_error());
	}
}

if ((isset($_POST["MM_TypeUpdate"])) && ($_POST["MM_TypeUpdate"] == "frm_Type"))
{
	$vstId = $_POST['vstId'];
	$pntId = $_POST['pntId'];
	$vorgId = $_POST['vorgId'];
	
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsFees = "SELECT * FROM tbl_smt_fees where vstId = " . $vstId;
	$rsFees = mysql_query($query_rsFees, $smtlab_conn) or die(mysql_error());
	$row_rsFees = mysql_fetch_assoc($rsFees);
	$totalRows_rsFees = mysql_num_rows($rsFees);

	if($totalRows_rsFees<1) //to stop duplication of OPD (Gen / Sep)
	{
	
		$updateType = sprintf("
				UPDATE tbl_smt_visit 
				SET  orgId = %s						   
				WHERE vstId = %s",
				$vorgId, $vstId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$ResultOpdDoctor = mysql_query($updateType, $smtlab_conn) or die(mysql_error());
	}
	else
	{
		echo "<script>alert('Cannot Change || Fee Has already Taken');</script>";
	}
}


if ((isset($_POST["MM_OPDUpdate"])) && ($_POST["MM_OPDUpdate"] == "frmOPDUpdate"))
{
	$vstId = $_POST['vstId'];
	$pntId = $_POST['pntId'];
	$docId = $_POST['docId2'];
	
	if($docId<8)
	{	
		$updateOpdDoctor = sprintf("
				UPDATE tbl_smt_opd 
				SET  docId = %s						   
				WHERE vstId = %s",
				$docId, $vstId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$ResultOpdDoctor = mysql_query($updateOpdDoctor, $smtlab_conn) or die(mysql_error());
	}
}

if ((isset($_POST["MM_OPD"])) && ($_POST["MM_OPD"] == "frmOPD"))
{
	$vstId = $_POST['vstId'];
	$docId = $_POST['docId'];
	$ftlId = 2;
	
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPatientFee = "SELECT opdId FROM tbl_smt_opd where vstId = " . $vstId . " AND docId = "  . $docId;
	$rsPatientFee = mysql_query($query_rsPatientFee, $smtlab_conn) or die(mysql_error());
	$row_rsPatientFee = mysql_fetch_assoc($rsPatientFee);
	$totalRows_rsPatientFee = mysql_num_rows($rsPatientFee);

	if($totalRows_rsPatientFee<1) //to stop duplication of OPD (Gen / Sep)
	{
		$tdy = date('Y-m-d');
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsOpdToken = "SELECT MAX(opdTokenNo)+1 as TokenNo FROM tbl_smt_opd where LEFT(opdDateIn,10) = '" . $tdy . "' AND docId = " . $docId;
		$rsOpdToken = mysql_query($query_rsOpdToken, $smtlab_conn) or die(mysql_error());
		$row_rsOpdToken = mysql_fetch_assoc($rsOpdToken);
		$totalRows_rsOpdToken = mysql_num_rows($rsOpdToken);	
		if($row_rsOpdToken['TokenNo']==NULL)
		{
			$TokenNo = 1;
		}
		else
		{
			$TokenNo = $row_rsOpdToken['TokenNo'];
		}
		
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsDocFee = "SELECT docFee FROM tbl_smt_doctor where docId = " . $docId;
		$rsDocFee = mysql_query($query_rsDocFee, $smtlab_conn) or die(mysql_error());
		$row_rsDocFee = mysql_fetch_assoc($rsDocFee);
		$totalRows_rsDocFee = mysql_num_rows($rsDocFee);
		$feeFee = $row_rsDocFee['docFee'];
		
		$feeTimeNo = getNextFeeTimeNo($vstId);
			
		$insertRegFee = sprintf("
		INSERT INTO tbl_smt_fees (feeFee, ftlId, feeTimeNo, feeDate, feeIsDebit, vstId, forgId, usrId)
		VALUES(%s, %s, %s, now(), 1, %s, %s, %s)", $feeFee, $ftlId, $feeTimeNo, $vstId, $orgId, $usrId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result = mysql_query($insertRegFee, $smtlab_conn) or die(mysql_error());	
		$feeId = mysql_insert_id();
		
		$insertOPD = sprintf("
		INSERT INTO tbl_smt_opd (opdDateIn, opdTokenNo, opdFee, opdType, docId, vstId, feeId)
		VALUES(now(), %s, %s, 2, %s, %s, %s)", $TokenNo, $feeFee, $docId, $vstId, $feeId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result = mysql_query($insertOPD, $smtlab_conn) or die(mysql_error());	
	
			$opdId = mysql_insert_id();

			$insertOPDHistory = sprintf("
			INSERT INTO tbl_smt_opd_history (opdId) 
			VALUES(%s)", $opdId);
			mysql_select_db($database_smtlab_conn, $smtlab_conn);
			$Result11 = mysql_query($insertOPDHistory, $smtlab_conn) or die(mysql_error());
			
			$insertOPDEye = sprintf("
			INSERT INTO tbl_smt_opd_eye (opdId) 
			VALUES(%s)", $opdId);
			mysql_select_db($database_smtlab_conn, $smtlab_conn);
			$Result32 = mysql_query($insertOPDEye, $smtlab_conn) or die(mysql_error());
		
			$insertOPDOcular = sprintf("
			INSERT INTO tbl_smt_opd_ocular (opdId) 
			VALUES(%s)", $opdId);
			mysql_select_db($database_smtlab_conn, $smtlab_conn);
			$Result36 = mysql_query($insertOPDOcular, $smtlab_conn) or die(mysql_error());
			
		$updateVisitAccount = sprintf("
			UPDATE tbl_smt_visit
			SET  vstAmount = %s						   
			WHERE vstId = %s",
			$feeFee, $vstId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$ResultVA = mysql_query($updateVisitAccount, $smtlab_conn) or die(mysql_error());
	}
}

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsPnt = "SELECT * FROM tbl_smt_patient, tbl_smt_visit 
WHERE tbl_smt_patient.pntId = tbl_smt_visit.pntId  
AND tbl_smt_patient.pntId = " . $pntId;
$rsPnt = mysql_query($query_rsPnt, $smtlab_conn) or die(mysql_error());
$row_rsPnt = mysql_fetch_assoc($rsPnt);
$totalRows_rsPnt = mysql_num_rows($rsPnt);
//$pntId = $row_rsPnt['pntId'];
mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsVisit = "SELECT vstId, pntId, LEFT(vstDate,10) AS vDate, orgTitle, tbl_smt_visit.orgId   
FROM tbl_smt_visit, organization 
WHERE tbl_smt_visit.orgId = organization.orgId 
AND pntId = " . $row_rsPnt['pntId'] . " 
ORDER BY vstId DESC";
$rsVisit = mysql_query($query_rsVisit, $smtlab_conn) or die(mysql_error());
$row_rsVisit = mysql_fetch_assoc($rsVisit);
$totalRows_rsVisit = mysql_num_rows($rsVisit);
	do{
		$pId_ar[] = $row_rsVisit['pntId'];
		$vId_ar[] = $row_rsVisit['vstId'];		
		$vd_ar[] = date('d-M-y',strtotime(split_date($row_rsVisit['vDate'])));
		$org_ar[] = $row_rsVisit['orgId'];
		$ot_ar[] = $row_rsVisit['orgTitle'];
		
	} while($row_rsVisit = mysql_fetch_assoc($rsVisit));
            
mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsTest = "SELECT * FROM tbl_smt_testlookup 
WHERE tstId IN (59,60)"; //Blood Sugar (R / F)
$rsTest = mysql_query($query_rsTest, $smtlab_conn) or die(mysql_error());
$row_rsTest = mysql_fetch_assoc($rsTest);
$totalRows_rsTest = mysql_num_rows($rsTest);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsDoc = "SELECT * FROM tbl_smt_doctor, tbl_smt_department  
WHERE docId > 1 
AND tbl_smt_doctor.deptId = tbl_smt_department.deptId
ORDER BY docName"; //1 - General OPD
$rsDoc = mysql_query($query_rsDoc, $smtlab_conn) or die(mysql_error());
$row_rsDoc = mysql_fetch_assoc($rsDoc);
$totalRows_rsDoc = mysql_num_rows($rsDoc);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsOpdDetail = sprintf("
	SELECT *   
	FROM tbl_smt_opd, tbl_smt_doctor, tbl_smt_visit 
	WHERE tbl_smt_visit.vstId = tbl_smt_opd.vstId
	AND tbl_smt_doctor.docId = tbl_smt_opd.docId 
	AND tbl_smt_visit.vstId = %s", $vstId);
$rsOpdDetail = mysql_query($query_rsOpdDetail, $smtlab_conn) or die(mysql_error());
$row_rsOpdDetail = mysql_fetch_assoc($rsOpdDetail);
$totalRows_rsOpdDetail = mysql_num_rows($rsOpdDetail);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsUC = "SELECT * FROM tbl_smt_uc ORDER BY ucName";
$rsUC = mysql_query($query_rsUC, $smtlab_conn) or die(mysql_error());
$row_rsUC = mysql_fetch_assoc($rsUC);
$totalRows_rsUC = mysql_num_rows($rsUC);	
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>AIMS | Patient Update</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script src="shortcut.js" type="text/javascript"></script>

<script language="javascript">
function cmbChanged()
{
	document.frmMainMenu.action = location.href;
	document.frmMainMenu.submit();
}
function sltChanged()
{
	//alert(document.frm_Type.vstId.value);
	document.frm_Type.action = location.href;
	document.frm_Type.submit();
}

function opdDone(fId,pId)
{
	if (confirm("Are you sure you want to add OPD")) 
	{
		document.frm_opd.vstId.value = pId;
		document.frm_opd.ftlId.value = fId;	
		document.frm_opd.submit();
	}
}
function pntRegister()
{
	if (confirm("Are you sure to Resister a Patient")) 
	{
		document.frmReg.btnSave.value = 'REGISTER';
		document.frmReg.submit();
	}
	else
		document.frmReg.MM_insert.value = '';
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

</script>
<style type="text/css">


<!--
body {
	background-image: url(images/bg.png);
}
.style2 {font-family: Geneva, Arial, Helvetica, sans-serif}
body {
	background-image: url(images/bg.png);
}
.style19 {font-family: Geneva, Arial, Helvetica, sans-serif; font-weight: bold; }
.style20 {color: #FFFFFF}
.style3 {font-weight: bold}
-->
</style></head>
<body>

<table width="90%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">
    <?php include_once('hnav.php'); ?>
    </td>
  </tr>
</table>
<div id="container">
<table width="100%" border="0" align="center" cellpadding="3" cellspacing="0">
  <tr>
    <td colspan="2" align="center"><h1>PATIENT UPDATE</h1></td>
    </tr>
  <tr>
    <td align="center"><table border="0" cellspacing="5" cellpadding="0">
      <tr>
        <td colspan="3" align="center"><form action="" method="post" name="frmReg" id="frmReg">
            <table id="box_table">
              <tr valign="baseline">
                <th align="center" valign="middle" nowrap="nowrap">DHN</th>
                <td><?php echo $row_rsPnt['pntId'];?>
                    <input type="hidden" name="pntId" value="<?php echo $row_rsPnt['pntId'];?>" /></td>
                <th align="center" valign="middle">Name</th>
                <td><input type="text" name="pntName" value="<?php echo $row_rsPnt['pntName'];?>" size="40" tabindex="2" /></td>
                </tr>
              <tr valign="baseline">
                <th align="center" valign="middle" nowrap="nowrap">Age</th>
                <td>Year
                  <input name="pntAge" id="pntAge" type="text" tabindex="3" value="<?php echo $row_rsPnt['pntAge'];?>" size="3" />
  &nbsp;&nbsp;&nbsp;Mon
  <input name="pntMon" type="text" id="pntMon" tabindex="4" value="<?php echo $row_rsPnt['pntMon'];?>" size="3" />
  &nbsp;&nbsp;&nbsp;Day
  <input name="pntDay" type="text" id="pntDay" tabindex="5" value="<?php echo $row_rsPnt['pntDay'];?>" size="3" />                </td>
                <th align="center" valign="middle">Gender</th>
                <td><select name="pntGender" tabindex="6">
                    <option value="M" <?php if($row_rsPnt['pntGender']=='M') {echo "SELECTED";} ?>>Male</option>
                    <option value="F" <?php if($row_rsPnt['pntGender']=='F') {echo "SELECTED";} ?>>Female</option>
                </select></td>
                </tr>
              <tr valign="baseline">
                <th align="center" valign="middle">NIC</th>
                <td><input type="text" name="pntNIC" value="<?php echo $row_rsPnt['pntNIC'];?>" size="40" tabindex="7" /></td>
                <th align="center" valign="middle">Contact No</th>
                <td><input type="text" name="pntContactNo" value="<?php echo $row_rsPnt['pntContactNo'];?>" size="40" tabindex="7" /></td>
              </tr>
              <tr valign="baseline">
                <th align="center" valign="middle">Contact No2</th>
                <td><input type="text" name="pntContactNo2" value="<?php echo $row_rsPnt['pntContactNo2'];?>" size="40" tabindex="7" /></td>
                <th align="center" valign="middle">Next of KIN </th>
                <td><input type="text" name="pntNoK" value="<?php echo $row_rsPnt['pntNoK'];?>" size="40" tabindex="7" /></td>
              </tr>
              <tr valign="baseline">
                <th align="center" valign="middle" nowrap="nowrap">Sources</th>
                <td valign="middle"><select name="survey" tabindex="9">
                    <option value="1" <?php if($row_rsPnt['survey']=="1") echo "selected=selected";?>>Social Media</option>
                    <option value="2" <?php if($row_rsPnt['survey']=="2") echo "selected=selected";?>>Advertisment</option>
                    <option value="3" <?php if($row_rsPnt['survey']=="3") echo "selected=selected";?>>Friend</option>
                    <option value="4" <?php if($row_rsPnt['survey']=="4") echo "selected=selected";?>>Word of Mouth</option>
                    <option value="5" <?php if($row_rsPnt['survey']=="5") echo "selected=selected";?>>Facebook</option>
                    <option value="6" <?php if($row_rsPnt['survey']=="6") echo "selected=selected";?>>Community Bus</option>
                </select></td>
                <th align="center" valign="middle" nowrap="nowrap">UC</th>
                <td valign="middle"><select name="ucId" id="ucId" tabindex="10">
                  <option value="0">Select UC</option>
<?php
        do {  
        ?>
                <option value="<?php echo $row_rsUC['ucId'];?>" <?php if($row_rsPnt['ucId']==$row_rsUC['ucId']) echo "selected=selected";?>> <?php echo $row_rsUC['ucName'];?></option>
                <?php
        } while ($row_rsUC = mysql_fetch_assoc($rsUC));
          $rows = mysql_num_rows($rsUC);
          if($rows > 0) {
              mysql_data_seek($rsUC, 0);
              $row_rsUC = mysql_fetch_assoc($rsUC);
          }
        ?>                </select></td>
              </tr>
              <tr valign="baseline">
                <th align="center" valign="middle">Address</th>
                <td colspan="3" valign="middle"><textarea name="pntAddress" cols="75" rows="1" id="pntAddress" tabindex="8"><?php echo $row_rsPnt['pntAddress'];?></textarea></td>
                </tr>

              <tr valign="baseline">
                <th colspan="4" align="center"><input type="submit" id="submit" value="Update Record" tabindex="7" /></th>
                </tr>
            </table>
          <input type="hidden" name="MM_insert" value="frmReg" />
            <br />
        </form></td>
        </tr>
      <tr>
        <td align="center"><form action="" method="post" name="frmTest" id="frmTest">
            <table align="center" cellpadding="5" cellspacing="7" bgcolor="#F7F7F7">
              <tr valign="baseline">
                <td colspan="2" align="center" nowrap="nowrap" bgcolor="#D4D4D4"><span class="style19">Free Lab Test:</span></td>
                </tr>
              <tr valign="baseline">
                <td align="center" nowrap="nowrap" bgcolor="#D4D4D4">Select Test</td>
                <td bgcolor="#E4E4E4"><label>
                  <select name="tstId" id="tstId">
                    <option value="0">None</option>
                    <?php
do {  
?>
                    <option value="<?php echo $row_rsTest['tstId'];?>"><?php echo $row_rsTest['tstName'];?></option>
                    <?php
} while ($row_rsTest = mysql_fetch_assoc($rsTest));
  $rows = mysql_num_rows($rsTest);
  if($rows > 0) {
      mysql_data_seek($rsTest, 0);
	  $row_rsTest = mysql_fetch_assoc($rsTest);
  }
?>
                  </select>
                </label></td>
              </tr>
              <tr valign="baseline">
                <td colspan="2" align="center" nowrap="nowrap" bgcolor="#D4D4D4"><input type="submit" value="Add Test" tabindex="7" /></td>
              </tr>
            </table>
          <input type="hidden" name="MM_Test" value="frmTest" />
            <input type="hidden" name="vstId" value="<?php echo $vstId;?>" />
            <br />
        </form></td>
        <td align="center"><a href="frm_investigation.php?vstId=<?php  echo $vstId;?>"><img src="images/accounts_icon.png" width="100" height="100" title="Investigation" /></a></td>
        <td align="center"><form action="" method="post" name="frmOPD" id="frmOPD">
          <table align="center" id="box_table">
            <tr valign="baseline">
              <th colspan="2" align="center" nowrap="nowrap">Specialist OPD</th>
              </tr>
            <tr valign="baseline">
              <th align="center" nowrap="nowrap" bgcolor="#D4D4D4"><span class="style2">Select Doctor</span></th>
              <td bgcolor="#E4E4E4">
                <select name="docId" id="docId">
                  <option value="0">None</option>
                  <?php
do {  
?>
                  <option value="<?php echo $row_rsDoc['docId'];?>" title="<?php echo $row_rsDoc['docFee'];?>">
				  	<?php echo $row_rsDoc['docName'] . " -  (" . $row_rsDoc['deptName'] . ")";?></option>
                  <?php
} while ($row_rsDoc = mysql_fetch_assoc($rsDoc));
  $rows = mysql_num_rows($rsDoc);
  if($rows > 0) {
      mysql_data_seek($rsDoc, 0);
	  $row_rsDoc = mysql_fetch_assoc($rsDoc);
  }
?>
                </select>             </td>
            </tr>
            <tr valign="baseline">
              <th colspan="2" align="center" nowrap="nowrap" bgcolor="#D4D4D4">
              <input type="submit" value="Add OPD" tabindex="7" id="submit" /></th>
            </tr>
          </table>
          <input type="hidden" name="MM_OPD" value="frmOPD" />
          <input type="hidden" name="vstId" value="<?php echo $vstId;?>" />
          <br />
        </form></td>
      </tr>
      
    </table></td>
    <td rowspan="3" align="center" valign="top"><table width="98%" border="1" cellpadding="3" cellspacing="0" id="rpt_table">
      <tr>
        <th colspan="2" align="center">Patient Visit Type</th>
        </tr>
      
      <tr>
        <td align="center"><?php echo $vd_ar[0];?></td>
        <td align="center">
		<form method="post" name="frm_Type" id="frm_Type">
            <select name="vorgId" id="vorgId" onchange="sltChanged()">
                <option value="1" <?php if($org_ar[0]=="1") echo "selected=selected";?>>Normal</option>
                <option value="2" <?php if($org_ar[0]=="2") echo "selected=selected";?>>Zakat</option>
            </select>
            <input type="hidden" name="vstId" id="vstId" value="<?php echo $vId_ar[0];?>" />
            <input type="hidden" name="pntId" id="pntId" value="<?php echo $pId_ar[0];?>" />
      		<input type="hidden" name="MM_TypeUpdate" value="frm_Type" />
            </form>
		</td>
      </tr>
	  <?php for($i=1;$i<count($vId_ar);$i++)
	  {
					?>
      <tr>
        <td align="center"><?php echo $vd_ar[$i];?></td>
        <td align="center"><?php echo $ot_ar[$i];?></td>
      </tr>
      <?php
            } ?>
    </table></td>
  </tr>
<?php
if($totalRows_rsOpdDetail > 0)
{
?>  
  <tr>
    <td align="center">
    <table border="0" cellpadding="2" cellspacing="0" id="rpt_table">
      <tr>
        <th align="center">Doctor Name</th>
        <th align="center" style=" border-right:1px solid #000;">Fee</th>
        <th align="center" style=" border-right:1px solid #000;">Print</th>
      </tr>
   <?php
   $docId = $row_rsOpdDetail['docId'];
   do
   {
   ?>   
      <tr>
        <td align="center"><?php echo $row_rsOpdDetail['docName'];?> </td>
        <td align="center" style="border-right:1px solid #000;"><strong><?php echo $row_rsOpdDetail['opdFee'];?></strong></td>
        <td align="center" style="border-right:1px solid #000;"><a href="aims_opd_print.php?vstId=<?php echo $vstId;?>&opdId=<?php echo $row_rsOpdDetail['opdId'];?>"><img src="images/printer.png" width="32" height="32" /></a></td>
      </tr>
   <?php
   }while($row_rsOpdDetail = mysql_fetch_assoc($rsOpdDetail));
   ?>
    </table></td>
    </tr>
  <tr>
    <td align="center">&nbsp;</td>
    </tr>
<?php
}
?>
</table>

</div>
<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
  <?php
  if($usrId == 1)
  {
  ?>
  <tr>
    <td align="center"><form action="" method="post" name="frmOPDUpdate" id="frmOPDUpdate">
      <table align="center" id="box_table2">
        <tr valign="baseline">
          <th colspan="2" align="center" nowrap="nowrap">UPDATE OPD</th>
        </tr>
        <tr valign="baseline">
          <th align="center" nowrap="nowrap" bgcolor="#D4D4D4"><span class="style2"> Doctor</span></th>
          <td bgcolor="#E4E4E4"><select name="docId2" id="docId2">
              <?php
do {  
?>
              <option value="<?php echo $row_rsDoc['docId'];?>" <?php if($row_rsDoc['docId']==$docId) echo "selected";?> title="<?php echo $row_rsDoc['docFee'];?>"><?php echo $row_rsDoc['docName'];?></option>
              <?php
} while ($row_rsDoc = mysql_fetch_assoc($rsDoc));
  $rows = mysql_num_rows($rsDoc);
  if($rows > 0) {
      mysql_data_seek($rsDoc, 0);
	  $row_rsDoc = mysql_fetch_assoc($rsDoc);
  }
?>
            </select>
          </td>
        </tr>
        <tr valign="baseline">
          <th colspan="2" align="center" nowrap="nowrap" bgcolor="#D4D4D4"> <input type="submit" value="Update" tabindex="7" id="submit2" /></th>
        </tr>
      </table>
      <input type="hidden" name="MM_OPDUpdate" value="frmOPDUpdate" />
      <input type="hidden" name="vstId" value="<?php echo $vstId;?>" />
      <input type="hidden" name="pntId" value="<?php echo $pntId;?>" />
      
      <br />
    </form></td>
  </tr>
  <?php
  }
  ?>
  <tr>
    <td align="center">&nbsp;</td>
  </tr>
  <tr>
    <td align="center"><img src="images/footer.png" width="1024" height="30"></td>
  </tr>
</table>
<form name="frm_opd" method="post" action="aims_opd.php">
<input type="hidden" name="vstId" id="vstId" />
<input type="hidden" name="ftlId" id="ftlId" />
</form>
</body>

</html>
