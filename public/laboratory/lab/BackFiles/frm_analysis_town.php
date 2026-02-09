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
		$usrGrp="3";		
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



function getPntTown($rng,$dpId, $fromDate, $toDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT count(tbl_smt_visit.pntId) AS cntTotal 
		FROM 	tbl_smt_patient, tbl_smt_visit, tbl_smt_doctor, tbl_smt_opd, tbl_smt_uc  
		WHERE 	tbl_smt_opd.vstId = tbl_smt_visit.vstId 
		AND  	tbl_smt_opd.docId = tbl_smt_doctor.docId 
		AND 	tbl_smt_patient.pntId = tbl_smt_visit.pntId 
		AND 	tbl_smt_patient.ucId = tbl_smt_uc.ucId 
		AND		townId = " . $rng . " 
		AND		deptId = " . $dpId . " 
		AND 	LEFT(vstDate,10) BETWEEN '" . mysql2table($fromDate) . "' AND '" . mysql2table($toDate) . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);
	if($totalRows_rsAge>0)
		return $row_rsAge['cntTotal'];
	else
		return "0";
}

function getPntUC($rng,$dpId, $fromDate, $toDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT count(tbl_smt_visit.pntId) AS cntTotal 
		FROM 	tbl_smt_patient, tbl_smt_visit, tbl_smt_doctor, tbl_smt_opd   
		WHERE 	tbl_smt_opd.vstId = tbl_smt_visit.vstId 
		AND  	tbl_smt_opd.docId = tbl_smt_doctor.docId 
		AND 	tbl_smt_patient.pntId = tbl_smt_visit.pntId 
		AND		ucId = " . $rng . " 
		AND		deptId = " . $dpId . " 
		AND 	LEFT(vstDate,10) BETWEEN '" . mysql2table($fromDate) . "' AND '" . mysql2table($toDate) . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);
	if($totalRows_rsAge>0)
		return $row_rsAge['cntTotal'];
	else
		return "0";
}



mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsDept = "SELECT * FROM tbl_smt_department";
$rsDept = mysql_query($query_rsDept, $smtlab_conn) or die(mysql_error());
$row_rsDept = mysql_fetch_assoc($rsDept);
$totalRows_rsDept = mysql_num_rows($rsDept);

do
{
	$deptId_ar[] = $row_rsDept['deptId'];
	$deptName_ar[] = $row_rsDept['deptName'];	
} while($row_rsDept = mysql_fetch_assoc($rsDept));
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>AIMS | DPR TOWN WISE</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script src="calendar_js.js" type="text/javascript"></script>

<script language="javascript">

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
    <td align="center"><h1>DPR TOWN WISE LIST</h1></td>
  </tr>
  <tr>
    <td align="center"><table border="0" cellspacing="5" cellpadding="0">
      <tr>
        <td valign="top"><form id="frm_hmpnt_mnu" name="frm_hmpnt_mnu" method="post" action="">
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
	
	<table border="1" align="center" id="rpt_table">
		<tr align="center">
			<th rowspan="2"><strong>No</strong></th>
			<th rowspan="2">Town List</th>
			<th colspan="<?php echo $totalRows_rsDept;?>">Department Name</th>
			<th rowspan="2">Total            </th>
		</tr>
		
		<tr>
			<?php
			for($i=0;$i<count($deptId_ar);$i++)
			{
			?>
				<th width="9%" align="center" style="font-size:12px;"><?php echo $deptName_ar[$i]; ?></th>
			<?php
			} 
			?>
          </tr>

		<tr>
			<td align="center">1</td>
			<td align="center">Town 1 </td>
			<?php
			$rsum[0] = 0;
			for($i=0;$i<count($deptId_ar);$i++)
			{
			?>
				<td width="9%" align="center" style="font-size:12px;"><?php echo $sum[0][$deptId_ar[$i]] = getPntTown(1,$deptId_ar[$i],$fromDate,$toDate);?></td>
			<?php
			} 
			?>
			<td align="center"><?php for($j=0;$j<count($deptId_ar);$j++) {$rsum[0] += $sum[0][$deptId_ar[$j]];} echo $rsum[0];?></td>
		</tr>
		
		<tr>
			<td align="center">2</td>
			<td align="center">Town 2 </td>
			<?php
			$rsum[1] = 0;
			for($i=0;$i<count($deptId_ar);$i++)
			{
			?>
				<td width="9%" align="center" style="font-size:12px;"><?php echo $sum[1][$deptId_ar[$i]] = getPntTown(2,$deptId_ar[$i],$fromDate,$toDate);?></td>
			<?php
			} 
			?>
			<td align="center"><?php for($j=0;$j<count($deptId_ar);$j++) {$rsum[1] += $sum[1][$deptId_ar[$j]];} echo $rsum[1];?></td>
		</tr>
		
		<tr>
			<td align="center">3</td>
			<td align="center">Town 3 </td>
			<?php
			$rsum[2] = 0;
			for($i=0;$i<count($deptId_ar);$i++)
			{
			?>
				<td width="9%" align="center" style="font-size:12px;"><?php echo $sum[2][$deptId_ar[$i]] = getPntTown(3,$deptId_ar[$i],$fromDate,$toDate);?></td>
			<?php
			} 
			?>
			<td align="center"><?php for($j=0;$j<count($deptId_ar);$j++) {$rsum[2] += $sum[2][$deptId_ar[$j]];} echo $rsum[2];?></td>
		</tr>
		
		<tr>
			<td align="center">4</td>
			<td align="center">Town 4 </td>
			<?php
			$rsum[3] = 0;
			for($i=0;$i<count($deptId_ar);$i++)
			{
			?>
				<td width="9%" align="center" style="font-size:12px;"><?php echo $sum[3][$deptId_ar[$i]] = getPntTown(4,$deptId_ar[$i],$fromDate,$toDate);?></td>
			<?php
			} 
			?>
			<td align="center"><?php for($j=0;$j<count($deptId_ar);$j++) {$rsum[3] += $sum[3][$deptId_ar[$j]];} echo $rsum[3];?></td>
		</tr>
		<tr>
			<td align="center">5</td>
			<td align="center">Other</td>
			<?php
			$rsum[4] = 0;
			for($i=0;$i<count($deptId_ar);$i++)
			{
			?>
				<td width="9%" align="center" style="font-size:12px;"><?php echo $sum[4][$deptId_ar[$i]] = getPntUC(0,$deptId_ar[$i],$fromDate,$toDate);?></td>
			<?php
			} 
			?>
			<td align="center"><?php for($j=0;$j<count($deptId_ar);$j++) {$rsum[4] += $sum[4][$deptId_ar[$j]];} echo $rsum[4];?></td>
		</tr>

        <tr>
          <th colspan="2" align="center"><strong>TOTAL</strong></th>
          <?php
			for($i=0;$i<count($deptId_ar);$i++)
			{
			?>
				<th width="9%" align="center" style="font-size:12px;">
				<?php 
				$csum = 0;
				for($j=0;$j<5;$j++) 
				{
					 $csum += $sum[$j][$deptId_ar[$i]];
				}
				echo $csum; ?>				</th>
			<?php
			} 
			?>
          <th align="center"><strong><?php echo $total = $rsum[0] + $rsum[1]+ $rsum[2] + $rsum[3] + $rsum[4];?></strong></th>
          </tr>
      </table>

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
