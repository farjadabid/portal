<? global $config;
$model_heads = explode(",", $dt_params['dt_headings']);
?>

<!-- <link rel="stylesheet" href="<?=base_url()?>assets/global/plugins/bootstrap-switch/css/bootstrap-switch.min.css"> -->

<div class="row">
    <div class="col-md-12">
        <!-- BEGIN VALIDATION STATES-->
        <div class="tabbable tabbable-custom boxless tabbable-reversed">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#tab_0" data-toggle="tab">
                        Details </a>
                </li>
                <!-- </?if($form_data){?> -->
                <li class="">
                    <a href="#tab_1" data-toggle="tab">
                        Images </a>
                </li>

                <!-- <li class=""> 
                        <a href="#tab_2" data-toggle="tab">Videos
                            </a>
                    </li> -->

                    

                <!-- </?}?> -->
            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="tab_0">
                    <div class="portlet box green">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-shopping-cart"></i>
                                <small>Add Details to <?= humanize($class_name) ?></small>
                            </div>
                            <!--<div class="tools">
                                <a href="javascript:;" class="collapse">
                                </a>
                                <a href="javascript:;" class="reload">
                                </a>
                            </div>-->
                        </div>
                        <div class="portlet-body form">
                            <!-- BEGIN FORM-->
                            <? $this->load->view("admin/widget/form_generator"); ?>
                            <!-- END FORM-->
                        </div>
                        <!-- END VALIDATION STATES-->
                    </div>
                </div>
                <!-- </? -->
                <!-- // Images only in edit mode. -->



                <!-- if($form_data){?> -->
                <div class="tab-pane" id="tab_1">
                    <div class="portlet box green">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-shopping-cart"></i><?= humanize($class_name) ?>
                                <small><?= humanize($class_name) ?></small>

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
                            <? $this->load->view("admin/booking/uploadpage"); ?>
                            <!-- END FORM-->
                        </div>
                        <!-- END VALIDATION STATES-->
                    </div>
                </div>

                <div class="tab-pane" id="tab_2">
                    <div class="portlet box green">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-shopping-cart"></i>
                                <small><? //humanize($class_name)
                                        ?> Add-ons</small>
                            </div>
                            <div class="tools">
                                <a href="javascript:;" class="collapse">
                                </a>
                                <a href="javascript:;" class="reload">
                                </a>
                            </div>
                        </div>
                        <div class="portlet-body form">
                            <? //$this->load->view("admin/widget/uploadvideos");
                            ?>
                        </div>
                    </div>
                </div>



                <!-- </?}?> -->
            </div>
        </div>
    </div>
</div>

<SCRipt>
    $(document).ready(function() {
    $('select.select2me').select2(); // or use a specific ID/class
});

</SCRipt>
