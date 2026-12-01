<?php
	ini_set('display_errors','off');
    include('../include/connection.php');

    if(!empty($_POST['product_id'])){
        $product_id = $_POST['product_id'];

        ?>
            <option selected value>Select Variation</option>
        <?php

        $sql = "SELECT * FROM product_variation WHERE product_id='$product_id'";
        $result = $conn->query($sql);
        while($row = $result->fetch_assoc()){
            ?>
                <option value="<?php echo $row['product_variation_id'];?>"><?php echo $row['product_variation_name'];?></option>
            <?php
        }
    }
?>