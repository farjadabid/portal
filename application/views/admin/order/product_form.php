<?global $config;
// debug($cart_data,1);
?>
<form action="<?base_url()?>order/save_admin_order" method="POST">
	<div class="form-body">
			<input class=" form-control " id="order-order_id" name="admin_order[admin_order_id]" type="hidden" value="">
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Order Firstname<span class="required">* </span></label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_firstname" name="admin_order[admin_order_firstname]" type="text" value="">
					</div>
				</div>

				<div class="form-group ">
					<label class="control-label col-md-2 ">Order Lastname<span class="required">* </span></label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_lastname" name="admin_order[admin_order_lastname]" type="text" value="">   
					</div>
				</div>

				<div class="form-group ">
					<label class="control-label col-md-2 ">Order Company</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_company" name="admin_order[admin_order_company]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Order Address</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_address1" name="admin_order[admin_order_address1]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Order City</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_city" name="admin_order[admin_order_city]" type="text" value="">   
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Order Country</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_country" name="admin_order[admin_order_country]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Order Phone</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_phone" name="admin_order[admin_order_phone]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Order Email</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_email" name="admin_order[admin_order_email]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Order State<span class="required">* </span></label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_state" name="admin_order[admin_order_state]" type="text" value="">
					</div>
				</div>

				<div class="form-group ">
					<label class="control-label col-md-2 ">Order Zip Code</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_zip" name="admin_order[admin_order_zip]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Billing Firstname<span class="required">* </span></label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_billing_firstname" name="admin_order[admin_order_billing_firstname]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Billing Lastname<span class="required">* </span></label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_billing_lastname" name="admin_order[admin_order_billing_lastname]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Billing Company</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_billing_company" name="admin_order[admin_order_billing_company]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Billing Address</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_billing_address" name="admin_order[admin_order_billing_address]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Billing City</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_billing_city" name="admin_order[admin_order_billing_city]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Billing Country</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_billing_country" name="admin_order[admin_order_billing_country]" type="text" value="">                    
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Billing Phone</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_billing_phone" name="admin_order[admin_order_billing_phone]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Billing Email</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_billing_email" name="admin_order[admin_order_billing_email]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Billing State<span class="required">* </span></label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_billing_state" name="admin_order[admin_order_billing_state]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Billing Zip Code</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_billing_zip" name="admin_order[admin_order_billing_zip]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Tax</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_tax" name="admin_order[admin_order_tax]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Order amount</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_amount" name="admin_order[admin_order_amount]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Total</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_total" name="admin_order[admin_order_total]" type="text" value="">
					</div>
				</div>  
				
				<input class=" form-control " id="order-order_coupon_id" name="admin_order[admin_order_coupon_id]" type="hidden" value=""><input class=" form-control " id="order-order_tracking_number" name="admin_order[admin_order_tracking_number]" type="hidden" value=""><div class="form-group ">
					<label class="control-label col-md-2 ">
							Shipping Firstname<span class="required">* </span>
					</label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_shipping_firstname" name="admin_order[admin_order_shipping_firstname]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Shipping Lastname<span class="required">* </span></label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_shipping_lastname" name="admin_order[admin_order_shipping_lastname]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Shipping Email<span class="required">* </span></label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_shipping_email" name="admin_order[admin_order_shipping_email]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Shipping Phone<span class="required">* </span></label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_shipping_phone" name="admin_order[admin_order_shipping_phone]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Shipping Address<span class="required">* </span></label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_shipping_address1" name="admin_order[admin_order_shipping_address1]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Shipping City<span class="required">* </span></label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_shipping_city" name="admin_order[admin_order_shipping_city]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Shipping Country<span class="required">* </span></label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_shipping_country" name="admin_order[admin_order_shipping_country]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Shipping State<span class="required">* </span></label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_shipping_state" name="admin_order[admin_order_shipping_state]" type="text" value="">
					</div>
				</div>
				
				<div class="form-group ">
					<label class="control-label col-md-2 ">Shipping Zip Code<span class="required">* </span></label>
					<div class="col-md-3">
						<input class=" form-control " id="order-order_shipping_zip" name="admin_order[admin_order_shipping_zip]" type="text" value="">
					</div>
				</div>

	</div>	
</form>
<div class="table-scrollable product">
	<div class="portlet box red">
		<div class="portlet-title">
			<div class="caption">
			<div class="tools">
			<i class="fa fa-cogs"></i> Add Products
			</div>
			</div>
		</div>
	</div>
	<table class="table table-striped table-hover">
		<thead>
            <th>Product</th>
		</thead>
		<tbody class="data-holder">
		<tr  class="product template cart_container">

			<?// $form = new Tkd_form_helper("oitem"); ?>

            <td class="form-group oitem_product_id">
				<input class=" form-control" id="search_product" type="textbox"/>
				<select style="display:none" class="form-control" name="" id="products_dropdown">
				<option disabled>Search</option> 
				</select>
			</td>
          

            <td  class="form-group product_id">
            	<input id="btnadd" type="button" class="btn green add_cart" value="Add" />
            	<input id="refresh_cart" type="button" class="btn green load_cart" value="Refresh Cart" />
        	</td>
        	
		</tr>
		
		</tbody>
    </table>
</div>




<div class="table-scrollable product">
	<div class="portlet box red">
		<div class="portlet-title">
			<div class="caption">
			<div class="tools">
			<i class="fa fa-cogs"></i> Cart Items
			</div>
			</div>
		</div>
	</div>
	<table class="table table-striped table-hover">
		<thead>
			<th><b>SKU</b></th>
			<th><b>Product Name</b></th>
			<th><b>Price</b></th>
			<th><b>Quantity</b></th>
			<th><b>Item Total</b></th>
			<th></th>
		</thead>
		<tbody class="cart_body" id="cart_body">
			<?
			$cart_data = $this->cart->contents();
			$cart_count = count($this->cart->contents());
			$total_weight = 0;
			// debug($cart_data,1);
			foreach($cart_data as $key=>$value):
			$total_product_weight = $value['options']['product_weight']*$value['qty'];
			$total_weight = $total_weight + $total_product_weight;
			?>
				<tr>
					<td><?=$value['options']['product_sku']?></td>
					<td><?=$value['name']?></td>
					<td>$<?=$value['price']?></td>
					<td><?=$value['qty']?></td>
					<td>$<?=$value['subtotal']?></td>
				</tr>
			<?endforeach?>
		</tbody>
    </table>
</div>
<div class="row">
	<div class="col-xs-4 invoice-block" style="float:right;text-align:right;">
		<ul class="list-unstyled amounts"  id="cart_info">
			<li><strong style="color:#333">Total Products</strong> : <span id="cart_total_items"><?=$cart_count?></span> </li>
			<li><strong style="color:#333">Total Weight</strong> : <span id="cart_total_weight"><?=$total_weight?> oz</span>  </li>
			<li><strong style="color:#333">Total Price</strong> : <span id="cart_total">$<?=$this->cart->total()?></span>  </li>
		</ul>
		<br>
	</div>
</div>

<script>
	$('#search_product').keyup(function(){

	$('#search_product').hide()
	$('#products_dropdown').show()
	$('#products_dropdown').empty();
		var keyword = $('.select2-search__field').val();
		$.ajax({
        method:'POST',
        url:'<?= base_url() ?>product/search_product',
        data: {keyword:keyword},
        success: function(response){
          var data = jQuery.parseJSON(response);
          console.log(data);
		  products = data.products
		  for (i = 0; i < products.length; i++) {
				$('#products_dropdown').append('<option value="' + products[i].product_id + '">' + products[i].product_name + '</option>');
			} 
		}
    });
});

$('#btnadd').click(function(){
	product_id = $('#products_dropdown').find(":selected").val();
	add_cart(product_id);
});

function add_cart(prod_id)
   {
      var product_id = prod_id;
      var product_qty = 1;
      if (product_id)
      {
      $.ajax({
        method:'POST',
        url:'<?= base_url() ?>checkout/add_cart',
        data: {product_id:product_id, product_qty:product_qty},
        success: function(response){
          var data = jQuery.parseJSON(response);
          AdminToastr.success("Item successfully added to your Cart !", 'Success');
          console.log(data);
        }

      });
      }
   }

$('#refresh_cart').click(function(){
	$.ajax({
        method:'POST',
        url:'<?= base_url() ?>admin/order/refresh_cart',
        data: {},
        success: function(response)
		{
          var data = jQuery.parseJSON(response);
		  if (data)
		  {
			$('#cart_body').html(data.cart_body);
			$('#cart_info').html(data.cart_info);
		  }
        }
      });
});

</script>