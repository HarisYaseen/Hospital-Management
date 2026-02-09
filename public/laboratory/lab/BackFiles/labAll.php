<?php require_once('Connections/smtlab_conn.php'); 

if (!isset($_SESSION)) {
  session_start();
}

/*
1 - Administration
2 - Data Entry Operator
3 - Viewer
*/

$MM_authorizedUsers = "1,5";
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


if(isset($_GET['labId'])) {
		$labId = (get_magic_quotes_gpc()) ? $_GET['labId'] : addslashes($_GET['labId']);
}

if(isset($_GET['vstId'])) {
		$vstId = (get_magic_quotes_gpc()) ? $_GET['vstId'] : addslashes($_GET['vstId']);
}


if ((isset($_GET["Specimen_insert"])) && ($_GET["Specimen_insert"] == "form_Specimen")) 
{
	if (isset($_GET['labSpecimen'])) {
		 $labSpecimen = (get_magic_quotes_gpc()) ? $_GET['labSpecimen'] : addslashes($_GET['labSpecimen']);
	}
	if (isset($_GET['labComments'])) {
		 $labComments = (get_magic_quotes_gpc()) ? $_GET['labComments'] : addslashes($_GET['labComments']);
	}
	
	$UPDATESQL = sprintf("
		UPDATE tbl_smt_lab SET labSpecimen = '%s', labComments = '%s', labDateOut = now() WHERE labId = %s", $labSpecimen, $labComments, $labId);
		 mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result1 = mysql_query($UPDATESQL, $smtlab_conn) or die(mysql_error());
}

if ((isset($_POST["lab_update"])) && ($_POST["lab_update"] == "frm_Lab")) 
{
	$labId		= $_POST['labId']; 
	$labtId	= $_POST['labtId']; 
	$labtResult= $_POST['labtResult'];
	$tstUnits	= $_POST['tstUnits'];     	
	$tstNrmlVal= $_POST['tstNrmlVal']; 
	$tstId	= $_POST['tstId'];     	
  
	for($i=0;$i<count($labtId);$i++)
	{
		$UpdateLab = sprintf("
		UPDATE tbl_smt_labtest SET labtResult = '%s' WHERE labtId = %s", $labtResult[$i], $labtId[$i]);
		 mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result1 = mysql_query($UpdateLab, $smtlab_conn) or die(mysql_error());
		
	$updateSQL = sprintf("UPDATE tbl_smt_testlookup SET tstUnits=%s, tstNrmlVal=%s WHERE tstId=%s",
						   GetSQLValueString($tstUnits[$i], "text"),
						   GetSQLValueString($tstNrmlVal[$i], "text"),						   
						   GetSQLValueString($tstId[$i], "int"));
		$Result1 = mysql_query($updateSQL, $smtlab_conn) or die(mysql_error());
	}

	$UPDATESQL = sprintf("
		UPDATE tbl_smt_lab SET labDateOut = now() WHERE labId = %s", $labId);
		 mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result1 = mysql_query($UPDATESQL, $smtlab_conn) or die(mysql_error());

}


mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsPatient = "SELECT * 
FROM tbl_smt_lab, tbl_smt_patient, tbl_smt_visit, tbl_smt_fees 
WHERE tbl_smt_lab.vstId = tbl_smt_visit.vstId  
AND tbl_smt_fees.vstId= tbl_smt_visit.vstId   
AND tbl_smt_visit.pntId= tbl_smt_patient.pntId  
AND tbl_smt_lab.vstId = $vstId";
$rsPatient = mysql_query($query_rsPatient, $smtlab_conn) or die(mysql_error());
$row_rsPatient = mysql_fetch_assoc($rsPatient);
$totalRows_rsPatient = mysql_num_rows($rsPatient);
$feeId = $row_rsPatient['feeId'];

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsLab = "SELECT * FROM tbl_smt_lab, tbl_smt_labtest, tbl_smt_testlookup 
WHERE tbl_smt_lab.labId = tbl_smt_labtest.labId  
AND tbl_smt_labtest.tstId = tbl_smt_testlookup.tstId  
AND  tbl_smt_lab.vstId = $vstId 
AND  feeId <> 0 
ORDER BY tstListNo ASC";
$rsLab = mysql_query($query_rsLab, $smtlab_conn) or die(mysql_error());
$row_rsLab = mysql_fetch_assoc($rsLab);
$totalRows_rsLab = mysql_num_rows($rsLab);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsLabNo = "SELECT labId FROM tbl_smt_lab  
WHERE vstId = $vstId  
ORDER BY labId ASC";
$rsLabNo = mysql_query($query_rsLabNo, $smtlab_conn) or die(mysql_error());
$row_rsLabNo = mysql_fetch_assoc($rsLabNo);
$totalRows_rsLabNo = mysql_num_rows($rsLabNo);

?>

<!doctype html>
<html lang=''>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>AIMS | LAB Report</title>
 <link href="css/style.css" rel="stylesheet" type="text/css" />
<script language="javascript">
function changeActionTo(formVar, strAction)
{
	formVar.action = strAction;
}
function ChkAll()
{
	document.frm_Lab.radio_UnChkAll.checked = 0;
	for(var i=0; i < document.frm_Lab.testId.length; i++)
	{
		document.frm_Lab.testId[i].checked = 1;
	}
}
function UnChkAll()
{
		document.frm_Lab.radio_ChkAll.checked = 0;
	for(var i=0; i < document.frm_Lab.testId.length; i++)
	{
		document.frm_Lab.testId[i].checked = 0;
	}
}
function bonemarrow()
{
	document.frm_Lab.action = "lab_report_bm.php";
	document.frm_Lab.submit();
}
function SlideReview()
{
	document.frm_Lab.action = "lab_report_bm_slide.php";
	document.frm_Lab.submit();
}
function Trephine()
{
	document.frm_Lab.action = "lab_report_trephine.php";
	document.frm_Lab.submit();
}
function UrineRE()
{
	document.frm_Lab.action = "lab_report_urine.php";
	document.frm_Lab.submit();
}
function Semen()
{
	document.frm_Lab.action = "lab_report_semen.php";
	document.frm_Lab.submit();
}
function Stool()
{
	document.frm_Lab.action = "lab_report_stool.php";
	document.frm_Lab.submit();
}
function SPSmear()
{
	document.frm_Lab.action = "lab_report_sp_smear.php";
	document.frm_Lab.submit();
}
function hb_std()
{
	document.frm_Lab.action = "lab_report_hb_std.php";
	document.frm_Lab.submit();
}
function CBC()
{
	document.frm_Lab.action = "lab_report_cbc.php";
	document.frm_Lab.submit();
}
function hb_ascetic()
{
	document.frm_Lab.action = "lab_report_ascetic.php";
	document.frm_Lab.submit();
}
function hb_pleural()
{
	document.frm_Lab.action = "lab_report_pleural.php";
	document.frm_Lab.submit();
}
function hb_CSF()
{
	document.frm_Lab.action = "lab_report_csf.php";
	document.frm_Lab.submit();
}
function hb_AFP()
{
	document.frm_Lab.action = "lab_report_afp.php";
	document.frm_Lab.submit();
}

shortcut.add("Ctrl+S",function() {
		document.frm_Lab.action='aims_lab_report.php?feeId=<?php echo $feeId;?>&labId=<?php echo $labId;?>';
		document.frm_Lab.submit();
})

</script>
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
<style type="text/css">
<!--
.style2 {font-family: Arial; font-size:12px; font-weight:bold; color:#FFFFFF;}
.style3 {font-family: Arial; font-size: 12px; font-weight: bold; color: #000000; }
.style4 {	color: #000000;
	font-weight: bold;
}
.style5 {
	font-family: Georgia, "Times New Roman", Times, serif;
	font-weight: bold;
}
.style15 {font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; color: #000000; }
.style19 {font-size: 12px}
.style20 {font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 12px; }
.style21 {color: #FFFFFF}
.style22 {color: #FFFFFF; font-weight: bold; }
.style23 {font-family: Verdana, Arial, Helvetica, sans-serif}
body {
	background-image: url(images/bg.png);
}
-->
</style>
</head>
</head>
<body>
<table width="90%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">
    <?php include_once('hnav.php'); ?>
    </td>
  </tr>
</table>
<table width="98%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">&nbsp;</td>
    <td align="center">&nbsp;</td>
  </tr>
  
  <tr>
    <td align="center"><form id="form_Specimen" name="form_Specimen" method="get" action="">
      <table width="80%" border="0" align="center" cellpadding="7" cellspacing="1" id="box_table">

        <tr align="center">
          <th valign="middle" >Patient</th>
          <td valign="middle"><?php echo $row_rsPatient['pntName']; ?></td>
          <th valign="middle">Age</th>
          <td valign="middle"><?php echo $row_rsPatient['pntAge']; ?></td>
          <th valign="middle" class="style2">Gender</th>
          <td valign="middle">
            <?php if($row_rsPatient['pntGender']=='M') {echo "Male";} elseif($row_rsPatient['pntGender']==2){echo "Female";} ?>          </td>
          <th valign="middle"><strong><strong>Lab Date In</strong></strong></th>
          <td valign="middle"><?php echo $row_rsPatient['labDateIn']; ?></td>
        </tr>
        <tr align="center">
          <th valign="middle" class="style2">Lab No</th>
          <td valign="middle"><?php echo $row_rsPatient['labId']; ?></td>
          <th valign="middle" class="style2">Reciept No</th>
          <td valign="middle"><?php echo $row_rsPatient['feeId']; ?></td>
          <th valign="middle" class="style2">Lab Date Out</th>
          <td valign="middle"><?php echo $row_rsPatient['labDateOut']; ?></td>
          <th><span class="style22">Specimen</th>
          <td>
            <input name="labSpecimen" type="text" id="labSpecimen" value="<?php echo $row_rsPatient['labSpecimen']; ?>" size="10" />
            <input type="hidden" name="labId" value="<?php echo $labId;?>" />
            <input type="hidden" name="Specimen_insert" value="form_Specimen" />
            <input name="button" type="submit" id="button" style="background-image:url(images/done.jpg); background-repeat:no-repeat; margin:0;" value=" " />          </td>
        </tr>
        <tr align="center">
          <th valign="middle" class="style2">Notes</th>
          <td colspan="7" align="left" valign="middle">
            <textarea name="labComments" cols="80" id="labComments"><?php echo $row_rsPatient['labComments']; ?></textarea>
            <input name="button" type="submit" id="button" style="background-image:url(images/done.jpg); background-repeat:no-repeat; margin:0;" value=" " />          </td>
        </tr>
      </table>
      </form>      </td>
    <td rowspan="3" align="center" valign="top">
	
	<div style="border-radius:15px; background-color:#CCCCCC;">
		<br>
			<table align="center" id="box_table">
			<tr>
			  <th align="center" id="last_td">All Lab No</th>
			</tr>
		<?php
		do
		{
		?>
		<tr>
			<td align="center" id="last_td"><a href="labMain.php?labId=<?php echo $row_rsLabNo['labId'];?>&vstId=<?php echo $vstId;?>"><?php echo $row_rsLabNo['labId']; ?> </a></td>
		</tr>
		<?php
		}while($row_rsLabNo = mysql_fetch_assoc($rsLabNo));
		?>
		<tr>
			<td align="center" id="last_td"><a href="labAll.php?vstId=<?php echo $vstId;?>">All</a></td>
		</tr>
		</table>
	<br><br>
	</div>


	</td>
  </tr>
  <tr>
    <td align="center">&nbsp;</td>
  </tr>
  <tr>
    <td align="center"><form name="frm_Lab" id="frm_Lab" method="post" action="">
      <table width="80%" border="0" align="center" cellpadding="7" cellspacing="1" bordercolor="#000000" bordercolorlight="#CCEEBB" bordercolordark="#009933" bgcolor="#000000" id="rpt_table">
        <tr>
          <th class="style3 style23 style21">&nbsp;</th>
          <th class="style2">Test Name</th>
          <th class="style2">Units</th>
          <th class="style2">Normal Values</th>
          <th class="style2" id="last_th">Result</th>
        </tr>
        <?php do { ?>
        <tr bgcolor="#CCEEBB">
          <td bgcolor="#E1EBF4"><input name="testId[]" type="checkbox" id="testId" value="<?php echo $row_rsLab['labtId'];?>" checked="checked" /></td>
          <td bgcolor="#E1EBF4"><span class="style20">
            <?php  
		if($row_rsLab['tstPrice']>0)
		{ 
	  		echo "<font face=Arial size=4 color=BLUE><u>" . $row_rsLab['tstName'] . "</u></font>";
		}
	  	elseif($row_rsLab['tstIsGroup']==1 && $row_rsLab['tstPrice']==0)
		{ 
	  		echo "<b>"; echo $row_rsLab['tstName']; echo "</b>";
		}		
		else
		{
			echo "&nbsp;&nbsp;&nbsp;" . $row_rsLab['tstName'];
		}	
		?>            </td>
          <td bgcolor="#E1EBF4"><span class="style20">
            <?php if($row_rsLab['tstIsGroup'] == 0)
        {
        ?>
              <input name="tstUnits[]" value="<?php echo $row_rsLab['tstUnits']; ?>"  tabindex="2" />
              <?php
        }
		else echo "&nbsp;";
        ?>              </td>
          <td bgcolor="#E1EBF4"><span class="style20">
            <?php if($row_rsLab['tstIsGroup'] == 0)
        {
		?>
              <input name="tstNrmlVal[]" value="<?php echo $row_rsLab['tstNrmlVal']; ?>"  tabindex="2" />
              <?php
        }
		else echo "&nbsp;";
        ?>              </td>
          <td bgcolor="#E1EBF4"><span class="style20">
            <?php if($row_rsLab['tstIsGroup'] == 0)
        {
        ?>
              <input name="labtResult[]" id="labtResult" value="<?php echo $row_rsLab['labtResult']; ?>"  tabindex="1" />
              <input type="hidden" name="labtId[]" value="<?php echo $row_rsLab['labtId']; ?>" />
              <input type="hidden" name="tstId[]" value="<?php echo $row_rsLab['tstId']; ?>" />
              <?php
        }
		else echo "&nbsp;";
        ?>              </td>
        </tr>
        <?php } while ($row_rsLab = mysql_fetch_assoc($rsLab)); ?>
        <tr bgcolor="#B7FFCE">
          <td align="center" ><span class="style19"></td>
          <td align="center" ><span class="style23 style19 style19">
            <input name="radio_ChkAll" type="radio" id="radio_ChkAll" value="radio" checked="checked" onClick="ChkAll()" />
            Check All
            <input type="radio" name="radio_UnChkAll" id="radio_UnChkAll" value="radio" onClick="UnChkAll()"/>
            Un-Check All</td>
          <td align="center" ><span class="style23 style19 style19">Signature
              <input type="checkbox" id="IsSgntr" name="IsSgntr" value="1" checked="checked"  />          </td>
          <td align="center" ><span class="style23 style19 style19">
            <input type="hidden" name="labId" value="<?php echo $labId; ?>" />
              <input type="hidden" name="feeId" value="<?php echo $feeId; ?>" />
              <input type="hidden" name="lab_update" value="frm_Lab" />
              <input type="submit" name="button" id="button" value="UPDATE TESTS" style="font:Arial; font-size:16px; font-weight:bold; background-color:#DEDCCF; color:#000000;" tabindex="3" />          </td>
          <td align="center" >&nbsp;</td>
        </tr>
      </table>
    </form></td>
  </tr>
</table>

</body>

</html>
