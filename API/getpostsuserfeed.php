<?php
    include "../sensitiveData/conn.php";
    header("content-type: application/json");

    if(isset($_GET['userId'])){
        $userId = $_GET['userId'];
    } else {
        http_response_code(400);
        die();
    }

    if(isset($_GET['query'])){
        $query = $_GET['query'];
    } else {
        http_response_code(400);
        die();
    }

    $sql = "Eu não sei falar inglessss";

    switch($query) {
        case "recommended":
            $sql = "SELECT posts.*, users.username, users.profilePic FROM posts INNER JOIN users ON users.id=posts.userId ORDER BY id DESC";
            break;

        default:
            $sql = "SELECT posts.*, users.username, users.profilePic FROM posts INNER JOIN users ON users.id=posts.userId WHERE title LIKE '%$query%' OR content LIKE '%$query%' ORDER BY id DESC";
            break;
    }

    $result = $conn->query($sql);

    if (isset($result->num_rows)) {
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
    } else {
        http_response_code(404);
        die();
    }
?>