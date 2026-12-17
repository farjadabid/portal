<? global $config;
$model_heads = explode(",", $dt_params['dt_headings']);
?>
<div class="row">
    <div class="col-md-12">
        <!-- BEGIN VALIDATION STATES-->
        <div class="tabbable tabbable-custom boxless tabbable-reversed">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#tab_0" data-toggle="tab">
                        Detail </a>
                </li>
                <? if ($form_data) { ?>
                    <li class="">
                        <a href="#tab_1" data-toggle="tab">
                            Change Password </a>
                    </li>
                <? } ?>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="tab_0">
                    <div class="portlet box green">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-shopping-cart"></i><?= humanize($class_name) ?>
                                <small>Add Details to <?= humanize($class_name) ?></small>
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
                            <? $this->load->view("admin/widget/form_generator"); ?>
                     <!--        <form class="cmxform form-horizontal tasi-form" >
                          <div class="form-body">
                                    <div class="form-group">
                                        <label class="control-label col-md-2 ">
                                                Email<span class="required">* </span>
                                        </label>
                                        <div class="col-md-3">
                                            <input class=" form-control " id="signup-signup_email" name="signup_email" type="text" required>
                                            
                                            <input class=" form-control " id="signup-signup_user" name="signup_user" type="hidden" value="Dispatcher">
                                            <input class=" form-control " id="signup-signup_status" name="signup_status" type="hidden" value="1">

                                        </div>
                                    </div><div class="form-group">
                                        <label class="control-label col-md-2 ">
                                                Password<span class="required">* </span>
                                        </label>
                                        <div class="col-md-3">
                                            <input class=" form-control " id="signup-signup_password" name="signup_password" type="password" required>
                                            
                                            
                                        </div>
                                    </div>                      </div>

                    <div class="form-actions">
                        <div class="row">
                          <div class="col-md-offset-3 col-md-9">
                     <button class="btn btn-succes green" type="button" id="buttonSearch" onclick="gt()">Add Dispatcher</button>
                                      </div>
                        </div>
                    </div>

                </form> -->
                            <!-- END FORM-->
                        </div>
                        <!-- END VALIDATION STATES-->
                    </div>
                </div>
                <?
                // Images only in edit mode.
                if ($form_data) {
                    ?>
                    <div class="tab-pane" id="tab_1">
                        <div class="portlet box green">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-shopping-cart"></i><?= humanize($class_name) ?>
                                    <small>Change Password</small>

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
                                <? $this->load->view("admin/widget/change_password");?>
                                <!-- END FORM-->
                            </div>
                            <!-- END VALIDATION STATES-->
                        </div>
                    </div>

                    <div class="tab-pane" id="tab_2">
                        <div class="portlet box green">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-shopping-cart"></i><?= humanize($class_name) ?>
                                    <small>Subset for <?= humanize($class_name) ?></small>

                                </div>
                                <div class="tools">
                                    <a href="javascript:;" class="collapse">
                                    </a>
                                    <a href="javascript:;" class="reload">
                                    </a>
                                </div>
                            </div>
                            <!-- END VALIDATION STATES-->
                        </div>
                    </div>
                <? } ?>
            </div>
        </div>

    </div>
</div>
<script>
    function gt() {
    var signup_email=$("#signup-signup_email").val();
    var signup_user=$("#signup-signup_user").val();
    var signup_status=$("#signup-signup_status").val();
    var signup_password=$("#signup-signup_password").val();
    if(signup_email == '')
    {
     AdminToastr.error('Email Rerquired');
     return false;
    }
    else if(!signup_password)
    {
     AdminToastr.error('Password Rerquired');
     return false;
    }
    else
    {
                 $.ajax({
                      url:'<?php echo base_url();?>admin/Dispatcher/add_dispatcher',
                      method:'POST',
                      data:{
                          signup_email:signup_email,
                          signup_user:signup_user,
                          signup_status:signup_status,
                          signup_password:signup_password
                      },
                     success:function(data){
                        if(data=='Dispatcher Added successfully.')
                        {
                         AdminToastr.success(data);
                        }
                        else
                        {
                         AdminToastr.error(data);
                        }
                   }
                  });
     }
    }
</script>