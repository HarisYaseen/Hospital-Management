<?php require_once('Connections/pharmacy_conn.php');
include_once('functions.php');

if (!isset($_SESSION)) {
  session_start();
}

/*
1 - Administration
2 - Data Entry Operator
3 - Viewer
*/

$MM_authorizedUsers = "1,4";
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
	
	case 4: 
		$usrGrp="4";	
	break;
	
	default:
		die('This user group has no prviliages at this time');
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

$smId= "-1";
	if (isset($_POST['smId'])) {
	$smId = (get_magic_quotes_gpc()) ? $_POST['smId'] : addslashes($_POST['smId']);
}
if (isset($_GET['smId'])) {
	$smId = (get_magic_quotes_gpc()) ? $_GET['smId'] : addslashes($_GET['smId']);
}
	

$smDate = date('d-m-Y');
if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form")) {

	mysql_select_db($database_pharmacy_conn, $pharmacy_conn);
	$query_dplct_Product = "SELECT   prdId   
			   FROM 	sale_details      			   
			   WHERE 	smId = " . $_POST['smId'] . " AND prdId = " . $_POST['prdId'];
	$dplct_Product = mysql_query($query_dplct_Product, $pharmacy_conn) or die(mysql_error());
	$row_dplct_Product = mysql_fetch_assoc($dplct_Product);
	$totalRows_dplct_Product = mysql_num_rows($dplct_Product);

	if($totalRows_dplct_Product<1)
	{
	
	mysql_select_db($database_pharmacy_conn, $pharmacy_conn);
	$query_rsPurchasePrice = "SELECT prdPurchasePrice, prdMinLevel FROM product WHERE prdId = " . $_POST['prdId'];
	$rsPurchasePrice = mysql_query($query_rsPurchasePrice, $pharmacy_conn) or die(mysql_error());
	$row_rsPurchasePrice = mysql_fetch_assoc($rsPurchasePrice);
	$totalRows_rsPurchasePrice = mysql_num_rows($rsPurchasePrice);
	$prdPurchasePrice = $row_rsPurchasePrice['prdPurchasePrice'];
	$prdMinLevel = $row_rsPurchasePrice['prdMinLevel'];
	
	if($prdPurchasePrice < $_POST['prdSalePrice'])
	{
	$insertSQL = sprintf("INSERT INTO sale_details (sdQty, sdSalePrice, sdPurchasePrice, sdAmount, sdProfit, sdSaleDate, sdStockBefore, prdId, smId) VALUES (%s, %s, %s, %s, %s, now(), %s, %s, %s)",
					   GetSQLValueString($_POST['sdQty'], "int"),
					   GetSQLValueString(round($_POST['prdSalePrice'],2), "double"),
					   GetSQLValueString($prdPurchasePrice, "double"),
					   GetSQLValueString(round(round($_POST['prdSalePrice'],2)*$_POST['sdQty']), "int"), 
					   GetSQLValueString(($_POST['prdSalePrice']-$prdPurchasePrice)*$_POST['sdQty'], "double"),					   					   GetSQLValueString($_POST['prdQty'], "int"),
					   GetSQLValueString($_POST['prdId'], "int"),
					   GetSQLValueString($smId, "int"));		
	mysql_select_db($database_pharmacy_conn, $pharmacy_conn);
	$Result1 = mysql_query($insertSQL, $pharmacy_conn) or die(mysql_error());
	
	
	$smTotalAmount = $_POST['sdQty'] * $_POST['prdSalePrice'];

	$updatePrd = sprintf("
	UPDATE product 
	SET prdQty = prdQty - %s        				    
	WHERE prdId = %s",
	GetSQLValueString($_POST['sdQty'], "int"), GetSQLValueString($_POST['prdId'], "int"));
	mysql_select_db($database_pharmacy_conn, $pharmacy_conn);
	$Result2 = mysql_query($updatePrd, $pharmacy_conn) or die(mysql_error());
	} else { echo "<script language='javascript'>alert('Purchase Price is greater than Sale Price, Please Adjust !');</script>";}
	}
}	

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "frmMRN")) {
	
		$pntId = $_POST['pntId'];

	mysql_select_db($database_pharmacy_conn, $pharmacy_conn);
	$query_rsLastVst = "SELECT vstId FROM tbl_smt_visit WHERE pntId = '$pntId' ORDER BY vstId DESC";
	$rsLastVst = mysql_query($query_rsLastVst, $pharmacy_conn) or die(mysql_error());
	$row_rsLastVst = mysql_fetch_assoc($rsLastVst);
	$totalRows_rsLastVst = mysql_num_rows($rsLastVst);
	
	$vstId = $row_rsLastVst['vstId'];

	$smId = $_POST['smId'];
	$updateMRN = sprintf("
	UPDATE sale_master 
	SET vstId = %s, 
	pntId = %s, 
	smCstName = %s  
	WHERE smId = %s",
	GetSQLValueString($vstId, "int"), GetSQLValueString($_POST['pntId'], "int"), GetSQLValueString($_POST['smCstName'], "text"), GetSQLValueString($_POST['smId'], "int"));
	mysql_select_db($database_pharmacy_conn, $pharmacy_conn);
	$Result2 = mysql_query($updateMRN, $pharmacy_conn) or die(mysql_error());
	//$orgId = $_POST['orgId'];
}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "frmsm")) {
	
	$smId = $_POST['smId'];
	$updateSM = sprintf("
	UPDATE sale_master 
	SET orgId = %s, smDate = now() 
	WHERE smId = %s",
	GetSQLValueString($_POST['orgId'], "int"), GetSQLValueString($_POST['smId'], "int"));
	mysql_select_db($database_pharmacy_conn, $pharmacy_conn);
	$Result2 = mysql_query($updateSM, $pharmacy_conn) or die(mysql_error());
	$orgId = $_POST['orgId'];
}


if ((isset($_POST["delId"])) && ($_POST["delId"] == "1")) {
 
	$smId = $_POST["smId"];
	$sdId = $_POST["sdId"];
	$sdQty = $_POST["sdQty"];
	$prdId = $_POST["prdId"];	

	for($i=0;$i<count($sdId);$i++)
	{
	
		mysql_select_db($database_pharmacy_conn, $pharmacy_conn);
		$query_rsIsDeleteFound = sprintf("SELECT * FROM sale_details WHERE sdId = %s", $sdId[$i]);
		$rsIsDeleteFound = mysql_query($query_rsIsDeleteFound, $pharmacy_conn) or die(mysql_error());
		$row_rsIsDeleteFound = mysql_fetch_assoc($rsIsDeleteFound);
		$totalRows_rsIsDeleteFound = mysql_num_rows($rsIsDeleteFound);
		$sdQty = $row_rsIsDeleteFound['sdQty'];
		$prdId = $row_rsIsDeleteFound['prdId'];		
		
		if($totalRows_rsIsDeleteFound>0)
		{
			$deletePurchaseDetail = sprintf("
			DELETE FROM sale_details      				    
			WHERE sdId = %s",
			$sdId[$i]);
			mysql_select_db($database_pharmacy_conn, $pharmacy_conn);
			$Result1 = mysql_query($deletePurchaseDetail, $pharmacy_conn) or die(mysql_error());
			
			$updatePrd = sprintf("
			UPDATE product 
			SET prdQty = prdQty + %s     				    
			WHERE prdId = %s",
			GetSQLValueString($sdQty, "int"), GetSQLValueString($prdId, "int"));
			mysql_select_db($database_pharmacy_conn, $pharmacy_conn);
			$Result1 = mysql_query($updatePrd, $pharmacy_conn) or die(mysql_error());
		}

	}
}
	

mysql_select_db($database_pharmacy_conn, $pharmacy_conn);
$query_rsSaleMasterId = "SELECT * FROM sale_master, organization WHERE sale_master.orgId = organization.orgId AND smId = " . $smId;
$rsSaleMasterId = mysql_query($query_rsSaleMasterId, $pharmacy_conn) or die(mysql_error());
$row_rsSaleMasterId = mysql_fetch_assoc($rsSaleMasterId);
$totalRows_rsSaleMasterId = mysql_num_rows($rsSaleMasterId);
$orgId = $row_rsSaleMasterId['orgId'];
$smTotalAmount = $row_rsSaleMasterId['smTotalAmount'];
$smIsConfirm = $row_rsSaleMasterId['smIsConfirm'];
$usrId = $row_rsSaleMasterId['usrId'];
$usrName = findUser($usrId);

mysql_select_db($database_pharmacy_conn, $pharmacy_conn);
$query_rsSaleDetail = "SELECT * FROM sale_master, sale_details, product, organization WHERE sale_master.smId=sale_details.smId  AND product.prdId = sale_details.prdId AND sale_master.orgId = organization.orgId AND sale_master.smId = $smId  ORDER BY sdId Desc";
$rsSaleDetail = mysql_query($query_rsSaleDetail, $pharmacy_conn) or die(mysql_error());
$row_rsSaleDetail = mysql_fetch_assoc($rsSaleDetail);
$totalRows_rsSaleDetail = mysql_num_rows($rsSaleDetail);
/*

if($totalRows_rsSaleDetail==1)
{
	$updateSMDate = sprintf("
		UPDATE sale_master 
		SET smDate = now() 
		WHERE smId = %s",
		GetSQLValueString($smId, "int"));
		mysql_select_db($database_pharmacy_conn, $pharmacy_conn);
		$Result3 = mysql_query($updateSMDate, $pharmacy_conn) or die(mysql_error());	
}*/

mysql_select_db($database_pharmacy_conn, $pharmacy_conn);
$query_rsOrg = "SELECT * FROM organization";
$rsOrg = mysql_query($query_rsOrg, $pharmacy_conn) or die(mysql_error());
$row_rsOrg = mysql_fetch_assoc($rsOrg);
$totalRows_rsOrg = mysql_num_rows($rsOrg);
//$discountRate = $row_rsOrg['orgDiscount'];
//$smDiscount = $smTotalAmount * ($discountRate/100);

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
   <meta charset='utf-8'>
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="styles222.css">
<link href="styles.css" rel="stylesheet" type="text/css" />
<title>Sale Entry</title>
<style type="text/css">
<!--
.style6 {color: #FFFFFF; font-family: Arial; font-size:20px }
.style7 {	color: #FFFFFF;
	font-weight: bold;
}
.style11 {color: #FFFFFF; font-family: Arial; font-weight: bold; }
body {
	background-image: url();
	color: #000;
}
.style15 {
	font-size: 14px;
	font-weight: bold;
	font-family: Arial;
	color: #FFFFFF;
}
.style18 {font-size: 16px; font-weight: bold; font-family: Arial; }
a:link {
	text-decoration: none;
	color: #000000;
}
a:visited {
	text-decoration: none;
	color: #000000;
}
a:hover {
	text-decoration: underline;
	color: #FF0000;
}
a:active {
	text-decoration: none;
	color: #000000;
}
.style23 {font-family: Verdana, Arial, Helvetica, sans-serif}
.style29 {font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 12; }
.style30 {color: #FFFFFF; font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 12; }
.style31 {font-size: 12px}
.style32 {font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 12px; }
.style34 {font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; }
.style35 {font-size: 14px}
.style40 {font-family: Arial; font-size: 16px;}
.style41 {color: #000000}
#frm_saleDetail table tr td table tr {
	color: #000000;
}
.style6 {
	font-weight: bold;
}
-->
</style>
<script src="shortcut.js" type="text/javascript"></script>
<script language="javascript">
///////////////////////////////////////////////////////
var xmlhttp;

function showProduct(ts)
{
	document.getElementById('div_Product').style.display="block";
	xmlhttp=GetXmlHttpObject();
	if (xmlhttp==null)
	{
	  alert ("Browser does not support HTTP Request");
	  return;
	}
	
	var url="get_product.php";
	url=url+"?prdName="+ts;
	
	xmlhttp.onreadystatechange=stateChanged;
	xmlhttp.open("GET",url,true);
	xmlhttp.send(null);
	
   /* if (event.keyCode==40) {
		document.form2.sltProduct.options.selectedIndex = 1;
		return false;
    }*/
}

function stateChanged()
{
	if (xmlhttp.readyState==4)
	{
		//alert(document.getElementById("sltProduct").selectedIndex);
		document.getElementById("div_Product").innerHTML=xmlhttp.responseText;
		document.getElementById('prdId').value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].value;		
		document.getElementById("prdId").value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].value;
		document.getElementById("prdQty").value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].title;
		document.getElementById("prdMinLevel").value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].label
		document.getElementById("prdSalePrice").value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].lang;		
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
	document.getElementById('prdId').value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].value;
	document.getElementById('prdName').value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].text;
	document.getElementById("prdQty").value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].title;
	document.getElementById("prdMinLevel").value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].label
	document.getElementById("prdSalePrice").value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].lang;	
	document.getElementById('div_Product').style.display="none";
	//alert(document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].text);
	//document.form2.bk_SubTitle.focus();
}
function unhideDiv()
{
	document.getElementById('div_Product').style.display="block";
	//document.getElementById('div_book').style.visibility = 'visible';
}
function abc()
{
	document.getElementById('prdId').value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].value;
	document.getElementById('prdName').value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].text;
	document.getElementById("prdQty").value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].title;
	document.getElementById("prdMinLevel").value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].label
	document.getElementById("prdSalePrice").value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].lang;
	
}
function getTotal()
{
	document.getElementById("sdTotal").value =  document.getElementById("sdQty").value * document.getElementById("prdSalePrice").value;
}

function minLevel()
{
	if(document.form2.prdQty.value <= document.form2.prdMinLevel.value)
	{
		alert("Stock Level is too Low.......");
		alert("Inform Chief Pharmacist to Purchase this Item....");
		document.form2.sdQty.focus();
		return false;
	}
}

function Productfocus()
{
	document.getElementById("prdName").focus();
}
function validate()
{
	
	if(document.form2.prdName.value == "")
	{
		alert("Please Select Medicine....");
		document.form2.prdName.focus();
		return false;
	}
	if(parseInt(document.form2.sdQty.value) > parseInt(document.form2.prdQty.value))
	{
		alert('Quantity Exceeds...');
		document.form2.sdQty.focus();
		document.form2.sdQty.select();	
		return false;
	}
	if(document.getElementById("sdQty").value == "" || document.getElementById("sdQty").value < 1)
	{
		alert("Please Enter Quantity....");
		document.form2.sdQty.focus();
		document.form2.sdQty.select();		
		return false;
	}	
	qty = document.form2.sdQty.value;
	if(isNaN(qty) == true)
	{
		alert("Please Numbers Only");
		document.form2.sdQty.value= "";
		document.form2.sdQty.focus();		
		return false;
	}
	
	
	
	return true;
}
function ChkAll()
{
	document.frm_saleDetail.radio_UnChkAll.checked = 0;
	for(var i=0; i < document.frm_saleDetail.sdId.length; i++)
	{
		document.frm_saleDetail.sdId[i].checked = 1;
	}
}
function UnChkAll()
{
		document.frm_saleDetail.radio_ChkAll.checked = 0;
	for(var i=0; i < document.frm_saleDetail.sdId.length; i++)
	{
		document.frm_saleDetail.sdId[i].checked = 0;
	}
}

function deleteConfirm(formVar, strAction)
{
	formVar.action = strAction;	
	//alert(document.getElementById(formVar).name);
	if (confirm("Are you sure to Confirm?")) 
	{
			
			document.getElementById(formVar).delId.value = "1";
			//document.getElementById(formVar).submit();
	}
}
function saleConfirm()
{
	if (confirm("Are you sure to Confirm?")) 
	{
		document.frm_salePrint.action='rpt_salePrint.php';
		document.frm_salePrint.submit();
	}
}

shortcut.add("Ctrl+S",function() {
		document.frm_salePrint.action='rpt_salePrint.php';
		document.frm_salePrint.submit();
});


</script>

</head>

<body onload="Productfocus()">
  <table width="90%" border="0" align="center" cellpadding="5" cellspacing="0">
    <tr>
      <td><?php include_once('hnav.php'); ?></td>
    </tr>
    <tr>
      <td></td>
    </tr>
    <tr>
      <td align="left" valign="middle" bgcolor="#6296CA"><table width="100%" border="0" align="center" cellpadding="7" cellspacing="1" bdmder="0">
        <tr valign="baseline">
          <td align="center" valign="middle" nowrap="nowrap" class="style31 style23 style6"><strong>Sale Invoice No&nbsp;&nbsp;&nbsp;
              <?php if($smId == "-1") echo " "; else echo $smId;?>
          </strong></td>
          <td align="center" valign="middle" nowrap="nowrap" class="style6" >
          <form method="post" name="frmMRN" class="style31 style23 style29" id="frmMRN" action="" >
          	<table border="0" cellspacing="0" cellpadding="5">
            <tr>
              <td align="center" valign="middle">DHN</td>
              <td align="center" valign="middle" bgcolor="#B1CBE4">
                <input name="pntId" type="text" id="pntId" size="5" value="<?php  echo $row_rsSaleMasterId['pntId'];?>" />              </td>
              <td align="center" valign="middle">Name</td>
              <td align="center" valign="middle" bgcolor="#B1CBE4">
                <input name="smCstName" type="text" id="smCstName" value="<?php  echo $row_rsSaleMasterId['smCstName'];?>" />              </td>
              <?php  if($smIsConfirm == 0)
            {
            ?>
            <td align="center" valign="middle">	
            <input type="hidden" name="smId" id="smId" value="<?php  echo $smId;?>" />
            <input type="hidden" name="MM_update" value="frmMRN" />
            <input type="submit" name="button" id="button" value="Save"/>            </td>
			<?php  } ?>
          </tr>
          </table>
          </form>          </td>
          <td align="center" valign="middle" nowrap="nowrap" class="style6" ><form method="post" name="frmsm" id="frmsm" class="style31 style23 style29" action="" >
              <table>
                <tr>
                  <td> Discount
                    <?php
      if($smIsConfirm==0)
	  {
	  ?>
                      <select name="orgId" onchange="this.form.submit()">
                        <?php
do {  
?>
                        <option value="<?php echo $row_rsOrg['orgId']?>" <?php if($orgId == $row_rsOrg['orgId']) echo "selected";?>><?php echo $row_rsOrg['orgName']?></option>
                        <?php
} while ($row_rsOrg = mysql_fetch_assoc($rsOrg));
  $rows = mysql_num_rows($rsOrg);
  if($rows > 0) {
      mysql_data_seek($rsOrg, 0);
	  $row_rsOrg = mysql_fetch_assoc($rsOrg);
  }
?>
                      </select>
                      <?php  } else echo $row_rsSaleDetail['orgName'];?>
                      <?php
      if($smIsConfirm==0)
	  {
	  ?>
                      <input type="hidden" value="Submit" />
                      <?php
      }
	  ?>
                      <input type="hidden" name="smId" id="smId" value="<?php echo $smId;?>" />
                      <input type="hidden" name="MM_update" value="frmsm" />                  </td>
                </tr>
              </table>
          </form></td>
          <td align="center" valign="middle" nowrap="nowrap" class="style31 style23 style30"><strong>Sale Date&nbsp;&nbsp;&nbsp;<?php echo date('d-m-Y');?></strong></td>
          <td align="center" valign="middle" nowrap="nowrap" class="style31 style23 style30"><strong>Created By&nbsp;&nbsp;&nbsp;<?php echo $usrName;?></strong></td>
        </tr>
      </table></td>
    </tr>
    <tr>
      <td align="left"><p align="center"><?php
if($smIsConfirm==0)
{
?></p>
        <form action="" method="post" name="form2" id="form2" onsubmit="return validate()">
          <table width="100%" border="0" align="center" cellpadding="7" cellspacing="0">
            <tr valign="baseline" bgcolor="#6296CA">
              <td width="36%" align="center" nowrap="nowrap"><span class="style7 style23 style31">Product</span></td>
              <td width="11%" align="center" nowrap="nowrap"><span class="style7 style23 style31">Quantity</span></td>
              <td width="13%" align="center" nowrap="nowrap"><span class="style7 style23 style31">Stock</span></td>
              <td width="11%" align="center" nowrap="nowrap" class="style7 style23 style31">Min Level</td>
              <td width="12%" align="center" nowrap="nowrap"><span class="style7 style23 style31">Sale Price</span></td>
              <td width="11%" align="center" nowrap="nowrap"><span class="style7 style23 style31">Total</span></td>
              <td width="17%" rowspan="2" align="center" valign="middle" nowrap="nowrap"><input type="submit" class="style23" tabindex="4" value="Insert" /></td>
            </tr>
            <tr valign="baseline">
              <td align="center" nowrap="nowrap" bgcolor="#FFFFCC"><input name="prdName" type="text" id="prdName" tabindex="1" onkeyup="showProduct(this.value)" size="50"/>
                  <!-- <input name="prd" type="text" id="prd" onchange="unhideDiv()" onkeyup="showProduct(this.value)"/>-->
                  <br />
                  <input type="hidden" name="prdId" id="prdId" />
              <div id="div_Product"></div></td>
              <td align="center" nowrap="nowrap" bgcolor="#FFFFCC"><input name="sdQty" type="text" id="sdQty" size="13" tabindex="2" onkeyup="getTotal()" /></td>
              <td align="center" nowrap="nowrap" bgcolor="#FFFFCC"><input name="prdQty" type="text" id="prdQty" size="13" readonly="readonly" tabindex="3" onkeyup="minLevel()" /></td>
              <td align="center" nowrap="nowrap" bgcolor="#FFFFCC"><input name="prdMinLevel" type="text" id="prdMinLevel" readonly="readonly" size="10"/></td>
              <td align="center" nowrap="nowrap" bgcolor="#FFFFCC"><input name="prdSalePrice" type="text" id="prdSalePrice" size="13" readonly="readonly"/></td>
              <td align="center" nowrap="nowrap" bgcolor="#FFFFCC"><input name="sdTotal" type="text" id="sdTotal" size="13" readonly="readonly" /></td>
            </tr>
          </table>
          <input type="hidden" name="MM_insert" value="form" />
          <input type="hidden" name="smId" value="<?php echo $smId;?>" />
        </form>
        <p>
      <?php
}
?></p></td>
    </tr>
    <tr>
      <td align="left"><form method="post" name="frm_saleDetail" id="frm_saleDetail" action="">
        <table width="100%" align="center" cellpadding="5" cellspacing="0">
          <tr>
            <td><div align="justify" style="height:315px;overflow:scroll;">
                <table border="0" align="center" cellpadding="7" cellspacing="1" width="100%">
                  <tr>
                    <?php 
	if($smIsConfirm==0)
	{
	?>
                    <td align="center" bgcolor="#6296CA" class="style11 style23 style31">&nbsp;</td>
                    <?php  } ?>
                    <td align="center" bgcolor="#6296CA" class="style11 style23 style31">No.</td>
                    <td align="center" bgcolor="#6296CA" class="style11 style23 style31">Item Name</td>
                    <td align="center" bgcolor="#6296CA" class="style11 style23 style31">Quantity</td>
                    <td align="center" bgcolor="#6296CA" class="style11 style23 style31"> Sale Price</td>
                    <td align="center" bgcolor="#6296CA" class="style11 style23 style31">Total</td>
                  </tr>
                  <?php
  $i=1; $c=1;
  $grandTotal = 0;
   do { ?>
                  <tr <?php if($c==1){echo "bgcolor='#E0EGFF'";$c=2;} else {echo "bgcolor='#F6EBFF'";$c=1;} ?>>
                    <?php 
	if($smIsConfirm==0)
	{
	?>
                    <td align="center"><input name="sdId[]" type="checkbox" id="sdId" value="<?php echo $row_rsSaleDetail['sdId'];?>" />                    </td>
                    <?php  } ?>
                    <td align="center"><span class="style32"><?php echo $i; ?></span></td>
                    <td class="style32"><span class="style23"><?php echo $row_rsSaleDetail['prdName']; ?>
                          <input type="hidden" name="prdId[]" id="prdId" value="<?php echo $row_rsSaleDetail['prdId'];?>" />
                    </span></td>
                    <td align="center" class="style32"><?php echo $row_rsSaleDetail['sdQty'];?>
                        <input type="hidden" name="sdQty[]" id="sdQty" value="<?php echo $row_rsSaleDetail['sdQty'];?>" /></td>
                    <td align="center" class="style32"><?php echo round($row_rsSaleDetail['sdSalePrice']); ?></td>
                    <td align="center" class="style32"><span class="style34"><?php echo $total = round($row_rsSaleDetail['sdQty'] * $row_rsSaleDetail['sdSalePrice']); ?></span></td>
                  </tr>
                  <?php 
	$i++;
	$grandTotal += $total;
	} while ($row_rsSaleDetail = mysql_fetch_assoc($rsSaleDetail)); ?>
                  <tr>
                    <?php
      if($smIsConfirm==0)
	  {
	  ?>
                    <td colspan="6"><table border="0" align="left" cellpadding="5" cellspacing="0" bordercolorlight="#6E796E" bordercolordark="#FFFFFF">
                        <tr style="font-size:10px">
                          <td align="left"><input name="radio_ChkAll" type="radio" id="radio_ChkAll" value="radio" onclick="ChkAll()" />
                            Check All </td>
                          <td align="left"><input name="radio_UnChkAll" type="radio" id="radio_UnChkAll" onclick="UnChkAll()" value="radio" checked="checked"/>
                            Un-Check All</td>
                          <td align="left"><input name="testPMC" type="submit" id="testPMC" value="DELETE" 
                onclick="deleteConfirm('frm_saleDetail', 'frm_sale.php?smId=<?php echo $smId;?>');" style="font-size:10px"/></td>
                        </tr>
                        
                    </table></td>
                    <?php } ?>
                  </tr>
                </table>
            </div></td>
          </tr>
          <tr>
            <td align="right" nowrap="nowrap" bgcolor="#B1CBE4"><table width="50%" border="0" cellpadding="5" cellspacing="3">
              <tr>
                <td align="center" bgcolor="#FFFFCC"><span class="style23 style35 style41"><strong>
                  <input type="hidden" name="delId" id="delId" />
                  <input type="hidden" name="smId" id="smId" value="<?php echo $smId;?>" />
                  
        <?php  if ($row_rsSaleMasterId['orgId'] == 1)
	{ 
		$discountR = 3;
	}
	elseif($row_rsSaleMasterId['orgId'] == 2)
	{
		$discountR = 5;
	}
	elseif($row_rsSaleMasterId['orgId'] == 3)
	{
		$discountR = 10;
	}
	else { $discountR = 0; }
?>
                  </strong></span><span class="style18 style23 style35 style41"><strong>TOTAL&nbsp;= <?php echo $grandTotal; $discount = $grandTotal * $discountR/100;?></strong></span><span class="style35 style23 style18 style41"><span class="style35 style23  style40"><strong><span class="style23 style35 style40">&nbsp;</span></strong></span></span></td>
                <td align="center" bgcolor="#FFFFCC"><span class="style18 style23 style35 style41"><span class="style23 style35 style40">Discount = &nbsp;<?php  echo round($discount); $netTotal = $grandTotal - $discount;?>&nbsp;&nbsp;</span></span></td>
                <td align="center" bgcolor="#FFFFCC"><span class="style15 style23 style41"><span class="style23">Net Total = <?php  echo round($netTotal);?>&nbsp;&nbsp;&nbsp;</span></span></td>
                </tr>
            </table></td>
            <?php  if ($row_rsSaleMasterId['orgId'] == 1)
{ ?>
          </tr>

          <?php  } else {}?>
        </table>
        <br />
      </form></td>
    </tr>
    <tr>
      <td align="left"><form method="post" name="frm_salePrint" id="frm_salePrint" onsubmit=" return saleConfirm()">
        <table border="0" align="left" cellpadding="3" cellspacing="0">
          <tr>
            <td><?php  if($smIsConfirm == 0)
		  {?>
                <input name="btnConfirm" type="submit" id="btnConfirm" style="font-size:20px" value="  CONFIRM  " tabindex="4" accesskey="c" />
                <?php  } 
		  else {
		  ?>
                <input disabled="disabled" name="btnConfirm" type="submit" id="btnConfirm" style="font-size:20px" value="  CONFIRMED  " tabindex="4" accesskey="c" />
                <?php  }?>
                <input type="hidden" name="MM_SaleConfirm" id="MM_SaleConfirm" value="Confirmed" />
                <input type="hidden" name="smId" id="smId" value="<?php echo $smId;?>" />
                <input type="hidden" name="orgId" id="orgId" value="<?php echo $orgId;?>" /></td>
          </tr>
        </table>
      </form></td>
    </tr>
</table>
</body>
</html>
<?php
mysql_free_result($rsSaleDetail);

mysql_free_result($rsOrg);
?>
