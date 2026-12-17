<!-- <?php echo $id;?> -->
<style>
.inac{
    background-color: #e7505a;
    text-align: center;
    color: white;
        font-weight: bold
}
.act{
    background-color: #00b315;
    text-align: center;
    color: white;
        font-weight: bold
}
</style>
<?php 
$detail=$this->db->query("SELECT * FROM `fb_pay_code_setup` WHERE `pay_code_setup_client_id` ='".$id."' AND `pay_code_setup_status` =1 ")->result();
$pay_codedetails=$this->db->query("SELECT * FROM `fb_pay_code_setup` WHERE `pay_code_setup_id` ='".$_GET['code']."'")->row();

?>
<link href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap.min.css" rel="stylesheet" type="text/css"/>
<div class="col-md-12">
   <!-- BEGIN VALIDATION STATES-->
   <div class="tabbable tabbable-custom boxless tabbable-reversed">
      <div class="tab-content">
         <div class="tab-pane active" id="tab_0">
            <div class="portlet box green">
               <div class="portlet-body form">
                  <!-- BEGIN FORM-->
                  <form class="cmxform form-horizontal tasi-form" method="POST" action="<?php echo base_url();?>admin/prospective_clients/pay_code_setup" enctype="multipart/form-data" >
                     <div class="form-body">
                    <input type="hidden" name="id" value="<?php echo $id;?>">
                    <input type="hidden" name="editid" value="<?php echo $pay_codedetails->pay_code_setup_id;?>">

                        <div class="form-group ">
                           <label class="control-label col-md-2 ">
                           Pay Code 1<span class="required"> </span>
                           </label>
                           <div class="col-md-3">
                             <select style="WIDTH: 214px" id="select1" name="code1" class=" form-control" required>
                             	<?php if(!empty($pay_codedetails->pay_code_setup_code_one))
                             	{ ?>
							   <option value="<?php echo $pay_codedetails->pay_code_setup_code_one;?>"selected><?php echo $pay_codedetails->pay_code_setup_code_one;?></option>
							    <?php } ?>
							   <option>3 - After Hours response</option>
							   <option>17 - 2 - 4 Hour response</option>
							   <option>6 - CompUsa</option>
							   <option>7 - PER INCIDENT</option>
							   <option>13 -Day Rate</option>
							   <option>4 - Install</option>
							   <option>3 - After Hours</option>
							   <option>1 - ASAP</option>
							   <option>2 - Four Hr Response</option>
							   <option>5 - DeInstall</option>
							   <option>4 - Flexgrow Installs</option>
							   <option>7-Special Project Marriott/Apple</option>
							   <option>12-Cabling</option>
							   <option>17-Four hr Response</option>
							   <option>1 - ASAP  2 hrs or less</option>
							   <option>2 - Regular 4 hr</option>
							   <option>3 - After Hours</option>
							   <option>4 - Installation</option>
							   <option>5 - De-install</option>
							   <option>17 - 2 -4 Hrs</option>
							   <option>13 - Day Rate</option>
							   <option>7 - Per Incident</option>
							   <option>7 - A/H - After Hours</option>
							   <option>2 - Upgrade</option>
							   <option>3 - After Hours</option>
							   <option>1 - Two Hour</option>
							   <option>4 - Installs</option>
							   <option>5 - Deinstalls</option>
							   <option>13 - Day Rate</option>
							   <option>7 - P/C</option>
							   <option>1 - ASAP 2 - Hrs or less</option>
							   <option>2 - Regular 4 Hr Response</option>
							   <option>3 - After Hours Response</option>
							   <option>4 - Installation</option>
							   <option>5 - Install</option>
							   <option>13 - Day Rate</option>
							   <option>2 - Troubleshoot</option>
							   <option>1-asap 2 hrs or less</option>
							   <option>2-Regular 4 hour response</option>
							   <option>3-after hours/weekends</option>
							   <option>2 - Regular 4 Hour Response</option>
							   <option>1 - ASAP 2 hours or less</option>
							   <option>17 - 2 -4 hour response</option>
							   <option>3 - After hours response</option>
							   <option>2 - Next Business Day</option>
							   <option>13 - Day Rate for 8 hours</option>
							   <option>1 - Asap 2-Hrs or less</option>
							   <option>13 -Day Rate</option>
							   <option>2 - Regular 4 hour response 8-5</option>
							   <option>7C - CABLING B/H</option>
							   <option>7C A/H - CABLING A/H</option>
							   <option>7 - PER INCIDENT</option>
							   <option>7 A/H - AFTER H0URS</option>
							   <option>1 - Asap 2-Hrs or less</option>
							   <option>2 - Regular 4 Hour Response</option>
							   <option>4 - Installation</option>
							   <option>5 - De- install</option>
							   <option>1 - NBH - W/D</option>
							   <option>2 - Next Day - NBH - W/D</option>
							   <option>3 - Same Day - NBH - W/D</option>
							   <option>4 - Nights - W/D</option>
							   <option>5 - Wkends/ Holidays/OT</option>
							   <option>1 - NBH - W/D</option>
							   <option>2 - Next Day - NBH - W/D</option>
							   <option>3 - Same Day - NBH - W/D</option>
							   <option>4 - Nights - W/D</option>
							   <option>5 - Wkends/ Holidays/OT</option>
							   <option>1 - NBH - W/D</option>
							   <option>2 - Next Day - NBH - W/D</option>
							   <option>3 - Same Day - NBH - W/D</option>
							   <option>4 - Nights - W/D</option>
							   <option>5 - Wkends/ Holidays/OT</option>
							   <option>1 - ASAP 2 hrs or less</option>
							   <option>2 - Four Hr Response</option>
							   <option>3 - After Hours Response</option>
							   <option>4 - Next Business Day</option>
							   <option>5 - Install</option>
							   <option>6 - Deinstalls</option>
							   <option>7 - Weekends/Holidays/OT</option>
							   <option>8 - Day Rate 8 hours</option>
							</select>
                           </div>
                        </div>
                        <div class="form-group ">
                           <label class="control-label col-md-2 ">
                           Pay Code 2<span class="required"></span>
                           </label>
                           <div class="col-md-3">
                              <input class=" form-control " id="prospective_clients-prospective_clients_lastname" name="code2" type="text" required value="<?php echo $pay_codedetails->pay_code_setup_code_two;?>">
                           </div>
                        </div>
                        <div class="form-group ">
                           <label class="control-label col-md-2 ">
                          1st Rate Charge
                           </label>
                           <div class="col-md-3">
                              <input class=" form-control " id="prospective_clients-prospective_clients_job_title" name="first_charge" type="text" required value="<?php echo $pay_codedetails->pay_code_setup_first_charge;?>">
                           </div>
                        </div>
                        <div class="form-group ">
                           <label class="control-label col-md-2 ">
                           2nd Rate charge<span class="required"> </span>
                           </label>
                           <div class="col-md-3">
                              <input class=" form-control " id="prospective_clients-prospective_clients_email" name="second_charge" type="text" required value="<?php echo $pay_codedetails->pay_code_setup_second_charge;?>">
                           </div>
                        </div>
                        <div class="form-group ">
                           <label class="control-label col-md-2 ">
                           1st Rate of pay to Tech
                           </label>
                           <div class="col-md-3">
                              <input class=" form-control " id="prospective_clients-prospective_clients_company" name="first_rate" type="text" required value="<?php echo $pay_codedetails->pay_code_setup_first_rate;?>">
                           </div>
                        </div>
                        <div class="form-group ">
                           <label class="control-label col-md-2 ">
                           2nd Rate of pay to Tech
                           </label>
                           <div class="col-md-3">
                              <input class=" form-control " id="prospective_clients-prospective_clients_website" name="second_rate" type="text" required value="<?php echo $pay_codedetails->pay_code_setup_second_rate;?>">
                           </div>
                        </div>
                        <div class="form-group ">
                           <label class="control-label col-md-2 ">
                           Initial Pay Rate<span class="required"> </span>
                           </label>
                           <div class="col-md-3">
                              <input class=" form-control " id="prospective_clients-prospective_clients_phone" name="initial_pay" type="text" required value="<?php echo $pay_codedetails->pay_code_setup_initial_pay;?>">
                           </div>
                        </div>
                        <div class="form-group ">
                           <label class="control-label col-md-2 ">
                           List order
                           </label>
                           <div class="col-md-3">
                             <select style="WIDTH: 78px" name="list_order"  class=" form-control " required>
                             	<?php if(!empty($pay_codedetails->pay_code_setup_list_order))
                             	{ ?>
                             	<option value="<?php echo $pay_codedetails->pay_code_setup_list_order;?>" selected><?php echo $pay_codedetails->pay_code_setup_list_order;?></option>
                             	<option>1</option>
								<option>2</option>
								<option>3</option>
								<option>4</option>
								<option>5</option>
								<option>6</option>
								<option>7</option>
								<option>8</option>
								<option>9</option>
								<option>10</option>
                             	<?php } else {?>
								<option selected=""></option>
								<option>1</option>
								<option>2</option>
								<option>3</option>
								<option>4</option>
								<option>5</option>
								<option>6</option>
								<option>7</option>
								<option>8</option>
								<option>9</option>
								<option>10</option>
								
							<?php } ?>
							</select>
                           </div>
                        </div>
                         <div class="form-group ">
										<label class="control-label col-md-2 ">
												Status
										</label>
							          	<div class="col-md-3">
							          		<?php if(!empty($pay_codedetails->pay_code_setup_status))
							          		{ ?>
                                         <input type="radio" id="html" name="status" value="1" checked>
                                            <label for="html">Active</label><br>
                                           <input type="radio" id="css" name="status" value="0">
                                                     <label for="css">Inactive</label><br>
							          		<?php } else { ?>
							          			<input type="radio" id="html" name="status" value="1" >
                                            <label for="html">Active</label><br>
							          			    <input type="radio" id="css" name="status" value="0" checked>
                                                     <label for="css">Inactive</label><br>
							            <?php } ?>
							        
							            	
							            	
							            </div>
							        </div>
                     </div>
                     <div class="form-actions">
                        <div class="row">
                           <div class="col-md-offset-3 col-md-9">
                              <!-- <button type="submit" name="submit" value="Save" class="btn green">Save</button> -->
                              <?php if(empty($pay_codedetails->pay_code_setup_id))
                              { ?>
                              	<button type="submit" name="submit" value="SaveNNew" class="btn green">Add</button>
                            <?php  } else { ?>
                      <button type="submit" name="submit" value="Save" class="btn green">Update</button>
                            <?php } ?>
                              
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
   </div>
</div>
       <section class="section-ring-builder-main">

          <div class="container-fluid pro_table">
            <div class="row">
              <div class="col-lg-12">
                <table id="tabs" class="table table-bordered ">
                  <thead>
                    <tr>
                      <th>Id #</th>
                      <th>Pay Code 1</th>
                      <th>Pay Code 2</th>

                      <th>1st Rate Charge</th>
                      <th>2nd Rate charge</th>
                      <th>1st Rate of pay to Tech</th>

                      <th>2nd Rate of pay to Tech</th>
                      <th>Initial Pay Rate</th>
                      <th>List order</th>
                      <th>Status</th>
                      <th>Action</th>

                
                    </tr>
                  </thead>
                  <tbody>
                    <?php  foreach ($detail as $value) { ?>
                    <tr>
                    <td><?php echo $value->pay_code_setup_id;?></td>
                      <td><?php echo $value->pay_code_setup_code_one;?></td>
                      <td><?php echo $value->pay_code_setup_code_two;?></td>
                      <td><?php echo $value->pay_code_setup_first_charge;?></td>
                      <td><?php echo $value->pay_code_setup_second_charge;?></td>
                      <td><?php echo $value->pay_code_setup_first_rate;?></td>
                      <td><?php echo $value->pay_code_setup_second_rate;?></td>
                      <td><?php echo $value->pay_code_setup_initial_pay;?></td>
                      <td><?php echo $value->pay_code_setup_list_order;?></td>
                      <!-- <td><?php echo price($value->diamond_setting_RATE);?></td> -->
                      <!-- <td><i class="fa fa-eye"></i></td> -->
		              <td><?php if($value->pay_code_setup_status == 1) {
		              	echo " <span class='badge badge-success act'>Active</span>";
		              } else { echo "<p class='badge badge-danger inac'>Inactive</p>"; }?>
		              	
		              </td>
                      <th>
                   <!--  <a href="<?php echo base_url();?>admin/prospective_clients/add/<?php echo $id ;?>?code=<?php echo $value->pay_code_setup_id; ?>&status=edit"><button class="btn btn-icon-only yellow" data-model="model_prospective_clients" data-pk="11"><i class="fa fa-edit"></i></button></a> -->
                    <a href="<?php echo base_url();?>admin/prospective_clients/delet_pay_code_setup?id=<?php echo $value->pay_code_setup_id ;?>&clientid=<?php echo $id ;?>"><button title="Delete" class="btn_delete_product btn btn-icon-only red" data-model="model_prospective_clients" data-pk="6"><i class="icon-trash "></i></button></a>
                    </th>
                    </tr>
                   <?php } ?>
                  
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </section>
  <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap.min.js"></script>

  <script>
    $('#tabs').DataTable({
 // "scrollX": true
    });
    </script>