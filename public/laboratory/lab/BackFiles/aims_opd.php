<?php require_once('Connections/smtlab_conn.php'); 
require_once('functions.php'); 

 ?>
<?php
if (!isset($_SESSION)) {
  session_start();
}

$usrId = $_SESSION['usrId'];

$vstId= "-1";
if (isset($_GET['vstId'])) {
	$vstId = (get_magic_quotes_gpc()) ? $_GET['vstId'] : addslashes($_GET['vstId']);
}
if (isset($_POST['vstId'])) {
	$vstId = (get_magic_quotes_gpc()) ? $_POST['vstId'] : addslashes($_POST['vstId']);
}
if (isset($_GET['ftlId'])) {
	$ftlId = (get_magic_quotes_gpc()) ? $_GET['ftlId'] : addslashes($_GET['ftlId']);
}
if (isset($_POST['ftlId'])) {
	$ftlId = (get_magic_quotes_gpc()) ? $_POST['ftlId'] : addslashes($_POST['ftlId']);
}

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


if(isset($ftlId) && $ftlId<>2) //temp code to avoid specialist OPD. Later it can be removed when Specialist OPD starts
{
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPatientFee = "SELECT * FROM tbl_smt_fees where vstId = " . $vstId . " AND ftlId = " . $ftlId;
	$rsPatientFee = mysql_query($query_rsPatientFee, $smtlab_conn) or die(mysql_error());
	$row_rsPatientFee = mysql_fetch_assoc($rsPatientFee);
	$totalRows_rsPatientFee = mysql_num_rows($rsPatientFee);

	if($totalRows_rsPatientFee<1) //to stop duplication of OPD (Gen / Sep)
	{
		$tdy = date('Y-m-d');
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsOpdToken = "SELECT MAX(opdTokenNo)+1 as TokenNo FROM tbl_smt_opd where LEFT(opdDateIn,10) = '" . $tdy . "' AND docId = " . $ftlId;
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
		$query_rsDocFee = "SELECT docFee FROM tbl_smt_doctor where docId = " . $ftlId;
		$rsDocFee = mysql_query($query_rsDocFee, $smtlab_conn) or die(mysql_error());
		$row_rsDocFee = mysql_fetch_assoc($rsDocFee);
		$totalRows_rsDocFee = mysql_num_rows($rsDocFee);
		$feeFee = $row_rsDocFee['docFee'];
		
		$feeTimeNo = getNextFeeTimeNo($vstId);
			
		$insertRegFee = sprintf("
		INSERT INTO tbl_smt_fees (feeFee, ftlId, feeTimeNo, feeDate, feeIsDebit, vstId, usrId)
		VALUES(%s, %s, %s, now(), 1, %s, %s)", $feeFee, $ftlId, $feeTimeNo, $vstId, $usrId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result = mysql_query($insertRegFee, $smtlab_conn) or die(mysql_error());	
		$feeId = mysql_insert_id();
		
		$insertOPD = sprintf("
		INSERT INTO tbl_smt_opd (opdDateIn, opdTokenNo, opdType, opdFee, docId, vstId, feeId)
		VALUES(now(), %s, 1, %s, %s, %s, %s)", $TokenNo, $feeFee, $ftlId, $vstId, $feeId);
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
$query_rsPatient = "SELECT * 
FROM tbl_smt_patient, tbl_smt_visit, tbl_smt_opd 
WHERE tbl_smt_visit.vstId = tbl_smt_opd.vstId 
AND tbl_smt_patient.pntId = tbl_smt_visit.pntId 
AND tbl_smt_visit.vstId = " . $vstId;
$rsPatient = mysql_query($query_rsPatient, $smtlab_conn) or die(mysql_error());
$row_rsPatient = mysql_fetch_assoc($rsPatient);
$totalRows_rsPatient = mysql_num_rows($rsPatient);

$opdId = $row_rsPatient['opdId'];

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Patient Registration Print</title>
<style type="text/css">
<!--
.style10 {
	font-size: 37px;
	font-family:Arial;
	font-weight: bold;
}

-->
</style>
</head>

<body>
<table border="0" align="center" cellpadding="5" cellspacing="0">
  <?php do { ?>
  	<tr valign="middle">
  	  <td colspan="4" align="center" ><span class="style10" ><?php echo $row_rsPatient['opdTokenNo']; ?></span></td>
    </tr>
	<tr>
	  <td align="left" nowrap>Name</td>
	  <td colspan="3" align="left" nowrap><a href="frm_reg.php"><strong><?php  echo strtoupper ($row_rsPatient['pntName']); ?></strong></a></td>
    </tr>
    <tr>
      <td align="left" nowrap>DHN</td>
      <td colspan="3" align="left" nowrap><strong><a href="aims_opd_print.php?vstId=<?php echo $vstId;?>&opdId=<?php echo $opdId;?>"><?php  echo $row_rsPatient['pntId']; ?></a></strong></td>
    </tr>
	<tr>
	  <td align="left" nowrap>Age</td>
      <td align="center" nowrap>        <?php 
				$totalAge = "";
				$ag = $row_rsPatient['pntAge'];
				$mnth = $row_rsPatient['pntMon'];
				$dys = $row_rsPatient['pntDay']; 
				if($ag!=0)
				{
					$totalAge .= "<b>" . $ag . "</b><font size=1>Yr</font> ";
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
			?>      </td>
      <td align="center" nowrap>Gender</td>
      <td align="center" nowrap><strong><?php  echo $gender= $row_rsPatient['pntGender']; ?></strong></td>
	</tr>
	<tr>
	  <td align="left" nowrap>Date</td>
      <td colspan="3" align="left" nowrap><strong><?php  echo split_Date(substr($row_rsPatient['pntRegDate'],0,10)); ?></strong></td>
    </tr>
	<tr>
	  <td align="left" nowrap="nowrap">OPD Type</td>
	  <td colspan="3" align="left" nowrap="nowrap"><strong><?php  if($row_rsPatient['docId']==1) echo "<--General-->"; else echo "Specialist"; ?></strong></td>
    </tr>
	<tr>
	  <td colspan="4" align="center" nowrap="nowrap"><p>&nbsp;</p>
      <p>&nbsp;</p>
      <p>&nbsp;</p>
      <p>&nbsp;</p>
      <p>&nbsp;</p></td>
    </tr>
    <?php } while ($row_rsPatient = mysql_fetch_assoc($rsPatient)); ?>
</table>
</body>
</html>
<?php
mysql_free_result($rsPatient);
?>
