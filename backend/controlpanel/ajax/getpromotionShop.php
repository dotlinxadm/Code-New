<?php
    include('../include/connection.php');
    include('../../api/fcm.php');
    ini_set('display_errors','on');
    
    if(!empty($_POST['city_id']))
    {
        $city_id = $_POST['city_id'];
        $promotion_type = $_POST['promotion_type'];

        $table_name = $promotion_type;

        if($promotion_type == "Category" || $promotion_type == "Combo"){
            ?>
                <select name="shop_id" id="shop_id" class="form-control" onchange='getnotificationCategory(this.value, "<?php echo $table_name;?>")'>
                    <option value="" selected value disabled>Select Shop</option>
                    <?php
                        $sql = "SELECT * FROM shop WHERE city_id='$city_id' AND shop_status='1'";
                        $result = $conn->query($sql);
                        while($row = $result->fetch_assoc()){
                            $login_id = $row['login_id'];
                            $sql1 = "SELECT * FROM login WHERE login_id='$login_id'";
                            $result1 = $conn->query($sql1);
                            $row1 = $result1->fetch_assoc();
                            ?>
                                <option value="<?php echo $row['login_id'];?>"><?php echo $row1['login_name'];?></option>
                            <?php
                        }
                    ?>
                </select>
            <?php
        }else{
            ?>
                <select name="coupon_id" id="coupon_id" class="form-control">
                    <option value="" selected value disabled>Select Coupon</option>
                    <?php
                        $sql = "SELECT * FROM offer_details WHERE city_id='$city_id'";
                        $result = $conn->query($sql);
                        while($row = $result->fetch_assoc()){

                            $offer_id = $row['offer_id'];

                            $sql1 = "SELECT * FROM offer WHERE offer_id='$offer_id'";
                            $result1 = $conn->query($sql1);
                            $row1 = $result1->fetch_assoc();
                            ?>
                                <option value="<?php echo $row['offer_coupon_code'];?>"><?php echo $row1['offer_coupon_code'];?></option>
                            <?php
                        }
                    ?>
                </select>
            <?php
        }
    }
?>