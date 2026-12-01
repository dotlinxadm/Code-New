<?php
include("import.php");

if (!empty($header['authorization'])) {
    $token = $header['authorization'];

    $responceData = checkAndGenerateToken($conn, $token);

    if ($responceData['status']) {
        $user_id = $responceData['user_id'];
        $responceToken = $responceData['token'];

        header('authorization: ' . $responceToken);

        if (!empty($data->cart_id)) {
            $cart_id = $data->cart_id;

            $sql = "SELECT * FROM cart WHERE id='$cart_id'";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                $sql = "DELETE FROM cart WHERE id='$cart_id'";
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
                http_response_code(404);
                $output['status'] = false;
                $output['message'] = 'Item not found';
            }
        } else {
            $output['status'] = false;
            http_response_code(400);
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
