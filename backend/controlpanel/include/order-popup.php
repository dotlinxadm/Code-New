<?php
    function orderPopup($conn, $order, $user, $paymentMode){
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
                                                <div class="row" >';
                                                $shop_id = $order['shop_id'];
                                                $sql3 = "SELECT * FROM shop WHERE login_id='$shop_id'";
                                                $result3 = $conn->query($sql3);
                                                $shopTable = $result3->fetch_assoc();
                                                    $shop_address = $shopTable["shop_address"];
                                                    $sql4 = "SELECT * FROM login WHERE login_id='$shop_id'";
                                                    $result4 = $conn->query($sql4);
                                                    $loginTable = $result4->fetch_assoc();
                                                        $loginName = $loginTable["login_name"];
                                                        $shop_num = $loginTable["login_phone_number"];
                                                    $delivery_partner = $order['delivery_partner_id'];
                                                    $sql5 = "SELECT * FROM delivery_partner WHERE login_id='$delivery_partner'";
                                                    $result5 = $conn->query($sql5);
                                                    $delivery_partnerTable = $result5->fetch_assoc();
                                                    $delivery_partner_name = $delivery_partnerTable['delivery_partner_name'];
                                                    $delivery_partner_alternate_mobile = $delivery_partnerTable['delivery_partner_alternate_mobile'];
                                                        $sql6 = "SELECT * FROM login WHERE login_id='$delivery_partner'";
                                                        $result6 = $conn->query($sql6);
                                                        $loginTable1 = $result6->fetch_assoc();
                                                        $delivery_partner_number = $loginTable1["login_phone_number"];
                                                            
                                                echo '<div class="col-sm-12" style="text-align:left">
                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <span style="color:black; font-weight:bold">DE DETAILS : </span>
                                                                <span style="color:black;">'.$delivery_partner_name.'</span><br>
                                                                <span style="white-space: break-spaces; color:black; font-weight:bold">Phone Number : '.$delivery_partner_number.'</span> <br>
                                                                <span style="white-space: break-spaces; color:black; font-weight:bold">Alt Phone Number : '.$delivery_partner_alternate_mobile.'</span>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <span style="color:black; font-weight:bold">SHOP DETAILS : </span> <br> 
                                                                <p style="white-space: break-spaces; color:black;">'.$loginName.'  '.$shop_num.'</p>
                                                                <p style="white-space: break-spaces; color:black;">'.$shop_address .'</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-lg-12">
                                                        <div class="accordion">
                                                            <div class="card">
                                                                <div class="card-header" id="fqheadingSix6">
                                                                    <div class="mb-0" aria-expanded="true">
                                                                        <span class="faq-q-title" style="color:red; font-weight:bold">ORDER DETAILS</span>
                                                                    </div>
                                                                </div>
                                                                <div class="collapse show" aria-labelledby="fqheadingSix6" data-parent="#simple_faq1">
                                                                    <div class="card-body1">
                                                                        <div class="row">
                                                                            <div class="table-responsive">
                                                                                <table class="table table-bordered table-striped mb-0 table-popup" >
                                                                                        <tr>';
                                                                                         $delivery_type = $order['delivery_type'];
                                                                                         $type = "";
                                                                                            if($order['order_type'] == 0){
                                                                                                if($delivery_type == 1){
                                                                                                    $type = "Self Pickup";
                                                                                                }elseif($delivery_type == 2){
                                                                                                    $type = "Preorder";
                                                                                                }else{
                                                                                                    $type = "Normal Order";
                                                                                                }
                                                                                            }else{
                                                                                                if($delivery_type == 0){
                                                                                                    $type = "Single Order";
                                                                                                }else{
                                                                                                    $type = "Batch  Order";
                                                                                                }
                                                                                            }
                                                                                            echo '<th class="text-center">Delivery Type</th>
                                                                                            <td class="text-center">'. $type .'</td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <th class="text-center">Payment Mode</th>
                                                                                            <td class="text-center">'.$paymentMode['payment_mode_name'].'</td>
                                                                                        </tr>
                                                                                </table>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div><br>
                                                <h6 style="color:black;">CUSTOMER DETAILS </h6>
                                                <div class="col-sm-12" style="text-align:left">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <span style="color:black;">USER NAME : '.$user_name.'</span><br>
                                                            <span style="color:black;">PHONE NUMBER : '.$user_phone_number.'</span><br>
                                                            <span style="color:black;">EMAIL : '.$user_email.'</span>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <span style="color:black;">BOOKING DATE : '.date('d-m-Y', strtotime($order['order_date'])).'</span><br>
                                                            <span style="color:black;">TIME : '.date('h:i A', strtotime($order['order_time'])).'</span>
                                                        </div>
                                                    </div>
                                                </div><br>
                                                <div class="row mt-2">
                                                    <div class="col-lg-12">
                                                        <h6 style="color:black; text-align:left">Items : </h6>
                                                        <div class="row">';
                                                                $id = $order['order_id'];
                                                                $totalAmount = 0;
                                                                $price = 0;
                                                                $packing_charge = 0;
                                                                $tip_amount = 0;
                                                                $addon_total = 0;
                                                                $offer_amount = 0;

                                                                $sql1 = "SELECT * FROM order_detail WHERE order_id='$id'";
                                                                $result1 = $conn->query($sql1);

                                                                $delivery_charge = $order['delivery_charge'];
                                                                $peak_charge = $order['peak_charge'];
                                                                $packing_charge = $order['packing_charge'];
                                                                $tax_amount = $order['tax_amount'];
                                                                $tip_amount = $order['tip_amount'];
                                                                $addon_total = $order['addon_total'];
                                                                $offer_amount = $order['offer_amount'];

                                                                while($row1 = $result1->fetch_assoc()){
                                                                    $Price = $row1['quantity']*$row1['product_price'];

                                                                    $price += $Price;
                                                                echo '
                                                                    <div class="col-sm-8" style="color:red;">'.$row1['name']. ' ('.$row1['product_variation_name'].' )</div>
                                                                    <div class="col-sm-2" style="color:red;">'. $row1['quantity'].'*'.$row1['product_price'].'</div>
                                                                    <div class="col-sm-2" style="color:red;"> ₹ '.$Price.'</div>
                                                                ';
                                                            }
                                                            $totalAmount += $price + $delivery_charge + $peak_charge + $packing_charge + $tax_amount + $tip_amount + $addon_total - $offer_amount;
                                                            echo '
                                                            <div class="col-sm-4">
                                                                <span style="color:black;">ITEM TOTAL : </span>
                                                            </div>
                                                            <div class="col-sm-6"></div>
                                                            <div class="col-sm-2">
                                                                <p>'.$price.'</p>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                <span style="color:black;">TAXES & CHARGES : </span>
                                                            </div>
                                                            <div class="col-sm-6"></div>
                                                            <div class="col-sm-2">'. ( $packing_charge + $tax_amount + $tip_amount) .'</div>
                                                            <div class="col-sm-4"><span style="color:black;">DELIVERY CHARGE : </span></div>
                                                            <div class="col-sm-6"></div>
                                                            <div class="col-sm-2">'.$delivery_charge.'</div>
                                                            <div class="col-sm-4"><span style="color:black;">PEAK CHARGE : </span></div>
                                                            <div class="col-sm-6"></div>
                                                            <div class="col-sm-2">'.$peak_charge.'</div>
                                                            <div class="col-sm-4"><span style="color:black;">ADDON CHARGE : </span></div>
                                                            <div class="col-sm-6"></div>
                                                            <div class="col-sm-2">'.$addon_total.'</div>
                                                            <div class="col-sm-4"><span style="color:black;">OFFER AMOUNT : </span></div>
                                                            <div class="col-sm-6"></div>
                                                            <div class="col-sm-2"> -'.$offer_amount.'</div>
                                                            <br>
                                                            <div class="col-sm-4"><span style="color:black;">GRAND TOTAL : </span></div>
                                                            <div class="col-sm-6"></div>
                                                            <div class="col-sm-2" style="color:black; font-weight:bold;"> ₹ '.$totalAmount.'</div>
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