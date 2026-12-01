<?php
    include('../include/connection.php');
    ini_set('display_errors','off');
    
    if(!empty($_POST['product_id'])){
        $product_id = $_POST['product_id'];

        $sql = "SELECT * FROM product WHERE product_id='$product_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        if($row['product_offer'] == 0){
?>
            <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                <input type="checkbox" id="O<?php echo $product_id ?>" data-toggle="modal" data-target="#offer<?php echo $product_id ?>" onclick="function c(e){e.preventDefault()}">
                    <div class="modal fade" id="offer<?php echo $product_id ?>" tabindex="-1" role="dialog" aria-labelledby="addoffer" style="display: none;" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addoffer">Percentage</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <label class="float-left" for="per<?php echo $product_id ?>">Percentage</label>
                                    <input style="display: block" min="1" type="number" id="per<?php echo $product_id ?>" class="form-control" value="<?php echo $row['product_percentage'] ?>">
                                </div>
                                <div class="modal-footer">
                                    <button class="btn" data-dismiss="modal" id="closeModal<?php echo $product_id ?>"> No</button>
                                    <button class="btn btn-primary" onclick="return productOffer(<?php echo $product_id ?>,1)">Add</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <span class="slider round"></span>
                </label>
<?php
        } else{
?>
            <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                <input type="checkbox" id="O<?php echo $product_id ?>" checked onclick="return productOffer(<?php echo $product_id ?>,0)">
                <span class="slider round"></span>
            </label>
<?php
        }
    }
?>