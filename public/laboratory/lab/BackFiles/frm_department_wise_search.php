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

$docScript = "";
$fromDate = date('d-m-Y');
$toDate = date('d-m-Y');
$p_male = 1;
$p_female = 2;
$gndr = "";	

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

#$doctorIn = "0";
$doctorIn = implode(",",$slt_select_Doctor);
if($doctorIn==""){$doctorIn = "0";}

$docScript = " AND tbl_smt_doctor.docId in (" . $doctorIn . ") ";

}



mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rs_howmanypnt = sprintf("
	SELECT  tbl_smt_doctor.docId, tbl_smt_doctor.docName, deptName, tbl_smt_doctor.docId, count(tbl_smt_visit.vstId) AS total, sum(opdFee) AS sum_opd 
	FROM 	tbl_smt_patient, tbl_smt_visit, tbl_smt_doctor, tbl_smt_opd, tbl_smt_department   
	WHERE 	tbl_smt_opd.vstId = tbl_smt_visit.vstId 
	AND  	tbl_smt_opd.docId = tbl_smt_doctor.docId 
	AND  	tbl_smt_department.deptId = tbl_smt_doctor.deptId 
	AND 	tbl_smt_patient.pntId = tbl_smt_visit.pntId 		
	" . $docScript . " 
	" . $gndr . " 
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


mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsDept = "SELECT * FROM tbl_smt_department";
$rsDept = mysql_query($query_rsDept, $smtlab_conn) or die(mysql_error());
$row_rsDept = mysql_fetch_assoc($rsDept);
$totalRows_rsDept = mysql_num_rows($rsDept);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>AIMS | How Many Patient</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script src="calendar_js.js" type="text/javascript"></script>

<script language="javascript">
///////////////////////////////////////////////////////
var xmlhttp;

function showDoctor(ts)
{
ts = "";
	for(i = 0; i < document.getElementById('deptId').length; i++)
	{
		if(document.getElementById('deptId').options[i].selected)
		{
			ts += ',' + document.getElementById('deptId').options[i].value;
		}
	}
	ts = ts.substring(1,ts.length); 
	document.getElementById('div_Doctor').style.display="block";
	xmlhttp=GetXmlHttpObject();
	if (xmlhttp==null)
	{
	  alert ("Browser does not support HTTP Request");
	  return;
	}

	var url="getDoctor.php";
	url=url+"?dpt_val="+ts;
	
	xmlhttp.onreadystatechange=stateChanged;
	xmlhttp.open("GET",url,true);
	xmlhttp.send(null);
}

function stateChanged()
{
	if (xmlhttp.readyState==4)
	{
		//alert(document.getElementById("sltDoctor").selectedIndex);
		document.getElementById("div_Doctor").innerHTML=xmlhttp.responseText;
		document.getElementById('docId').value = document.getElementById("sltDoctor").options[document.getElementById("sltDoctor").selectedIndex].value;		

	}
}

function GetXmlHttpObject()
{
	if (window.XMLHttpRequest)
	  {
	  // code for IE7+, Firefox, Chrome, Opera, Safari
	  return new XMLHttpRequest();
	  }
	if (window.ActiveXObject)
	  {
	  // code for IE6, IE5
	  return new ActiveXObject("Microsoft.XMLHTTP");
	  }
	return null;
}
///////////////////////////////////////////////////////
function hideDiv()
{
	document.getElementById('docId').value = document.getElementById("sltDoctor").options[document.getElementById("sltDoctor").selectedIndex].value;
	document.getElementById('docName').value = document.getElementById("sltDoctor").options[document.getElementById("sltDoctor").selectedIndex].text;
	document.getElementById('div_Doctor').style.display="none";
}

function unhideDiv()
{
	document.getElementById('div_Doctor').style.display="block";
	//document.getElementById('div_book').style.visibility = 'visible';
}
function abc()
{
	document.getElementById('docId').value = document.getElementById("sltDoctor").options[document.getElementById("sltDoctor").selectedIndex].value;
	document.getElementById('docName').value = document.getElementById("sltDoctor").options[document.getElementById("sltDoctor").selectedIndex].text;
}
////////////////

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
    <td align="center"><h1>DEPARTMENT WISE LIST</h1></td>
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
                    <td align="right"><select name="deptId" size="10" multiple="multiple" id="deptId"  onchange="showDoctor(this.value)">
                      <?php
do {  
?>
                      <option value="	<?php echo $row_rsDept['deptId'];?>"> <?php echo $row_rsDept['deptName'];?> </option>
                      <?php
	} while ($row_rsDept = mysql_fetch_assoc($rsDept));
  	$rows = mysql_num_rows($rsDept);
  	if($rows > 0) {
    	mysql_data_seek($rsDept, 0);
	  	$row_rsDept = mysql_fetch_assoc($rsDept);
  	}
?>
                    </select></td>
                    <td align="right">
                    <div id="div_Doctor">
                    <select name="sltDoctor" size="10" multiple="multiple" id="sltDoctor">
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
                    </select>
                    </div>
                    </td>
                    <td width="36" align="center" valign="middle"><input name="btnAddDoctor" type="button" id="btnAddDoctor" 
		onclick="doctorTransfer(document.frm_hmpnt_mnu.sltDoctor, document.frm_hmpnt_mnu.slt_select_Doctor)" value="  &gt;  "/>
                        <input name="btnRmvDoctor" type="button" id="btnRmvDoctor" 
							onclick="doctorDel(document.frm_hmpnt_mnu.slt_select_Doctor)" value="  &lt;  "/>                    </td>
                    <td align="left"><select name="slt_select_Doctor" size="10" multiple="multiple" id="slt_select_Doctor">
                                        </select></td>
                  </tr>
              </table><input name="p_male" type="checkbox" value="1" <?php if($p_male==1) echo "checked=checked";?> />
                Male
                <input name="p_female" type="checkbox" value="2" <?php if($p_female==2) echo "checked=checked";?> />
                Female</td>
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
          <th>Department Name</th>
          <th><strong>Doctor's Name </strong></th>
          <th><strong>No. of Patients</strong></th>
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
		$query_rs_pharmacy = sprintf("
		SELECT sum(smTotalAmount)-sum(smDiscount) AS sum_med   
		FROM sale_master, tbl_smt_visit, tbl_smt_opd 
		WHERE smTotalAmount <> 0 
		AND sale_master.vstId = tbl_smt_visit.vstId 
		AND tbl_smt_opd.vstId = tbl_smt_visit.vstId 	
		AND docId = %s 
		AND LEFT(smDate,10) BETWEEN '%s' AND '%s'", $row_rs_howmanypnt['docId'], mysql2table($fromDate),mysql2table($toDate));
		$rs_pharmacy = mysql_query($query_rs_pharmacy, $smtlab_conn) or die(mysql_error());
		$row_rs_pharmacy = mysql_fetch_assoc($rs_pharmacy);
		$totalRows_rs_pharmacy = mysql_num_rows($rs_pharmacy);
		
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rs_procedure = sprintf("
		SELECT sum(prcFee) AS sum_prcdr  
		FROM tbl_smt_procedure, tbl_smt_visit, tbl_smt_opd 
		WHERE tbl_smt_procedure.feeId <> 0 
		AND tbl_smt_procedure.vstId = tbl_smt_visit.vstId 
		AND tbl_smt_opd.vstId = tbl_smt_visit.vstId 	
		AND docId = %s 
		AND LEFT(prcDateIn,10) BETWEEN '%s' AND '%s'", $row_rs_howmanypnt['docId'], mysql2table($fromDate),mysql2table($toDate));
		$rs_procedure = mysql_query($query_rs_procedure, $smtlab_conn) or die(mysql_error());
		$row_rs_procedure = mysql_fetch_assoc($rs_procedure);
		$totalRows_rs_procedure = mysql_num_rows($rs_procedure);
	
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rs_tests = sprintf("
		SELECT sum(labtPrice) AS sum_lab  
		FROM tbl_smt_testlookup, tbl_smt_labtest, tbl_smt_lab, tbl_smt_visit, tbl_smt_opd 
		WHERE labDateOut <> '0000-00-00 00:00:00' 
		AND tbl_smt_labtest.feeId <> 0 
		AND tbl_smt_labtest.labId = tbl_smt_lab.labId 
		AND tbl_smt_lab.vstId = tbl_smt_visit.vstId 
		AND tbl_smt_opd.vstId = tbl_smt_visit.vstId 	
		AND tbl_smt_testlookup.tstId = tbl_smt_labtest.tstId 			
		AND tstIsShow = 1
		AND docId = %s 
		AND LEFT(labDateIn,10) BETWEEN '%s' AND '%s'", $row_rs_howmanypnt['docId'], mysql2table($fromDate),mysql2table($toDate));
		$rs_tests = mysql_query($query_rs_tests, $smtlab_conn) or die(mysql_error());
		$row_rs_tests = mysql_fetch_assoc($rs_tests);
		$totalRows_rs_tests = mysql_num_rows($rs_tests);
  
  ?>
        <tr>
          <td align="center"><?php echo $c;?></td>
          <td><?php echo $row_rs_howmanypnt['deptName']; ?></td>
          <td><a href="rpt_doc_search.php?docId=<?php echo $row_rs_howmanypnt['docId'];?>&fromDate=<?php echo $fromDate;?>&toDate=<?php echo $toDate;?>&g=<?php echo $g;?>" target="_blank"><?php echo $row_rs_howmanypnt['docName']; ?></a></td>
          <td align="center"><?php 
				echo $row_rs_howmanypnt['total']; 
				$opd_no_sum += $row_rs_howmanypnt['total'];
			?>          </td>
		  <td align="center"><?php 
				echo $row_rs_howmanypnt['sum_opd']+0; 
				$opd_sum += $row_rs_howmanypnt['sum_opd'];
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
          	<?php echo $col_total += ($row_rs_howmanypnt['sum_opd']) + ($row_rs_tests['sum_lab']) + ($row_rs_procedure['sum_prcdr']) + ($row_rs_pharmacy['sum_med']) + (0); ?>
          </th>
          </tr>
        <?php 
	$c++;
	
	$row_total += $col_total;
	
	} while ($row_rs_howmanypnt = mysql_fetch_assoc($rs_howmanypnt)); ?>
        <tr>
          <th colspan="3" align="center"><strong>TOTAL</strong></th>
          <th align="center"><strong><?php echo $opd_no_sum;?></strong></th>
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
