<?php
    include('../include/connection.php');

	$output = '';

    if(isset($_POST['selected'])){
		$city_id = join("','",$_POST["selected"]);

        $sql = "SELECT area.* FROM area JOIN login ON area.login_id = login.login_id WHERE login.city_id IN ('".$city_id."')";
        $result = $conn->query($sql);
        while($areaTable = $result->fetch_assoc()){
            $output .= '<option value="'.$areaTable["login_id"].'">'.$areaTable["area_name"].'</option>';
        }

        echo $output;
    }
?>