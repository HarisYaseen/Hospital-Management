<?php require_once('Connections/smtlab_conn.php'); ?>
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

$tst_name_product = "0";
if (isset($_GET['prdName'])) {
  $tst_name_product = $_GET['prdName'];
}


if( isset($_GET['prdName']) && $_GET['prdName'] != "" )
{
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_products = "SELECT prdId, prdName, prdQty, prdMinLevel, prdSalePrice FROM product WHERE prdQty > 0 AND prdName like '" . $_GET['prdName'] . "%' ORDER BY prdName ASC LIMIT 0,15";
	$products = mysql_query($query_products, $smtlab_conn) or die(mysql_error());
	$row_products = mysql_fetch_assoc($products);
	$totalRows_products = mysql_num_rows($products);
	?>
    <select name="sltProduct" size="15" multiple="multiple" id="sltProduct" tabindex="2" onchange="abc()"  onblur="hideDiv()">
        <?php
		$i=1;
do {  
?>
        <option value="<?php echo $row_products['prdId'];?>"
        <?php
	if($i==1)
	{
	?>
    selected="selected"
    <?php
	}
	?> 
    title="<?php echo $row_products['prdQty'];?>" 
     >
	<?php echo $row_products['prdName'];?></option>
        <?php
		$i++;
} while ($row_products = mysql_fetch_assoc($products));
  $rows = mysql_num_rows($products);
  if($rows > 0) {
      mysql_data_seek($products, 0);
	  $row_products = mysql_fetch_assoc($products);
  }
?>
      </select>
      
      

<?php	
}

?>