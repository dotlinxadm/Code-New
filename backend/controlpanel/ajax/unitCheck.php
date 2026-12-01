<?php
    include('../include/connection.php');
    
    if(!empty($_POST['unit'])){
        $unit = $_POST['unit'];
        $id = $_POST['unit_id'];

        if($id != 0){
            $sql = "SELECT * FROM unit WHERE unit_name='$unit' AND unit_id!='$id'";
        } else{
            $sql = "SELECT * FROM unit WHERE unit_name='$unit'";
        }
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            echo 'true';
        }
    }
?>