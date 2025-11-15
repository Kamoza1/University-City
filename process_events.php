<?php
require_once "includes/config.inc.php";
header('Content-Type: application/json; charset=utf-8');

if ($conn->connect_error) {
    die(json_encode(['error' => $conn->connect_error]));
}

$result = $conn->query("SELECT * FROM events");
$events = [];
while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}

// Use Arabic alphabet
$alphabet = ['أ', 'ب', 'ت', 'ث', 'ج', 'ح', 'خ', 'د', 'ذ', 'ر', 'ز', 'س', 'ش', 'ص', 'ض', 'ط', 'ظ', 'ع', 'غ', 'ف', 'ق', 'ك', 'ل', 'م', 'ن', 'هـ', 'و', 'ي'];
$alphabet_length = count($alphabet);

foreach ($events as &$event) {
    // Set start and end date to current year
    $current_year = date('Y');
    $event_start_date = new DateTime($event['start_date']);
    $event_end_date = new DateTime($event['end_date']);

    // Update start and end date to current year
    $event_start_date->setDate($current_year, $event_start_date->format('m'), $event_start_date->format('d'));
    $event_end_date->setDate($current_year, $event_end_date->format('m'), $event_end_date->format('d'));

    $start_date = $event_start_date;
    $end_date = $event_end_date;
    $interval = $start_date->diff($end_date);
    $total_days = $interval->days + 1; // Including both start and end dates
    $days_per_letter = ceil($total_days / $alphabet_length);

    $event['letter_intervals'] = [];
    $current_date = clone $start_date;

    for ($i = 0; $i < $alphabet_length; $i++) {
        $letter_start_date = clone $current_date;
        $current_date->modify("+$days_per_letter days");

        if ($current_date > $end_date) {
            $current_date = $end_date;
        }

        $letter_end_date = clone $current_date;
        $event['letter_intervals'][$alphabet[$i]] = [
            'start_date' => $letter_start_date->format('d/m/Y'),
            'end_date' => $letter_end_date->format('d/m/Y'),
        ];

        $current_date->modify('+1 day');
        if ($current_date > $end_date) {
            break;
        }
    }
}

echo json_encode($events, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

$conn->close();
?>

