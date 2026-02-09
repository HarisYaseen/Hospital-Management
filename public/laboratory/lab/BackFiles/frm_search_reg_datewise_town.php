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
	$new = explode("-",$date);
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

function AddClauseOpr(&$isWhere, $varName, $varValue, $opr)
{
	$strClause = "";
	if(trim($varValue) != '')
	{
		if($isWhere == FALSE)
		{
			$strClause = " WHERE " . $varName . $opr. $varValue . " ";
			$isWhere = TRUE;
		}
		else
		{
			$strClause = " AND " . $varName . $opr. $varValue . " ";
		}
	}
	return $strClause;
}


$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

$Date1 = date('Y-m-d');
$Date2 = date('Y-m-d');


if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frmReg") && ($_POST['btnSearch']=="SEARCH")) {

	$whereClause = " WHERE 1=1 ";
	
	if (isset($_POST['Date1'])) 
	{
		$Date1 = mysql2table($_POST['Date1']);
	}
	
	
	if (isset($_POST['Date2'])) 
	{
		$Date2 = mysql2table($_POST['Date2']);
	}
	
	if (isset($_POST['townId'])) 
	{
		$townId = $_POST['townId'];
	}
	if($townId == 0)
	{
	
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsPnt = "
			SELECT * 
			FROM tbl_smt_patient, tbl_smt_survey  " . $whereClause . " 
			AND LEFT(pntRegDate,10) BETWEEN '" . $Date1 . "' AND '" . $Date2 . "'   
			AND tbl_smt_patient.ucId = 0 
			AND tbl_smt_patient.srvyId = tbl_smt_survey.srvyId 
			ORDER BY tbl_smt_patient.pntId ASC";
		$rsPnt = mysql_query($query_rsPnt, $smtlab_conn) or die(mysql_error());
		$row_rsPnt = mysql_fetch_assoc($rsPnt);
		$totalRows_rsPnt = mysql_num_rows($rsPnt);  
	}
	else
	{	
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsPnt = "
			SELECT * 
			FROM tbl_smt_patient, tbl_smt_uc, tbl_smt_survey " . $whereClause . " 
			AND LEFT(pntRegDate,10) BETWEEN '" . $Date1 . "' AND '" . $Date2 . "'   
			AND tbl_smt_uc.ucId = tbl_smt_patient.ucId  
			AND tbl_smt_patient.srvyId = tbl_smt_survey.srvyId 			
			AND townId = " . $townId . " 
			ORDER BY tbl_smt_patient.pntId ASC";
		$rsPnt = mysql_query($query_rsPnt, $smtlab_conn) or die(mysql_error());
		$row_rsPnt = mysql_fetch_assoc($rsPnt);
		$totalRows_rsPnt = mysql_num_rows($rsPnt);  
	}
}

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsTown = "SELECT * FROM tbl_smt_town";
$rsTown = mysql_query($query_rsTown, $smtlab_conn) or die(mysql_error());
$row_rsTown = mysql_fetch_assoc($rsTown);
$totalRows_rsTown = mysql_num_rows($rsTown);

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>AIMS | Patient Search</title>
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
.style5 {font-family: Verdana, Arial, Helvetica, sans-serif; color: #FFFFFF; font-size: 12px; }
.style6 {font-size: 13px; font-family:Arial;}
.style7 {font-family: Verdana, Arial, Helvetica, sans-serif}
.style14 {color: #FFFFFF; font-weight: bold; font-size: 16px; }
.style17 {color: #FFFFFF}
.style2 {font-family: Geneva, Arial, Helvetica, sans-serif}
body {
	background-image: url(images/bg.png);
}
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
    <td align="center"><h1>PATIENT LIST REGISTRATION DATE WISE</h1></td>
  </tr>
  <tr>
    <td align="center"><form action="" method="post" name="frmReg" id="frmReg">
      <table align="center" id="box_table">
        <tr>
          <th align="center">From Date</th>
          <td valign="middle"><input name="Date1" type="text" class="tcal" id="Date1" style="font-size:19px;" value="<?php echo split_date($Date1);?>" size="10" /></td>
        </tr>
        <tr bgcolor="#FFCC99">
          <th align="center">To Date </th>
          <td valign="middle"><input name="Date2" type="text" class="tcal" id="Date2" style="font-size:19px;" value="<?php echo split_date($Date2);?>" size="10" /></td>
        </tr>
        <tr valign="baseline">
          <th align="center" valign="middle" nowrap="nowrap">Town</th>
          <td><select name="townId" id="townId">
             <option value="0">Other</option>
			  <?php
        do {  
        ?>
              <option value="<?php echo $row_rsTown['townId'];?>"> <?php echo $row_rsTown['townName'];?></option>
              <?php
        } while ($row_rsTown = mysql_fetch_assoc($rsTown));
          $rows = mysql_num_rows($rsTown);
          if($rows > 0) {
              mysql_data_seek($rsTown, 0);
              $row_rsTown = mysql_fetch_assoc($rsTown);
          }
        ?>
          </select></td>
        </tr>
        <tr valign="baseline">
          <th colspan="2" align="center" nowrap="nowrap"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
              <input name="btnSearch" type="submit"  value="SEARCH" style="font-family:'Courier New'; font-size:24px;" onclick="pntSearch()" id="submit" />
              <input type="hidden" name="MM_insert" id="MM_insert" value="frmReg" />          </th>
        </tr>
      </table>
    </form></td>
  </tr>
  <tr>
    <td align="left"><h1>&nbsp;&nbsp;Search Results</h1></td>
  </tr>
  <tr>
    <td align="left">
      <?php
if($vstId==0)
{
?>
<table width="98%" border="0" align="center" cellpadding="4" cellspacing="1" bgcolor="#333333" id="rpt_table">
          <tr>
            <th align="center">#</th>
            <th align="center">DHN</th>
            <th align="center">Name</th>
            <th align="center">Age</th>
            <th align="center">Gender</th>
            <th align="center">NIC</th>
            <th align="center">Contact No</th>
            <th align="center">Sources</th>
            <th align="center">Address</th>
            <th align="center">Registration Date</th>
          </tr>
          <?php 
		  $i=1;
if($totalRows_rsPnt>0)
{		  
		  do { 

?>
          <tr>
            <td align="center"><?php echo $i; ?></td>
            <td align="center"><?php echo $row_rsPnt['pntId']; ?></td>
            <td align="center" class="style9 style12" <?php if($opdFee>100) echo "bgcolor=abcdef"; else echo "bgcolor=D8BDF0";?>><?php echo strtoupper ($row_rsPnt['pntName']); ?></td>
            <td align="center" bgcolor="#E4E4E4"><?php 
				findAge($row_rsPnt['pntDOB']);
			?>            </td>
            <td align="center"><?php echo strtoupper($row_rsPnt['pntGender']); ?></td>
            <td align="center"><span style="font-size:11px;"><?php echo $row_rsPnt['pntNIC']; ?></span></td>
            <td align="center"><?php echo $row_rsPnt['pntContactNo']; ?></td>
            <td align="center"><span style="font-size:11px;"><?php echo $row_rsPnt['srvyName']; ?></span></td>
            <td align="center"><?php echo $row_rsPnt['pntAddress']; ?></td>
            <td align="center" nowrap="nowrap"><?php echo date('d-M-Y',strtotime($row_rsPnt['pntRegDate'])) . " &nbsp;" . date('h:i A',strtotime($row_rsPnt['pntRegDate'])); ?></td>
          </tr>
          <?php 
		  $i++;
		  } while ($row_rsPnt = mysql_fetch_assoc($rsPnt)); 
}		  
?>
          <tr>
            <th colspan="10" align="center">Total Number of Records = &nbsp;<?php echo $i-1;?></th>
          </tr>
        </table>
      <?php
}
?></td>
  </tr>
</table>
</div>
<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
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
