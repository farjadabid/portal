<?global $config;?>
<style>
.grpp{
    margin-bottom:15px;
}

.control-label{
    text-align:end;
}
</style>

<div class="row">
    <div class="col-md-12">
        <!-- BEGIN VALIDATION STATES-->
        <div class="tabbable tabbable-custom boxless tabbable-reversed">

            <div class="tab-content">
                <div class="tab-pane active" id="tab_0">
                    <div class="portlet box green">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-shopping-cart"></i>
                                <small>Bulk Update Merchant & Product Status</small>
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
                                    <div class="panel-body" style="height:50vh;">
                                        
                                        <form id="chk" method="POST" action ="javascript:;">
                                            <div class="form-group">
        										<label class="control-label col-md-2 col-lg-3">
        												Enter the comma separated SKU's in the textarea. Avoid blank spaces:
        										</label>
        							          	<div class="col-md-2 col-lg-9 grpp">
                                                    <textarea name="sku_ed" class="form-control" id="sku_ed" rows="10"></textarea>
        							            </div>
        										<label class="control-label col-md-3 ">
        												Is Active?
        										</label>
        							          	<div class="col-md-2">
        							            	<div class="bootstrap-switch bootstrap-switch-wrapper bootstrap-switch-on bootstrap-switch-animate">
        							            	    <div class="bootstrap-switch-container">
        							            	                <input checked="" name="product[product_status]" type="checkbox" class="make-switch " data-on-text="<span class='label label-primary'>Active</span>" value="1" data-off-text="<span class='label label-danger'>Inactive</span>" value="0">
        							            	     </div>
        							            	 </div>
        							            </div>
        										<label class="control-label col-md-2 ">
        												In Google Feed?
        										</label>
        							          	<div class="col-md-3 grpp">
        							            	<div class="bootstrap-switch bootstrap-switch-wrapper bootstrap-switch-on bootstrap-switch-animate">
        							            	    <div class="bootstrap-switch-container">
        							            	                <input checked="" name="product[product_google_feeds]" type="checkbox" class="make-switch " data-on-text="<span class='label label-primary'>Yes</span>" value="1" data-off-text="<span class='label label-danger'>No</span>" value="0">
                                                        </div>
        							            	 </div>
        							            </div>
        							            <div class="col-md-3"></div>
        							            <div class="col-md-9 grpp">
        							            <div class="row">
        							                <button type="submit" name="submit" value="Save" class="btn green">Save & Submit</button>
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
        // console.log(obj);
        jQuery.ajax({
                url: '<?=base_url()?>admin/product/bulk_update_submit',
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