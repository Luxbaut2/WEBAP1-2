<?php
header("Content-Type: application/json");

if (isset($_GET["number"])) {
    $number = parseint($_GET["number"];
    $output = [];
    )
    for ($i = 1; $i <= $number; $i++) {
        $output[] = $i;
    }

    echo json_encode($output);
} else {
    http_response_code(400);
    echo json_encode(["error" => "Missing 'number' parameter"]);
}
?>