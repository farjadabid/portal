<? global $config;
//$discount_base = discount_value( $admin_order_detail[ 'order_discount' ] , $order_detail[ 'order_discount_type' ] , $order_detail[ 'order_total' ] );
//$discount = discount_text( $order_detail[ 'order_discount' ] , $order_detail[ 'order_discount_type' ] , $order_detail[ 'order_currency' ] , $order_detail[ 'order_currency_rate' ] ,false ) ;
//debug($order_detail,1);
?>
<style>
     .btn-sub {
    font-weight: 700;
    float: left;
    margin-top: 20px;
    margin-left: 400px;
    background: #000;
    color: #fff;
    padding: 9px;
    font-size: 17px;
}

td,th{
    text-align:center !important;
}

</style>

    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-shopping-cart"></i>
                <strong>Order #<?= $admin_order_detail['admin_order_id'] ?> </strong>
                <small> / <?= date("Y-m-d", strtotime($admin_order_detail['admin_order_createdon'])) ?></small>
            </div>
            <div class="tools">
                <a href="javascript:;" class="collapse">
                </a>
                <a href="javascript:;" class="reload">
                </a>
            </div>
        </div>

        <div class="portlet-body form">
            <!-- BEGIN FORM-->
            <div class="invoice" style="padding: 20px;">
                <div class="row invoice-logo">
                    <div class="col-xs-6 invoice-logo-space">
                        <a href="<?= $config['base_url'] ?>admin">
                            <img style="height:60px" src="<?= get_image($this->layout_data['logo'][0]['logo_image_path'], $this->layout_data['logo'][0]['logo_image']) ?>"
                                 alt="logo" class="main-tem-logo"/>
                        </a>
                    </div>
                             
                    <!--<div class="col-xs-6">-->
				<!--<p>-->
				<!--	 admin_order #<?=$admin_order_detail[ 'admin_order_id' ] ?> <span class="muted">-->
				<!--	On: <?=date("Y-m-d",strtotime($admin_order_detail[ 'admin_order_createdon' ])) ?> </span>-->
				<!--</p>-->
			<!--</div>-->
			    <!--<?php if($admin_order_detail['admin_order_payment_status']==1){?>-->
       <!--             <form method="post" action="<?=$config['base_url']?>admin/admin_order/update_dispatch/?id=<?php echo $admin_order_detail['admin_order_id']?>&st_type=<?php echo $admin_order_detail['admin_order_dispatch_status']?>">-->
       <!--             <?php if($admin_order_detail['admin_order_dispatch_status']==1){?>-->
       <!--                 <input class="btn-sub" type="submit" style="float:left; margin-top:20px;margin-left: 400px;" name="submit" Value="Undispatch admin_order">-->
       <!--             <?php } else {?>-->
       <!--                 <input class="btn-sub" type="submit" style="float:left; margin-top:20px;margin-left: 400px;" name="submit" Value="Dispatch admin_order">-->
       <!--             <?php } ?>            -->
       <!--             </form>-->
       <!--             <?php } ?>  -->
                </div>
                <hr>
                <div class="row">
                    <!--<div class="col-xs-4">-->
                    <!--    <h3><strong>Info:</strong></h3>-->
                    <!--    <ul class="list-unstyled">-->
                    <!--        <li><strong> Address: </strong><?= $admin_order_detail['admin_order_address1']; ?> </li>-->
                    <!--        <li><strong> City: </strong><?= $admin_order_detail['admin_order_city']; ?> </li>-->
                    <!--        <li><strong> Zip: </strong><?= $admin_order_detail['admin_order_zip']; ?> </li>-->
                    <!--        <li><strong> Country: </strong><?= $admin_order_detail['admin_order_country']; ?> </li>-->
                    <!--        <?php if(!empty($admin_order_detail['admin_order_tracking_number'])){  ?>-->
                    <!--        <li><strong> Tracking Number: </strong><?=$admin_order_detail['admin_order_tracking_number'];?> </li>-->
                    <!--        <?php } ?>-->
                    <!--    </ul>-->
                    <!--</div>-->
                    <div class="col-xs-4">
                        <h3><strong>Billing Address:</strong></h3>
                        <ul class="list-unstyled">
                            <li><strong> First Name: </strong><?= $admin_order_detail['admin_order_billing_firstname']; ?> </li>
                            <li><strong> Last Name: </strong><?= $admin_order_detail['admin_order_billing_lastname']; ?></li>
                            <li><strong> Email: </strong><?= $admin_order_detail['admin_order_billing_email']; ?> </li>
                            <li><strong> Phone: </strong><?= $admin_order_detail['admin_order_billing_phone']; ?> </li>
                            <li><strong> Address: </strong><?= $admin_order_detail['admin_order_billing_address']; ?> </li>
                            <li><strong> City: </strong><?= $admin_order_detail['admin_order_billing_city']; ?> </li>
                            <!--<li><strong> State: </strong><?= $admin_order_detail['admin_order_billing_state']; ?> </li>-->
                            <li><strong> Zip: </strong><?= $admin_order_detail['admin_order_billing_zip']; ?> </li>
                            <li><strong> Country: </strong><?= $admin_order_detail['admin_order_billing_country']; ?> </li>
                        </ul>
                    </div>
                    <div class="col-xs-4">
                        <h3><strong>Shipping Address:</strong></h3>
                        <ul class="list-unstyled">
                            <li><strong> First Name: </strong><?= $admin_order_detail['admin_order_shipping_firstname']; ?> </li>
                            <li><strong> Last Name: </strong><?= $admin_order_detail['admin_order_shipping_lastname']; ?></li>
                            <li><strong> Email: </strong><?= $admin_order_detail['admin_order_shipping_email']; ?> </li>
                            <li><strong> Phone: </strong><?= $admin_order_detail['admin_order_shipping_phone']; ?> </li>
                            <li><strong> Address: </strong><?= $admin_order_detail['admin_order_shipping_address1']; ?> </li>
                            <li><strong> City: </strong><?= $admin_order_detail['admin_order_shipping_city']; ?> </li>
                            <!--<li><strong> State: </strong><?= $admin_order_detail['admin_order_shipping_state']; ?> </li>-->
                            <li><strong> Zip: </strong><?= $admin_order_detail['admin_order_shipping_zip']; ?> </li>
                            <li><strong> Country: </strong><?= $admin_order_detail['admin_order_shipping_country']; ?> </li>
                            <li><strong> Shipping Company/Type: </strong><?= $admin_order_detail['admin_order_shipping']; ?> </li>
                        </ul>
                    </div>
                    <!--<div class="col-xs-4">-->
                    <!--    <h3><strong>Billing Info:</strong></h3>-->
                    <!--    <ul class="list-unstyled">-->
                    <!--        <li><strong> First Name: </strong><?= $admin_order_detail['admin_order_firstname']; ?> </li>-->
                    <!--        <li><strong> Last Name: </strong><?= $admin_order_detail['admin_order_firstname']; ?></li>-->
                    <!--        <li><strong> Email: </strong><?= $admin_order_detail['admin_order_email']; ?> </li>-->
                    <!--        <li><strong> Phone: </strong><?= $admin_order_detail['admin_order_phone']; ?> </li>-->
                            
                    <!--    </ul>-->
                    <!--</div>-->
                    <div class="col-xs-4">
                        <h3><strong>Order Info:</strong></h3>

                        <ul class="list-unstyled">

                            <li><strong>Checkout
                                Status: </strong><span class='label label-order-<?if($admin_order_detail['admin_order_status']== 1) {echo "place";}else{echo "completed";}?>'><?if($admin_order_detail['admin_order_status']== 1) {echo "Checkout Required";}else{echo "Checkout completed";}?></span> 
                            </li>
                            <li><strong>Total Quantity:</strong> <?= $total_quantity ?>  </li>
                            <li><strong>Total Amount:</strong>
                                <?= price($admin_order_detail['admin_order_amount']) ?></li>
                            <li><strong>Checkout Link:</strong> <a target="_blank" href="<?= $admin_order_detail['admin_order_link']; ?>"><?= $admin_order_detail['admin_order_link']; ?></a></li>
                            

                        </ul>
                    </div>

                </div>

                <!-- Adshare info start -->
                <!--<div class="row">
            <div class="col-xs-6">
                <h3><strong>Adshare Info : </strong></h3>
                <ul class="list-unstyled">
                    <li><strong> Campaign Name: </strong><? /*=$ashare_detail[ 'adshare_name' ];*/ ?> </li>
                    <li><strong> Product Name: </strong><? /*=$ashare_detail[ 'product_name' ];*/ ?> </li>
                    <?php
                /*                    if(isset($ashare_detail[ 'size_name' ])){*/ ?>
                        <li><strong>Size: </strong><? /*=$ashare_detail[ 'size_name' ];*/ ?> </li>
                    <?php /*}
                    if(isset($ashare_detail[ 'quantity_qty' ])){*/ ?>
                        <li><strong>Quantity: </strong><? /*=$ashare_detail[ 'quantity_qty' ];*/ ?></li>
                    <?php /*}
                    if(isset($ashare_detail[ 'print_side_name' ])){*/ ?>
                        <li><strong>Print Speed: </strong><? /*=$ashare_detail[ 'print_side_name' ];*/ ?> </li>
                    <?php /*}
                    if(isset($ashare_detail[ 'paper_finish_name' ])){*/ ?>
                        <li><strong>Paper Finish: </strong><? /*=$ashare_detail[ 'paper_finish_name' ];*/ ?> </li>
                    <?php /*}
                    if(isset($ashare_detail[ 'round_corner_name' ])){*/ ?>
                        <li><strong>Round Corner: </strong><? /*=$ashare_detail[ 'round_corner_name' ];*/ ?></li>
                    <?php /*}
                    if(isset($ashare_detail[ 'digital_proof_name' ])){*/ ?>
                        <li><strong>Digital Proof: </strong><? /*=$ashare_detail[ 'digital_proof_name' ];*/ ?> </li>
                    <?php /*}
                    if(isset($ashare_detail[ 'extra_option_name' ])){*/ ?>
                        <li><strong>Option: </strong><? /*=$ashare_detail[ 'extra_option_name' ];*/ ?> </li>
                   <?php /* }
                    if(!empty($ashare_detail[ 'adshare_number' ])){ */ ?>
                        <li><strong> Adshare: </strong><? /*=$ashare_detail[ 'adshare_number' ];*/ ?> </li>
                    <? /* }
                    */ ?>
                    <li><strong> Distribution Cost: </strong>$<? /*=$ashare_detail[ 'adshare_distribution' ];*/ ?> </li>
                    <li><strong> Zipcode: </strong><? /*=$ashare_detail[ 'adshare_distribution_zipcode' ];*/ ?> </li>
                    <li><strong> Mailing Date: </strong><? /*=$ashare_detail[ 'adshare_mailing_date' ];*/ ?> </li>
                    <li><strong> Business List: </strong><? /*=$ashare_detail[ 'adshare_business_list' ];*/ ?> </li>
                </ul>
            </div>
        </div>-->
                <!-- Adshare info end -->


                <div class="row">
                    <div class="col-xs-12">
                        <table class="table table-striped table-hover">
                            <thead>
                            <tr>
                                <th>
                                    Image
                                </th>
                                <th style="text-align:left !important;">
                                    Item
                                </th>

                                <th class="hidden-480">
                                    Unit Price
                                </th>

                                <th class="hidden-480">
                                    Quantity
                                </th>
                                <!--<th class="hidden-480">
                                     Unit Cost
                                </th>-->
                                <th>
                                    Total
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            <?

                            foreach ($admin_order_items as $key=>$item) {

                                ?>
                                <!--<tr>
							  	<td style="padding:10px 0; vertical-align:middle;">
							  		<img src="<?/*=get_image($item['pi_image_path'],$item['pi_image_thumb'])*/ ?>" class="product_img_thumb" style="width: 100px;height: 100px;"/>
								</td>

							  	<td style="padding:10px 0; vertical-align:middle;">
							  		<?/*=$item[ 'product_name' ]*/ ?> 	<br>
							  		<?/*
$subtotal_g = $item[ 'admin_order_item_subtotal' ];

*/ ?>
								</td>

							  	<td style="padding:10px 0; vertical-align:middle;">
							  		<?/*=$item[ 'admin_order_item_qty' ]*/ ?>
								</td>

							  	<td style="padding:10px 0; vertical-align:middle;">
							  		<?/*=price($subtotal_g+$attribute_price)*/ ?>
								</td>
							</tr>-->

                                <tr>
                                    <td style="padding:10px 0; vertical-align:middle;">
                                        <img src="<?= $item['product_image_path']. $item['product_image'] ?>"
                                             class="product_img_thumb" style="width: 100px;height: 100px;"/>
                                    </td>

                                    <td style="padding:10px 0; vertical-align:middle; text-align:left !important">
                                        <?= $item['product_name'] ?> <br>
                                        <?php
                                            $options = unserialize($item['admin_order_item_option']);
                                        ?>
                                        <!--<b>Color: </b><?=$options['product_color']?>-->
                                        
                                        <?
                                        $subtotal_g = $item['admin_order_item_subtotal'];

                                        ?>
                                    </td>

                                    <td style="padding:10px 0; vertical-align:middle;">
                                        <?= price($item['admin_order_item_price'],'$') ?>
                                    </td>

                                    <td style="padding:10px 0; vertical-align:middle;">
                                        <?= $item['admin_order_item_qty'] ?>
                                    </td>

                                    <td style="padding:10px 0; vertical-align:middle;">
                                        <?= price($subtotal_g ) ?>
                                    </td>
                                </tr>


                            <?
                            }

                            ?>

                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row text-right">
                    <div class="col-md-12 col-xs-12 invoice-block">
                    <div class="col-md-6 col-xs-12" style="text-align: left">
                   <?     
                    if($admin_order_detail['admin_order_status'] == 0){ ?>
                        <h4>Checkout process of this custom created order has been completed. <i style="color: #00b500;font-size: 27px;" class="fa fa-check-circle" aria-hidden="true"></i></h4>
                        <!-- <strong> admin_order Tracking ID: </strong> <?=$admin_order_detail['admin_order_tracking_number']?> -->
                        <?}
                           else if($admin_order_detail['admin_order_payment_status'] == 4) {?> <!-- Dispatched-->
                           <h4>Tracking ID has been generated.</h4>
                                <Strong>admin_order Tracking ID : <?=$admin_order_detail['admin_order_tracking_number']?></Strong>
                           <? }?>
                        </div>
                        <div class="col-md-6 col-xs-12">
                        <ul class="list-unstyled amounts">
                            <!--<li><strong style="color:#333">Total Products</strong> : <? /*=count($admin_order_items)*/ ?> </li>
                            <li><strong style="color:#333">No of Items</strong> : <? /*=$total_quantity*/ ?> </li>-->
                            <li><strong style="color:#333">Cart Total</strong>
                                        : <?= price($admin_order_detail['admin_order_total']) ?> </li>
                            <li><strong style="color:#333">Shipping Amount</strong>
                                : <?= price($admin_order_detail['admin_order_shipment_price']) ?> </li>
                                <li><strong style="color:#333">Tax</strong>
                                : <?= price($admin_order_detail['admin_order_tax']) ?> </li>
                                
                                <?if (isset($admin_order_detail['admin_order_custom_field']) && $admin_order_detail['admin_order_custom_field']!=''):
                                    $customFieldTotal = 0;
                                    foreach($admin_order_detail['admin_order_custom_field'] as $key => $val):
                                    $customFieldTotal += $val['value'];
                                    ?>
                                        <li><strong style="color:#333"><?=$val['label']?></strong>
                                        : <?= price($val['value'])?> </li>
                                    <?endforeach;
                                endif?>

                                <li><strong style="color:#333">Sub Total</strong>
                                : <?= price($admin_order_detail['admin_order_total'] + $admin_order_detail['admin_order_shipment_price']+$admin_order_detail['admin_order_tax']+$customFieldTotal)?> </li>
                                
                                <li><strong style="color:#333">Merchant Fee<!-- (<?=$admin_order_detail['admin_order_merchantfee']?>%)--></strong>
                                : <?= price($admin_order_detail['admin_order_amount']-$admin_order_detail['admin_order_total']-$admin_order_detail['admin_order_shipment_price']-$admin_order_detail['admin_order_tax']-$customFieldTotal)?></li>

                            <!--<li><strong style="color:#333">Shipping Price</strong> : <? /*=price($admin_order_detail['admin_order_shipment_price'])*/ ?> </li>
					        <li><strong style="color:#333">Shipping Package</strong> : <? /*=$admin_order_detail['admin_order_shipment_package']*/ ?> </li>-->
					        <!-- <li><strong style="color:#333">Shipping</strong>
                                : <?= price($admin_order_detail['admin_order_shipping']) ?> </li> -->

                                <!-- <li><strong style="color:#333">Tax</strong>
                                : <?= price($admin_order_detail['admin_order_tax']) ?> </li> -->
                            <?php if (!empty($admin_order_detail[ 'admin_order_coupon_discount' ])): ?>
                                                <li> <strong>Discount:</strong> - <?=price($admin_order_detail['admin_order_coupon_discount']);?></li> 
                            <?php endif ?>
                                <li><strong style="color:#333">Total Amount</strong>
                                    : <?= price($admin_order_detail['admin_order_amount']) ?> </li>
                        </ul>
                        </div>
                        <br>
                        <div class="col-md-6 col-xs-6">
                        <?if($admin_order_detail['admin_order_payment_status'] == 3) // Processing
                        {?>
                            <div class="form-group float-left" style="text-align: left;">
                            <label class="" for="tracking_id" style="font-size: 15px;font-weight: 900;">Tracking ID:</label>
                            <input type="text" class="form-control" style="box-shadow: 4px 5px 5px 0px rgb(0 0 0 / 30%) !important;-webkit-box-shadow: 4px 5px 5px 0px rgb(0 0 0 / 30%) !important;-moz-box-shadow: 4px 5px 5px 0px rgba(0,0,0,0.3) !important;" id="tracking_id" name="admin_order_tracking_number">
                            </div>
                            <?}?>
                        </div>
                        <div class="col-md-6 col-xs-6" style="margin-top: 20px;">
                        <?
                        if($admin_order_detail['admin_order_payment_status'] == 2){ // Pending?>
                            
                            <a id="accept-payment" class="btn btn-lg blue hidden-print margin-bottom-5 accept-payment">
                            Accept Payment <i class="fa fa-check"></i>
                            </a> 
                            <a id="decline-payment" class="btn btn-lg blue hidden-print margin-bottom-5 decline-payment">
                            Decline Payment <i class="fa fa-times"></i>
                            </a>
                        <?}
                        elseif($admin_order_detail['admin_order_payment_status'] == 3) // Processing
                        {?>
                            <!-- <div class="form-group float-left">
                            <label style="margin-right:94%;" class="" for="tracking_id">Tracking ID:</label>
                            <input style="width:25%;" type="text" class="form-control" id="tracking_id" name="admin_order_tracking_number">
                            </div> -->
                            <a id="dispatch-admin_order" class="btn btn-lg blue hidden-print margin-bottom-5 accept-payment">
                            Dispatch admin_order <i class="fa fa-truck"></i>
                            </a>
                            <a class="btn btn-lg blue hidden-print margin-bottom-5 decline-payment" data-toggle="modal" data-target="#refundAmountModal">
                            Refund Payment <i class="fa fa-credit-card"></i>
                            </a>
                         <?}
                        elseif($admin_order_detail['admin_order_payment_status'] == 4) { // Dispatched?>
                        <!-- <h4><b>admin_order Tracking ID:</b> <?=$admin_order_detail['admin_order_tracking_number']?></h4> -->
                        <a id="complete-admin_order" class="btn btn-lg blue hidden-print margin-bottom-5 accept-payment">
                            Complete admin_order <i class="fa fa-credit-card"></i>
                            </a>
                            
                        <?}?>
                        
                        <!-- <a style="badmin_order-radius: .25em !important;" onclick="javascript:window.print();" class="btn btn-lg blue hidden-print margin-bottom-5">
                        Print <i class="fa fa-print"></i> -->
                        </a>
                    </div>
                        <!--<a class="btn btn-lg green hidden-print margin-bottom-5">-->
                        <!--Submit Your Invoice <i class="fa fa-check"></i>-->
                        <!--</a>-->
                    </div>
                </div>



            </div>
        </div>
        <!-- END VALIDATION STATES-->
    </div>

<!-- Refund amount Modal -->
<div id="refundAmountModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Refund Amount</h4>
      </div>
      <div class="modal-body">
        <div class="form-group float-left">
        <label class="" for="refund_amount">Enter amount you want to refund in dollars:</label>
        <input style="width:25%;" type="text" class="form-control" id="refund_amount">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" id="refund" class="btn btn-default" data-dismiss="modal">Refund</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<? create_modal_html("address_update", "", "", 'method="POST" action="' . $config['base_url'] . 'admin/admin_order/save_address"', false) ?>

<script>
    var admin_order_id = '<?=$admin_order_detail['admin_order_id']?>'
    
    $("#accept-payment").click(function (e) {
        $("#accept-payment").prop('disabled', true);
        $.ajax({
        method:'POST',
        url:'<?= base_url()?>admin/admin_order/stripe_capture_payment',
        data: {"admin_order_id":admin_order_id},
        success: function(response){
            var data = jQuery.parseJSON(response);
            console.log(data);
            if(data.status == 1)
            {
                AdminToastr.success("Payment has been captured", 'Success');
                setTimeout(function(){
                location.reload();
                
                }, 500);
            }
            
        }
      });
      $("#accept-payment").prop('disabled', false);
    });
</script>

<script>
    var admin_order_id = '<?=$admin_order_detail['admin_order_id']?>';
    $("#dispatch-admin_order").click(function (e) {
        $("#dispatch-admin_order").prop('disabled', true);
        var tracking_id = $('#tracking_id').val();
        if(tracking_id == '')
        {
            AdminToastr.error("Please enter valid tracking ID", 'Error');
            $("#dispatch-admin_order").prop('disabled', false);
            return false;
        }
        $.ajax({
        method:'POST',
        url:'<?= base_url()?>admin/admin_order/dispatch_admin_order',
        data: { "admin_order_id":admin_order_id,
                "tracking_id":tracking_id},
        success: function(response){
            var data = jQuery.parseJSON(response);
            console.log(data);
            if(data.status == 1)
            {
                AdminToastr.success("Tracking ID saved, This admin_order has been completed", 'Success');
                setTimeout(function(){
                location.reload();

                }, 500);
            }
        }
      });
      $("#dispatch-admin_order").prop('disabled', false);
    });
</script>

<script>
    var admin_order_id = '<?=$admin_order_detail['admin_order_id']?>';
    $("#complete-admin_order").click(function (e) {
        $("#complete-admin_order").prop('disabled', true);
        $.ajax({
        method:'POST',
        url:'<?= base_url()?>admin/admin_order/complete_admin_order',
        data: { "admin_order_id":admin_order_id},
        success: function(response){
            var data = jQuery.parseJSON(response);
            console.log(data);
            if(data.status == 1)
            {
                AdminToastr.success("admin_order has been marked completed", 'Success');
                setTimeout(function(){
                location.reload(); 
                }, 500);
            }
        }
      });
      $("#complete-admin_order").prop('disabled', true);
    });
</script>

<script>
    var admin_order_id = '<?=$admin_order_detail['admin_order_id']?>'
    
    $("#refund").click(function (e) {
        $("#refund").prop('disabled', true);
        var refund_amount = $('#refund_amount').val();
        if(refund_amount == '')
        {
            AdminToastr.error("Please enter amount", 'Error');
            $("#refund").prop('disabled', false);
            return false;
            
        }
        $.ajax({
        method:'POST',
        url:'<?= base_url()?>admin/admin_order/stripe_refund_payment',
        data: {"admin_order_id":admin_order_id, "refund_amount":refund_amount},
        success: function(response){
            var data = jQuery.parseJSON(response);
            console.log(data);
            if(data.status == 1)
            {
                AdminToastr.success("Refund has been created", 'Success');
                setTimeout(function(){
                location.reload();
                
                }, 500);
            }
        }
      });
      $("#refund").prop('disabled', false);
    });
</script>

<script>

    var admin_order_id = '<?=$admin_order_detail['admin_order_id']?>';
    var refund_amount = '<?=$admin_order_detail['admin_order_amount']?>';

    $("#decline-payment").click(function (e) {
        if(!confirm("Are you sure to cancel this admin_order?"))
        {
            return false;
        }

        $.ajax({
        method:'POST',
        url:'<?= base_url()?>admin/admin_order/stripe_cancel_payment',
        data: {"admin_order_id":admin_order_id, "refund_amount":refund_amount},
        success: function(response){
            var data = jQuery.parseJSON(response);
            console.log(data);
            if(data.status == 1)
            {
                AdminToastr.success("admin_order Payment has been cancelled", 'Success');
                setTimeout(function(){
            location.reload();
            
          }, 500);
            }
        
        }
      });
    });
</script>