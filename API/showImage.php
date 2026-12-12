<?php
    include "../sensitiveData/conn.php";
    header("content-type: image/png");

    if(isset($_GET['fileId'])){
        $fileId = $_GET['fileId'];
    } else {
        http_response_code(400);
        die();
    }

    $sql = "SELECT * FROM filedatas WHERE id = $fileId AND contentType = 'image'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $file = $result->fetch_all(MYSQLI_ASSOC);
        echo file_get_contents($file[0]["fileURL"]);
    } else {
        http_response_code(404);
        die();
    }
?>