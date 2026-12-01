<?php
	ini_set('display_errors','off');
    include('../include/connection.php');

    if(!empty($_POST['shop_id'])){
        $shop_id = $_POST['shop_id'];
        
        $sql = "SELECT * FROM addon WHERE login_id='$shop_id'";
        $result = $conn->query($sql);
        while($row = $result->fetch_assoc()){
            ?>
                <option value="<?php echo $row['addon_id'];?>"><?php echo $row['addon_name'];?></option>
            <?php
        }
    }
?>