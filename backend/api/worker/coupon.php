<?php
    function getCoupon($conn,$row){
        $out = array();

        $coupon_id = $row['offer_id'];
        
        $out['coupon_id'] = (int)$coupon_id;
        $out['coupon_code'] = $row['offer_coupon_code'];
        $out['coupon_image'] = $row['image'];
        $out['minimum_ordering_amount'] = (int)$row['minimum_order_amount'];
        $out['percentage'] = (int)$row['percentage'];
        $out['maximum_discount_amount'] = (int)$row['maximum_discount_amount'];
        $out['flat_amount'] = (int)$row['flat_amount'];
        $out['delivery_charge'] = (int)$row['delivery_charge_status'];
        $out['terms'] = $row['terms'];
        if($row['delivery_charge_status']){
            $out['offer_coupon_description'] = 'Free delivery on order of above ₹'.$row['minimum_order_amount'];
        } else{
            if($row['flat_amount'] == 0)
            {
                $out['offer_coupon_description'] = (int)$row['percentage'].'% off upto ₹'.$row['maximum_discount_amount'].' on order of above ₹'.$row['minimum_order_amount'];
            }else{
                $out['offer_coupon_description'] = "₹".$row['flat_amount'].' off on order of above ₹'.$row['minimum_order_amount'];
            }
        }
        return $out;
    }
?>