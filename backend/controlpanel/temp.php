<?php
    include('include/connection.php');

    $sql = "SELECT login_id,city_id FROM shop";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        $city_id = $row['city_id'];
        $login_id = $row['login_id'];

        $sql1 = "UPDATE login SET city_id='$city_id' WHERE login_id='$login_id'";
        if($conn->query($sql1)==TRUE){
            header("Location: temp.php?msg=$sql1");
        }
    }

?>