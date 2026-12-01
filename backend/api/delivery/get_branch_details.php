<?php
    include("importer.php");

    if(!empty($data->city_id)){
        $city_id = $data->city_id;

        $sql = "SELECT * FROM shop WHERE city_id='$city_id'";
        $result = $conn->query($sql);
        $i = 0;
        while($row = $result->fetch_assoc()){
            $login_id = $row['login_id'];

            $sql1 = "SELECT * FROM login WHERE login_id='$login_id'";
            $result1 = $conn->query($sql1);
            $row1 = $result1->fetch_assoc();

            $output['responseData'][$i]['shop_id'] = $row['shop_id'];
            $output['responseData'][$i]['branch_name'] = $row1['login_name'];
            $output['responseData'][$i]['branch_address'] = $row['shop_address'];
            $output['responseData'][$i]['branch_phone'] = $row['login_phone_number'];
            $i++;
        }

        $output['status'] = "success";
        $output['message'] = "Branch Found";
    }

    echo json_encode($output);
?>