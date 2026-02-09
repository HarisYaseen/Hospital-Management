<?php require_once('Connections/smtlab_conn.php'); 

if (!isset($_SESSION)) {
  session_start();
}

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

$Date1 = date('d-m-Y'); // today is default
if (isset($_POST['Date1'])) {
  $Date1 = (get_magic_quotes_gpc()) ? $_POST['Date1'] : addslashes($_POST['Date1']);
}

$Date2 = date('d-m-Y'); // today is default
if (isset($_POST['Date2'])) {
  $Date2 = (get_magic_quotes_gpc()) ? $_POST['Date2'] : addslashes($_POST['Date2']);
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

function showPharm($vId)
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	
	$query_rs_sd = sprintf("
	SELECT prdName, sdQty  
	FROM sale_details, sale_master, product   
	WHERE sale_master.smId = sale_details.smId 
	AND sale_details.prdId = product.prdId 
	AND sOrgId = 2
	AND smTotalAmount <> 0 
	AND vstId = %s", $vId);
	$rs_sd = mysql_query($query_rs_sd, $smtlab_conn) or die(mysql_error());
	$row_rs_sd = mysql_fetch_assoc($rs_sd);
	$totalRows_rs_sd = mysql_num_rows($rs_sd);
	
	if($totalRows_rs_sd>0)
	{
		$j=0;
		do 
		{ 
			echo "<span style='background:#666;color:#FFF3B1;'>";
			echo $j+1;
			echo ")</span><b>" . $row_rs_sd['prdName'] . " </b>&nbsp;";
			//echo ")</span><b>" . $row_rs_sd['prdName'] . " </b>(" . $row_rs_sd['sdQty'] . ") ";
			echo "&nbsp;"; 
			$j++; 
		} while ($row_rs_sd = mysql_fetch_assoc($rs_sd)); 
		return $totalRows_rs_sd;
	}
}

function showPharmPrice($vId)
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	
	$query_rs_sdPrice = sprintf("
	SELECT sum(smTotalAmount-smDiscount) AS smPrice
	FROM sale_master, tbl_smt_visit   
	WHERE sale_master.vstId = tbl_smt_visit.vstId 
	AND tbl_smt_visit.orgId = 2
	AND smTotalAmount <> 0 
	AND tbl_smt_visit.vstId = %s", $vId);
	$rs_sdPrice = mysql_query($query_rs_sdPrice, $smtlab_conn) or die(mysql_error());
	$row_rs_sdPrice = mysql_fetch_assoc($rs_sdPrice);
	$totalRows_rs_sdPrice = mysql_num_rows($rs_sdPrice);
	
	if($totalRows_rs_sdPrice>0)
	{
		return $row_rs_sdPrice['smPrice'];
	}
}

function showDetail($vId, $ftlId)
{
	global $database_smtlab_conn, $smtlab_conn;
	if($ftlId == 4)
	{
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rs_tests = sprintf("
		SELECT tstName, labtPrice  
		FROM tbl_smt_labtest, tbl_smt_lab, tbl_smt_testlookup, tbl_smt_visit   
		WHERE tbl_smt_testlookup.tstId = tbl_smt_labtest.tstId 
		AND tbl_smt_labtest.labId = tbl_smt_lab.labId 
		AND tbl_smt_lab.vstId = tbl_smt_visit.vstId 
		AND orgId = 2
		AND tstIsShow = 1 
		AND feeId <> 0 
		AND tbl_smt_visit.vstId = %s", $vId);
		$rs_tests = mysql_query($query_rs_tests, $smtlab_conn) or die(mysql_error());
		$row_rs_tests = mysql_fetch_assoc($rs_tests);
		$totalRows_rs_tests = mysql_num_rows($rs_tests);
		
		if($totalRows_rs_tests>0)
		{
			$j=0;
			do 
			{ 
				echo "<span style='background:#666;color:#FFF3B1;'>";
                echo $j+1;
                echo ")</span><b>" . $row_rs_tests['tstName'] . " </b>&nbsp;";
				echo "&nbsp;"; 
				$j++; 
			} while ($row_rs_tests = mysql_fetch_assoc($rs_tests)); 
			return $totalRows_rs_tests;
		}
	}
	if($ftlId == 6)
	{
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rs_procedure = sprintf("
		SELECT plName 
		FROM tbl_smt_procedure, tbl_smt_procedurelookup, tbl_smt_visit   
		WHERE tbl_smt_procedurelookup.plId = tbl_smt_procedure.plId 
		AND tbl_smt_procedure.vstId = tbl_smt_visit.vstId 
		AND orgId = 2
		AND feeId <> 0 
		AND tbl_smt_visit.vstId = %s", $vId);
		$rs_procedure = mysql_query($query_rs_procedure, $smtlab_conn) or die(mysql_error());
		$row_rs_procedure = mysql_fetch_assoc($rs_procedure);
		$totalRows_rs_procedure = mysql_num_rows($rs_procedure);
		
		if($totalRows_rs_procedure>0)
		{
			$j=0;
				do 
				{ 
					echo "<span style='background:#666;color:#FFF3B1;'>";
                	echo $j+1;
					echo ")</span><b>" . $row_rs_procedure['plName'] . " </b>&nbsp;";
					echo "&nbsp;"; 
					$j++; 
				} while ($row_rs_procedure = mysql_fetch_assoc($rs_procedure)); 
		}
	}
}

function showPrice($vId, $ftlId)
{
	global $database_smtlab_conn, $smtlab_conn;
	if($ftlId == 4)
	{
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rs_tests = sprintf("
		SELECT tstName, labtPrice  
		FROM tbl_smt_labtest, tbl_smt_lab, tbl_smt_testlookup, tbl_smt_visit   
		WHERE tbl_smt_testlookup.tstId = tbl_smt_labtest.tstId 
		AND tbl_smt_labtest.labId = tbl_smt_lab.labId 
		AND tbl_smt_lab.vstId = tbl_smt_visit.vstId 
		AND orgId = 2
		AND tstIsShow = 1 
		AND feeId <> 0 
		AND tbl_smt_visit.vstId = %s", $vId);
		$rs_tests = mysql_query($query_rs_tests, $smtlab_conn) or die(mysql_error());
		$row_rs_tests = mysql_fetch_assoc($rs_tests);
		$totalRows_rs_tests = mysql_num_rows($rs_tests);
		
		if($totalRows_rs_tests>0)
		{
			$j=0;
			do 
			{ 
				$j += $row_rs_tests['labtPrice'];
			} while ($row_rs_tests = mysql_fetch_assoc($rs_tests)); 
			return $j;
		}
	}
	if($ftlId == 6)
	{
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rs_procedure = sprintf("
		SELECT prcFee 
		FROM tbl_smt_procedure, tbl_smt_procedurelookup, tbl_smt_visit   
		WHERE tbl_smt_procedurelookup.plId = tbl_smt_procedure.plId 
		AND tbl_smt_procedure.vstId = tbl_smt_visit.vstId 
		AND orgId = 2
		AND feeId <> 0 
		AND tbl_smt_visit.vstId = %s", $vId);
		$rs_procedure = mysql_query($query_rs_procedure, $smtlab_conn) or die(mysql_error());
		$row_rs_procedure = mysql_fetch_assoc($rs_procedure);
		$totalRows_rs_procedure = mysql_num_rows($rs_procedure);
		
		if($totalRows_rs_procedure>0)
		{
			$j=0;
				do 
				{ 
					$j += $row_rs_procedure['prcFee'];
				} while ($row_rs_procedure = mysql_fetch_assoc($rs_procedure)); 
				return $j;
		}
	}
	
	if($ftlId == 2)
	{
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rs_opd = sprintf("
		SELECT opdFee 
		FROM tbl_smt_opd, tbl_smt_visit   
		WHERE tbl_smt_opd.vstId = tbl_smt_visit.vstId 
		AND orgId = 2
		AND feeId <> 0 
		AND tbl_smt_visit.vstId = %s", $vId);
		$rs_opd = mysql_query($query_rs_opd, $smtlab_conn) or die(mysql_error());
		$row_rs_opd = mysql_fetch_assoc($rs_opd);
		$totalRows_rs_opd = mysql_num_rows($rs_opd);
		
		if($totalRows_rs_opd>0)
		{
			$j=0;
				do 
				{ 
					$j += $row_rs_opd['opdFee'];
				} while ($row_rs_opd = mysql_fetch_assoc($rs_opd)); 
				return $j;
		}
	}
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frmReg") && ($_POST['btnSearch']=="SEARCH")) {

	if (isset($_POST['Date1'])) 
	{
		$Date11 = mysql2table($_POST['Date1']);
	}
	
	if (isset($_POST['Date2'])) 
	{
		$Date22 = mysql2table($_POST['Date2']);
	}
	 
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPnt = "
		SELECT * 
		FROM tbl_smt_patient, tbl_smt_visit 
		WHERE tbl_smt_patient.pntId = tbl_smt_visit.pntId
		AND LEFT(vstDate,10) BETWEEN '" . $Date11 . "' AND '" . $Date22 . "'  
		AND orgId = 2  
		ORDER BY tbl_smt_patient.pntId ASC";
	$rsPnt = mysql_query($query_rsPnt, $smtlab_conn) or die(mysql_error());
	$row_rsPnt = mysql_fetch_assoc($rsPnt);
	$totalRows_rsPnt = mysql_num_rows($rsPnt);  

}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>AIMS | Zakat Patient Detail</title>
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
    <td align="center"><h1>ZAKAT PATIENT DETAIL DATE WISE</h1></td>
  </tr>
  <tr>
    <td align="center"><form action="" method="post" name="frmReg" id="frmReg">
      <table align="center" id="box_table">
        <tr>
          <th align="center">From Date</th>
          <td valign="middle"><input name="Date1" type="text" class="tcal" id="Date1" style="font-size:19px;" value="<?php echo $Date1;?>" size="10" /></td>
        </tr>
        <tr bgcolor="#FFCC99">
          <th align="center">To Date </th>
          <td valign="middle"><input name="Date2" type="text" class="tcal" id="Date2" style="font-size:19px;" value="<?php echo $Date2;?>" size="10" /></td>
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
            <th align="center">Visit<br />
            Date</th>
            <th align="center">OPD<br />
            Expense</th>
            <th align="center">Lab Tests</th>
            <th align="center">Lab<br />
            Expense</th>
            <th align="center">Procedures</th>
            <th align="center">Procedures<br />
            Expense</th>
            <th align="center">Pharmacy</th>
            <th align="center">Pharmacy<br />
            Expense</th>
            <th align="center">Total</th>
          </tr>
          <?php 
		  $i=1;
if($totalRows_rsPnt>0)
{		  
		  $opd_sub = 0;
		  $lab_sub = 0;
		  $prc_sub = 0;
		  $tot_sub = 0;
		  $grand_total = 0;		  		  		  
		  do { 
?>
          <tr>
            <td align="center"><?php echo $i; ?></td>
            <td align="center"><?php echo $row_rsPnt['pntId']; ?></td>
            <td align="center"><?php echo $row_rsPnt['pntName']; ?></td>
            <td align="center"><?php echo split_date(substr($row_rsPnt['vstDate'],0,10)); ?></td>
            <td align="center"><?php echo $opd_sub = showPrice($row_rsPnt['vstId'],2);?></td>
            <td align="center" style="font-size:9px;"><?php showDetail($row_rsPnt['vstId'],4);?></td>
            <td align="center"><?php echo $lab_sub = showPrice($row_rsPnt['vstId'],4);?></td>
            <td align="center" style="font-size:9px;"><?php showDetail($row_rsPnt['vstId'],6);?></td>
            <td align="center"><?php echo $prc_sub = showPrice($row_rsPnt['vstId'],6);?></td>
            <td align="center" style="font-size:9px;"><?php showPharm($row_rsPnt['vstId']);?></td>
            <td align="center"><?php echo $pharm_sub = showPharmPrice($row_rsPnt['vstId']);?></td>
            <td align="center"><?php echo $tot_sub = $opd_sub + $lab_sub + $prc_sub + $pharm_sub;?></td>
          </tr>
          <?php 
		  $i++;
		  $grand_total += $tot_sub;	
		  } while ($row_rsPnt = mysql_fetch_assoc($rsPnt)); 
}		  
?>
          <tr>
            <th colspan="11" align="center">Total Number of Records = &nbsp;<?php echo $i-1;?></th>
            <th align="center"><?php echo $grand_total;?></th>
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
