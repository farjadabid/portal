<?global $config;
$dt_params['dt_headings'] = $dt_params['dt_headings'] ? $dt_params['dt_headings'] : $model_obj->pagination_params['fields'] ;

$model_heads = explode("," , $dt_params['dt_headings'] );

if($this->uri->segment(2) == 'rfq')
{
    echo create_modal_html2("view_product" , "Detail");
}
else
{
    echo create_modal_html("view_product" , "Detail");
}

// if ($class_name == "pricing") {
// // 	$class_name = "Package";
// }
?>
<div class="inner-page-header">

    <?if($this->uri->segment(2)=='admin_order'){?>
    <h1>Add / Edit Orders
        <!--<small>Listing</small> -->
    </h1>
    <?}else{?>
    <h1><?=humanize($class_name)?> <small>Listing</small></h1>
    <?}?>

</div>

<div class="row">

    <div class="col-md-12">

        <!-- Begin: life time stats -->

        <div class="portlet">
            <input type="hidden" id="url_input">
            <div class="portlet-title">
                <div class="actions">
                    <?if(!$dt_params['action']['hide_add_button']){?>
                    <a href="<?=$config['base_url']?>admin/<?=$class_name?>/add" class="btn default yellow-stripe">
                        <i class="fa fa-plus"></i>
                        <span class="hidden-480">
                            Add New
                            <?if($class_name == 'quotations') {echo "Quotation";} else { echo humanize($class_name);}?>
                        </span>
                    </a>
                    <?}?>
                    <?if($this->uri->segment(2)=='admin_order'){?>
                    <a href="<?=$config['base_url']?>admin/<?=$class_name?>/add_new" class="btn default yellow-stripe">
                        <i class="fa fa-plus"></i>
                        <span class="hidden-480">
                            Add New Custom Order </span>
                    </a>
                    <?}?>

                    <?if(!$dt_params['action']['hide_upload_button']){?>
                    <!-- <a href="<?=$config['base_url']?>admin/<?=$class_name?>/csv" class="btn default yellow-stripe">
                        <i class="fa fa-plus"></i>
                        <span class="hidden-480">
                            Import <?=humanize($class_name)?> Via CSV</span>
                    </a> -->
                    <!-- <a href="<?=$config['base_url']?>admin/<?=$class_name?>/export_csv"
                        class="btn default yellow-stripe">
                        <i class="fa fa-plus"></i>
                        <span class="hidden-480">
                            Export <?=humanize($class_name)?> Via CSV</span>
                    </a> -->
                    <!-- <a href="javascript:sync()" class="btn default yellow-stripe" id="syncid">
                        <i class="fa fa-plus"></i>
                        <span class="hidden-480">Sync All (Google Merchant)</span>
                    </a>
                    <a href="javascript:desync()" class="btn default yellow-stripe" id="desyncid">
                        <i class="fa fa-plus"></i>
                        <span class="hidden-480">DeSync All (Google Merchant)</span>
                    </a> -->
                    <!--<a href="<?=$config['base_url']?>admin/<?=$class_name?>/sync_all" class="btn default yellow-stripe">-->
                    <!--	<i class="fa fa-plus"></i>-->
                    <!--	<span class="hidden-480">Sync All (Google Merchant)</span>-->
                    <!--</a>-->

                    <?}?>

                </div>

            </div>


            <div class="portlet-body">

                <div class="table-container">

                    <div class="table-actions-wrapper">

                        <span>

                        </span>

                        <select class="table-group-action-input form-control input-inline input-small input-sm"
                            data-update-uri="update_status" data-model="<?=$model_name?>">

                            <option value="">Select...</option>

                            <option value="<?=STATUS_ACTIVE?>">Activate Selected</option>

                            <option value="<?=STATUS_INACTIVE?>">DeActivate Selected</option>

                            <?if($dt_params['action']['show_delete']){?>

                            <option value="<?=STATUS_DELETE?>">Delete Selected</option>

                            <?}?>

                        </select>

                        <button class="btn btn-sm yellow table-group-action-submit"><i class="fa fa-check"></i>
                            Submit</button>

                    </div>

                    <table class="table table-striped table-bordered table-hover" id="datatable_ajax">

                        <thead>

                            <tr role="row" class="heading">

                                <th width="2%">

                                    <input type="checkbox" class="group-checkable">

                                </th>

                                <?

                        $filters = "";

                        foreach ($model_heads as $field) {

							$field = trim($field);

							//if( !$model_fields[$field] )

							if( !isset($model_fields[$field]) )

								continue;



							$field_attr = $model_fields[ $field ];

							$field_type = (isset($field_attr['type_filter_dt'])) ? $field_attr['type_filter_dt'] : $field_attr['type'] ;

							$dt_attributes = (isset($field_attr['dt_attributes']))?$field_attr['dt_attributes']:'' ;

							

							// Setting up DT Attributes form fields info

							$col_width = (isset($dt_attributes['width']))?$dt_attributes['width']:'' ;

							

							?>

                                <th width="<?=$col_width?>">

                                    <?=$model_fields[$field]['label'];?>

                                </th>

                                <?



							// If field is not  searchable , skip filter

							if(is_array($dt_params['searchable']) && in_array($field, $dt_params['searchable']) )

							{



								switch( $field_type )	

								{

									case 'dropdown':



										$options = '<option value="">SELECT</option>';

										$list_data = $field_attr['list_data'];
										
										if(!array_filled($list_data))

										{

											$list_data_key = (isset($field_attr['list_data_key'])) ? $field_attr['list_data_key'] : $field ;

											$list_data = $this->_list_data[$list_data_key];

										}
										
										$options = generate_options_html($list_data);

										$filters .= '<td>'.	

														'<select class="form-control form-filter input-sm" name="filter['.$field.']">'.

															$options.

														'</select>'.

													'</td>' ;

										//$value = (isset($value))?$field_attr['list_data'][$value]:'' ;

										break;

									

									case 'switch':

										$options = '<option value="">SELECT</option>';

										$list_data = (isset($field_attr['list_data']))?$field_attr['list_data']:'';

										if(!array_filled($list_data))

										{

											$list_data = array( 

				                                        STATUS_ACTIVE =>  "<span class=\"label label-primary\">Active</span>"  ,

				                                        STATUS_INACTIVE => "<span class=\"label label-default\">Inactive</span>" ,  

		                                    		) ;

										}

										$options = generate_options_html($list_data);

										$filters .= '<td>'.	

														'<select class="form-control form-filter input-sm" name="filter['.$field.']">'.

															$options.

														'</select>'.

													'</td>' ;

										//$value = (isset($value))?$field_attr['list_data'][$value]:'' ;

										break;

									

									case 'image':										

									case 'hidden':

										$filters .= '<td></td>';

										break;



									default :

										$filters .= '<td>'.	

														'<input type="text" class="form-control form-filter input-sm" name="filter['.$field.']">'.

													'</td>' ;

										break;

								} // End Filter switch

							} // ENd If Filter setable

							else

								$filters .= '<td></td>';

						}

						if(!$dt_params['action']['hide']){

						?>

                                <th width="10%">

                                    Actions

                                </th>

                                <?}?>

                            </tr>

                            <tr role="row" class="filter">

                                <td>

                                </td>

                                <?=$filters?>

                                <td>

                                    <div class="margin-bottom-5">

                                        <button class="btn btn-sm yellow filter-submit margin-bottom"
                                            title="Apply Filter"><i class="fa fa-search"></i></button>

                                        <button class="btn btn-sm red filter-cancel" title="Reset Filter"><i
                                                class="fa fa-eraser"></i> </button>

                                    </div>

                                </td>

                            </tr>

                        </thead>

                        <tbody>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <!-- End: life time stats -->

    </div>

</div>

<script>
$(document).ready(function() {

    Metronic.init(); // init metronic core components

    QuickSidebar.init(); // init quick sidebar

    Demo.init(); // init demo features

    TableAjax.init(); //DataTable API

    UIAlertDialogApi.init(); //UI Alert API

});

function sync() {

    AdminToastr.success(
        "Sync started successfully, please refresh and check the background process tab after signing in again..",
        'Success');
    $('#syncid').attr("disabled", true);
    $.ajax({
        method: 'POST',
        // async :false,
        url: '<?= base_url() ?>admin/product/sync_all',
        data: {
            "sync": "sync"
        },
        dataType: "json"
        // success: function(response){
        // //   var data = jQuery.parseJSON(response);
        //   console.log(response);
        //   if(response.status === 1)
        //   {
        //       AdminToastr.success(response.txt,'Success');
        //       $('#syncid').attr("disabled",false);

        //     //   window.location = (base_url+'/product/bg');
        //     window.open(base_url+'/product/bg',"_blank");
        //   }
        //   else
        //   {
        //       AdminToastr.error(response.txt,"Error");
        //       $('#syncid').attr("disabled",false);
        //   }
        // // setInterval(function(){
        // //     location.reload();

        // //   }, 500);
        // }

    });

}

function desync() {
    var answer = window.confirm(
        "  !!WARNING!!  This action is irreversible as all products will have to be synched again, your confirmation is required?"
    );
    if (answer) {
        AdminToastr.success(
            "DeSync started successfully, please refresh and check the background process tab after signing in again..",
            'Success');
        $('#desyncid').attr("disabled", true);
        $.ajax({
            method: 'POST',
            // async :false,
            url: '<?= base_url() ?>admin/product/desync_all',
            data: {
                "sync": "sync"
            },
            dataType: "json"

        });
    } else {
        AdminToastr.error("DeSync not startted..", 'Success');
    }

};


function copyurl(url) {
    document.getElementById("url_input").value = url;
    var copiedUrl = document.getElementById("url_input");
    /* Select the text field */
    copiedUrl.select();
    navigator.clipboard.writeText(copiedUrl.value);
    //   console.log(copiedUrl.value)
    alert("URL Copied To Clipboard");
};

$('#qt_rply').on('click', function() {

    var data = $('td:first').text();
    window.location = base_url + 'rfq/reply?id=' + data;
    // return false;
    // jQuery.ajax({
    //         url: '<?=base_url()?>admin/rfq/reply',
    //         type: "POST",
    //         data: {'id':data},
    //         async: false, // Has to be false to be able to return response
    //         dataType: "json", // Has to be false to be able to return response
    //         success: function(response) {
    //             if (response.status == 1) {
    //                 AdminToastr.success(response.txt, 'Success');
    //                 // $('#myModal').modal('hide');
    //                 // $('#myModal').modal('show');
    //                 // alert('Submit Successfully.');
    //                 // window.location = "https://dynamowebstudio.com/thankyou.php";
    //             } else {
    //                 AdminToastr.error(response.txt, 'Error');
    //                 return false;
    //             }

    //         },
    //         beforeSend: function() {
    //             // Loader.show();
    //         }
    //     });
});
</script>