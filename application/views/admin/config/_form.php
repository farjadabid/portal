<?global $config;
$model_heads = explode("," , (isset($dt_params['dt_headings']))?$dt_params['dt_headings']:'' );

?>



<div class="inner-page-header">

    <h1><?=humanize($class_name)?> <small>Record</small></h1>

</div>



<div class="row">

  <div class="col-md-12">

    <!-- BEGIN VALIDATION STATES-->

    <div class="portlet box green">

      <div class="portlet-title">

        <div class="caption">

          <i class="fa fa-shopping-cart"></i><?=humanize($class_name)?>

              <small>Add Details to <?=humanize($class_name)?></small>



        </div>

        <div class="tools">

          <a href="javascript:;" class="collapse">

          </a>

          <a href="#portlet-config" data-toggle="modal" class="config">

          </a>

          <a href="javascript:;" class="reload">

          </a>

          <a href="javascript:;" class="remove">

          </a>

        </div>

      </div>

      <div class="portlet-body form">

        <!-- BEGIN FORM-->

        <form class="cmxform form-horizontal tasi-form" id="<?=(isset($form_id))?$form_id:'' ?>" method="POST" action="" enctype="multipart/form-data">

          <div class="form-body">

            

            <div class="alert alert-danger display-hide">

              <button class="close" data-close="alert"></button>

              You have some form errors. Please check below.

            </div>

            <div class="alert alert-success display-hide">

              <button class="close" data-close="alert"></button>

              Your form validation is successful!

            </div>



          <h3 class="form-section">SET CONFIGURATION PARAMETERS</h3>
            <div><h4>Social Contacts / General Info</h4></div>
            <div>
              <?foreach ($configuration as $syscon): ?>
                <?if(($syscon['config_variable'] != 'stripe_publishable_key') && ($syscon['config_variable'] != 'stripe_secret_key') 
                && ($syscon['config_variable'] != 'fedex_auth_url') && ($syscon['config_variable'] != 'fedex_rates_url') 
                && ($syscon['config_variable'] != 'fedex_account_no') && ($syscon['config_variable'] != 'authorize_transaction_key') 
                && ($syscon['config_variable'] != 'authorize_login_id') && ($syscon['config_variable'] != 'authorize_client_key') && ($syscon['config_variable'] != 'authorize_environment')):?>
                
                <div class="form-group ">
                      <!-- <label class="control-label col-md-2 " for="con<?=$syscon['config_id']?>"> 
                          <?=humanize($syscon['config_variable'])?>
                      </label> -->

                      <?if($syscon['config_variable'] == 'merchant'){?>
                        <label class="control-label col-md-2 " for="con<?=$syscon['config_id']?>"> 
                            <?=humanize($syscon['config_variable']).'(Type stripe or authorize)'?>
                        </label> 
                      <?} else if($syscon['config_variable'] == 'custom_charges'){?>
                        <label class="control-label col-md-2 " for="con<?=$syscon['config_id']?>"> 
                          <?='Merchant '.humanize($syscon['config_variable']).' (in $ / DONT ADD $ SIGN)'?>
                        </label>
                      <?} else {?>
                        <label class="control-label col-md-2 " for="con<?=$syscon['config_id']?>"> 
                          <?=humanize($syscon['config_variable'])?>
                        </label>
                      <?}?>

                      <div class="col-md-9">
                        <?if($syscon['config_variable'] == 'merchant'){?>
                            <!--<input  type="text" name="config_attr[<?=$syscon['config_id']?>]"  value="<?=$syscon['config_value']?>"  id="con<?=$syscon['config_id']?>" class="form-control"/>-->
                            
                            <select name="config_attr[<?=$syscon['config_id']?>]" id="con<?=$syscon['config_id']?>" class="form-control">
                              <option value="stripe" <?if($syscon['config_value'] == 'stripe'){?>selected<?}?>>Stripe</option>
                              <!-- <option value="authorize" </?if($syscon['config_value'] == 'authorize'){?>selected</?}?>>Authorize</option> -->
                            </select>
                        <?} else {?>                            
                            <input  type="text" name="config_attr[<?=$syscon['config_id']?>]"  value="<?=$syscon['config_value']?>"  id="con<?=$syscon['config_id']?>" class="form-control"/>
                        <?}?>
                      </div>

                </div>
                <?endif?>
              <?endforeach?>  
              
              <!-- <div style="padding-top:25px;"><h4>Stripe Related Information</h4>
              </div> -->
            <div>
              <?foreach ($configuration as $syscon): ?>
              <?if($syscon['config_variable'] == 'stripe_publishable_key' || $syscon['config_variable'] == 'stripe_secret_key'):?>
              <div class="form-group ">
                  <label class="control-label col-md-2 " for="con<?=$syscon['config_id']?>"> 
                      <?=humanize($syscon['config_variable'])?>
                  </label>

                  <div class="col-md-9">
                    <input  type="text" name="config_attr[<?=$syscon['config_id']?>]"  value="<?=$syscon['config_value']?>"  id="con<?=$syscon['config_id']?>" class="form-control"/>
                  </div>
              </div>
              <?endif?>
              <?endforeach?>  
            </div>
            
            <!-- <div style="padding-top:25px;"><h4>Merchant Related Information</h4>
              </div> -->
            <div>
              <?foreach ($configuration as $syscon): ?>
              <?if($syscon['config_variable'] == 'authorize_transaction_key' || $syscon['config_variable'] == 'authorize_login_id' || $syscon['config_variable'] == 'authorize_client_key' || $syscon['config_variable'] == 'authorize_environment'):?>
              <div class="form-group ">
                  <?if($syscon['config_variable'] == 'authorize_environment'){?>
                        <label class="control-label col-md-2 " for="con<?=$syscon['config_id']?>"> 
                          <?=humanize($syscon['config_variable']).'(Type sandbox or production)'?>
                        </label>
                  <?} else {?>
                        <label class="control-label col-md-2 " for="con<?=$syscon['config_id']?>"> 
                          <?=humanize($syscon['config_variable'])?>
                        </label>
                  <?}?>

                  <div class="col-md-9">
                    <!--<input  type="text" name="config_attr[<?=$syscon['config_id']?>]"  value="<?=$syscon['config_value']?>"  id="con<?=$syscon['config_id']?>" class="form-control"/>-->
                    <?if($syscon['config_variable'] == 'authorize_environment'){?>
                            <!--<input  type="text" name="config_attr[<?=$syscon['config_id']?>]"  value="<?=$syscon['config_value']?>"  id="con<?=$syscon['config_id']?>" class="form-control"/>-->
                            
                            <select name="config_attr[<?=$syscon['config_id']?>]" id="con<?=$syscon['config_id']?>" class="form-control">
                              <option value="sandbox" <?if($syscon['config_value'] == 'sandbox'){?>selected<?}?>>Sandbox</option>
                              <option value="production" <?if($syscon['config_value'] == 'production'){?>selected<?}?>>Production</option>
                            </select>
                        <?} else {?>                            
                            <input  type="text" name="config_attr[<?=$syscon['config_id']?>]"  value="<?=$syscon['config_value']?>"  id="con<?=$syscon['config_id']?>" class="form-control"/>
                        <?}?>
                  </div>
              </div>
              <?endif?>
              <?endforeach?>  
            </div>

             
            <!-- <div style="padding-top:25px;"><h4>Fedex Related Information</h4>
              </div> -->
            <div>
              <?foreach ($configuration as $syscon): ?>
              <?if($syscon['config_variable'] == 'fedex_rates_url' || $syscon['config_variable'] == 'fedex_auth_url' || $syscon['config_variable'] == 'fedex_account_no'):?>
              <div class="form-group ">
                  <label class="control-label col-md-2 " for="con<?=$syscon['config_id']?>"> 
                      <?=humanize($syscon['config_variable'])?>
                  </label>

                  <div class="col-md-9">
                    <input  type="text" name="config_attr[<?=$syscon['config_id']?>]"  value="<?=$syscon['config_value']?>"  id="con<?=$syscon['config_id']?>" class="form-control"/>
                  </div>
              </div>
              <?endif?>
              <?endforeach?>  
            </div>
        </section>

        

      <script>

        $().ready(function() {

          // validate the <?=(isset($form_id))?$form_id:'' ?>

          $("#<?=(isset($form_id))?$form_id:''?>").validate({

            rules:{ <?=rtrim((isset($validation_string))?$validation_string:'', ",") ?> } ,

            errorElement:'span' ,

            errorClass:'has-error help-block',

            highlight: function(element, errorClass, validClass) {

              $(element).closest(".form-group").addClass("has-error");

            },

            unhighlight: function(element, errorClass, validClass) {

              $(element).closest(".form-group").removeClass("has-error");

            },

            invalidHandler: function(event, validator) {

            // 'this' refers to the form AdminToastr

            var errors = validator.numberOfInvalids();

            console.log(errors);



              if (errors) {

                var message = 'Failed to validate form. Total of ' + errors + ' invalid fields found.';

                AdminToastr.error(message, "Form Submission Failed");

              } 

            }

          });

        });

      </script>



      <div class="form-actions">

            <div class="row">

              <div class="col-md-offset-3 col-md-9">

                <button type="submit" class="btn green">Submit</button>

                <!--<button type="button" class="btn default">Cancel</button>-->

              </div>

            </div>

          </div>

        </form>

        <!-- END FORM-->

      </div>

      <!-- END VALIDATION STATES-->

    </div>

  </div>

</div>

<script>

  $(document).ready(function() {    

      Metronic.init(); // init metronic core components

      QuickSidebar.init(); // init quick sidebar

      Demo.init(); // init demo features

      UIAlertDialogApi.init(); //UI Alert API

      <?if((isset($error)))

          echo "AdminToastr.error('".str_replace("\n","",validation_errors('<div>', '</div></br>'))."');";

      ?>

  });

</script>

