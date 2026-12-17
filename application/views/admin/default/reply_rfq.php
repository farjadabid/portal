<?global $config;?>
<style>
.grpp{
    margin-bottom:15px;
}

.control-label{
    text-align:end;
}
</style>
<?
//debug($quotation,1)?>
<div class="row">
    <div class="col-md-12">
        <!-- BEGIN VALIDATION STATES-->
        <div class="tabbable tabbable-custom boxless tabbable-reversed">

            <div class="tab-content">
                <div class="tab-pane active" id="tab_0">
                    <div class="portlet box green">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-envelope"></i>
                                <small>Reply to Quote Request</small>
                            </div>
                            <!--<div class="tools">
                                <a href="javascript:;" class="collapse">
                                </a>
                                <a href="javascript:;" class="reload">
                                </a>
                            </div>-->
                        </div>
                        <div class="portlet-body form">
                            <section class="wrapper">
                                <section class="panel">
                                    <div class="panel-body" >
                                        
                                        <form id="chk" method="POST" action ="javascript:;">
                                            
                                            <div class="row">
        							            <label class="control-label col-sm-3 col-md-2 col-lg-2">
        												Bill To
        										</label>
                                                <div class="col-sm-9 col-md-2 col-lg-6 grpp">
                                                    <input type="hidden" name="rfq_id" value="<?= isset($rfq['rfq_id']) && $rfq['rfq_id']!='' ? $rfq['rfq_id'] : ''?>">
                                                    <textarea class="ckeditor" name="bill_to" class="form-control" id="bill_to">
                                                      <?if(isset($quotation['quotations_billto']) && $quotation['quotations_billto']!=''){
                                                          echo html_entity_decode($quotation['quotations_billto']);}
                                                        else{
                                                      ?>
                                                      <p>Mark Developer<br/>
                                                        4263 BAY ST Bayonne, New Jersey (e),<br />
                                                        United States, 07002<br />
                                                        T: 1234564</p>
                                                        <?}?>
                                                    </textarea>

        							            </div></div> 
                                            
                                            <div class="row">
        							            <label class="control-label col-sm-3 col-md-2 col-lg-2">
        												Bill To
        										</label>
                                                <div class="col-sm-9 col-md-2 col-lg-6 grpp">
                                                    <textarea class="ckeditor" name="ship_to" class="form-control" id="ship_to">
                                                      <?if(isset($quotation['quotations_shipto']) && $quotation['quotations_shipto']!=''):
                                                          echo html_entity_decode($quotation['quotations_shipto']);
                                                        else:
                                                      ?>
                                                      <p>Mark Developer<br/>
                                                        4263 BAY ST Bayonne, New Jersey (e),<br />
                                                        United States, 07002<br />
                                                        T: 1234564</p>
                                                        <?endif?>
                                                    </textarea>

        							            </div></div> 
                                            
        							   <!--     <div class="row">-->
        							   <!--         <label class="control-label col-sm-3 col-md-2 col-lg-2">-->
        										<!--		Ship To-->
        										<!--</label>-->
        							   <!--       	<div class="col-sm-9 col-md-2 col-lg-6 grpp">-->
                  <!--                                  <input name="ship_to" class="form-control" id="ship_to" value="<?= isset($quotation['quotations_shipto']) && $quotation['quotations_shipto']!='' ? $quotation['quotations_shipto'] : ''?>">-->
        							   <!--         </div></div>-->
        							            
        							        <div class="row">
        							            <label class="control-label col-sm-3 col-md-2 col-lg-2">
        												Email
        										</label>
        							          	<div class="col-sm-9 col-md-2 col-lg-6 grpp">
                                                    <input name="email" class="form-control" id="email" type="email" value="<?= isset($rfq['rfq_email']) && $rfq['rfq_email']!='' ? $rfq['rfq_email'] : ''?>">
        							            </div>
        							            </div>
        							            <div class="row">
        							            <label class="control-label col-sm-3 col-md-2 col-lg-2">
        												Part Number
        										</label>
        							          	<div class="col-sm-9 col-md-2 col-lg-6 grpp">
                                                    <input name="part_no" class="form-control" id="part_no" value="<?= isset($product_detail['product_partno']) && $product_detail['product_partno']!='' ? $product_detail['product_partno'] : ''?>">
        							            </div></div>
        							             <div class="row">
        							            <label class="control-label col-sm-3 col-md-2 col-lg-2">
        												SKU
        										</label>
        							          	<div class="col-sm-9 col-md-2 col-lg-6 grpp">
                                                    <input name="sku" class="form-control" id="sku" value="<?= isset($product_detail['product_sku']) && $product_detail['product_sku']!='' ? $product_detail['product_sku'] : ''?>">
        							            </div></div>
        							            <div class="row">
        							            <label class="control-label col-sm-3 col-md-2 col-lg-2">
        												Description
        										</label>
        							          	<div class="col-sm-9 col-md-2 col-lg-6 grpp">
                                                    <input name="description" class="form-control" id="description" value="<?= isset($rfq['rfq_product_name']) && $rfq['rfq_product_name']!='' ? $rfq['rfq_product_name'] : ''?>">
        							            </div></div>
        							            <div class="row">
        							            <label class="control-label col-sm-3 col-md-2 col-lg-2">
        												Unit Price
        										</label>
        							          	<div class="col-sm-9 col-md-2 col-lg-6 grpp">
                                                    <input name="unit_price" class="form-control" id="unit_price" value="<?= isset($product_detail['product_sale_price']) && $product_detail['product_sale_price']!='' ? $product_detail['product_sale_price'] : ''?>">
        							            </div></div>
        							            <div class="row">
        							            <label class="control-label col-sm-3 col-md-2 col-lg-2">
        												Quantity
        										</label>
        							          	<div class="col-sm-9 col-md-2 col-lg-6 grpp">
                                                    <input name="quantity" class="form-control" id="quantity" value="<?= isset($rfq['rfq_quantity']) && $rfq['rfq_quantity']!='' ? $rfq['rfq_quantity'] : ''?>">
        							            </div></div>
        							            <div class="row">
        							            <label class="control-label col-sm-3 col-md-2 col-lg-2">
        												Condition
        										</label>
        							          	<div class="col-sm-9 col-md-2 col-lg-6 grpp">
                                                    <input name="condition" class="form-control" id="condition" value="<?= isset($product_detail['product_condition']) && $product_detail['product_condition']!='' ? $product_detail['product_condition'] : ''?>">
        							            </div></div>
        							            
        							            <div class="row">
        							            <label class="control-label col-sm-3 col-md-2 col-lg-2">
        												Terms
        										</label>
        							          	<div class="col-sm-9 col-md-2 col-lg-6 grpp">
                                                    <input name="terms" class="form-control" id="terms" value="CreditCard">
        							            </div></div>
        							            
        							            <div class="row">
        							            <label class="control-label col-sm-3 col-md-2 col-lg-2">
        												Delivery Type
        										</label>
        							          	<div class="col-sm-9 col-md-2 col-lg-6 grpp">
                                                    <input name="delivery_type" class="form-control" id="delivery_type" value="Ground">
        							            </div></div>
        							            
        							            <div class="row">
        							            <label class="control-label col-sm-3 col-md-2 col-lg-2">
        												Sales Representative
        										</label>
        							          	<div class="col-sm-9 col-md-2 col-lg-6 grpp">
                                                    <input name="sales_rep" class="form-control" id="sales_rep" value="Steve">
        							            </div></div>
        							            
        							            <div class="row">
        							            <label class="control-label col-sm-3 col-md-2 col-lg-2">
        												Note
        										</label>
                                                <div class="col-sm-9 col-md-2 col-lg-6 grpp">
                                                    <textarea class="ckeditor" name="note" class="form-control" id="note">
                                                        <ul>
                                                          <li style='font-size: 12px; line-height: 16.8px; text-align: left;'><span style='font-size: 12px; line-height: 16.8px; background-color: #f1c40f;'>Shipping &amp; Tax will be calculated later</span></li>
                                                          <li style='font-size: 12px; line-height: 16.8px; text-align: left;'><span style='font-size: 12px; line-height: 16.8px; background-color: #f1c40f;'>For international orders, we use buyer's shipping account and for local USA order, we use our own</span></li>
                                                          <li style='font-size: 12px; line-height: 16.8px; text-align: left;'><span style='font-size: 12px; line-height: 16.8px; background-color: #f1c40f;'>This quote is valid for 1 day only</span></li>
                                                        </ul>
                                                    </textarea>

        							            </div></div> 
        							            
        							            <div class="col-md-2"></div>
        							            <div class="col-md-10 grpp">
        							            <div class="row">
        							                <button type="submit" name="submit" value="Save" class="btn green">Save & Send</button>
        							            </div>
        							            </div>
        							            <!--<div class="col-md-12">-->
        							            <!--    <label class="control-label col-md-3 "></label>-->
        							            <!--</div>-->
    							            </div>
                                        </form>
                                        
                                    </div>
                                </section>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>

// $('#chk').submit(function(){
//     alert("asdasd") 
// });

$('#chk').on('submit', function(e) {
    // alert("asd")
        var obj = $(this);
        e.preventDefault();
        var data = $(obj).serialize();
        // console.log(data);
        // return false;
        jQuery.ajax({
                url: '<?=base_url()?>admin/rfq/quote_gen',
                type: "POST",
                data: data,
                async: false, // Has to be false to be able to return response
                dataType: "json", // Has to be false to be able to return response
                success: function(response) {
                    if (response.status == 1) {
                        AdminToastr.success(response.txt, 'Success');
                        // obj.trigger("reset");
                    } else {
                        AdminToastr.error(response.txt, 'Error');
                        return false;
                    }

                },
                beforeSend: function() {
                    // Loader.show();
                }
            });
    });

  $(document).ready(function() {    

      Metronic.init(); // init metronic core components

      QuickSidebar.init(); // init quick sidebar

      Demo.init(); // init demo features

      UIAlertDialogApi.init(); //UI Alert API

      <?if(isset($error))

          echo "AdminToastr.error('".str_replace("\n","",validation_errors('<div>', '</div></br>'))."');";

      ?>   

  });

</script>