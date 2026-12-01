<?php
    include('../include/connection.php');
    include('../../api/fcm.php');
    ini_set('display_errors','on');
    
    if(!empty($_POST['product_id'])){
        $product_id = $_POST['product_id'];

        ?>
            <option value="" selected value disabled>Select Variation</option>
        <?php
        $sql = "SELECT * FROM product_variation WHERE product_id='$product_id'";
        $result = $conn->query($sql);
        while($row = $result->fetch_assoc()){
            $product_variation_unit_id = $row['product_variation_unit_id'];

            $sql1 = "SELECT * FROM unit WHERE unit_id='$product_variation_unit_id'";
            $result1 = $conn->query($sql1);
            $row1 = $result1->fetch_assoc();
            ?>
                <option value="<?php echo $row['product_variation_id'];?>"><?php echo $row['product_variation_name'].'-'.$row1['unit_name'];?></option>
            <?php
        }
    }
?>