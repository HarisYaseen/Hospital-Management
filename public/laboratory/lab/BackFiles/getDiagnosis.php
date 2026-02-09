<?php require_once('Connections/smtlab_conn.php'); ?>
<?php



$colname_dpt_val = "-1";
if (isset($_GET['dpt_val'])) {
	$colname_dpt_val = (get_magic_quotes_gpc()) ? $_GET['dpt_val'] : addslashes($_GET['dpt_val']);
}

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_dpt_val = "SELECT dglId, dglName FROM tbl_smt_diagnosislookup WHERE dglName like '%" . $_GET['dglName'] . "%'  ORDER BY dglName ASC";
$dpt_val = mysql_query($query_dpt_val, $smtlab_conn) or die(mysql_error());
$row_dpt_val = mysql_fetch_assoc($dpt_val);
$totalRows_dpt_val = mysql_num_rows($dpt_val);
?>

<select name="sltDiagnosis" size="7" multiple="multiple" id="sltDiagnosis">  <?php
do {  
?>
  <option value="<?php echo $row_dpt_val['dglId'];?>" selected="selected"><?php echo $row_dpt_val['dglName'];?></option>
  <?php
} while ($row_dpt_val = mysql_fetch_assoc($dpt_val));
  $rows = mysql_num_rows($dpt_val);
  if($rows > 0) {
      mysql_data_seek($dpt_val, 0);
	  $row_dpt_val = mysql_fetch_assoc($dpt_val);
  }
?>

</select>
<?php

mysql_free_result($dpt_val);
?>