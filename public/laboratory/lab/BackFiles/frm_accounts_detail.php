<?php require_once('Connections/smtlab_conn.php'); 
require_once('functions.php'); 


if (!isset($_SESSION)) {
  session_start();
}

$usrId = $_SESSION['usrId'];
/*
1 - Administration
2 - Data Entry Operator
3 - Viewer
*/

$MM_authorizedUsers = "1,2,3";
$MM_donotCheckaccess = "false";

// *** Restrict Access To Page: Grant or deny access to this page
function isAuthorized($strUsers, $strGroups, $UserName, $UserGroup) { 
  // For security, start by assuming the visitor is NOT authorized. 
  $isValid = False; 

  // When a visitor has logged into this site, the Session variable MM_Username set equal to their username. 
  // Therefore, we know that a user is NOT logged in if that Session variable is blank. 
  if (!empty($UserName)) { 
    // Besides being logged in, you may restrict access to only certain users based on an ID established when they login. 
    // Parse the strings into arrays. getNextFeeTimeNo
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
	case 2: 
		$usrGrp="2";	
	break;
	case 3: 
		$usrGrp="3";	
	break;	
	default:		die('This user group has no prviliages at this time');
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


if (isset($_POST['vstId'])) {
	$vstId = (get_magic_quotes_gpc()) ? $_POST['vstId'] : addslashes($_POST['vstId']);
}
if (isset($_GET['vstId'])) {
	$vstId = (get_magic_quotes_gpc()) ? $_GET['vstId'] : addslashes($_GET['vstId']);
}

/*	
mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsOrgId = "SELECT orgId FROM tbl_smt_visit WHERE vstId = $vstId";
	$rsOrgId = mysql_query($query_rsOrgId, $smtlab_conn) or die(mysql_error());
	$row_rsOrgId = mysql_fetch_assoc($rsOrgId);
	$totalRows_rsOrgId = mysql_num_rows($rsOrgId);
	$orgId = $row_rsOrgId['orgId'];
*/

function split_Date($old_date)
{
	//2008-12-07 ---- converted to --> 07-12-2008
	$year1 = substr($old_date, 0, 4); 
	$month1 = substr($old_date, 5, 2); 
	$day1 = substr($old_date, 8, 2); 
	return ($day1 . '-' . $month1 . '-' . $year1);
}

function getFee($Id, $colIdName, $colName, $tblName)
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsFee = "
			SELECT " . $colName . " AS Fee     
			FROM " . $tblName . " 
			WHERE " . $colIdName . " = " . $Id;
	$rsFee = mysql_query($query_rsFee, $smtlab_conn) or die(mysql_error());
	$row_rsFee = mysql_fetch_assoc($rsFee);
	return $row_rsFee['Fee'];
}



if ((isset($_POST["MM_UpdateRct"])) && ($_POST["MM_UpdateRct"] == "Update"))
{
	if (isset($_POST['feeId'])) {
		$feeId = (get_magic_quotes_gpc()) ? $_POST['feeId'] : addslashes($_POST['feeId']);
	}

	if (isset($_POST['ftlId'])) {
		$ftlId = (get_magic_quotes_gpc()) ? $_POST['ftlId'] : addslashes($_POST['ftlId']);
	}
	
	if (isset($_POST['feeDisc'])) {
		$feeDisc = (get_magic_quotes_gpc()) ? $_POST['feeDisc'] : addslashes($_POST['feeDisc']);
	}
	
	$updateSQL = sprintf("UPDATE tbl_smt_fees SET feeDisc = %s WHERE feeId = %s",
		   GetSQLValueString($feeDisc, "int"),   
		   GetSQLValueString($feeId, "int"));
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$Result1 = mysql_query($updateSQL, $smtlab_conn) or die(mysql_error());
}

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsPatient = "SELECT * FROM tbl_smt_patient, tbl_smt_visit WHERE tbl_smt_patient.pntId = tbl_smt_visit.pntId AND vstId = $vstId";
$rsPatient = mysql_query($query_rsPatient, $smtlab_conn) or die(mysql_error());
$row_rsPatient = mysql_fetch_assoc($rsPatient);
$totalRows_rsPatient = mysql_num_rows($rsPatient);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsFee = "SELECT * 
FROM tbl_smt_fees, tbl_smt_feetitle 
WHERE tbl_smt_fees.ftlId = tbl_smt_feetitle.ftlId 
AND feeFee > 0 
AND vstId = $vstId";
$rsFee = mysql_query($query_rsFee, $smtlab_conn) or die(mysql_error());
$row_rsFee = mysql_fetch_assoc($rsFee);
$totalRows_rsFee = mysql_num_rows($rsFee);

?>
<!doctype html>
<html lang=''>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
<title>Accounts Detail</title>
<script language="javascript" type="text/javascript">
function checkReceipt(curForm)
{
	var fFee = parseInt(document.getElementById(curForm).feeFee.value);
	var fDisc = parseInt(document.getElementById(curForm).feeDisc.value);
	if(fDisc>0)
	{
		fDiscP = parseFloat((fDisc*100)/fFee).toFixed(2);
		document.getElementById(curForm).feeDiscPercent.value = fDiscP;
	}
	document.getElementById(curForm).feeTotal.value = fFee - fDisc;
}
function checkReceipt2(curForm)
{
	var fFee = parseInt(document.getElementById(curForm).feeFee.value);
	var fDiscP = parseFloat(document.getElementById(curForm).feeDiscPercent.value);
	if(fDiscP>0)
	{
		fDisc = parseInt((fFee*fDiscP)/100);
		document.getElementById(curForm).feeDisc.value = fDisc;
	}
	document.getElementById(curForm).feeTotal.value = fFee - fDisc;
}
</script>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
</head>

<body>
<table width="90%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">
    <?php include_once('hnav.php'); ?>
    </td>
  </tr>
</table>
<div id="container">
<table width="80%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center"><table width="100%" border="0" align="center" cellpadding="3" cellspacing="1" id="box_table">
      <tr>
        <th width="15%" align="center" >DHN</th>
        <th width="23%" align="center" >Name</th>
        <th width="14%" align="center" >Age</th>
        <th width="16%" align="center" >Gender</th>
        <th width="18%" align="center" >Registration Date</th>
        <th width="14%" align="center" >Total Expenses</th>
      </tr>
      <tr>
        <td align="center" ><?php  echo $row_rsPatient['pntId'];?></span></td>
        <td align="center" ><?php  echo strtoupper($row_rsPatient['pntName']);?></span></td>
        <td align="center" bgcolor="#E4E4E4"><?php 
				findAge($row_rsPnt['pntDOB']);
			?>
            </td>
        <td align="center" ><?php  echo strtoupper($row_rsPatient['pntGender']);?></span></td>
        <td align="center" nowrap="nowrap"><?php  echo $row_rsPatient['pntRegDate'];?></span></td>
        <td align="center"><?php  echo $row_rsFee['totalFee'];?></td>
      </tr>
    </table>    </td>
  </tr>
  <tr>
    <td align="center" valign="top"><h1>PAYMENTS</h1></td>
  </tr>
  <tr>
    <td valign="top"><table width="100%" border="0" align="center" cellpadding="3" cellspacing="1">

        <tr>
          <td align="center"><table align="center" id="rpt_table">
            <tr>
              <th align="center">Token #</th>
              <th align="center">Date</th>
              <th align="center">Facility</th>
              <th align="center">Amount</th>
              <th align="center">Discount</th>
              <th align="center">Balance</th>
              <th colspan="2" align="center">Action</th>
              </tr>
            <?php 
        $i = 0;		
        do {
		
		 ?>
            <form name="frmReceipt<?php echo $i;?>" id="frmReceipt<?php echo $i;?>" method="POST" action="">
              <tr>
                <td align="center"><?php echo $row_rsFee['feeId'];?></td>
                <td align="center"><?php echo split_date($row_rsFee['feeDate']);?></td>
                <td align="center"><?php echo $row_rsFee['ftlTitle'];?></td>
                <td align="center"><input name="feeFee" type="text" value="<?php echo $fFee = $row_rsFee['feeFee']; ?>" size="5" readonly="" style="text-align:center; border-style:none;" ></td>
                <td align="center"><input name="feeDiscPercent" type="text" id="feeDiscPercent" value="<?php echo round(($row_rsFee['feeDisc']*100/$fFee),2);?>" size="3" onKeyUp="checkReceipt2('frmReceipt<?php echo $i;?>')" onBlur="checkReceipt2('frmReceipt<?php echo $i;?>')" style="text-align:center;" />
%
<input name="feeDisc" type="text" id="feeDisc" value="<?php echo $fDisc = $row_rsFee['feeDisc'];?>" size="5" onKeyUp="checkReceipt('frmReceipt<?php echo $i;?>')" onBlur="checkReceipt('frmReceipt<?php echo $i;?>')" style="text-align:center;" /></td>
                <td align="center"><input name="feeTotal" type="text" id="feeTotal" size="5" value="<?php echo $fTotal = $fFee - $fDisc;?>" readonly="readonly" style="text-align:center;" /></td>
                <td align="center" valign="middle"><input type="submit" name="btn_RCT_Update" id="btn_RCT_Update" value="Save"/></td>
                <td align="center" valign="middle"><a href="aims_receipt_disc.php?vstId=<?php echo $vstId;?>&ftlId=<?php echo $row_rsFee['ftlId'];?>&feeTimeNo=<?php echo $row_rsFee['feeTimeNo'];?>"><img src="images/printer.png" width="25" height="25" hspace="0" vspace="0" /></a></td>
                <input type="hidden" name="feeId" id="feeId" value="<?php echo $row_rsFee['feeId'];?>">
                <input type="hidden" name="MM_UpdateRct" id="MM_UpdateRct" value="Update"/>
                <input type="hidden" name="ftlId" id="ftlId" value="<?php echo $row_rsFee['ftlId'];?>">
                <input type="hidden" name="vstId" id="vstId" value="<?php echo $row_rsFee['vstId'];?>">
              </tr>
            </form>
            <?php
	$i++;
	
	$fFee_sum += $fFee;
	$fDisc_sum += $fDisc;
	$fTotal_sum += $fTotal;
	
	}while ($row_rsFee = mysql_fetch_assoc($rsFee)); ?>
			              <tr>
                <th colspan="3" align="center">Total</th>
                <th align="center"><?php echo $fFee_sum;?></th>
                <th align="center"><?php echo $fDisc_sum;?></th>
                <th align="center"><?php echo $fTotal_sum;?></th>
                <th colspan="2" align="center"><a href="aims_receipt_disc.php?vstId=<?php echo $vstId;?>&ftlId=0"><img src="images/printer.png" width="25" height="25" hspace="0" vspace="0" /></a></th>
              </tr>
          </table></td>
        </tr>
    </table></td>
  </tr>
</table>
</div>
</body>
</html>
<?php
mysql_free_result($rsFee);

mysql_free_result($rsPatient);

?>