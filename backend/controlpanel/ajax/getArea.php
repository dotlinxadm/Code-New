<?php
    include('../include/connection.php');

	$output = array();

    if(isset($_POST['city_id'])){
		$city_id = $_POST["city_id"];

        ?>
            <!-- <optio selected disabled>Select Zone</option> -->
        <?php
        $sql = "SELECT * FROM area";
        $result = $conn->query($sql);
        while($row = $result->fetch_assoc()){
            $login_id = $row['login_id'];

            $sql1 = "SELECT * FROM login WHERE login_id='$login_id'";
            $result1 = $conn->query($sql1);
            $row1 = $result1->fetch_assoc();

            if($row1['city_id'] == $city_id){
                ?>
                    <option value="<?php echo $login_id;?>"><?php echo $row['area_name'];?></option>
                <?php
            }
        }
    }
?>