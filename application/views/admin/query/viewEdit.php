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
      <ol class="breadcrumb">
         <li class="">
            <i class="clip-home-3"></i>
            <a href="<?php echo base_url();?>/portal/dashboard/">Home</a>
         </li>
      </ol>
   </div>
</div>
<!-- Dashboard Title start -->
<div class="row">
   <div class="col-md-12">
      <div class="inner-page-header">
         <h1>
            Query/Complaint  <!-- <small>overview &amp; stats </small> -->
         </h1>
      </div>
   </div>
</div>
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
         <form class="cmxform form-horizontal tasi-form" id="portal-queries"  >
            <div class="form-body">
               <div class="alert alert-danger display-hide">
                  <button class="close" data-close="alert"></button>
                  You have some form errors. Please check below.
               </div>
               <div class="alert alert-success display-hide">
                  <button class="close" data-close="alert"></button>
                  Your form validation is successful!
               </div>
               <input class=" form-control " id="query_id" name="query[query_id]" type="hidden" value="<?php echo $query_edit->query_id; ?>">
               <div class="form-group ">
                  <label class="control-label col-md-2 ">
                  Subject
                  </label>
                  <div class="col-md-3">
                     <input class=" form-control " id="query_subject" name="query[subject]" type="text" value="<?php echo $query_edit->query_subject;?>" readonly>
                  </div>
               </div>
               <div class="form-group ">
                  <label class="control-label col-md-2 ">
                  Description
                  </label>
                  <div class="col-md-9">
                     <textarea class="form-control " id="query_description" rows="12" name="query[description]" readonly><?php echo $query_edit->query_description;?></textarea>
                  </div>
               </div>
               <?php if($query_edit->query_amount > 0)
               { ?>
               <div class="form-group ">
                  <label class="control-label col-md-2 ">
                  Currency
                  </label>
                  <div class="col-md-3">
                     <input class=" form-control " type="text" value="<?php echo $query_edit->query_currency;?>" readonly>
                  </div>
               </div>
               <div class="form-group ">
                  <label class="control-label col-md-2 ">
                  Amount
                  </label>
                  <div class="col-md-3">
                     <input class=" form-control "  type="text" value="<?php echo $query_edit->query_amount;?>" readonly>
                  </div>
               </div>
                <?php } else { ?>
               <div class="form-group ">
                  <label class="control-label col-md-2 ">
                  Add Currency<span class="required">* </span>
                  </label>
                  <div class="col-md-3">
                     <select name="query[query_currency]" class=" form-control " id="query_currency">
                                 <option value="USD" selected="selected">United States Dollars</option>
                                <option value="EUR">Euro</option>
                                <option value="GBP">United Kingdom Pounds</option>
                                <option value="DZD">Algeria Dinars</option>
                                <option value="ARP">Argentina Pesos</option>
                                <option value="AUD">Australia Dollars</option>
                                <option value="ATS">Austria Schillings</option>
                                <option value="BSD">Bahamas Dollars</option>
                                <option value="BBD">Barbados Dollars</option>
                                <option value="BEF">Belgium Francs</option>
                                <option value="BMD">Bermuda Dollars</option>
                                <option value="BRR">Brazil Real</option>
                                <option value="BGL">Bulgaria Lev</option>
                                <option value="CAD">Canada Dollars</option>
                                <option value="CLP">Chile Pesos</option>
                                <option value="CNY">China Yuan Renmimbi</option>
                                <option value="CYP">Cyprus Pounds</option>
                                <option value="CSK">Czech Republic Koruna</option>
                                <option value="DKK">Denmark Kroner</option>
                                <option value="NLG">Dutch Guilders</option>
                                <option value="XCD">Eastern Caribbean Dollars</option>
                                <option value="EGP">Egypt Pounds</option>
                                <option value="FJD">Fiji Dollars</option>
                                <option value="FIM">Finland Markka</option>
                                <option value="FRF">France Francs</option>
                                <option value="DEM">Germany Deutsche Marks</option>
                                <option value="XAU">Gold Ounces</option>
                                <option value="GRD">Greece Drachmas</option>
                                <option value="HKD">Hong Kong Dollars</option>
                                <option value="HUF">Hungary Forint</option>
                                <option value="ISK">Iceland Krona</option>
                                <option value="INR">India Rupees</option>
                                <option value="IDR">Indonesia Rupiah</option>
                                <option value="IEP">Ireland Punt</option>
                                <option value="ILS">Israel New Shekels</option>
                                <option value="ITL">Italy Lira</option>
                                <option value="JMD">Jamaica Dollars</option>
                                <option value="JPY">Japan Yen</option>
                                <option value="JOD">Jordan Dinar</option>
                                <option value="KRW">Korea (South) Won</option>
                                <option value="LBP">Lebanon Pounds</option>
                                <option value="LUF">Luxembourg Francs</option>
                                <option value="MYR">Malaysia Ringgit</option>
                                <option value="MXP">Mexico Pesos</option>
                                <option value="NLG">Netherlands Guilders</option>
                                <option value="NZD">New Zealand Dollars</option>
                                <option value="NOK">Norway Kroner</option>
                                <option value="PKR">Pakistan Rupees</option>
                                <option value="XPD">Palladium Ounces</option>
                                <option value="PHP">Philippines Pesos</option>
                                <option value="XPT">Platinum Ounces</option>
                                <option value="PLZ">Poland Zloty</option>
                                <option value="PTE">Portugal Escudo</option>
                                <option value="ROL">Romania Leu</option>
                                <option value="RUR">Russia Rubles</option>
                                <option value="SAR">Saudi Arabia Riyal</option>
                                <option value="XAG">Silver Ounces</option>
                                <option value="SGD">Singapore Dollars</option>
                                <option value="SKK">Slovakia Koruna</option>
                                <option value="ZAR">South Africa Rand</option>
                                <option value="KRW">South Korea Won</option>
                                <option value="ESP">Spain Pesetas</option>
                                <option value="XDR">Special Drawing Right (IMF)</option>
                                <option value="SDD">Sudan Dinar</option>
                                <option value="SEK">Sweden Krona</option>
                                <option value="CHF">Switzerland Francs</option>
                                <option value="TWD">Taiwan Dollars</option>
                                <option value="THB">Thailand Baht</option>
                                <option value="TTD">Trinidad and Tobago Dollars</option>
                                <option value="TRL">Turkey Lira</option>
                                <option value="VEB">Venezuela Bolivar</option>
                                <option value="ZMK">Zambia Kwacha</option>
                                <option value="EUR">Euro</option>
                                <option value="XCD">Eastern Caribbean Dollars</option>
                                <option value="XDR">Special Drawing Right (IMF)</option>
                                <option value="XAG">Silver Ounces</option>
                                <option value="XAU">Gold Ounces</option>
                                <option value="XPD">Palladium Ounces</option>
                                <option value="XPT">Platinum Ounces</option>
                     </select>
                  </div>
               </div>
                <div class="form-group ">
                  <label class="control-label col-md-2 ">
                  Amount
                  </label>
                  <div class="col-md-3">
                     <input class=" form-control " id="query_amount" name="query[query_amount]" type="text" >
                  </div>
               </div>
               <div class="form-actions">
                  <div class="row">
                     <div class="col-md-offset-3 col-md-9">
                        <button type="button" class="btn green " onclick="addAmount()">Add</button>
                     </div>
                  </div>
               </div>
             <?php } ?>
         </form>
         </div>
         <!-- END VALIDATION STATES-->
      </div>
   </div>
</div>
<!-- Login and forgot pass ajax start-->
<script type="text/javascript">
 function addAmount()
 {
  var Currency=$('#query_currency').val();
  var Amount=$('#query_amount').val();
  var query_id=$('#query_id').val();
  alert(query_id);
                $.ajax({
                      url:'<?php echo base_url();?>admin/query/addqueryamount',
                      method:'POST',
                      data:{
                          Currency:Currency,
                          Amount:Amount,
                          query_id:query_id,
                      },
                     success:function(data){
   
                    AdminToastr.success(data);
                    setInterval(function(){   location.reload(); }, 2000);
                  
                     }
                  });
 }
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
<script>
   new WOW().init();
</script>