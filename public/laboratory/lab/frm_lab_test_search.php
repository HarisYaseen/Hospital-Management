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
	case 3: 
		$usrGrp="3";
	break;	
	case 5: 
		$usrGrp="5";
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
$p_male = 1;
$p_female = 2;
$gndr = "";	

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frm_hmpnt_mnu")) {
	
$p_male = $_POST['p_male'] ?? 0;
$p_female = $_POST['p_female'] ?? 0;

	if (isset($_POST['slt_select_Doctor'])) 
	{
		$slt_select_Doctor = $_POST['slt_select_Doctor'];
	} else {
        $slt_select_Doctor = array();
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
if($doctorIn==""){
    $docScript = "";
} else {
    $docScript = " AND tbl_smt_testlookup.tstId in (" . $doctorIn . ") ";
}

}

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rs_howmanypnt = sprintf("
	SELECT  * 
	FROM 	tbl_smt_patient, tbl_smt_visit, tbl_smt_testlookup, tbl_smt_lab, tbl_smt_labtest  
	WHERE 	tbl_smt_patient.pntId = tbl_smt_visit.pntId 
	AND  	tbl_smt_testlookup.tstId = tbl_smt_labtest.tstId 
	AND  	tbl_smt_lab.labId = tbl_smt_labtest.labId
	AND 	tbl_smt_lab.vstId = tbl_smt_visit.vstId 
	" . $docScript . " 
	AND 	LEFT(vstDate,10)>='%s' 
	AND 	LEFT(vstDate,10)<='%s'
	ORDER BY labtId",mysql2table($fromDate),mysql2table($toDate));
$rs_howmanypnt = mysql_query($query_rs_howmanypnt, $smtlab_conn) or die(mysql_error());
$row_rs_howmanypnt = mysql_fetch_assoc($rs_howmanypnt);
$totalRows_rs_howmanypnt = mysql_num_rows($rs_howmanypnt);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rs_Doctor = "SELECT * FROM tbl_smt_testlookup";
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
   <title>SMARTHealth | Lab Test Search</title>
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
    <td align="center"><h1>LAB TEST SEARCH </h1></td>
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
                        <option value="	<?php echo $row_rs_Doctor['tstId']?>"> <?php echo $row_rs_Doctor['tstName'];?> </option>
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
?>
      <table border="1" align="center" id="rpt_table">
        <tr>
          <th align="center"><strong>No </strong></th>
          <th align="center">DHN</th>
          <th align="center">Name</th>
          <th align="center">Age</th>
          <th align="center"><strong>Test</strong></th>
          <th align="center"><strong>Normal Values </strong></th>
          <th align="center"><strong>Result</strong></th>
        </tr>
        <?php $c=1; $sum=0;
  do { ?>
        <tr>
          <td align="center"><?php echo $c;?></td>
          <td align="center"><?php echo $row_rs_howmanypnt['pntId']; ?></td>
          <td><?php echo $row_rs_howmanypnt['pntName']; ?></td>
          <td align="center"><?php 
				findAge($row_rs_howmanypnt['pntDOB']);
			?>            </td>
          <td><?php echo $row_rs_howmanypnt['tstName']; ?></td>
          <td align="center"><?php echo $row_rs_howmanypnt['tstNrmlVal']; ?></td>
          <td align="center"><?php echo $row_rs_howmanypnt['labtResult']; ?></td>
        </tr>
        <?php 
	$c++;
	} while ($row_rs_howmanypnt = mysql_fetch_assoc($rs_howmanypnt)); ?>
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
<form name="frm_opd" method="post" action="aims_opd.php">
<input type="hidden" name="vstId" id="vstId" />
<input type="hidden" name="ftlId" id="ftlId" />
</form>
</body>

</html>
