<?php
header("Content-Type: application/json");

if (!isset($_GET['title'])) {
    echo json_encode(["error" => "Please enter a movie title."]);
    exit;
}

$apiKey = "d2ff0bd8";
$title = urlencode($_GET['title']);

$url = "https://www.omdbapi.com/?t=$title&apikey=$apiKey";

$response = file_get_contents($url);
echo $response;
?>
