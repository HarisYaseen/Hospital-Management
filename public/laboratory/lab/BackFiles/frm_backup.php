<?php 

if ((isset($_POST["MM_backup"])) && ($_POST["MM_backup"] == "frm_backup")) 
{
$dat = date("d-m-Y_H-i");
exec('PATH E:\xampp\mysql\bin');

exec('E:\xampp\mysql\bin\mysqldump --user=root --password=aims123 --databases aims_db > /backups/aims_db_' . $dat . '.sql');

echo "<input type=button value=' D O N E .....' onclick=f_close()>";
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<script language="javascript">

function f_close()
{
	window.location = 'home.php';
}

</script>
</head>

<body bgcolor="abcdef">
<br />

<br /><br />
<br />
<br />
<center>
<p><a href="home.php">Home Page</a></p>
<p>&nbsp;</p>
<form name="frm_backup" action="" method="post">
	<input type="submit" value="^^^ BACKUP ^^^" style="font-size:36px;" />
	<input type="hidden" name="MM_backup" value="frm_backup" />
</form>
</center>
</body>
</html>
