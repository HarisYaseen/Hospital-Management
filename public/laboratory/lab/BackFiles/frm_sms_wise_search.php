<?php require_once('Connections/smtlab_conn.php'); 

if (!isset($_SESSION)) {
  session_start();
}

/*
1 - Administration
2 - Data Entry Operator
3 - Viewer
*/

$MM_authorizedUsers = "1,2,3,4";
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

$vstScript = "";
$fromDate = date('d-m-Y');
$toDate = date('d-m-Y');

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frm_hmpnt_mnu")) {
	
	if (isset($_POST['vsrcId'])) 
	{
		$vsrcId = $_POST['vsrcId'];
	}


	if (isset($_POST['fromDate'])) 
	{
		$fromDate = $_POST['fromDate'];
	}

	if (isset($_POST['toDate'])) 
	{
		$toDate = $_POST['toDate'];
	}

#$doctorIn = "0";
$vsrcIdIn = implode(",",$vsrcId);
if($vsrcIdIn==""){$vsrcIdIn = "0";}

$vstScript = " AND tbl_smt_visit.vsrcId in (" . $vsrcIdIn . ") ";

}

	mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rs_howmanypnt = sprintf("
			SELECT  *  
			FROM 	tbl_smt_patient, tbl_smt_visit, tbl_smt_visitsource   
			WHERE 	tbl_smt_patient.pntId = tbl_smt_visit.pntId 		
			AND 	tbl_smt_visitsource.vsrcId = tbl_smt_visit.vsrcId  
			" . $vstScript . " 
			AND 	LEFT(vstDate,10)>='%s' 
			AND 	LEFT(vstDate,10)<='%s' 
			ORDER BY vsrcName DESC",mysql2table($fromDate),mysql2table($toDate));
		$rs_howmanypnt = mysql_query($query_rs_howmanypnt, $smtlab_conn) or die(mysql_error());
		$row_rs_howmanypnt = mysql_fetch_assoc($rs_howmanypnt);
		$totalRows_rs_howmanypnt = mysql_num_rows($rs_howmanypnt);
	
	
	
mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsSource = "SELECT * FROM tbl_smt_visitsource";
$rsSource = mysql_query($query_rsSource, $smtlab_conn) or die(mysql_error());
$row_rsSource = mysql_fetch_assoc($rsSource);
$totalRows_rsSource = mysql_num_rows($rsSource);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>AIMS | SMS Wise Search</title>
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
    <td align="center"><h1>SMS WISE LIST</h1></td>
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
            
            <tr bgcolor="#FFCC99">
              <td colspan="4" align="center"><table border="0" cellpadding="0" cellspacing="5" bgcolor="#B9C9FE">
                  <tr>
                    <th align="center" valign="top">Source</th>
                  </tr>
                  <tr>
                    <td align="right" valign="top">
                    <select name="vsrcId[]" size="5" multiple="multiple" id="vsrcId[]">
				<?php
				do {  
					?>
					<option value="<?php echo $row_rsSource['vsrcId'];?>" selected="selected"> <?php echo $row_rsSource['vsrcName'];?></option>
					<?php
				} while ($row_rsSource = mysql_fetch_assoc($rsSource));
					$rows = mysql_num_rows($rsSource);
					if($rows > 0) {
					mysql_data_seek($rsSource, 0);
					$row_rsSource = mysql_fetch_assoc($rsSource);
				}
				?>                       
                </select>                    </td>
                    </tr>
              </table>
              </td>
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
if($totalRows_rs_howmanypnt>0)
{
?>
      <table border="1" align="center" id="rpt_table">
        <tr align="center">
          <th><strong>No </strong></th>
          <th>DHN</th>
          <th>Patient Name</th>
          <th>Contact # </th>
          <th>No. of Visits </th>
          <th><strong>Revisit Source</strong></th>
          <th>OPD Revenue	</th>
          <th>Lab Revenue</th>
          <th>Procedures Revenue </th>
          <th>Pharmacy Revenue</th>
          <th>Total Revenue</th>
          </tr>
        <?php $c=1; 
		$opd_no_sum=0;
		$opd_sum=0;
		$lab_sum=0;
		$prcdr_sum=0;
		$med_sum=0;
		
		$row_total=0;
		
  do { 
  $col_total=0;
  
  		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rs_opd = sprintf("
		SELECT sum(opdFee) AS sum_opd  
		FROM tbl_smt_opd, tbl_smt_visit 
		WHERE tbl_smt_opd.feeId <> 0 
		AND tbl_smt_opd.vstId = tbl_smt_visit.vstId 
		AND tbl_smt_visit.vstId = %s 
		AND LEFT(opdDateIn,10) BETWEEN '%s' AND '%s'", $row_rs_howmanypnt['vstId'], mysql2table($fromDate),mysql2table($toDate));
		$rs_opd = mysql_query($query_rs_opd, $smtlab_conn) or die(mysql_error());
		$row_rs_opd = mysql_fetch_assoc($rs_opd);
		$totalRows_rs_opd = mysql_num_rows($rs_opd);
		
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rs_pharmacy = sprintf("
		SELECT sum(smTotalAmount)-sum(smDiscount) AS sum_med   
		FROM sale_master, tbl_smt_visit 
		WHERE smTotalAmount <> 0 
		AND sale_master.vstId = tbl_smt_visit.vstId 
		AND tbl_smt_visit.vstId = %s 
		AND LEFT(smDate,10) BETWEEN '%s' AND '%s'", $row_rs_howmanypnt['vstId'], mysql2table($fromDate),mysql2table($toDate));
		$rs_pharmacy = mysql_query($query_rs_pharmacy, $smtlab_conn) or die(mysql_error());
		$row_rs_pharmacy = mysql_fetch_assoc($rs_pharmacy);
		$totalRows_rs_pharmacy = mysql_num_rows($rs_pharmacy);
		
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rs_procedure = sprintf("
		SELECT sum(prcFee) AS sum_prcdr  
		FROM tbl_smt_procedure, tbl_smt_visit 
		WHERE tbl_smt_procedure.feeId <> 0 
		AND tbl_smt_procedure.vstId = tbl_smt_visit.vstId 
		AND tbl_smt_visit.vstId = %s 
		AND LEFT(prcDateIn,10) BETWEEN '%s' AND '%s'", $row_rs_howmanypnt['vstId'], mysql2table($fromDate),mysql2table($toDate));
		$rs_procedure = mysql_query($query_rs_procedure, $smtlab_conn) or die(mysql_error());
		$row_rs_procedure = mysql_fetch_assoc($rs_procedure);
		$totalRows_rs_procedure = mysql_num_rows($rs_procedure);
	
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rs_tests = sprintf("
		SELECT sum(labtPrice) AS sum_lab  
		FROM tbl_smt_testlookup, tbl_smt_labtest, tbl_smt_lab, tbl_smt_visit 
		WHERE labDateOut <> '0000-00-00 00:00:00' 
		AND tbl_smt_labtest.feeId <> 0 
		AND tbl_smt_labtest.labId = tbl_smt_lab.labId 
		AND tbl_smt_lab.vstId = tbl_smt_visit.vstId 
		AND tbl_smt_testlookup.tstId = tbl_smt_labtest.tstId 			
		AND tstIsShow = 1
		AND tbl_smt_visit.vstId = %s 
		AND LEFT(labDateIn,10) BETWEEN '%s' AND '%s'", $row_rs_howmanypnt['vstId'], mysql2table($fromDate),mysql2table($toDate));
		$rs_tests = mysql_query($query_rs_tests, $smtlab_conn) or die(mysql_error());
		$row_rs_tests = mysql_fetch_assoc($rs_tests);
		$totalRows_rs_tests = mysql_num_rows($rs_tests);
  
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsVisit = "SELECT count(pntId) AS tl_Visit FROM tbl_smt_visit where pntId = " . $row_rs_howmanypnt['pntId'];
		$rsVisit = mysql_query($query_rsVisit, $smtlab_conn) or die(mysql_error());
		$row_rsVisit = mysql_fetch_assoc($rsVisit);
		$totalRows_rsVisit = mysql_num_rows($rsVisit);
  ?>
        <tr>
          <td align="center"><?php echo $c;?></td>
          <td align="center"><?php echo $row_rs_howmanypnt['pntId']; ?></td>
          <td><?php echo $row_rs_howmanypnt['pntName']; ?></td>
          <td align="center"><?php echo $row_rs_howmanypnt['pntContactNo']; ?></td>
          <td align="center"><?php echo $row_rsVisit['tl_Visit']; ?></td>
          <td align="center"><?php echo $row_rs_howmanypnt['vsrcName']; ?></td>
          <td align="center"><?php 
				echo $row_rs_opd['sum_opd']+0; 
				$opd_sum += $row_rs_opd['sum_opd'];
			?>          </td>          
          <td align="center"><?php 
				echo $row_rs_tests['sum_lab']+0;
				$lab_sum += $row_rs_tests['sum_lab'];
			?>          </td>
          <td align="center"><?php 
				echo $row_rs_procedure['sum_prcdr']+0; 
				$prcdr_sum += $row_rs_procedure['sum_prcdr'];
			?>          </td>
          <td align="center"><?php 
				echo $row_rs_pharmacy['sum_med']+0; 
				$med_sum += $row_rs_pharmacy['sum_med'];
			?>          </td>
          <th align="center">
          	<?php echo $col_total += ($row_rs_opd['sum_opd']) + ($row_rs_tests['sum_lab']) + ($row_rs_procedure['sum_prcdr']) + ($row_rs_pharmacy['sum_med']) + (0); ?>          </th>
          </tr>
        <?php 
	$c++;
	
	$row_total += $col_total;
	
	} while ($row_rs_howmanypnt = mysql_fetch_assoc($rs_howmanypnt)); ?>
        <tr>
          <th colspan="6" align="center"><strong>TOTAL</strong></th>
          <th align="center"><strong><?php echo $opd_sum;?></strong></th>
          <th align="center"><strong><?php echo $lab_sum;?></strong></th>
          <th align="center"><strong><?php echo $prcdr_sum;?></strong></th>
          <th align="center"><strong><?php echo $med_sum;?></strong></th>
          <th align="center"><strong><?php echo $row_total;?></strong></th>
          </tr>
      </table>
<?php
}
else
	echo "<h1 align=center>No Record Found</h1>";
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
<form name="frm_opd" method="post" action="aims_opd.php">
<input type="hidden" name="vstId" id="vstId" />
<input type="hidden" name="ftlId" id="ftlId" />
</form>
</body>

</html>
