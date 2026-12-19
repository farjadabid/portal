<head>
</head>

<style>
    
table tr th.font-size-11{
    font-size: 11px;
}
table tr td.font-size-11{
    font-size: 11px;
    list-style-type:none;
    margin : 0;
    padding : 0;
    text-align : left;
}

.g-table {
    font-size: 12px;
  }

</style>

<body>
    <!-- Logo Invoice Number -->
    <table class="g-table" cellspacing="3" cellpadding="4">
        <tr style="text-align:right;">
            <th align="left">
                <img  height="80" src="<? if($this->layout_data['logo']['logo_image']){
                    echo get_image($this->layout_data['logo']['logo_image_path'],$this->layout_data['logo']['logo_image']);
                } else {
                    echo get_image($this->layout_data['logo'][0]['logo_image_path'], $this->layout_data['logo'][0]['logo_image']);
                }?>">
            </th>
            <th style="vertical-align: middle;">
                <div style="height: 100%; display: flex; align-items: center; justify-content: center;"><b>INVOICE# </b><?=$order_detail['order_number']?></div>
            </th>
        </tr>
    </table>
    <!-- Adress Phone -->
    <table cellspacing="3" cellpadding="4">
        <tr>
            <th class="font-size-11">
            <b>Love Notes Dating</b><br>
            <?=g('db.admin.address')?><br>
            T: <?=g('db.admin.phone')?></th>
        </tr>
    </table><br><br>
    <!-- Bill To / Ship To / Date-payment-terms-->
    <table cellspacing="3" cellpadding="4">
        <tr>
        <td class="font-size-11">
            <b>Billing Details</b><br>
            <?=$order_detail['order_billing_firstname'].' '.$order_detail['order_billing_lastname']?><br>
            <?=$order_detail['order_billing_company']?><br>
            <?=$order_detail['order_billing_address']?><br>
            <?=$order_detail['order_billing_city']; ?>, <?= $order_detail['order_billing_state']; ?>, <?= ($order_detail['order_billing_country']=='USA')?'United States':$order_detail['order_billing_country'] ?>,<br>
            <?= $order_detail['order_billing_zip'];?><br>
            <?=$order_detail['order_billing_email']?><br>
            T: <?=$order_detail['order_billing_phone']?></td>

            <td class="font-size-11">
                <b>Shipping Details</b><br>
                <?=$order_detail['order_shipping_firstname'].' '.$order_detail['order_shipping_lastname']?><br>
                <?=$order_detail['order_shipping_company']?><br>
                <?=$order_detail['order_shipping_address1']?><br>
                <?=$order_detail['order_shipping_city']; ?>, <?= $order_detail['order_shipping_state']; ?>, <?= ($order_detail['order_shipping_country']=='USA')?'United States':$order_detail['order_shipping_country'] ?>,<br>
                <?= $order_detail['order_shipping_zip'];?><br>
                <?=$order_detail['order_shipping_email']?><br>
                T: <?=$order_detail['order_shipping_phone']?></td>

            <td class="font-size-11" style="text-align:right">
                <!-- <br><br><br><br> -->
                <b>Date:</b> <?=date('d-M-Y', strtotime($order_detail['order_createdon']));?><br>
                <b>Payment Terms:</b> Pre-Payment<br>
                <b>Order Status:</b> <?php
                                            if($order_detail['order_payment_status'] == 1){?>Delivered
                                    <?php } elseif($order_detail['order_payment_status'] == 2){?>Order Placed
                                    <?php } elseif($order_detail['order_payment_status'] == 3){ ?>Processing
                                    <?php } elseif($order_detail['order_payment_status'] == 4){ ?>Dispatched
                                    <?php } elseif($order_detail['order_payment_status'] == 5){ ?>Hold
                                    <?php } elseif($order_detail['order_payment_status'] == 6){?>Cancelled
                                    <?php } elseif($order_detail['order_payment_status'] == 7){?>Card Declined
                                    <?php } elseif($order_detail['order_payment_status'] == 8){?>Refunded
                                    <?}?></td>
        </tr>
    </table><br><br><br><br><br>
    <!-- Item Detail -->
    <table  width="2000"  class="g-table" cellspacing="3" cellpadding="4">
        <tr style="background-color:#000;color:#fff">
            <th width="50" align="center">#</th>
            <th align="center">Product Name</th>
            <th width="70" align="center">Quantity</th>
            <th width="70" align="center">Price</th>
            <th width="70" align="center">Subtotal</th>
        </tr>
        <?foreach($cart as $key=>$item):
			$sno = $key+1;?>
            <tr>
                <td width="50" align="center">
                        <?echo $sno?>
                </td>
                <td align="center">
                    <?=$item['product_name']?></td>
                <td width="70" align="center">
                    <?=$item['order_item_qty']?>
                </td>
                <td width="70" align="center">
                    <?=price($item['order_item_price'])?>
                </td>
                <td width="70" align="center">
                    <?=price($item['order_item_qty']*$item['order_item_price'])?>
                </td>
            </tr>
        <?endforeach?>
    </table>
    <!-- Payment Details -->
    <br><br><br>
    <table class="g-table" cellspacing="3" cellpadding="4">
        <tr align="right">
            <br><b>Subtotal:</b> <?=price($order_detail['order_total'])?><br>
            <b>Tax:</b> <?=price($order_detail['order_tax'])?><br>
            <b>Shipping:</b> <?=price($order_detail['order_shipment_price'])?><br>
            <b>Merchant Fee(<?=$order_detail['order_merchantfee']?>%):</b> <?= price($order_detail['order_amount']-$order_detail['order_total']-$order_detail['order_tax']-$order_detail['order_shipment_price']-$customFieldTotal) ?><br>
            <?if (!empty($order_detail['order_coupon_discount'])): ?>
            <b>Discount:</b> <?=price($order_detail['order_coupon_discount'])?><br>
            <?endif?>
            <?php if (!empty($order_detail['order_custom_field'])): 
                $fields = explode(',', $order_detail['order_custom_field']);
                foreach ($fields as $key=>$field):
                    $field_name = explode(':', $field)[0];
                    $field_val = explode(':', $field)[1];
                    $customFieldTotal += $field_val;
                ?>
                <b><?=$field_name?>:</b> <?=price($field_val)?><br>
                <?endforeach;
            endif?>
            <b>Total:</b> <?=price($order_detail['order_amount'])?><br>
        </tr>
    </table>
    <!-- Footer Notes -->
    <table width="2000" style="font-size:11px"  cellspacing="3" cellpadding="4">
    <tr>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <th width="750" align="center">NOTE: Please note the charge will appear on your Credit/Debit Card Bank Statement under the Name of: "Love Notes Dating"
        </th>
    </tr>
    <tr>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>&nbsp;</td>
    </tr>
    <tr style="font-size:10px">
        <td style="font-size:10px" align="center" width="750">
            <br style="font-size:10px">To make sure our emails reach your inbox, please add
            <a style="font-size:10px;color:#006599;" href="mailto:<?=g('db.admin.email')?>"><?=g('db.admin.email')?></a>
            to your safe list or address book.

            <!-- Please note that there will be a delivery charge for re-sending returned items if an incorrect address has been provided. <br /> -->
        </td>
    </tr>

    </table>
</body>