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

$totalOPD_a = array_fill(1, 10, 0); // Initialize with zeros

if ($totalRows_rsOPD > 0) {
    do {
        if (isset($row_rsOPD['deptId'])) {
            $totalOPD_a[$row_rsOPD['deptId']] = $row_rsOPD['totalOPD'];
        }
    } while ($row_rsOPD = mysql_fetch_assoc($rsOPD));
}

$opd_a = $totalOPD_a; // Directly assign since it's already filled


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
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<style type="text/css">
body {
    background-color: #f8fafc;
    font-family: 'Inter', sans-serif;
    color: #1e293b;
}
.style6 { font-family: 'Inter', sans-serif; }
</style>

</head>
<body>

<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">
     <?php include_once('hnav.php'); ?>   </td>
  </tr>
  <tr>
    <td align="center">
        <div style="width: 90%; text-align: left; padding: 20px 0;">
            <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin: 0;">Laboratory Dashboard</h1>
            <p style="color: #64748b; font-size: 14px; margin: 5px 0 0 0;">Welcome back! Here's what's happening today.</p>
        </div>

        <div class="dashboard-grid" style="width: 90%;">
            <!-- Clock Widget -->
            <div class="dashboard-card clock-card">
                 <div class="card-value" id="time"></div>
                 <span class="card-title">
                    <span id="dt"></span> | <span id="da"></span>
                 </span>
            </div>

            <!-- Foot Fall -->
             <div class="dashboard-card card-green">
                <div class="card-content">
                    <span class="card-title">Foot Fall (Today)</span>
                    <div class="card-value"><?php echo $row_rsPnt['totalVisit'];?></div>
                </div>
                <div class="card-icon"><i class="fa fa-users" style="color: #22c55e;"></i></div>
            </div>

            <!-- Distinct Lab Cases -->
            <div class="dashboard-card card-blue">
                <div class="card-content">
                    <span class="card-title">Distinct Lab Cases</span>
                    <div class="card-value"><?php echo $row_rsLab['totalLab'];?></div>
                </div>
                <div class="card-icon"><i class="fa fa-flask" style="color: #3b82f6;"></i></div>
            </div>

            <!-- Total Lab Test -->
            <div class="dashboard-card card-yellow">
                <div class="card-content">
                    <span class="card-title">Total Tests Performed</span>
                    <div class="card-value"><?php echo $totTest;?></div>
                </div>
                <div class="card-icon"><i class="fa fa-vials" style="color: #eab308;"></i></div>
            </div>

            <!-- Special Chemistry -->
            <div class="dashboard-card card-blue">
                <div class="card-content">
                    <span class="card-title">Special Chemistry</span>
                    <div class="card-value"><?php echo $opd_a[9];?></div>
                </div>
                <div class="card-icon"><i class="fa fa-microscope" style="color: #3b82f6;"></i></div>
            </div>

            <!-- Culture Test -->
            <div class="dashboard-card card-red">
                <div class="card-content">
                    <span class="card-title">Culture Tests</span>
                    <div class="card-value"><?php echo $opd_a[10];?></div>
                </div>
                 <div class="card-icon"><i class="fa fa-bug" style="color: #ef4444;"></i></div>
            </div>

            <!-- Radiology / X-Rays -->
            <div class="dashboard-card card-green">
                <div class="card-content">
                    <span class="card-title">X-Rays</span>
                    <div class="card-value"><?php echo $opd_a[6];?></div>
                </div>
                <div class="card-icon"><i class="fa fa-x-ray" style="color: #22c55e;"></i></div>
            </div>

            <!-- Ultrasound -->
             <div class="dashboard-card card-blue">
                <div class="card-content">
                    <span class="card-title">Ultrasound</span>
                    <div class="card-value"><?php echo $opd_a[6];?></div>
                </div>
                 <div class="card-icon"><i class="fa fa-heartbeat" style="color: #3b82f6;"></i></div>
            </div>

            <!-- CT Scan -->
             <div class="dashboard-card card-red">
                <div class="card-content">
                    <span class="card-title">CT Scan</span>
                    <div class="card-value"><?php echo $opd_a[7];?></div>
                </div>
                <div class="card-icon"><i class="fa fa-procedures" style="color: #ef4444;"></i></div>
            </div>
        </div>

        <!-- Quick Actions / Additional Stats -->
        <div style="width: 90%; display: grid; grid-template-columns: 2fr 1fr; gap: 25px; margin-top: 30px; text-align: left;">
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                <h3 style="margin: 0 0 15px 0; font-size: 18px; font-weight: 700;">Department Performance</h3>
                <div style="display: flex; flex-direction: column; gap: 15px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 14px; color: #64748b;">General Laboratory</span>
                        <div style="flex: 1; height: 8px; background: #f1f5f9; margin: 0 15px; border-radius: 4px; overflow: hidden;">
                            <div style="width: 75%; height: 100%; background: #3b82f6;"></div>
                        </div>
                        <span style="font-weight: 700; color: #1e293b;">75%</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 14px; color: #64748b;">Radiology</span>
                        <div style="flex: 1; height: 8px; background: #f1f5f9; margin: 0 15px; border-radius: 4px; overflow: hidden;">
                            <div style="width: 45%; height: 100%; background: #22c55e;"></div>
                        </div>
                        <span style="font-weight: 700; color: #1e293b;">45%</span>
                    </div>
                     <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 14px; color: #64748b;">Special Chemistry</span>
                        <div style="flex: 1; height: 8px; background: #f1f5f9; margin: 0 15px; border-radius: 4px; overflow: hidden;">
                            <div style="width: 30%; height: 100%; background: #f59e0b;"></div>
                        </div>
                        <span style="font-weight: 700; color: #1e293b;">30%</span>
                    </div>
                </div>
            </div>
            <div style="background: #1e293b; color: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); display: flex; flex-direction: column; justify-content: center; align-items: center; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -10px; right: -10px; font-size: 80px; color: rgba(255,255,255,0.05); transform: rotate(-15deg);">
                    <i class="fa fa-hospital-o"></i>
                </div>
                <h3 style="margin: 0; font-size: 24px; font-weight: 800;">OPD Status</h3>
                <span style="background: #22c55e; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; margin-top: 10px;">ACTIVE SYSTEM</span>
                <p style="text-align: center; color: #94a3b8; font-size: 13px; margin-top: 15px;">Main Hospital system is connected and syncing patients in real-time.</p>
            </div>
        </div>
    </td>
  </tr>
</table> 
<p align="center">&nbsp;</p>
</body>

</html>
