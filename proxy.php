<?php
// proxy.php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents("php://input");

    // Correct API Endpoint
    $url = "http://impds.nic.in/impdsmobileapi/api/getrationcard";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $input);

    // Same headers as app
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json; charset=utf-8",
        "User-Agent: Dalvik/2.1.0 (Linux; U; Android 13; V2037 Build/TP1A.220624.014)",
        "Host: impds.nic.in",
        "Connection: Keep-Alive",
        "Accept-Encoding: gzip"
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        echo json_encode(["error" => $error]);
    } else {
        echo $response;
    }
} else {
    echo json_encode(["error" => "Invalid Request"]);
}
?>
