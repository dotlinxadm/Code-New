<?php
    include('../include/connection.php');
    
    if(!empty($_POST['coupon'])){
        $coupon = $_POST['coupon'];
        $id = $_POST['id'];

        if($id != ''){
            $sql = "SELECT * FROM offer WHERE offer_coupon='$coupon' AND offer_id!='$id'";
        } else{
            $sql = "SELECT * FROM offer WHERE offer_coupon='$coupon'";
        }
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            echo 'true';
        } else{
            echo 'false';
        }
    }
?>