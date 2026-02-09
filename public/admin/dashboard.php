<?php
require_once __DIR__ . '/../../functions/auth.php';
require_login();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <title>HMS Admin Dashboard</title>

  <!-- Bootstrap / Icons -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.css" rel="stylesheet" />

  <style>
    body { background:#f5f7fa; }
    .sidebar { height:100vh; background:#fff; border-right:1px solid #e6e9ee; position:fixed; width:220px; }
    .brand { background:#009688; color:#fff; padding:12px 20px; font-weight:700 }
    main { margin-left:220px; }

    .card-stat {
      color:#fff;
      padding:20px;
      border-radius:6px;
      font-weight:bold;
      text-align:center;
      cursor:pointer;
    }

    .stat-1 { background:#1abc9c }
    .stat-2 { background:#e91e63 }
    .stat-3 { background:#03a9f4 }
    .stat-4 { background:#ff7043 }

    .sidebar .nav-link { color:#333 }

    .calendar-card {
      background:#fff;
      border-radius:6px;
      padding:12px;
      margin-top:10px;
    }

    #calendar {
      max-width:700px;
      margin:auto;
      font-size:12px;
    }
  </style>
</head>

<body>

<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <!-- Sidebar -->
    <?php include __DIR__ . '/sidebar.php'; ?>

    <!-- Main -->
    <main class="col p-4">

      <div class="d-flex justify-content-between mb-3">
        <h4>Welcome, <?php echo $_SESSION['username'] ?? 'Admin'; ?></h4>
      </div>

      <!-- Stats Cards -->
      <div class="row mb-3">

        <div class="col-md-3 mb-2">
          <div class="card-stat stat-1 stat-box" data-type="pharmacy">Pharmacy</div>
        </div>

        <!-- Removed Patients Card -->

        <div class="col-md-3 mb-2">
          <div class="card-stat stat-3 stat-box" data-type="laboratory">Laboratory</div>
        </div>

        <!-- Removed Modules Cards -->

        <!-- Removed Appointments Card -->

      </div>

      <!-- Calendar -->
      <div class="calendar-card">
        <div id="calendar"></div>
      </div>

    </main>
  </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js"></script>

<script>
let currentType = "pharmacy";

$(function(){
  $('#calendar').fullCalendar({
    height: 420,
    events: []
  });

  $('.stat-box').on('click', function(){
    let type = $(this).data('type');
    currentType = type;
    loadCalendarData(type);
  });

  loadCalendarData(currentType);
});

function loadCalendarData(type) {

  let events = [];
  let today = moment().format("YYYY-MM-DD");

  if(type === "pharmacy") {
    events.push({ title: 'Sales: 25', start: today });
  }
  // Removed JS events for Patients
  if(type === "laboratory") {
    events.push({ title: 'Lab Tests: 8', start: today });
  }
  // Removed JS events for Echo, CT, XRay, OT, MRI
  // Removed JS events for Appointments

  $('#calendar').fullCalendar('removeEvents');
  $('#calendar').fullCalendar('addEventSource', events);
}
</script>

</body>
</html>
