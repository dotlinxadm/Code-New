<?php
    include('../include/connection.php');
    include('../../api/fcm.php');
    ini_set('display_errors','on');
    
    if(!empty($_POST['shop_id']) && !empty($_POST['promotion_type'])){
        $shop_id = $_POST['shop_id'];
        $promotion_type = $_POST['promotion_type'];

        if($promotion_type == "Category"){
            ?>
                <select name="category" id="category" class="form-control">
                    <option value="" selected value disabled>Select Category</option>
            <?php
                    $sql = "SELECT * FROM category WHERE login_id='$shop_id'";
                    $result = $conn->query($sql);
                    while($row = $result->fetch_assoc()){
            ?>
                        <option value="<?php echo $row['category_id'];?>"><?php echo $row['category_name'];?></option>
            <?php
                    }
            ?>
                </select>
            <?php
        } else{
            ?>
                <select name="combo" id="combo" class="form-control">
                    <option value="" selected value disabled>Select Combo</option>
                <?php
                $sql = "SELECT * FROM combos WHERE login_id='$shop_id'";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()){
                    ?>
                        <option value="<?php echo $row['combo_name'];?>"><?php echo $row['combo_name'];?></option>
                    <?php
                }
                ?>
                </select>
            <?php
        }
        
    }
?>