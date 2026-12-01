<?php
    include("importer.php");

    $sql = "SELECT * FROM app_control";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        $output['qr_link'] = $row['upi_qr_code'];
        $output['status'] = 'success';
        $output['message'] = 'Ok';
    } else{
        http_response_code(400);
        $output['status'] = 'fail';
        $output['message'] = 'Bad Request';
    }

    echo json_encode($output);
?>