<?php require_once('Connections/smtlab_conn.php'); 

if (!isset($_SESSION)) {
  session_start();
}

/*
1 - Administration
2 - Data Entry Operator
3 - Viewer
*/

$MM_authorizedUsers = "1,3,5";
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
	case 5: 
		$usrGrp="5";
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
function mysql2table($date) 
{           
	$new = explode("-",$date);
	$a=array ($new[2], $new[1], $new[0]);
	return $n_date=implode("-", $a); 
}

function tstFee($tId, $d1, $d2)
{
		global $database_smtlab_conn, $smtlab_conn;
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsTstFee = sprintf("
		SELECT  sum(labtPrice) AS tstFee   
		FROM 	tbl_smt_lab, tbl_smt_labtest, tbl_smt_fees   
		WHERE 	tbl_smt_lab.labId = tbl_smt_labtest.labId 
		AND		tbl_smt_fees.feeId = tbl_smt_labtest.feeId 
		AND 	LEFT(feeDate,10)>='%s' 
		AND 	LEFT(feeDate,10)<='%s' 
		AND 	labtPrice > 0 
		AND 	tbl_smt_labtest.feeId <> 0 
		AND		tbl_smt_labtest.tstId = %s",mysql2table($d1),mysql2table($d2),$tId);
		$rsTstFee = mysql_query($query_rsTstFee, $smtlab_conn) or die(mysql_error());
		$row_rsTstFee = mysql_fetch_assoc($rsTstFee);
		$totalRows_rsTstFee = mysql_num_rows($rsTstFee);
		return $row_rsTstFee['tstFee'];
}		

function tstTotal($tId, $d1, $d2)
{
		global $database_smtlab_conn, $smtlab_conn;
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsLabNo = sprintf("
		SELECT  count(tstId) AS tstTotal   
		FROM 	tbl_smt_lab, tbl_smt_labtest, tbl_smt_fees   
		WHERE 	tbl_smt_lab.labId = tbl_smt_labtest.labId 
		AND		tbl_smt_fees.feeId = tbl_smt_labtest.feeId 
		AND 	LEFT(feeDate,10)>='%s' 
		AND 	LEFT(feeDate,10)<='%s' 
		AND 	labtPrice > 0 
		AND 	tbl_smt_labtest.feeId <> 0 
		AND		tbl_smt_labtest.tstId = %s",mysql2table($d1),mysql2table($d2),$tId);
		$rsLabNo = mysql_query($query_rsLabNo, $smtlab_conn) or die(mysql_error());
		$row_rsLabNo = mysql_fetch_assoc($rsLabNo);
		$totalRows_rsLabNo = mysql_num_rows($rsLabNo);
		return $row_rsLabNo['tstTotal'];
}		
function tstTotal_free($tId, $d1, $d2)
{
		global $database_smtlab_conn, $smtlab_conn;
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsLabNo = sprintf("
		SELECT  count(tstId) AS tstTotal   
		FROM 	tbl_smt_lab, tbl_smt_labtest  
		WHERE 	tbl_smt_lab.labId = tbl_smt_labtest.labId 
		AND 	LEFT(labDateIn,10)>='%s' 
		AND 	LEFT(labDateIn,10)<='%s' 		
		AND		tbl_smt_labtest.tstId = %s",mysql2table($d1),mysql2table($d2),$tId);
		$rsLabNo = mysql_query($query_rsLabNo, $smtlab_conn) or die(mysql_error());
		$row_rsLabNo = mysql_fetch_assoc($rsLabNo);
		$totalRows_rsLabNo = mysql_num_rows($rsLabNo);
		return $row_rsLabNo['tstTotal'];		
}		

$fromDate = date('d-m-Y');
$toDate = date('d-m-Y');
$totalRows_rsTests = 0;
$row_rsTests = null;

if ((isset($_GET["MM_insert"])) && ($_GET["MM_insert"] == "frm_hmpnt_mnu")) {
	
	if (isset($_GET['fromDate'])) 
	{
		$fromDate = $_GET['fromDate'];
	}

	if (isset($_GET['toDate'])) 
	{
		$toDate = $_GET['toDate'];
	}

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsTests = "SELECT * FROM tbl_smt_testlookup  WHERE tstIsShow = 1 order by tstName";
$rsTests = mysql_query($query_rsTests, $smtlab_conn) or die(mysql_error());
$row_rsTests = mysql_fetch_assoc($rsTests);
$totalRows_rsTests = mysql_num_rows($rsTests);
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>SMARTHealth | Lab Tests Flow</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script src="calendar_js.js" type="text/javascript"></script>

<script language="javascript">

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
a:link {
	text-decoration: none;
}
a:visited {
	text-decoration: none;
}
a:hover {
	text-decoration: underline;
}
a:active {
	text-decoration: none;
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
    <td align="center"><h1>LAB TESTS REVENUE FLOW</h1></td>
  </tr>
  <tr>
    <td align="center"><form id="frm_hmpnt_mnu" name="frm_hmpnt_mnu" method="GET" action="">
      <table align="center" id="box_table">
        <tr>
          <th align="center">From Date</th>
          <td align="center"><input name="fromDate" type="text" class="tcal" id="fromDate" value="<?php echo $fromDate;?>" size="10" /></td>
          <th align="center">To Date </th>
          <td align="center"><input name="toDate" type="text" class="tcal" id="toDate" value="<?php echo $toDate;?>" size="10" /></td>
          <th align="center"><input type="submit" name="Submit" value=" F I N D " onclick="onSubmit()" />
              <input type="hidden" name="MM_insert" value="frm_hmpnt_mnu" /></th>
        </tr>
      </table>
    </form></td>
  </tr>
  <tr>
    <td align="left">
<?php
if($totalRows_rsTests>0)
{
?>
      <table width="98%" border="1" align="center" id="rpt_table">
        <tr>
          <th align="center"><strong>No </strong></th>
          <th><strong>Test Name </strong></th>
          <th align="center">Cost Price </th>
          <th align="center">Sale Price </th>
          <th align="center">Total</th>
          <th align="center">Total Cost Price </th>
          <th align="center">Total Sale Price </th>
          <th align="center">Profit</th>
          </tr>
        <?php 
		$c=5; $sum=0;
		$tot_cp = 0;
		$tot_sp = 0;
		$tot_prft = 0;
		$sum_tst = 0;
		$sum_cp = 0;
		$sum_sp = 0;
		$sum_prft = 0;
		?>			    
		<?php 
  do { 

  

  ?>
        <tr>
          <td align="center"><?php echo $c;?></td>
          <td nowrap="nowrap"><?php echo $row_rsTests['tstName']; ?></td>
          <td align="center"><?php echo $row_rsTests['tstCostPrice']; ?></td>
          <td align="center"><?php echo $row_rsTests['tstPrice']; ?></td>
          <td align="center"><strong><?php echo $sum_tst = tstTotal($row_rsTests['tstId'], $fromDate, $toDate);?></strong></td>
          <td align="center"><?php echo $sum_cp = $sum_tst * $row_rsTests['tstCostPrice'];?></td>
          <td align="center"><?php echo $sum_sp = tstFee($row_rsTests['tstId'], $fromDate, $toDate);?></td>
          <td align="center"><?php echo $sum_prft = $sum_sp - $sum_cp;?></td>
          </tr>
        <?php 
	$c++;
	$sum += $sum_tst;	
	$tot_cp += $sum_cp;
	$tot_sp += $sum_sp;
	$tot_prft += $sum_prft;	
	} while ($row_rsTests = mysql_fetch_assoc($rsTests)); ?>
        <tr>
          <th colspan="4" align="center"><strong>TOTAL</strong></th>
          <th align="center"><strong><?php echo $sum;?></strong></th>
          <th align="center"><strong><?php echo $tot_cp;?></strong></th>
          <th align="center"><strong><?php echo $tot_sp;?></strong></th>
          <th align="center"><strong><?php echo $tot_prft;?></strong></th>
          </tr>
      </table>
<?php
}
?>
      </td>
  </tr>
</table>
</div>
<form name="frm_opd" method="post" action="aims_opd.php">
<input type="hidden" name="vstId" id="vstId" />
<input type="hidden" name="ftlId" id="ftlId" />
</form>
</body>

</html>
