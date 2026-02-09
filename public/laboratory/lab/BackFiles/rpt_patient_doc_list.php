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

$MM_authorizedUsers = "1,4";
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

$usrId = $_SESSION['usrId'];

switch($_SESSION['MM_UserGroup'])
{
	case 1: 
		$usrGrp="1";	
	break;
	case 4: 
		$usrGrp="4";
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


function split_Date($old_date)
{
	//2008-12-07 ---- converted to --> 07-12-2008
	$year1 = substr($old_date, 0, 4); 
	$month1 = substr($old_date, 5, 2); 
	$day1 = substr($old_date, 8, 2); 
	return ($day1 . '-' . $month1 . '-' . $year1);
}



$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}



	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPnt = "SELECT * 
	FROM 	tbl_smt_patient, tbl_smt_visit, tbl_smt_opd, tbl_smt_doctor 
	WHERE 	tbl_smt_patient.pntId  = tbl_smt_visit.pntId 
	AND 	tbl_smt_doctor.docId  = tbl_smt_opd.docId 	 
	AND 	tbl_smt_visit.vstId  = tbl_smt_opd.vstId 	
	AND 	LEFT(vstDate,10) = '$vstDate' 
	ORDER BY opdId";
	$rsPnt = mysql_query($query_rsPnt, $smtlab_conn) or die(mysql_error());
	$row_rsPnt = mysql_fetch_assoc($rsPnt);
	$totalRows_rsPnt = mysql_num_rows($rsPnt);
	$vstId = $row_rsPnt['vstId'];
	$docName = $row_rsPnt['docName'];	


mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsDates = "SELECT DISTINCT LEFT(vstDate,10) AS vstDate FROM tbl_smt_visit ORDER BY vstDate DESC";
$rsDates = mysql_query($query_rsDates, $smtlab_conn) or die(mysql_error());
$row_rsDates = mysql_fetch_assoc($rsDates);
$totalRows_rsDates = mysql_num_rows($rsDates);


if($opd == "")
{
	$opd = $row_rsPnt['pntId'];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>Tareen Clinic | Patient Registration</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script src="shortcut.js" type="text/javascript"></script>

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

<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">
    <?php include_once('hnav.php'); ?>
    </td>
  </tr>
</table>
<div id="container">
<table width="100%" border="0" align="center" cellpadding="3" cellspacing="0">
  <tr>
    <td align="center"><h1>PATIENT LIST (<?php echo $_SESSION['usrName'];?>)</h1></td>
  </tr>
  <tr></tr>
  <tr>
    <td align="left"><form id="frmMainMenu" name="frmMainMenu" method="post" action="frm_reg.php">
        <table border="0" cellpadding="5" cellspacing="0">
          <tr>
            <td align="center" valign="middle" nowrap="nowrap" bgcolor="#461867" class="style14"><span class="style2">Date</span></td>
            <td align="center" valign="middle" bgcolor="#D8BDF0"><span class="style16">
              <select name="vstDate" id="vstDate" onchange="cmbChanged()" style="font-size:18px;">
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
            </span></td>
            </tr>
        </table>
    </form></td>
  </tr>
  <tr>
    <td align="left"><table width="98%" border="0" align="center" cellpadding="4" cellspacing="1" bgcolor="#333333" id="rpt_table">
      <tr>
        <th align="center">#</th>
        <th align="center">TCN</th>
        <th align="center">Name</th>
        <th align="center">Age</th>
        <th align="center">Gender</th>
        <th align="center">Contact No</th>
        <th align="center">Address</th>
        <th align="center">Registration Date</th>
        <th align="center">Visit History</th>
        <th align="center">Notes</th>
        </tr>
      <?php 
		  $i=1;
if($totalRows_rsPnt>0)
{		  
		  do { 

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsVisit = "SELECT vstId, pntId, LEFT(vstDate,10) AS vDate FROM tbl_smt_visit where pntId = " . $row_rsPnt['pntId'];
$rsVisit = mysql_query($query_rsVisit, $smtlab_conn) or die(mysql_error());
$row_rsVisit = mysql_fetch_assoc($rsVisit);
$totalRows_rsVisit = mysql_num_rows($rsVisit);

$vDate = $row_rsVisit['vDate'];	
?>
      <tr>
        <td align="center"><?php echo $i; ?></td>
        <td align="center"><?php echo $row_rsPnt['pntId']; ?></td>
        <td align="center" class="style9 style12" <?php if($opdFee>100) echo "bgcolor=abcdef"; else echo "bgcolor=D8BDF0";?>><?php echo strtoupper ($row_rsPnt['pntName']); ?></td>
        <td align="center" bgcolor="#E4E4E4"><?php 
				findAge($row_rsPnt['pntDOB']);
			?>
        </td>
        <td align="center"><?php echo strtoupper($row_rsPnt['pntGender']); ?></td>
        <td align="center"><?php echo $row_rsPnt['pntContactNo']; ?></td>
        <td align="center"><?php echo $row_rsPnt['pntAddress']; ?></td>
        <td align="center" nowrap="nowrap"><?php echo date('d-M-Y',strtotime($row_rsPnt['pntRegDate'])) . " &nbsp;" . date('h:i A',strtotime($row_rsPnt['pntRegDate'])); ?></td>
        <td align="center"><?php do{
					$vstId = $row_rsVisit['vstId'];
					?>
            <span style="background-color:#abcdef;"><a href="frm_opd.php?vstId=<?php  echo $vstId;?>&pntId=<?php  echo $row_rsPnt['pntId'];?>"><?php echo date('d-M-y',strtotime(split_date($row_rsVisit['vDate'])));?></a></span>,
          <?php
            } while($row_rsVisit = mysql_fetch_assoc($rsVisit));?></td>
        <td align="center" valign="middle" style="padding-top:2px;"><a href="frm_opd.php?vstId=<?php  echo $vstId;?>&amp;pntId=<?php  echo $row_rsPnt['pntId'];?>"><img src="images/opd.png" width="29" height="29" title="OPD Notes" /></a></td>
        </tr>
      <?php 
		  $i++;
		  } while ($row_rsPnt = mysql_fetch_assoc($rsPnt)); 
}		  
?>
      <tr>
        <th colspan="10" align="center">Total Number of Records = &nbsp;<?php echo $i-1;?></th>
        </tr>
    </table></td>
  </tr>
</table>
</div>
<form name="frm_opd" method="post" action="aims_opd.php">
<input type="hidden" name="vstId" id="vstId" />
<input type="hidden" name="ftlId" id="ftlId" />
</form>
</body>

</html>
