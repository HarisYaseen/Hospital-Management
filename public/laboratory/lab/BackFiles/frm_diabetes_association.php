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
	case 2: 
		$usrGrp="2";
	case 3: 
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
function mysql2table($date) 
{           
	$new = explode("-",$date);
	$a=array ($new[2], $new[1], $new[0]);
	return $n_date=implode("-", $a); 
}


$fromDate = date('d-m-Y');
$toDate = date('d-m-Y');




if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frm_hmpnt_mnu")) {
	
$p_male = $_POST['p_male'];
$p_female = $_POST['p_female'];
	
	if($p_male==1  && $p_female==2)
	{
		$gndr = " ";
		$g = 0;
	}
	
	if($p_male==1  && $p_female=="")
	{
		$gndr = " AND pntGender = 'M' ";	
		$g = 1;		
	}

	if($p_male==""  && $p_female==2)
	{
		$gndr = " AND pntGender = 'F' ";
		$g = 2;		
	}


	if (isset($_POST['slt_select_Doctor'])) 
	{
		$slt_select_Doctor = $_POST['slt_select_Doctor'];
	}

	if (isset($_POST['fromDate'])) 
	{
		$fromDate = $_POST['fromDate'];
	}

	if (isset($_POST['toDate'])) 
	{
		$toDate = $_POST['toDate'];
	}

}



////////////////////////////////
function getPVOPD($vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPVisit = "SELECT count(opdId) AS cntTotal 
		FROM 	tbl_smt_opd  
		WHERE 	LEFT(opdDateIn,10) = '" . $vDate . "'";
	$rsPVisit = mysql_query($query_rsPVisit, $smtlab_conn) or die(mysql_error());
	$row_rsPVisit = mysql_fetch_assoc($rsPVisit);
	$totalRows_rsPVisit = mysql_num_rows($rsPVisit);
	if($totalRows_rsPVisit>0)
		return $row_rsPVisit['cntTotal'];
	else
		return "0";
}


///////////////////////////////////
function getORev($vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT sum(opdFee) AS cntTotal 
		FROM 	tbl_smt_opd 
		WHERE 	LEFT(opdDateIn,10) = '" . $vDate . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);
	if($totalRows_rsAge>0)
		return $row_rsAge['cntTotal'];
	else
		return "0";
}



////////////////////////////////////////
function getPntTst($vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT count(DISTINCT tbl_smt_visit.pntId) AS cntTotal
		FROM 	tbl_smt_patient, tbl_smt_lab, tbl_smt_visit     
		WHERE 	tbl_smt_patient.pntId = tbl_smt_visit.pntId 
		AND 	tbl_smt_lab.vstId = tbl_smt_visit.vstId 
		AND 	LEFT(labDateIn,10) = '" . $vDate . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);	
	return $row_rsAge['cntTotal']+0;
}


///////////////////////////////////
function getTstRev($vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT count(tbl_smt_labtest.tstId) AS sumTst, sum(labtPrice) AS lPrice 
		FROM 	tbl_smt_testlookup, tbl_smt_labtest, tbl_smt_lab, tbl_smt_visit      
		WHERE 	tbl_smt_labtest.labId = tbl_smt_lab.labId 
		AND 	tbl_smt_labtest.tstId = tbl_smt_testlookup.tstId 
		AND 	tbl_smt_lab.vstId = tbl_smt_visit.vstId 
		AND		tstIsShow = 1 
		AND		tbl_smt_labtest.feeId <> 0  				
		AND 	LEFT(labDateIn,10) = '" . $vDate . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);
	$tstRev_ar[0] = $row_rsAge['sumTst'];		
	$tstRev_ar[1] = $row_rsAge['lPrice'];		
	return $tstRev_ar;
}



mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsDates = "SELECT LEFT(vstDate,10) AS vDate, DAYNAME(LEFT(vstDate,10)) AS vDay 
FROM tbl_smt_visit 
WHERE LEFT(vstDate,10) BETWEEN '" . mysql2table($fromDate) . "' AND '" . mysql2table($toDate) . "' 
GROUP BY vDate";
$rsDates = mysql_query($query_rsDates, $smtlab_conn) or die(mysql_error());
$row_rsDates = mysql_fetch_assoc($rsDates);
$totalRows_rsDates = mysql_num_rows($rsDates);

do
{
	$vDate_ar[] = $row_rsDates['vDate'];
	$vDay_ar[] = $row_rsDates['vDay'];	
} while($row_rsDates = mysql_fetch_assoc($rsDates));
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>AIMS | Diabetes Association Report</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script src="calendar_js.js" type="text/javascript"></script>

<script language="javascript">

</script>
<style type="text/css">


<!--
body {
	background-image: url(images/bg.png);
}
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
    <td align="center"><h1>DIABETES ASSOCIATION REPORT </h1></td>
  </tr>
  <tr>
    <td align="left"><table border="0" align="center" cellpadding="0" cellspacing="5">
      <tr>
        <td align="center" valign="top"><form id="frm_hmpnt_mnu" name="frm_hmpnt_mnu" method="post" action="">
          <table align="center" id="box_table">
            
            <tr>
              <th align="center">From Date</th>
              <td align="center"><input name="fromDate" type="text" class="tcal" id="fromDate" value="<?php echo $fromDate;?>" size="10" /></td>
              <th align="center">To Date                </th>
              <td align="center"><input name="toDate" type="text" class="tcal" id="toDate" value="<?php echo $toDate;?>" size="10" /></td>
            </tr>
            <tr>
              <th colspan="4" align="center"><input type="submit" name="Submit" value=" F I N D " onclick="onSubmit()" />
              <input type="hidden" name="MM_insert" value="frm_hmpnt_mnu" />              </th>
            </tr>
          </table>
        </form></td>
        </tr>
    </table></td>
  </tr>
  <tr>
    <td align="left">
<?php
if($totalRows_rsDates>0)
{
?>	
	<table border="1" align="center" cellspacing="0">
		<tr align="center" style="font-size:16px;">
		  <td><strong>Date</strong></td>
		  <td><strong>Day</strong></td>
		  <td><strong>Total OPD Patients</strong></td>
		  <td><strong>Total OPD Revenue</strong></td>
		  <td><strong>Lab  Patients</strong></td>
		  <td><strong>Total Test </strong></td>
		  <td><strong>Lab Revenue</strong></td>
		  <td><strong>Total Revenue</strong></td>
		  </tr>
<?php
			$totalOP = 0;
			$totalOR = 0;
			$totalPT = 0;
			$totalLT = 0;
			$totalLR = 0;
			$totalOLR = 0;			
for($j=0;$j<count($vDate_ar);$j++)
{
	$sumOP = 0;
	$sumOR = 0;
	$sumPT = 0;
	$sumLT = 0;
	$sumLR = 0;	
	$sumOLR = 0;
	
?>
		<tr>
			<td align="center" nowrap="nowrap"><?php echo split_date($vDate_ar[$j]);?></td>
			<td align="center"><?php echo substr($vDay_ar[$j],0,3);?></td>
			<td align="center"><?php echo $sumOP = getPVOPD($vDate_ar[$j]);?></td>
			<td align="center"><?php echo $sumOR = getORev($vDate_ar[$j]);?></td>
			<td align="center"><?php echo $sumPT = getPntTst($vDate_ar[$j]);?></td>
			<td align="center"><?php $tstRev_ar = getTstRev($vDate_ar[$j]); 
									 echo $sumLT = $tstRev_ar[0];?></td>
			<td align="center"><?php echo $sumLR = $tstRev_ar[1];?></td>
			<td align="center"><strong><?php echo $sumOLR = $sumOR + $sumLR;		?></strong></td>
		</tr>
			<?php
			$totalOP += $sumOP;
			$totalOR += $sumOR;
			$totalPT += $sumPT;
			$totalLT += $sumLT;
			$totalLR += $sumLR;
			$totalOLR += $sumOLR;
} 
			?>
		<tr align="center" style="font-size:18px;">
		  <td colspan="2" align="center" nowrap="nowrap"><strong>TOTAL</strong></td>
		  <td align="center"><strong><?php echo $totalOP; ?></strong></td>
		  <td align="center"><strong><?php echo $totalOR; ?></strong></td>
		  <td align="center"><strong><?php echo $totalPT; ?></strong></td>
		  <td align="center"><strong><?php echo $totalLT; ?></strong></td>
		  <td align="center"><strong><?php echo $totalLR; ?></strong></td>
		  <td align="center"><strong><?php echo $totalOLR; ?></strong></td>
		  </tr>
      </table>
<?php
}
?>
      </td>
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
</body>

</html>
