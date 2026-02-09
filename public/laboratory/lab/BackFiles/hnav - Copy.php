<?php require_once('Connections/smtlab_conn.php'); ?>
<?php
// *** Validate request to login to this site.
if (!isset($_SESSION)) {
  session_start();
}
// *** Validate request to login to this site.
 // Set timeout minutes


/*$timeout = 10;

$timeout = $timeout * 60; // Converts minutes to seconds
if (isset($_SESSION['start_time'])) {
    
	$elapsed_time = time() - $_SESSION['start_time'];

	if ($elapsed_time >= $timeout) {
        session_destroy();
       echo "<script>alert('Session Expired!!   Kindly Login Please'); window.location= 'index.php';</script>";
    }
}
$_SESSION['start_time'] = time();
*/

switch($_SESSION['MM_UserGroup'])
{
	case 1: 
		$usrGrp="1";	
	break;
	case 2: 
		$usrGrp="2";	
	break;
	case 3: 
		$usrGrp="3";
	break;
	case 4: 
		$usrGrp="4";	
	break;
	case 5: 
		$usrGrp="5";
	break;	
	case 6: 
		$usrGrp="6";
	break;
	default:
		die('This user group has no prviliages at this time');
}
?>

<table width="90%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td>
    <div id='cssmenu'>
<ul>
   <li class='active has-sub'><a href='home.php'><span>Home</span></a>
     <ul>
        <li><a href='index.php'><span>Log In</span></a></li>
        <li><a href='index.php?doLogout=true'><span>Logout</span></a> </li>
        <li class='last'><a href='frm_chpass.php'><span>Reset Password</span></a></li>
    </ul>
   </li>
<?php
if($usrGrp=="1" || $usrGrp=="2")
{
?>
   <li class='has-sub'><a href='frm_reg.php'><span>Registration / OPD</span></a>
      <ul>
         <li class='has-sub'><a href='frm_reg.php'><span>Patient Registration</span></a></li>
         <li><a href='frm_search.php'><span>Patient Search</span></a></li>
         <li><a href="frm_search_visit_datewise.php">Patient Search Visit Wise</a></li>
         <li><a href="frm_search_reg_datewise.php">Patient List Reg Wise</a></li>
         <li><a href="frm_search_reg_datewise_town.php">Patient Search Town Wise</a></li>
         <li class='has-sub'><a href='frm_visit_history.php'><span>Visit History</span><span style="font-size:9px;">&nbsp;&nbsp;>>></span></a>
         	<ul>
               <li><a href='frm_visit_history1.php'><span>1 Visit Only</span></a></li>
               <li><a href='frm_visit_history.php'><span>More than 1 Visit</span></a></li>
               <li class='last'><a href='frm_visit_search.php'><span>Visit History</span></a></li>			   
         	</ul>
         </li>
         <li class='has-sub'><a href='#'><span>Reports</span> <span style="font-size:9px;">&nbsp;&nbsp;>>></span></a>
            <ul>
               <li><a href='frm_howmanypnt_mnu.php'><span>How Many Patients</span></a></li>
               <li><a href="frm_department_wise_search.php">Department Wise Search</a></li>
               <li><a href="frm_department_wise_visit_search.php">Department Visit Search</a></li>
               <li><a href="frm_dept_town_wise_search.php">Dept Town Wise Search</a></li>
               <li><a href="frm_service_wise_search.php">Service Wise Search</a></li>
               <li><a href="frm_sms_wise_search.php">SMS Wise Search</a></li>
               <li><a href='rpt_doctor_list.php'><span>Doctors List</span></a></li>
               <li><a href="frm_variable.php">Variable Summary</a></li>
               <li class='last'><a href="frm_opd_next_visit.php">Next Visit</a></li>
               </ul>
         </li>
      </ul>
   </li>
<?php
}
?>
<?php
if($usrGrp=="1" || $usrGrp=="4")
{
?>
   <li class='has-sub'><a href='#'><span>Doctor's Area</span></a>
      <ul>
         <li><a href='rpt_patient_doc_list.php'><span>Patient List</span></a></li>
         <li><a href='rpt_patient_doc_search.php'><span>Patient Search</span></a></li>
         <li><a href="frm_diagnosis.php">New Diagnosis</a> </li>
         <li class='has-sub'><a href='frm_howmanypnt_mnu.php'><span>Reports</span> <span style="font-size:9px;">&nbsp;&nbsp;>>></span></a>
            <ul>
               <li><a href='frm_howmanypnt_mnu.php'><span>How Many Patients</span></a></li>
			   <li><a href="frm_patient_history.php"><span>Patient History</span></a> </li>
               <li><a href='frm_opd_history.php'><span>OPD History</span></a></li>
               <li><a href="frm_search_stats_datewise.php">OPD Stats</a></li>
               <li><a href="frm_diagnosis_report.php">Diagnosis Report</a></li>
               <li><a href="frm_department_wise_search.php">Department Wise Search</a></li>
               <li><a href="frm_service_wise_search.php">Service Wise Search</a></li>
               <li class='last'><a href='frm_lab_rev_flow.php'>Test Revenue Flow</a></li>
            </ul>
         </li>
      </ul>
   </li>
<?php
}
?>
<?php
if($usrGrp=="1" || $usrGrp=="2" || $usrGrp=="3")
{
?>
   <li class='has-sub'><a href='#'><span>Accounts</span></a>
      <ul>
         <li><a href='frm_accounts.php'><span>HMIS Daily Sheet</span></a></li>
         <li><a href="frm_search_accounts.php">Patient Search</a></li>
         <li><a href="frm_zakat_datewise.php">Zakat Patient Accounts</a></li>
               <li><a href="frm_zakat_expense.php">Zakat Expense</a> </li>
               <li><a href="frm_department_wise_search.php">Department Wise Search</a></li>
               <li><a href="frm_service_wise_search.php">Service Wise Search</a></li>         
         <li class='has-sub'><a href='#'><span>Pharmacy</span></a>
            <ul>
                 <li><a href='#'><span>Daily Sheet</span></a></li>
                 <li><a href='#'><span>Purchase Summary</span></a></li>                 
		         <li class='last'><a href='#'><span>Sale Summary</span></a></li>                 	
            </ul>
         </li>
		 <li class='has-sub'><a href='#'><span>DPR Reports</span> <span style="font-size:9px;">&nbsp;&nbsp;>>></span></a>
            <ul>
               <li><a href="frm_daily_progress_sheet.php">Daily Progress Sheet</a></li>
               <li><a href="frm_analysis_gender_source.php">Gender - Survey Wise</a> </li>
               <li class='last'><a href="frm_search_visit_datewise.php">Patient Visit Wise</a></li>
               </ul>
         </li>
         </ul>
   </li>
<?php
}
?>
<?php
if($usrGrp=="1" || $usrGrp=="5")
{
?>
   <li class='has-sub'><a href='lab.php'><span>Laboratory</span></a>
      <ul>
         <li><a href='lab.php'><span>Patient List</span></a></li>
         <li><a href='frm_test.php'><span>New Test</span></a></li>
         <li class='has-sub'><a href='rpt_test_list.php'><span>Reports</span> <span style="font-size:9px;">&nbsp;&nbsp;&gt;&gt;&gt;</span></a>
           <ul>
             <li><a href='rpt_test_list.php'><span>All Test List</span></a></li>
             <li><a href="frm_lab_test_search.php">Patient Test Search</a></li>
             <li><a href='frm_lab_flow.php'><span>Test Flow</span></a></li>
             <li class='last'><a href='frm_lab_rev_flow.php'><span>Test Revenue Flow</span></a></li>
           </ul>
         </li>
      </ul>
   </li>
<?php
}
?>
<?php
if($usrGrp=="1")
{
?>
   <li class='has-sub'><a href='#'><span>Admin</span></a>
      <ul>
         <li><a href='frm_backup.php'><span>Backup</span></a></li>
         <li><a href='frm_repair.php'><span>Repair</span></a></li>
         <li><a href='frm_procedure.php'><span>New Procedure</span></a></li>         
         <li><a href="frm_doctor.php">New Doctor</a></li>
         <li><a href="frm_department.php">New Department</a></li>
         <li><a href="frm_survey.php">New Survey</a></li>
         <li><a href="frm_source.php">New Source</a></li>
         <li><a href="frm_service.php">New Service</a></li>
         <li><a href="frm_occupation.php">New Occupation</a></li>
         <li><a href='frm_test.php'><span>New Test</span></a></li>
		 <li><a href="frm_diabetes_association.php">Diabetes Association</a></li>
		 <li class='has-sub'><a href='#'><span>DPR Reports</span> <span style="font-size:9px;">&nbsp;&nbsp;>>></span></a>
            <ul>
               <li><a href="frm_daily_progress_sheet.php">Daily Progress Sheet</a></li>
               <li><a href='frm_analysis_town.php'><span>Town Wise</span></a></li>
               <li><a href="frm_analysis_age.php">Age Wise</a></li>
               <li><a href="frm_analysis_gender.php">Gender Wise</a></li>
               <li><a href="frm_analysis_gender_nrml_zkt.php">Gender - Zakat Wise</a> </li>
               <li><a href="frm_analysis_gender_source.php">Gender - Survey Wise</a> </li>
               <li><a href="frm_analysis_reg_visit.php">Reg - Visit Wise</a></li>
               <li class='last'><a href="frm_analysis_revisit.php">Visit Source Wise</a></li>
            </ul>
         </li>
         <li class='last'><a href='frm_chpass.php'><span>Reset Password</span></a></li>
      </ul>
   </li>
<?php
}
?>
   <li class='last'><a href='index.php?doLogout=true'><b>Log-Out</b></a> </li>
</ul>

</div>
    </td>
  </tr>
</table>

