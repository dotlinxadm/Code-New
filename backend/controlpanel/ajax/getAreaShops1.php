<?php
    include('../include/connection.php');

	$output = array();

    if(isset($_POST['area'])){
		$area_id = $_POST["area"];

?>
            <option value="" selected value disabled>Select Shops</option>
<?php
        $sql = "SELECT * FROM shop WHERE area_id='$area_id'";
        $result = $conn->query($sql);
        while($row = $result->fetch_assoc()){
            $login_id = $row['login_id'];

            $sql1 = "SELECT * FROM login WHERE login_id='$login_id'";
            $result1 = $conn->query($sql1);
            $row1 = $result1->fetch_assoc();

?>
            <option value="<?php echo $login_id;?>"><?php echo $row1['login_name'];?></option>
<?php
        }
    }
?>
