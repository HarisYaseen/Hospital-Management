<?php require_once('Connections/smtlab_conn.php'); 

if (!isset($_SESSION)) {
  session_start();
}


/*
1 - Administration
2 - Data Entry Operator
3 - Viewer
*/

$MM_authorizedUsers = "1,3";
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
	case 3: 
		$usrGrp="3";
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



function split_Date($old_date)
{
	//2008-12-07 ---- converted to --> 07-12-2008
	$year1 = substr($old_date, 0, 4); 
	$month1 = substr($old_date, 5, 2); 
	$day1 = substr($old_date, 8, 2); 
	return ($day1 . '-' . $month1 . '-' . $year1);
}

if (isset($_GET['startDate'])) 
	{
		$startDate = (get_magic_quotes_gpc()) ? $_GET['startDate'] : addslashes($_GET['startDate']);
	}
	
	if (isset($_GET['endDate'])) 
	{
		$endDate = (get_magic_quotes_gpc()) ? $_GET['endDate'] : addslashes($_GET['endDate']);
	}
	
if (isset($_GET['rng'])) {
  $rng = (get_magic_quotes_gpc()) ? $_GET['rng'] : addslashes($_GET['rng']);
}

if (isset($_GET['clmn'])) {
  $clmn = (get_magic_quotes_gpc()) ? $_GET['clmn'] : addslashes($_GET['clmn']);
}

$strng = " " . $clmn . " $rng ";


	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPnt = "SELECT * 
		FROM tbl_smt_patient, tbl_smt_survey  
		WHERE " . $strng . " 
		AND pntRegDate BETWEEN '" . $startDate . "' AND '" . $endDate . "'  
		AND tbl_smt_patient.srvyId = tbl_smt_survey.srvyId 	
		ORDER BY pntAge";
	$rsPnt = mysql_query($query_rsPnt, $smtlab_conn) or die(mysql_error());
	$row_rsPnt = mysql_fetch_assoc($rsPnt);
	$totalRows_rsPnt = mysql_num_rows($rsPnt);  
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>SMARTHealth | Variable Report Detail</title>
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
    <td align="center"><h1>Variable Report Detail</h1></td>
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
            <th align="center">Reg No.</th>
            <th align="center">Name</th>
            <th align="center">Age</th>
            <th align="center">Gender</th>
            <th align="center">Contact No</th>
            <th align="center">Source</th>
            <th align="center">Address</th>
            <th align="center">Registration Date</th>
            <th align="center" id="last_th">Visit History</th>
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
				$totalAge = "";
				$ag = $row_rsPnt['pntAge'];
				$mnth = $row_rsPnt['pntMon'];
				$dys = $row_rsPnt['pntDay']; 
				if($ag!=0)
				{
					$totalAge .= "<b>" . $ag . "</b><font size=1>Yrs</font> ";
				}
				if($mnth!=0)
				{
					$totalAge .= "<b>" . $mnth . "</b><font size=1>Mth</font> ";
				}
				if($dys!=0)
				{
					$totalAge .= "<b>" . $dys . "</b><font size=1>Day</font>";
				}
				echo $totalAge;
			?>            </td>
            <td align="center"><?php echo strtoupper($row_rsPnt['pntGender']); ?></td>
            <td align="center"><?php echo $row_rsPnt['pntContactNo']; ?></td>
            <td align="center"><?php
            switch($row_rsPnt['survey'])
			{
				case 1:
					echo "Social Media";
					break;
				case 2:
					echo "Advertisment";
					break;
				case 3:
                    echo "Friend";
					break;
				case 4:
					echo "Word of Mouth";
					break;
				case 5:
                    echo "Facebook";
					break;
				case 6:
                    echo "Community Bus";
					break;
				case 7:
                    echo "Dr. Lubna Hasan";
					break;										
			}
			?>
			</td>
            <td align="center"><?php echo $row_rsPnt['pntAddress']; ?></td>
            <td align="center" nowrap="nowrap"><?php echo date('d-M-Y',strtotime($row_rsPnt['pntRegDate'])) . " &nbsp;" . date('h:i A',strtotime($row_rsPnt['pntRegDate'])); ?></td>
            <td align="center" id="last_th"><?php do{
					?>
                <span style="background-color:#abcdef;"><?php echo date('d-M-y',strtotime(split_date($row_rsVisit['vDate'])));?></span>, 
            <?php
            } while($row_rsVisit = mysql_fetch_assoc($rsVisit));?></td>
          </tr>
          <?php 
		  $i++;
		  } while ($row_rsPnt = mysql_fetch_assoc($rsPnt)); 
}		  
?>
          <tr>
            <th colspan="10" align="center" id="last_th">Total Number of Records = &nbsp;<?php echo $i-1;?></th>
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
</table>
</body>

</html>
