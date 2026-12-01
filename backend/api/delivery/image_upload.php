<?php
    include("importer.php");

    if(!empty($_POST["user_id"])){
        $user_id = $_POST["user_id"];
        $image = $_FILES['image'];

        $sql = "SELECT * FROM delivery_partner WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $type = Pathinfo($image['name'],PATHINFO_EXTENSION);

            $path = "Images/Delivery/$user_id.$type";
            $ImagePath = "../../controlpanel/$path";

            if(move_uploaded_file($image["tmp_name"], $ImagePath)){
                $sql = "UPDATE delivery_partner SET delivery_partner_image='$path' WHERE login_id='$user_id'";
                if($conn->query($sql) === TRUE){
                    http_response_code(200);
                    $output['status'] = 'success';
                    $output['message'] = 'Ok';
                }
            } else{
                http_response_code(200);
                $output['status'] = 'fail';
                $output['message'] = 'Image Upload Failed';
            }
        } else{
            http_response_code(403);
            $output['status'] = 'fail';
            $output['message'] = 'User not registered';
        }
    } else{
        http_response_code(400);
        $output['status'] = 'fail';
        $output['message'] = 'Bad Request';
    }

    echo json_encode($output);
?>