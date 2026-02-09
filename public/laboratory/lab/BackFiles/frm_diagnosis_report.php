<?php require_once('Connections/smtlab_conn.php'); 

if (!isset($_SESSION)) {
  session_start();
}

/*
1 - Administration
2 - Data Entry Operator
3 - Viewer
*/

$MM_authorizedUsers = "1,2,4";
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

$docScript = "";
$fromDate = date('d-m-Y');
$toDate = date('d-m-Y');

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frm_hmpnt_mnu")) {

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

#$doctorIn = "0";
$doctorIn = implode(",",$slt_select_Doctor);
if($doctorIn==""){$doctorIn = "0";}

$docScript = " AND tbl_smt_doctor.docId in (" . $doctorIn . ") ";

}

function getPntAge($gndr, $rng, $docId, $dglId, $fromDate, $toDate) 
{
	if($rng == "")
		$scrpt = " ";
	else
		$scrpt = " AND pntAge " . $rng . " ";
		 
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT 	count(tbl_smt_opd.vstId) AS cntTotal 
					FROM 	tbl_smt_patient, tbl_smt_visit, tbl_smt_opd, tbl_smt_opd_diagnosis
					WHERE 	tbl_smt_opd.vstId = tbl_smt_visit.vstId 
					AND  	tbl_smt_opd.docId = " . $docId . "
					AND		tbl_smt_opd.opdId = tbl_smt_opd_diagnosis.opdId
					AND		dglId = " . $dglId . " 
					AND 	tbl_smt_patient.pntId = tbl_smt_visit.pntId 
					" . $scrpt . "
					AND		pntGender = '" . $gndr . "' 					
					AND 	LEFT(vstDate,10) BETWEEN '" . mysql2table($fromDate) . "' AND '" . mysql2table($toDate) . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);
	
	if($totalRows_rsAge==0)
		return "0";
	else
		return $row_rsAge['cntTotal'];
		
}

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rs_howmanypnt = sprintf("
	SELECT  tbl_smt_doctor.docId, tbl_smt_doctor.docName, count(tbl_smt_visit.vstId) AS total
	FROM 	tbl_smt_patient, tbl_smt_visit, tbl_smt_doctor, tbl_smt_opd  
	WHERE 	tbl_smt_opd.vstId = tbl_smt_visit.vstId 
	AND  	tbl_smt_opd.docId = tbl_smt_doctor.docId 
	AND 	tbl_smt_patient.pntId = tbl_smt_visit.pntId 
	" . $docScript . " 
	AND 	LEFT(vstDate,10)>='%s' 
	AND 	LEFT(vstDate,10)<='%s' 
	GROUP BY tbl_smt_doctor.docId 
	ORDER BY total DESC",mysql2table($fromDate),mysql2table($toDate));
$rs_howmanypnt = mysql_query($query_rs_howmanypnt, $smtlab_conn) or die(mysql_error());
$row_rs_howmanypnt = mysql_fetch_assoc($rs_howmanypnt);
$totalRows_rs_howmanypnt = mysql_num_rows($rs_howmanypnt);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rs_Doctor = "SELECT * FROM tbl_smt_doctor";
$rs_Doctor = mysql_query($query_rs_Doctor, $smtlab_conn) or die(mysql_error());
$row_rs_Doctor = mysql_fetch_assoc($rs_Doctor);
$totalRows_rs_Doctor = mysql_num_rows($rs_Doctor);


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>Tareen Clinic | Diagnosis Report</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script src="calendar_js.js" type="text/javascript"></script>

<script language="javascript">
function cmbChanged()
{
	document.frmMainMenu.action = location.href;
	document.frmMainMenu.submit();
}
function doctorTransfer(cmbFrom, cmbTo)
{
	t = cmbTo.options.length;
	for(f = 0; f < cmbFrom.options.length; f++)
	{
		if(cmbFrom.options[f].selected && !(cmbContainsOpt(cmbTo, cmbFrom.options[f].value)))
		{
			cmbTo[t] = new Option(cmbFrom.options[f].text, cmbFrom.options[f].value);
			t++;
			cmbTo.options[f].selected = true;
		}
	}
}

function cmbContainsOpt(cmb, optValue)
{
	for(i = 0; i < cmb.options.length; i++)
	{
		if(cmb.options[i].value == optValue)
		{
			return true;
		}
	}
	return false;
}


function doctorDel(cmbFrom)
{
	for(f = 0; f < cmbFrom.options.length; f++)
	{
		if(cmbFrom.options[f].selected)
		{
			cmbFrom.options[f] = null;	f--;
		}
	}
}
function onSubmit()
{
	document.frm_hmpnt_mnu.slt_select_Doctor.name=document.frm_hmpnt_mnu.slt_select_Doctor.name + "[]";
//	alert(document.frm_hmpnt_mnu.slt_select_Doctor.name);		
	return true;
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
    <td align="center"><h1>HOW MANY PATIENTS?</h1></td>
  </tr>
  <tr>
    <td align="center"><table border="0" cellspacing="5" cellpadding="0">
      <tr>
        <td valign="top"><form id="frm_hmpnt_mnu" name="frm_hmpnt_mnu" method="post" action="">
          <table align="center" id="box_table">
            
            <tr>
              <th align="center">From Date</th>
              <td align="center"><input name="fromDate" type="text" class="tcal" id="fromDate" value="<?php echo date('d-m-Y');?>" size="10" /></td>
              <th align="center">To Date                </th>
              <td align="center"><input name="toDate" type="text" class="tcal" id="toDate" value="<?php echo date('d-m-Y');?>" size="10" /></td>
            </tr>
            
            <tr bgcolor="#FFCC99">
              <td colspan="4" align="center"><table border="0" cellpadding="0" cellspacing="5" bgcolor="#B9C9FE">
                  <tr>
                    <td align="right"><select name="slt_Doctor" size="7" multiple="multiple" id="slt_Doctor">
                        <?php
do {  
?>
                        <option value="	<?php echo $row_rs_Doctor['docId']?>"> <?php echo $row_rs_Doctor['docName'];?> </option>
                        <?php
	} while ($row_rs_Doctor = mysql_fetch_assoc($rs_Doctor));
  	$rows = mysql_num_rows($rs_Doctor);
  	if($rows > 0) {
    	mysql_data_seek($rs_Doctor, 0);
	  	$row_rs_Doctor = mysql_fetch_assoc($rs_Doctor);
  	}
?>
                    </select></td>
                    <td width="36" align="center" valign="middle"><input name="btnAddDoctor" type="button" id="btnAddDoctor" 
		onclick="doctorTransfer(document.frm_hmpnt_mnu.slt_Doctor, document.frm_hmpnt_mnu.slt_select_Doctor)" value="  &gt;  "/>
                        <input name="btnRmvDoctor" type="button" id="btnRmvDoctor" 
							onclick="doctorDel(document.frm_hmpnt_mnu.slt_select_Doctor)" value="  &lt;  "/>                    </td>
                    <td align="left"><select name="slt_select_Doctor" size="7" multiple="multiple" id="slt_select_Doctor">
                                        </select></td>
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
 do { 
 
	$docId = $row_rs_howmanypnt['docId'];
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsDiagDoc = sprintf("
		SELECT  DISTINCT  tbl_smt_diagnosislookup.dglId, dglName
		FROM 	tbl_smt_diagnosislookup, tbl_smt_opd_diagnosis
		WHERE 	tbl_smt_opd_diagnosis.dglId = tbl_smt_diagnosislookup.dglId 
		AND		docId = %s 
		AND 	odDate >='%s' 
		AND 	odDate <='%s'",$docId, mysql2table($fromDate),mysql2table($toDate));
	$rsDiagDoc = mysql_query($query_rsDiagDoc, $smtlab_conn) or die(mysql_error());
	$row_rsDiagDoc = mysql_fetch_assoc($rsDiagDoc);
	$totalRows_rsDiagDoc = mysql_num_rows($rsDiagDoc);

/*
 mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsDiagDoc = sprintf("
	SELECT  tbl_smt_doctor.docId, tbl_smt_doctor.docName, count(tbl_smt_visit.vstId) AS total
	FROM 	tbl_smt_patient, tbl_smt_visit, tbl_smt_opd, tbl_smt_diagnosislookup, tbl_smt_opd_diagnosis
	WHERE 	tbl_smt_opd.vstId = tbl_smt_visit.vstId 
	AND  	tbl_smt_opd.docId = tbl_smt_doctor.docId 
	AND 	tbl_smt_patient.pntId = tbl_smt_visit.pntId 
	AND 	LEFT(vstDate,10)>='%s' 
	AND 	LEFT(vstDate,10)<='%s' 
	GROUP BY tbl_smt_doctor.docId 
	ORDER BY total DESC",mysql2table($fromDate),mysql2table($toDate));
$rsDiagDoc = mysql_query($query_rsDiagDoc, $smtlab_conn) or die(mysql_error());
$row_rsDiagDoc = mysql_fetch_assoc($rsDiagDoc);
$totalRows_rsDiagDoc = mysql_num_rows($rsDiagDoc);
 */
 
 if($totalRows_rsDiagDoc>0)
 {
 	
 ?>
    <br /> 
	  <table width="90%" border="1" align="center" id="rpt_table">
        <tr>
          <td colspan="2" align="center" style="background-color:#333333; color:#FFFFFF;"><strong><?php echo $row_rs_howmanypnt['docName'];?></strong></td>
          <th colspan="2" align="center" style="font-size:12px;">Numbers</th>
          <th colspan="2" align="center" style="font-size:12px;">Children (0-14y)</th>
          <th colspan="2" align="center" style="font-size:12px;">Adlosecents &gt;14-18y</th>
          <th colspan="2" align="center" style="font-size:12px;">Adult &gt;18-60y</th>
          <th colspan="2" align="center" style="font-size:12px;">Senior &gt;60y</th>
        </tr>
        <tr>
          <th width="5%" align="center">No</th>
          <th width="25%" align="center">Diagnosis List</th>
          <th width="7%" align="center"><strong>M</strong></th>
          <th width="7%" align="center">F</th>
          <th width="7%" align="center">M</th>
          <th width="7%" align="center">F</th>
          <th width="7%" align="center">M</th>
          <th width="7%" align="center">F</th>
          <th width="7%" align="center">M</th>
          <th width="7%" align="center">F</th>
          <th width="7%" align="center">M</th>
          <th width="7%" align="center">F</th>
        </tr>
        <?php 
		
		$c=1; 
		$sum1 = 0;
		$sum2 = 0;
		$sum3 = 0;
		$sum4 = 0;
		$sum5 = 0;
		$sum6 = 0;
		$sum7 = 0;
		$sum8 = 0;
		$sum9 = 0;
		$sum10 = 0;
		do
		{
		?>  
        <tr>
          <td align="center"><?php echo $c;?></td>
          <td><?php echo $row_rsDiagDoc['dglName']; ?></td>
          <td align="center"><?php echo $c1 = getPntAge('M', '', $docId, $row_rsDiagDoc['dglId'], $fromDate,$toDate);?></td>
          <td align="center"><?php echo $c2 = getPntAge('F', '', $docId, $row_rsDiagDoc['dglId'], $fromDate,$toDate);?></td>
          <td align="center"><?php echo $c3 = getPntAge('M', '<14', $docId, $row_rsDiagDoc['dglId'], $fromDate,$toDate);?></td>
          <td align="center"><?php echo $c4 = getPntAge('F', '<14', $docId, $row_rsDiagDoc['dglId'], $fromDate,$toDate);?></td>
          <td align="center"><?php echo $c5 = getPntAge('M', ' BETWEEN 14 AND 18 ', $docId, $row_rsDiagDoc['dglId'], $fromDate,$toDate);?></td>
          <td align="center"><?php echo $c6 = getPntAge('F', ' BETWEEN 14 AND 18 ', $docId, $row_rsDiagDoc['dglId'], $fromDate,$toDate);?></td>
          <td align="center"><?php echo $c7 = getPntAge('M', ' BETWEEN 19 AND 60 ', $docId, $row_rsDiagDoc['dglId'], $fromDate,$toDate);?></td>
          <td align="center"><?php echo $c8 = getPntAge('F', ' BETWEEN 19 AND 60 ', $docId, $row_rsDiagDoc['dglId'], $fromDate,$toDate);?></td>
          <td align="center"><?php echo $c9 = getPntAge('M', '>60', $docId, $row_rsDiagDoc['dglId'], $fromDate,$toDate);?></td>
          <td align="center"><?php echo $c10 = getPntAge('F', '>60', $docId, $row_rsDiagDoc['dglId'], $fromDate,$toDate);?></td>
        </tr>
        <?php
			$c++;
			$sum1 += $c1;
			$sum2 += $c2;			
			$sum3 += $c3;
			$sum4 += $c4;			
			$sum5 += $c5;
			$sum6 += $c6;			
			$sum7 += $c7;
			$sum8 += $c8;			
			$sum9 += $c9;
			$sum10 += $c10;			
		}
		while($row_rsDiagDoc = mysql_fetch_assoc($rsDiagDoc));
		?>
		<tr>
          <th colspan="2" align="center"><strong>TOTAL</strong></th>
          <th align="center"><strong><?php echo $sum1;?></strong></th>
          <th align="center"><strong><?php echo $sum2;?></strong></th>
          <th align="center"><strong><?php echo $sum3;?></strong></th>
          <th align="center"><strong><?php echo $sum4;?></strong></th>
          <th align="center"><strong><?php echo $sum5;?></strong></th>
          <th align="center"><strong><?php echo $sum6;?></strong></th>
          <th align="center"><strong><?php echo $sum7;?></strong></th>
          <th align="center"><strong><?php echo $sum8;?></strong></th>
          <th align="center"><strong><?php echo $sum9;?></strong></th>
          <th align="center"><strong><?php echo $sum10;?></strong></th>
        </tr>
      </table>
<?php
	}	
	} while ($row_rs_howmanypnt = mysql_fetch_assoc($rs_howmanypnt)); 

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
