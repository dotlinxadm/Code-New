<?php
    include('../include/connection.php');
    
    if(!empty($_POST['city_id'])){
        $city_id = $_POST['city_id'];
        $user_id = $_POST['user_id'];

        $sql1 = "SELECT area_id FROM user WHERE user_id='$user_id'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        $area_id = $row1['area_id'];

        $sql1 = "SELECT city_id FROM login WHERE login_id='$area_id'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        if($row1['city_id'] == $city_id){
            $output['status'] = 'success';
        }else{
            $output['status'] = 'failed';
        }
    }
    echo json_encode($output);
?>