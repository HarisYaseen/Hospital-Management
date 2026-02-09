<?php require_once('Connections/smtlab_conn.php'); 

if ((isset($_POST["MM_repair"])) && ($_POST["MM_repair"] == "frm_repair")) 
{
mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsRepair = "REPAIR TABLE `tbl_smt_doctor` , `tbl_smt_fees` , `tbl_smt_feetitle` , `tbl_smt_opd` , `tbl_smt_patient` , `tbl_smt_procedure` , `tbl_smt_procedurelookup` , `tbl_smt_lab` , `tbl_smt_labtest` , `tbl_smt_testlookup` , `tbl_smt_ultrasound` , `tbl_smt_ultrasoundlookup` , `tbl_smt_usergroups` , `tbl_smt_users` , `tbl_smt_xraylookup`";
$rsRepair = mysql_query($query_rsRepair, $smtlab_conn) or die(mysql_error());
$row_rsRepair = mysql_fetch_assoc($rsRepair);
$totalRows_rsRepair = mysql_num_rows($rsRepair);

echo "<input type=button value=' D O N E .....' onclick=f_close()>";
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title></title>
<script language="javascript">

function f_close()
{
	window.location = 'home.php';
}

</script>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link type="text/css" href="css/nav.css" rel="stylesheet" >
<link type="text/css" href="styles.css" rel="stylesheet" >
<link rel="shortcut icon" href="images/favicon.ico" />

</head>
<body>
<br />

<br /><br />
<br />
<br />
<p align="center"><a href="home.php">Home Page</a></p>
<br />

<center>
<br /><br />
  <form name="frm_repair" action="" method="post">
	<input type="submit" value="^^^ REPAIR ^^^" style="font-size:36px;" />
	<input type="hidden" name="MM_repair" value="frm_repair" />
</form>
</center>
</body>
</html>