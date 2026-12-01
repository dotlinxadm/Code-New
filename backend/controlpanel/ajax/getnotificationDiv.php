<?php
    include('../include/connection.php');
    include('../../api/fcm.php');
    ini_set('display_errors','on');
    
    if(!empty($_POST['type'])){
        $city_id = $_POST['city_id'];
        
        switch ($_POST['type']) {
            case 'URL':
                ?>
                    <input type="text" name="image_url" id="image_url" placeholder="URL" class="form-control">
                <?php
                break;
            case 'Promotion':
                ?>
                    <select name="promotion_type" id="promotion_type" class="form-control" onchange="getNotificationShop(this.value)">
                        <option value="" selected value disabled>Select Promotion Type</option>
                        <option value="Category">Category</option>
                        <option value="Coupon">Coupon</option>
                        <option value="Combo">Combo</option>
                    </select>
                <?php
                break;
        }
    }
?>