<style>
   table {
   font-family: arial, sans-serif;
   border-collapse: collapse;
   width: 100%;
   }
   td, th {
   border: 1px solid #dddddd;
   text-align: left;
   padding: 8px;
   }
   tr:nth-child(even) {
   background-color: #dddddd;
   }
</style>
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
               <i class="fa fa-shopping-cart"></i> Complete Query / Complaint 
               <!-- <small>Add Details to Testimonial</small> -->
            </div>
         </div>
         <div class="portlet-body form">
            <br>
            <table id="tabs">
               <thead>
                  <tr>
                     <th>ID</th>
                     <th>Subject</th>
                     <th>Description</th>
                     <th>Status</th>
                     <th>Assign To</th>
                     <th>Created At</th>
                     <th>Complete At</th>
                     <th>Customer Status</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  <?php foreach($queries_complete as $val)
                     {
                       ?>
                  <tr>
                     <td><?php echo $val->query_id; ?></td>
                     <td><?php echo $val->query_subject; ?></td>
                     <td><?php echo $val->query_description; ?></td>
                     <td><span class="statuss"><?php echo $val->query_status; ?></span></td>
                     <td>
                        <?php if($val->query_assign_to > 0)
                           { 
                             echo $val->signup_firstname.' '.$val->signup_lastname;
                           }
                           else{
                                echo "";
                              } ?>
                     </td>
                     <td><?php echo $val->query_created_at; ?></td>
                     <td><?php echo $val->query_completed_at;?></td>
                     <td><?php if($val->query_customer_status) {?><span class="statuss"><?php echo $val->query_customer_status;?> </span><?php } ?></td>
                      <th><a href="<?php echo base_url();?>admin/query/queryView?id=<?php echo $val->query_id;?>" class="btn green">View</a></th>
                  </tr>
               </tbody>
               <?php } ?>
            </table>
         </div>
         <!-- END VALIDATION STATES-->
      </div>
   </div>
</div>
<script src="<?php echo base_url();?>assets/front_assets/js/bootstrap.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap.min.js"></script>
<script>
   $(document).ready(function() {
       $('#tabs').DataTable({
          
       });
   } );
</script>