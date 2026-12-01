<?php
    function getCategory($conn,$category_id){
        $out = array();

        $sql = "SELECT category_id,category_name,category_image,category_status FROM category WHERE category_id='$category_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $sql1 = "SELECT COUNT(*) as count FROM product WHERE category_id='$category_id' AND product_status=1";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        $out['category_id'] = (int)$row['category_id'];
        $out['category_name'] = $row['category_name'];
        $out['category_image'] = $row['category_image'];
        $out['category_status'] = (int)$row['category_status'];
        $out['product_count'] = (int)$row1['count'];

        return $out;
    }
?>