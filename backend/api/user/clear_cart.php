<?php
include("import.php");

if (!empty($header['authorization'])) {
    $token = $header['authorization'];

    $responceData = checkAndGenerateToken($conn, $token);

    if ($responceData['status']) {
        $user_id = $responceData['user_id'];
        $responceToken = $responceData['token'];

        header('authorization: ' . $responceToken);

        $sql = "DELETE FROM cart WHERE user_id='$user_id'";
        if($conn->query($sql) === TRUE){
            http_response_code(200);
            $output['status'] = true;
            $output['message'] = 'Success';
        } else{
            http_response_code(500);
            $output['status'] = false;
            $output['message'] = 'Internal Server Error';
        }
    } else {
        http_response_code(401);
        $output['status'] = false;
    }
} else {
    http_response_code(401);
    $output['status'] = false;
}

echo json_encode($output);
