<?php
$conn = new mysqli("localhost", "root", "", "hms");

if ($conn->connect_error) {
    die("DB Error");
}

$type = $_GET['type'] ?? '';

$map = [
    'pharmacy'     => ['table' => 'pharmacy_sales', 'date' => 'created_at'],
    'laboratory'   => ['table' => 'lab_tests', 'date' => 'created_at'],
    'echo'         => ['table' => 'events', 'date' => 'created_at'],
    'ctscan'       => ['table' => 'events', 'date' => 'created_at'],
    'xray'         => ['table' => 'xray_reports', 'date' => 'created_at'],
    'ot'           => ['table' => 'ot_operations', 'date' => 'created_at'],
    'mri'          => ['table' => 'events', 'date' => 'created_at'],
    'appointments' => ['table' => 'appointments', 'date' => 'created_at'],
    'patients'     => ['table' => 'patients', 'date' => 'created_at']
];

if (!isset($map[$type])) {
    echo json_encode([]);
    exit;
}

$t = $map[$type];

$sql = "SELECT {$t['date']} as date_val FROM {$t['table']} LIMIT 100";
$q = $conn->query($sql);

$events = [];

while($row = $q->fetch_assoc()) {
    $events[] = [
        "title" => strtoupper($type),
        "start" => $row['date_val']
    ];
}

echo json_encode($events);
