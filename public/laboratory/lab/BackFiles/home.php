<?php require_once('Connections/smtlab_conn.php'); ?>
<?php
// *** Validate request to login to this site.
if (!isset($_SESSION)) {
  session_start();
}

$MM_authorizedUsers = "1,2,3,4,5";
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

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsOPDNew = "SELECT count(opdId) AS opdTotal, count(DISTINCT tbl_smt_visit.pntId) AS pntTotal 
	FROM 	tbl_smt_opd, tbl_smt_visit, tbl_smt_patient  
	WHERE 	tbl_smt_opd.vstId = tbl_smt_visit.vstId
	AND 	tbl_smt_visit.pntId = tbl_smt_patient.pntId
	AND		LEFT(opdDateIn,10) = '" . date('Y-m-d') . "'";
$rsOPDNew = mysql_query($query_rsOPDNew, $smtlab_conn) or die(mysql_error());
$row_rsOPDNew = mysql_fetch_assoc($rsOPDNew);
$totalRows_rsOPDNew = mysql_num_rows($rsOPDNew);
$opdTotal = $row_rsOPDNew['opdTotal'];
$pntTotal  = $row_rsOPDNew['pntTotal'];

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsExtLab = "SELECT count(tbl_smt_visit.vstId) AS extLab 
	FROM 	tbl_smt_visit   
	WHERE 	vstId NOT IN (SELECT vstId FROM tbl_smt_opd WHERE LEFT(opdDateIn,10) = '" . date('Y-m-d') . "')  
	AND 	LEFT(vstDate,10) = '" . date('Y-m-d') . "'";
$rsExtLab = mysql_query($query_rsExtLab, $smtlab_conn) or die(mysql_error());
$row_rsExtLab = mysql_fetch_assoc($rsExtLab);
$totalRows_rsExtLab = mysql_num_rows($rsExtLab);
$extLab = $row_rsExtLab['extLab'];

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsTotTest = "SELECT count(tbl_smt_lab.labId) AS sumLabPnt
	FROM 	tbl_smt_visit, tbl_smt_lab
	WHERE 	tbl_smt_visit.vstId = tbl_smt_lab.vstId   				
	AND 	LEFT(labDateIn,10) = '" . date('Y-m-d') . "'";
$rsTotTest = mysql_query($query_rsTotTest, $smtlab_conn) or die(mysql_error());
$row_rsTotTest = mysql_fetch_assoc($rsTotTest);
$totalRows_rsTotTest = mysql_num_rows($rsTotTest);
$sumLabPnt = $row_rsTotTest['sumLabPnt'];

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsTotTest = "SELECT count(tbl_smt_labtest.tstId) AS sumTst
	FROM 	tbl_smt_testlookup, tbl_smt_labtest, tbl_smt_lab
	WHERE 	tbl_smt_labtest.labId = tbl_smt_lab.labId 
	AND 	tbl_smt_labtest.tstId = tbl_smt_testlookup.tstId 
	AND		tstIsShow = 1 
	AND		tbl_smt_labtest.feeId <> 0  				
	AND 	LEFT(labDateIn,10) = '" . date('Y-m-d') . "'";
$rsTotTest = mysql_query($query_rsTotTest, $smtlab_conn) or die(mysql_error());
$row_rsTotTest = mysql_fetch_assoc($rsTotTest);
$totalRows_rsTotTest = mysql_num_rows($rsTotTest);
$totTest = $row_rsTotTest['sumTst'];


mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsPnt = "SELECT count(vstId) AS totalVisit  
FROM tbl_smt_visit
WHERE LEFT(vstDate,10) = '" . date('Y-m-d') . "'";
$rsPnt = mysql_query($query_rsPnt, $smtlab_conn) or die(mysql_error());
$row_rsPnt = mysql_fetch_assoc($rsPnt);
$totalRows_rsPnt = mysql_num_rows($rsPnt); 
$totalVisit = $row_rsPnt['totalVisit'];

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsOPD = "SELECT deptId, count(opdId) AS totalOPD  
FROM tbl_smt_opd, tbl_smt_doctor 
WHERE tbl_smt_opd.docId = tbl_smt_doctor.docId 
AND LEFT(opdDateIn,10) = '" . date('Y-m-d') . "' 
GROUP BY deptId
";
$rsOPD = mysql_query($query_rsOPD, $smtlab_conn) or die(mysql_error());
$row_rsOPD = mysql_fetch_assoc($rsOPD);
$totalRows_rsOPD = mysql_num_rows($rsOPD);
do
{
	$totalOPD_a[$row_rsOPD['deptId']] = $row_rsOPD['totalOPD'];
}while($row_rsOPD = mysql_fetch_assoc($rsOPD));


for($i=1;$i<=10;$i++)
{
	$opd_a[$i] = $totalOPD_a[$i] + 0;
}


mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsLab = "SELECT count(labId) AS totalLab
FROM tbl_smt_lab
WHERE LEFT(labDateIn,10) = '" . date('Y-m-d') . "'";
$rsLab = mysql_query($query_rsLab, $smtlab_conn) or die(mysql_error());
$row_rsLab = mysql_fetch_assoc($rsLab);
$totalRows_rsLab = mysql_num_rows($rsLab); 

?>
<!doctype html>
<html lang=''>
<head>
<meta charset='utf-8'>
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link rel="stylesheet" href="styles.css">

<script src="jquery-latest.min.js" type="text/javascript"></script>

<script>function clock(){var date=new Date();var weekday=date.getDay();var year=date.getYear();var month=date.getMonth();var day=date.getDate();var hour=date.getHours();var minute=date.getMinutes();var second=date.getSeconds();var days=new Array ("Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday" );var months=new Array("January","February","March","April","May","June","July","August","September","October","November","december");var monthname=months[month];var dayname=days[weekday];var ap;var sal;if(year<1000){year=year+1900} if(hour<12 &&minute<60 &&second<60){sal='Good Morning';} if(hour>=12 &&hour<17 &&minute<60 &&second<60 ){sal='Good Afternoon';} if(hour>=17 &&hour<24 &&minute<60 &&second<60 ){sal='Good Evening';} if(hour>=12){hour=hour-12;ap='PM';}else{ap='AM';} if(minute<10){minute="0"+minute} if(second<10){second="0"+second};
document.getElementById('time').innerHTML=hour+" : "+ minute +" : "+second+" " +ap; 
document.getElementById('da').innerHTML=dayname;
document.getElementById('dt').innerHTML=monthname+" "+day+", "+year;
document.getElementById('salute').innerHTML=sal;setTimeout("clock()",60)}window.onload=function(){clock();}
// Widget Code by http://widgetcodes.com/
</script>


<title>Dashboard - SMARTHealth</title>
<style type="text/css">
<!--
body {
	background-image: url(images/bg.png);
}
.style6 {font-size: 16px; font-family:Verdana, Arial, Helvetica, sans-serif;}
-->
</style>

<style>
#outer{width:250px;background:#fff;text-align:center;}
#cover{padding:4px 0;background:#000;box-shadow:inset 10px 10px 100px #666,inset -10px -10px 100px #666;border:1px solid #fff;border-radius:7px}
a.head,a.head:visited{text-align:center;line-height:15px;height:15px;color:#111;margin:2px 1px;text-decoration:none;display:block;padding:0;font-weight:bold;background:#fff;box-shadow:inset 0 -10px 10px #ccc;text-shadow:#aaa 1px 1px 1px}
a.head:hover{background:#ccc;box-shadow:inset 0 -10px 10px #fff}
#calendar{height:57px;margin:0;text-align:center;padding:7px 0 4px}
table.dc{border:0;margin:0 auto;height:57px;border-collapse:collapse}.dc td{border:0;text-align:center;padding:0}
#event{font-family:arial,helvetica;width:92%;border:0;text-align:center;margin:2px 4% 0 4%;background:none;padding:0;color:#fff;min-height:15px;font-size:11px}
table.main{width:92%;margin:0 4%;border-collapse:collapse}.main td{padding:0;text-align:center}
#clock{width:80px;float:left;text-align:center;height:57px;margin:0;padding:7px 0 4px 0}
embed{border:1px solid #fff;height:54px;width:55px;margin:0;padding:0}
#salute,#da,#dt,#time{color:#fff;font-size:15px;font:600 15px verdana;text-align:center;text-shadow:#222 1px 1px 1px;padding:3px}#salute{color:#0ff}.style7 {color: #000000}
</style>

</head>
<body>

<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">
     <?php include_once('hnav.php'); ?>   </td>
  </tr>
  <tr>
    <td align="center"><table width="90%" border="0" cellpadding="3" cellspacing="10">
      <tr>
        <td align="center" class="style6">&nbsp;</td>
        <td align="center" class="style6">&nbsp;</td>
        <td align="center" class="style6">&nbsp;</td>
      </tr>
      <tr>
        <td width="25%" align="center"><div style="-webkit-border-radius: 0px 26px 0px 0px;-moz-border-radius:0px 26px 0px 0px;border-radius: 26px 26px 26px 26px;background-color:#5C8AC2;-webkit-box-shadow: #B3B3B3 2px 2px 2px;-moz-box-shadow:#B3B3B3 2px 2px 2px;box-shadow:#B3B3B3 2px 2px 2px;">
            
              <br>

                <div id=salute></div>
                <div id=dt></div>
                <div id=da></div>
                <div id=time></div>
              <br>

            </div>          </td>
        <td width="25%" align="center"><div style="-webkit-border-radius: 0px 26px 0px 0px;-moz-border-radius:0px 26px 0px 0px;border-radius: 26px 26px 26px 26px;background-color:#FFFF84;-webkit-box-shadow: #B3B3B3 2px 2px 2px;-moz-box-shadow:#B3B3B3 2px 2px 2px;box-shadow:#B3B3B3 2px 2px 2px;">
            <table width="100%" border="0" cellpadding="3" cellspacing="5">
              <tr>
                <td colspan="3" align="center" style="color:#000; font-family:Georgia; font-size:19px;"><span style="color:#000000; font-family:Georgia; font-size:19px;">Distinct Lab Cases</span></td>
                </tr>
              <tr>
                <td align="center" style="font-size:60px;border-radius:26px;">&nbsp;</td>
                <td align="center" bgcolor="#FFFFFF" style="font-size:60px;border-radius:26px;"><?php echo $row_rsLab['totalLab'];?></td>
                <td align="center" style="font-size:60px;border-radius:26px;">&nbsp;</td>
              </tr>
            <tr>
              <td colspan="3" align="center" style="font-size:1px;padding:1px;">&nbsp;</td>
            </tr>  
            </table>
        </div></td>
        <td width="25%" align="center"><div style="-webkit-border-radius: 0px 26px 0px 0px;-moz-border-radius:0px 26px 0px 0px;border-radius: 26px 26px 26px 26px;background-color:#FFFF84;-webkit-box-shadow: #B3B3B3 2px 2px 2px;-moz-box-shadow:#B3B3B3 2px 2px 2px;box-shadow:#B3B3B3 2px 2px 2px;">
            <table width="100%" border="0" cellpadding="3" cellspacing="5">
              <tr>
                <td colspan="3" align="center" style="color:#000; font-family:Georgia; font-size:19px;">Total Lab Test</td>
                </tr>
              <tr>
                <td align="center" style="font-size:60px;border-radius:26px;">&nbsp;</td>
                <td align="center" bgcolor="#FFFFFF" style="font-size:60px;border-radius:26px;"><?php echo $totTest;?></td>
                <td align="center" style="font-size:60px;border-radius:26px;">&nbsp;</td>
              </tr>
             <tr>
              <td colspan="3" align="center" style="font-size:1px;padding:1px;">&nbsp;</td>
            </tr> 
            </table>
        </div></td>
        </tr>

      <tr>
        <td width="25%" align="center" valign="top"><div style="-webkit-border-radius: 0px 26px 0px 0px;-moz-border-radius:0px 26px 0px 0px;border-radius: 26px 26px 26px 26px;background-color:#BCE292;-webkit-box-shadow: #B3B3B3 2px 2px 2px;-moz-box-shadow:#B3B3B3 2px 2px 2px;box-shadow:#B3B3B3 2px 2px 2px;">
          <table width="100%" border="0" cellpadding="3" cellspacing="5">
            <tr>
              <td colspan="3" align="center" style="color:#FFFFFF; font-family:Georgia; font-size:19px;"><span class="style7">Foot Fall</span></td>
            </tr>
            <tr>
              <td align="center" style="font-size:60px;border-radius:26px;">&nbsp;</td>
              <td align="center" bgcolor="#FFFFFF" style="font-size:60px;border-radius:26px;"><?php echo $row_rsPnt['totalVisit'];?></td>
              <td align="center" style="font-size:60px;border-radius:26px;">&nbsp;</td>
            </tr>
            <tr>
              <td colspan="3" align="center" style="font-size:1px;padding:1px;">&nbsp;</td>
            </tr>
          </table>
        </div></td>
        <td align="center"><div style="-webkit-border-radius: 0px 26px 0px 0px;-moz-border-radius:0px 26px 0px 0px;border-radius: 26px 26px 26px 26px;background-color:#5C8AC2;-webkit-box-shadow: #B3B3B3 2px 2px 2px;-moz-box-shadow:#B3B3B3 2px 2px 2px;box-shadow:#B3B3B3 2px 2px 2px;">
          <table width="100%" border="0" cellpadding="3" cellspacing="5">
            <tr>
              <td colspan="3" align="center" style="color:#FFFFFF; font-family:Georgia; font-size:19px;">Special Chemistry Test</td>
            </tr>
            <tr>
              <td align="center" style="font-size:60px;border-radius:26px;">&nbsp;</td>
              <td align="center" bgcolor="#FFFFFF" style="font-size:60px;border-radius:26px;"><?php echo $opd_a[9];?></td>
              <td align="center" style="font-size:60px;border-radius:26px;">&nbsp;</td>
            </tr>
            <tr>
              <td colspan="3" align="center" style="font-size:1px;padding:1px;">&nbsp;</td>
            </tr>
          </table>
        </div></td>
        <td align="center"><div style="-webkit-border-radius: 0px 26px 0px 0px;-moz-border-radius:0px 26px 0px 0px;border-radius: 26px 26px 26px 26px;background-color:#EC5B5B;-webkit-box-shadow: #B3B3B3 2px 2px 2px;-moz-box-shadow:#B3B3B3 2px 2px 2px;box-shadow:#B3B3B3 2px 2px 2px;">
          <table width="100%" border="0" cellpadding="3" cellspacing="5">
            <tr>
              <td colspan="3" align="center" style="color:#ffffff; font-family:Georgia; font-size:19px;">Culture Test</td>
            </tr>
            <tr>
              <td align="center" style="font-size:60px;border-radius:26px;">&nbsp;</td>
              <td align="center" bgcolor="#FFFFFF" style="font-size:60px;border-radius:26px;"><?php echo $opd_a[10];?></td>
              <td align="center" style="font-size:60px;border-radius:26px;">&nbsp;</td>
            </tr>
            <tr>
              <td colspan="3" align="center" style="font-size:1px;padding:1px;">&nbsp;</td>
            </tr>
          </table>
        </div></td>
      </tr>
      <tr>
        <td width="25%" align="center" valign="top"><div style="-webkit-border-radius: 0px 26px 0px 0px;-moz-border-radius:0px 26px 0px 0px;border-radius: 26px 26px 26px 26px;background-color:#BCE292;-webkit-box-shadow: #B3B3B3 2px 2px 2px;-moz-box-shadow:#B3B3B3 2px 2px 2px;box-shadow:#B3B3B3 2px 2px 2px;">
          <table width="100%" border="0" cellpadding="3" cellspacing="5">
            <tr>
              <td colspan="3" align="center" style="color:#FFFFFF; font-family:Georgia; font-size:19px;"><span class="style7">X-Rays</span></td>
            </tr>
            <tr>
              <td align="center" style="font-size:60px;border-radius:26px;">&nbsp;</td>
              <td align="center" bgcolor="#FFFFFF" style="font-size:60px;border-radius:26px;"><?php echo $opd_a[6];?></td>
              <td align="center" style="font-size:60px;border-radius:26px;">&nbsp;</td>
            </tr>
            <tr>
              <td colspan="3" align="center" style="font-size:1px;padding:1px;">&nbsp;</td>
            </tr>
          </table>
        </div></td>
        <td align="center"><div style="-webkit-border-radius: 0px 26px 0px 0px;-moz-border-radius:0px 26px 0px 0px;border-radius: 26px 26px 26px 26px;background-color:#5C8AC2;-webkit-box-shadow: #B3B3B3 2px 2px 2px;-moz-box-shadow:#B3B3B3 2px 2px 2px;box-shadow:#B3B3B3 2px 2px 2px;">
            <table width="100%" border="0" cellpadding="3" cellspacing="5">
              <tr>
                <td colspan="3" align="center" style="color:#ffffff; font-family:Georgia; font-size:19px;"><span style="color:#FFFFFF; font-family:Georgia; font-size:19px;">Ultrasound Cases</span></td>
              </tr>
              <tr>
                <td align="center" style="font-size:60px;border-radius:26px;">&nbsp;</td>
                <td align="center" bgcolor="#FFFFFF" style="font-size:60px;border-radius:26px;"><?php echo $opd_a[6];?></td>
                <td align="center" style="font-size:60px;border-radius:26px;">&nbsp;</td>
              </tr>
              <tr>
              <td colspan="3" align="center" style="font-size:1px;padding:1px;">&nbsp;</td>
            </tr>
            </table>
        </div></td>
        <td align="center"><div style="-webkit-border-radius: 0px 26px 0px 0px;-moz-border-radius:0px 26px 0px 0px;border-radius: 26px 26px 26px 26px;background-color:#EC5B5B;-webkit-box-shadow: #B3B3B3 2px 2px 2px;-moz-box-shadow:#B3B3B3 2px 2px 2px;box-shadow:#B3B3B3 2px 2px 2px;">
            <table width="100%" border="0" cellpadding="3" cellspacing="5">
              <tr>
                <td colspan="3" align="center" style="color:#fff; font-family:Georgia; font-size:19px;"><span style="color:#FFFFFF; font-family:Georgia; font-size:19px;">CT Scan Cases</span></td>
              </tr>
              <tr>
                <td align="center" style="font-size:60px;border-radius:26px;">&nbsp;</td>
                <td align="center" bgcolor="#FFFFFF" style="font-size:60px;border-radius:26px;"><?php echo $opd_a[7];?></td>
                <td align="center" style="font-size:60px;border-radius:26px;">&nbsp;</td>
              </tr>
              <tr>
              <td colspan="3" align="center" style="font-size:1px;padding:1px;">&nbsp;</td>
            </tr>
            </table>
        </div></td>
        </tr>
	  
	  
    </table></td>
  </tr>
</table> 
<p align="center">&nbsp;</p>
</body>

</html>
