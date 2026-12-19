  
 <div class="main-content">
               <!-- BEGIN SAMPLE PORTLET CONFIGURATION MODAL FORM-->
               <div class="modal fade" id="portlet-config" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                     <div class="modal-content">
                        <div class="modal-header">
                           <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                           <h4 class="modal-title">Modal title</h4>
                        </div>
                        <div class="modal-body">
                           Widget settings form goes here
                        </div>
                        <div class="modal-footer">
                           <button type="button" class="btn blue">Save changes</button>
                           <button type="button" class="btn default" data-dismiss="modal">Close</button>
                        </div>
                     </div>
                     <!-- /.modal-content -->
                  </div>
                  <!-- /.modal-dialog -->
               </div>
               <!-- END SAMPLE PORTLET CONFIGURATION MODAL FORM-->
               <div class="container" style="min-height: 760px;">
                  <!-- BEGIN BREADCRUMBS -->
                  <div class="row">
                     <div class="col-sm-12">
                        <!-- start: STYLE SELECTOR BOX -->
                        <div id="style_selector" class="hidden-xs">
                           <div id="style_selector_container">
                              <div class="style-main-title">
                                 Style Selector
                              </div>
                              <div class="box-title">
                                 5 Predefined Color Schemes
                              </div>
                              <div class="images icons-color">
                                 <a id="light" href="#"><img class="active" alt="" src="http://localhost/nancy_ryno_dev/assets/admin/img/lightgrey.png"></a>
                                 <a id="dark" href="#"><img alt="" src="http://localhost/nancy_ryno_dev/assets/admin/img/darkgrey.png"></a>
                                 <a id="black_and_white" href="#"><img alt="" src="http://localhost/nancy_ryno_dev/assets/admin/img/blackandwhite.png"></a>
                                 <a id="navy" href="#"><img alt="" src="http://localhost/nancy_ryno_dev/assets/admin/img/navy.png"></a>
                                 <a id="green" href="#"><img alt="" src="http://localhost/nancy_ryno_dev/assets/admin/img/green.png"></a>
                              </div>
                              <div style="height:25px;line-height:25px; text-align: center">
                                 <a class="clear_style" href="#">
                                 Clear Styles
                                 </a>
                                 <a class="save_style" href="#">
                                 Save Styles
                                 </a>
                              </div>
                           </div>
                           <div class="style-toggle close"></div>
                        </div>
                        <!-- end: STYLE SELECTOR BOX -->
                        <ol class="breadcrumb">
                           <li class="">
                              <i class="clip-home-3"></i>
                              <a href="http://localhost/nancy_ryno_dev/admin/home/">Home</a>
                           </li>
                        </ol>
                     </div>
                  </div>
                  
                  <!-- Dashboard Title start -->
                  <div class="row">
                     <div class="col-md-12">
                        <div class="inner-page-header">
                           <h1>Query/Complaint  <!-- <small>overview &amp; stats </small> --></h1>
                        </div>
                     </div>
                  </div>
                  <!-- Dashboard Title end -->
                  <!-- Blocks start -->
                  
                 
                  <!-- end: Inquiry chart -->
                  <!-- end: FULL CALENDAR PANEL -->
                  <!-- END DASHBOARD STATS -->
                  <div class="clearfix"></div>
                  <!-- Event modal start -->
                  <div id="event-management" class="modal fade" tabindex="-1" data-width="760" style="display: none;">
                     <div class="modal-dialog">
                        <div class="modal-content">
                           <div class="modal-header">
                              <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                              <h4 class="modal-title">Event Management</h4>
                           </div>
                           <div class="modal-body">
                              Widget settings form goes here
                           </div>
                           <div class="modal-footer">
                              <button type="button" data-dismiss="modal" class="btn btn-light-grey">
                              Close
                              </button>
                              <button type="button" class="btn btn-danger remove-event no-display">
                              <i class="fa fa-trash-o"></i> Delete Event
                              </button>
                              <button type="submit" class="btn btn-success save-event">
                              <i class="fa fa-check"></i> Save
                              </button>
                           </div>
                        </div>
                        <!-- /.modal-content -->
                     </div>
                     <!-- /.modal-dialog -->
                  </div>
                  <div class="row">
   <div class="col-md-12">
      <!-- BEGIN VALIDATION STATES-->
      <div class="portlet box green">
         <div class="portlet-title">
            <div class="caption">
               <i class="fa fa-shopping-cart"></i>Query / Complaint 
               <!-- <small>Add Details to Testimonial</small> -->
            </div>
      
         </div>
         <div class="portlet-body form">
            <!-- BEGIN FORM-->
                   <form class="cmxform form-horizontal tasi-form" id="assign-queries" action="<?=g('base_url')?>admin/query/assignto" method="post">
               <div class="form-body">
                  <div class="alert alert-danger display-hide">
                     <button class="close" data-close="alert"></button>
                     You have some form errors. Please check below.
                  </div>
                  <div class="alert alert-success display-hide">
                     <button class="close" data-close="alert"></button>
                     Your form validation is successful!
                  </div>
                  <input class=" form-control " id="query_userid" name="assign[query_id]" type="hidden" value="<?php echo $query_id; ?>">
                  <div class="form-group ">
                     <label class="control-label col-md-2 ">
                     Assign To<span class="required">* </span>
                     </label>
                     <div class="col-md-3">
                        <!-- <input class=" form-control " id="query_subject" name="query[subject]" type="text" value=""> -->
                        <select class=" form-control " id="assign_user_id" name="assign[query_user_id]" >
                          <option value="">Select User To Assign</option>
                         <?php foreach($users as $val)
                         { ?>
                          <option value="<?php echo $val->signup_id;?>"><?php echo $val->signup_firstname.' '. $val->signup_lastname; ?></option>
                         <?php } ?>
                         </select>
                     </div>
                  </div>
             <!--      <div class="form-group ">
                     <label class="control-label col-md-2 ">
                     Description<span class="required">* </span>
                     </label>
                     <div class="col-md-9">
                        <textarea class="form-control " id="query_description" rows="12" name="query[description]"></textarea>
                     </div>
                  </div> -->
                
               <div class="form-actions">
                  <div class="row">
                     <div class="col-md-offset-3 col-md-9">
                        <button type="submit" class="btn green " id="assign_queries_send">Assign</button>
                     </div>
                  </div>
               </div>
            </form>
       <!--      <script>
               $(document).ready(function() {
                // validate the testimonial-form-id 
                $("#testimonial-form-id").validate({
                  rules:{ 'testimonial[testimonial_image]' : 'required' } ,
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
            </script> -->
            <!-- END FORM-->
         </div>
         <!-- END VALIDATION STATES-->
      </div>
   </div>
</div>
   <script src="<?php echo base_url();?>assets/front_assets/js/bootstrap.min.js"></script>


<!-- Login and forgot pass ajax start-->
<script type="text/javascript">
    $(document).ready(function () {
        var $form = $('#assign-queries');
    
        // On submit login action start
        //$form.submit(function(event) {
         $('#assign_queries_send').click(function (event) {

            // Get input data
            // var query_subject = $('#query_subject').val();
            // alert(query_subject);
            var assign_userid = $('#assign_userid').val();
            var query_userid = $('#query_userid').val();

            // Define regular expression
            var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;

            // Checking fields (both fields empty)
            // if ((query_userid == '') && (query_description == '')) {
            //     AdminToastr.error('<span for="%s" style="color:#fff" class="has-error help-block">Subject field is required.</span>' +
            //     '<span for="%s" style="color:#fff" class="has-error help-block">Description field is required.</span>', 'Error');
            // }
            // Email validation
             if (query_userid == '') {
                AdminToastr.error('<span for="%s" style="color:#fff" class="has-error help-block">Assign field is required.</span>');
            }
            // else if (!regex.test(query_subject)) {
            //     AdminToastr.error('<span for="%s" style="color:#fff" class="has-error help-block">Invalid email address</span>');
            // }
            // Password validation
            // else if (query_description == '') {
            //     AdminToastr.error('<span for="%s" style="color:#fff" class="has-error help-block">Description field is required.</span>');
            // }
            else {
                // Disable the submit button to prevent repeated clicks:
                $form.find('#assign_queries_send').prop('disabled', true);
                // Get form
                var form = $(this).closest('form');
                // Get action url
                var url = form.attr('action');
                // Get form data
                var data = form.serialize();
                Loader.show();
                setTimeout(function () {
                    // Submit action
                    var response = AjaxRequest.fire(url, data);
                    // Register success
                    if (response.status) {
                      console.log(response);
                        $form.find('#assign_queries_send').prop('disabled', false);
                        // Reset form
                        $form[0].reset();
                        // Redirect to Time line page //window.location.href =
response.refer; // location.reload(); 
                location.replace('<?php echo base_url();?>admin/query');

                    }
                    // Register fail
                    else {
                        // Enable form
                        $form.find('#assign_queries_send').prop('disabled', false);

                    }
                },1000);

            }

            return false;
        })
        // On submit login action end

      
        // Submit Form Modal End
    });
</script>

        <script src="<?php echo base_url();?>assets/front_assets/js/bootstrap.min.js"></script>
    <!-- <script src="<?php echo base_url();?>assets/front_assets/js/slick/slick.js"></script> -->
    <script src="<?php echo base_url();?>assets/front_assets/js/slick/slick.min.js"></script>
    <script src="<?php echo base_url();?>assets/front_assets/js/custom.js"></script>
    <script src="<?php echo base_url();?>assets/front_assets/js/jquery.mixitup.min.js"></script>
    <script src="<?php echo base_url();?>assets/front_assets/js/wow.min.js"></script>
    <script src="<?php echo base_url();?>assets/front_assets/js/toastr.js"></script>
    <script src="<?php echo base_url();?>assets/front_assets/js/notifications.js"></script>
    <script src="<?php echo base_url();?>assets/front_assets/js/tkd_script.js"></script>
    <script src="<?php echo base_url();?>assets/front_assets/js/g-script.js"></script>

<script>
    $(document).ready(function(){
        
    });
</script>
<!-- <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.3/jquery.easing.min.js"></script> -->

   <script>
  new WOW().init();
</script>