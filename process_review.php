<?php
session_start();
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

//critic or audience
$type = $_REQUEST['type']; 
$action = $_REQUEST['action'];

$movie_id = intval($_REQUEST['movie_id']);

if ($action == "add") {
    if ($type == "critic") {
        $stmt = $conn->prepare("INSERT INTO top_critic_reviews (movie_id, critic_name, editorial_company, review_text, review_link) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $movie_id, $_POST['critic_name'], $_POST['editorial_company'], $_POST['review_text'], $_POST['review_link']);
    } else {
        $stmt = $conn->prepare("INSERT INTO audience_reviews (movie_id, audience_name, rating, review_text) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isis", $movie_id, $_POST['audience_name'], $_POST['rating'], $_POST['review_text']);
    }
    $stmt->execute();
    $stmt->close();
} elseif ($action == "delete") {
    $id = intval($_GET['id']);
    if ($type == "critic") {
        $stmt = $conn->prepare("DELETE FROM top_critic_reviews WHERE id=?");
    } else {
        $stmt = $conn->prepare("DELETE FROM audience_reviews WHERE id=?");
    }
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
} elseif ($action == "edit") {
    $id = intval($_POST['id']);
    if ($type == "critic") {
        $stmt = $conn->prepare("UPDATE top_critic_reviews SET critic_name=?, editorial_company=?, review_text=?, review_link=? WHERE id=?");
        $stmt->bind_param("ssssi", $_POST['critic_name'], $_POST['editorial_company'], $_POST['review_text'], $_POST['review_link'], $id);
    } else {
        $stmt = $conn->prepare("UPDATE audience_reviews SET audience_name=?, rating=?, review_text=? WHERE id=?");
        $stmt->bind_param("sisi", $_POST['audience_name'], $_POST['rating'], $_POST['review_text'], $id);
    }
    $stmt->execute();
    $stmt->close();
}


// Redirect back to admin page for the movie
header("Location: admin.php?movie_id=$movie_id");
exit();
?>