<?php
    function orderPopupShop($conn, $order, $user, $paymentMode){
        $user_name = $user['user_name'];
        $user_phone_number = $user['user_phone_number'];
        $user_alternate_phone_number = $user['user_alternate_phone_number'];
        $user_email = $user['user_email'];

        echo '
            <a data-toggle="modal" data-target="#vieworder'.$order['order_id'].'" title="View Details">
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" width="24px" height="24px" preserveAspectRatio="xMidYMid meet" viewBox="0 0 1024 1024"><path d="M396 512a112 112 0 1 0 224 0a112 112 0 1 0-224 0zm546.2-25.8C847.4 286.5 704.1 186 512 186c-192.2 0-335.4 100.5-430.2 300.3a60.3 60.3 0 0 0 0 51.5C176.6 737.5 319.9 838 512 838c192.2 0 335.4-100.5 430.2-300.3c7.7-16.2 7.7-35 0-51.5zM508 688c-97.2 0-176-78.8-176-176s78.8-176 176-176s176 78.8 176 176s-78.8 176-176 176z" fill="currentColor"/></svg>
            </a>
            <div class="modal fade" id="vieworder'.$order['order_id'].'" tabindex="-1" role="dialog" aria-labelledby="addAdminTitle" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content" style="border: 1px solid #c3c314">
                    <div class="layout-px-spacing">
                        <div class="row layout-top-spacing">
                            <div class="faq p-1" style="width: 100%">
                                <div class="faq-layouting layout-spacing">
                                    <div class="fq-tab-section layout-top-spacing" style="margin-top: 0px !important">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h2 style="margin-bottom: 10px"><span style="font-size: 20px;color:black; font-weight:bold">'.$order['order_string'].'</span></h2>
                                                
                                                <div class="row mt-2">
                                                    <div class="col-lg-12">
                                                        <div class="accordion">
                                                            <div class="card">
                                                                <div class="card-header" id="fqheadingSix6">
                                                                    <div class="mb-0" aria-expanded="true">
                                                                        <span class="faq-q-title">Product Details</span>
                                                                    </div>
                                                                </div>
                                                                <div class="collapse show" aria-labelledby="fqheadingSix6" data-parent="#simple_faq1">
                                                                    <div class="card-body1">
                                                                        <div class="table-responsive">
                                                                            <table class="table table-bordered table-striped mb-0">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>Product</th>
                                                                                        <th>Qty</th>
                                                                                        <!-- <th>Total</th> -->
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>';
                                                                                    $id = $order['order_id'];

                                                                                    $sql1 = "SELECT * FROM order_detail WHERE order_id='$id'";
                                                                                    $result1 = $conn->query($sql1);
                                                                                    while($row1 = $result1->fetch_assoc()){

                                                                                        $variation_id = $row1['variation_id'];

                                                                                        $product_variation_unit_id = 0;
                                                                                        $product_variation_name = $unit_name = '';
                                                                                        $sql2 = "SELECT * FROM product_variation WHERE product_variation_id='$variation_id'";
                                                                                        $result2 = $conn->query($sql2);
                                                                                        while($row2 = $result2->fetch_assoc()){

                                                                                        $product_variation_unit_id = $row2['product_variation_unit_id'];
                                                                                        $product_variation_name = $row2['product_variation_name'];
                                                                                        }

                                                                                        $sql3 = "SELECT * FROM unit WHERE unit_id='$product_variation_unit_id'";
                                                                                        $result3 = $conn->query($sql3);
                                                                                        while($row3 = $result3->fetch_assoc()){

                                                                                        $unit_name = $row3['unit_name'];
                                                                                        }
                                                                                        echo '
                                                                                            <tr>
                                                                                            <td>'.$row1['name']. ' ('.$product_variation_name.' '.$unit_name. ')'.'</td>
                                                                                                <td>'.$row1['quantity'].'</td>
                                                                                            </tr>
                                                                                        ';
                                                                                    }
                                                                                        echo '
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        ';
    }
?>