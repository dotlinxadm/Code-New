<?php
    ini_set('display_errors','off');
    include('../include/connection.php');
    
    if(!empty($_POST['name'])){
        $name = $_POST['name'];
        $id = $_POST['id'];
    
        if($id == '')
        {
            $sql = "SELECT * FROM stock_category WHERE category_name='$name'";
        }else{
            $sql = "SELECT * FROM stock_category WHERE category_name='$name' AND stock_category_id!='$id'";
        }
        $result = $conn->query($sql);
        if($result->num_rows > 0)
        {
            echo 'true';
        }else{
            echo 'false';
        }
    }
    if(!empty($_POST['stock_unit'])){
        $name = $_POST['stock_unit'];
        $id = $_POST['id'];
    
        if($id == '')
        {
            $sql = "SELECT * FROM stock_units WHERE stock_units_name='$name'";
        }else{
            $sql = "SELECT * FROM stock_units WHERE stock_units_name='$name' AND stock_units_id!='$id'";
        }
        $result = $conn->query($sql);
        if($result->num_rows > 0)
        {
            echo 'true';
        }else{
            echo 'false';
        }
    }

    if(!empty($_POST['unit_id'])){
        $unit_id = $_POST['unit_id'];
        $status = 0;

        $sql = "SELECT * FROM stock_units WHERE stock_units_id='$unit_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        if($row['unit_status'] == 0){
            $status = 1;
        }

        $sql = "UPDATE stock_units SET unit_status='$status' WHERE stock_units_id='$unit_id'";
        if($conn->query($sql) === TRUE){
            echo 'true';
        }else{
            echo $sql;
        }
    }

    if(!empty($_POST['stock_category_id'])){
        $stock_category_id = $_POST['stock_category_id'];
        $status = 0;

        $sql = "SELECT * FROM stock_category WHERE stock_category_id='$stock_category_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        if($row['stock_category_status'] == 0){
            $status = 1;
        }

        $sql = "UPDATE stock_category SET stock_category_status='$status' WHERE stock_category_id='$stock_category_id'";
        if($conn->query($sql) === TRUE){
            echo 'true';
        }else{
            echo $sql;
        }
    }
?>