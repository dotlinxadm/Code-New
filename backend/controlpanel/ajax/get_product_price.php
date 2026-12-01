<?php
	ini_set('display_errors','off');
    include('../include/connection.php');

    if(!empty($_POST['variation_id'])){
        $variation_id = $_POST['variation_id'];
        $id = $_POST['id'];
        
        $sql = "SELECT * FROM product_variation WHERE product_variation_id='$variation_id'";
        $result = $conn->query($sql);
        while($row = $result->fetch_assoc()){
            ?>
                <input type="text" name="price[]" class="form-control" id="product_amt<?php echo $id;?>"  value="<?php echo $row['variation_selling_amt']; ?>" disabled>
                <input type="hidden" name="variation[]" class="form-control" id="variation<?php echo $id;?>"  value="<?php echo $row['product_variation_id']; ?>">
            <?php
        }
    }
?>