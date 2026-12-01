<?php
    include('../include/connection.php');
    ini_set('display_errors','off');
    
    if(!empty($_POST['category_name'])){
        $category_name = $_POST['category_name'];
        $id = $_POST['id'];

        if($id != 0){
            $sql = "SELECT * FROM expense_category WHERE expense_category_name='$category_name' AND expense_category_id!='$id'";
        } else{
            $sql = "SELECT * FROM expense_category WHERE expense_category_name='$category_name'";
        }
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            echo 'true';
        }else{
            echo 'false';
        }
    }
?>