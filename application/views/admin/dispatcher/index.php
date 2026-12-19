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

      <ol class="breadcrumb">
        <li class="">
                              <i class="clip-home-3"></i>
                              <!-- <a href="http://localhost/nancy_ryno_dev/admin/home/">Home</a> -->
                              <a href="<?php echo base_url();?>portal/dashboard/">Home</a>
                              
                           </li>
      </ol>
   </div>
</div>
<!-- Dashboard Title start -->
<div class="row">
   <div class="col-md-12">
      <div class="inner-page-header">
         <h1>
           Technicians  <!-- <small>overview &amp; stats </small> -->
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
               <i class="fa fa-shopping-cart"></i>Technicians List 
               <!-- <small>Add Details to Testimonial</small> -->
            </div>
         </div>
         <div class="portlet-body form">
            <br>
            <table id="tabs">
               <thead>
                  <tr>
                     <th>ID</th>
                     <th>Name</th>
                     <th>Email</th>
                     <th>Phone</th>
                     <th>Technician Type</th>
                     <th>Status</th>
                     <th>Availability</th>
                     <!-- <th>Actions</th> -->
                  </tr>
               </thead>
               <tbody>
                  <?php foreach($techician_lists as $val)
                     {
                       ?>
                  <tr>
                     <td><?php echo $val->signup_id ; ?></td>
                     <td><?php echo $val->signup_firstname.''.$val->signup_lastname; ?></td>
                     <td><?php echo $val->signup_email ; ?></td>
                     <!-- <td><span class="statuss"><?php echo $val->signup_contact; ?></span></td> -->
                     <td><?php echo $val->signup_contact; ?></td>
                     <td><?php echo $val->signup_techanican_type;?></td>
                        <td>
                        <?php if($val->signup_status  == 0) { ?>
                        <label class="btn btn-danger" style="border-radius: 17px!important;">Active</label>
                        <?php } else { ?>
                          <label  class="btn btn-success" style="border-radius: 17px!important;">Inactive</label>
                        <?php } ?>
                      </td>
                       <td>
                        <?php if($val->signup_availablity == 0) { ?>
                        <label class="btn btn-danger" style="border-radius: 17px!important;">Busy</label>
                        <?php } else { ?>
                          <label  class="btn btn-primary" style="border-radius: 17px!important;">Available</label>
                        <?php } ?>
                      </td>
                 <!--     <td>
                        <?php if($val->signup_availablity == 0) { ?>
                        <button type="button" class="btn btn-primary" onclick="availability(<?php echo $val->signup_id;?>,'1')">Available</button>
                      
                        <?php } else { ?>
                     <button type="button" class="btn btn-danger" onclick="availability(<?php echo $val->signup_id;?>,'0')">Busy</button>
                        <?php } ?>
                      </td> -->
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

   
   function availability(queryid,status)
   {
                $.ajax({
                      url:'<?php echo base_url();?>portal/technician_status',
                      method:'POST',
                      data:{
                          queryid:queryid,
                          status:status
                      },
                     success:function(data){
   
                    AdminToastr.success(data);
                    setInterval(function(){   location.reload(); }, 1000);
                  
                     }
                  });
   }
   
   //  function queryRevision(queryid)
   // {
   //              $.ajax({
   //                    url:'<?php echo base_url();?>portal/queryRevision',
   //                    method:'POST',
   //                    data:{
   //                        queryid:queryid
   //                    },
   //                   success:function(data){
   
   //                  AdminToastr.success(data);
   //                  setInterval(function(){   location.reload(); }, 2000);
                  
   //                   }
   //                });
   // }
    
</script>