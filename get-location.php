<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "mbsecureedge_user", "jREW}%T%JJ250=Z*", "mbsecureedge_db");

$type = $_GET['type'];

if ($type == "countries") {

    $result = $conn->query("SELECT id, name FROM main_countries ORDER BY name ASC");

    $data = [];
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
}

if ($type == "states") {

    $country_id = $_GET['country_id'];

    $result = $conn->query("SELECT id, name FROM main_states WHERE country_id = '$country_id'");

    $data = [];
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
}
?>