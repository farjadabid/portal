<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed'); 

// require APPPATH.'libraries/content-api/googleads-shopping-samples/php/NonOrdersSamples.php';
// require_once APPPATH.'libraries/content-api/googleads-shopping-samples/php/AccountstatusesSample.php';
// require_once APPPATH.'libraries/content-api/googleads-shopping-samples/php/AccounttaxSample.php';
// require_once APPPATH.'libraries/content-api/googleads-shopping-samples/php/BaseSample.php';
// require_once APPPATH.'libraries/content-api/googleads-shopping-samples/php/DatafeedsSample.php';
// require_once APPPATH.'libraries/content-api/googleads-shopping-samples/php/MultiClientAccountsSample.php';
// require_once APPPATH.'libraries/content-api/googleads-shopping-samples/php/PrimaryAccountsSample.php';
// require_once APPPATH.'libraries/content-api/googleads-shopping-samples/php/ProductsSample.php';
// require_once APPPATH.'libraries/content-api/googleads-shopping-samples/php/ProductstatusesSample.php';
// require_once APPPATH.'libraries/content-api/googleads-shopping-samples/php/ShippingsettingsSample.php';

// require_once APPPATH.'libraries/aws/vendor/autoload.php'; 

// use Aws\S3\S3Client;
// use Aws\S3\Exception\S3Exception;
// 
class Product extends MY_Controller {

    /**
     * product page
     *
     *
     * @version     1.0
     * @since       2017
     */

    public $_list_data = array();

    public function __construct() {

        global $config;
        parent::__construct();
        //$this->dt_params['dt_headings'] = "product_id,product_category_id,product_name,product_price,product_is_promotion,product_status";
        $this->dt_params['dt_headings'] = "product_id,product_name,product_price,product_image,product_status";
        $this->dt_params['searchable'] = array("product_id","product_partno","product_name","product_sku","product_status");
        $this->dt_params['action'] = array(
            "hide_add_button" => false ,
            "hide_upload_button" => false ,
            "hide" => false ,
            "show_delete" => true ,
            "show_edit" => true ,
            "order_field" => false ,
            "show_view" => false ,
            "extra" => array() ,
        );

        /*$this->_list_data['product_status'] = array(
            STATUS_INACTIVE => "<span class=\"label label-default\">Inactive</span>" ,
            STATUS_ACTIVE =>  "<span class=\"label label-primary\">Active</span>"
        );*/

        // For use IN JS Files
        $config['js_config']['paginate'] = $this->dt_params['paginate'];

        //$para['where']['category_id > '] = 2;
        $this->_list_data['product_category_id'] = $this->model_category->find_all_list_active(array(),"category_name");
        // $this->_list_data['product_manufacturer_id'] = $this->model_manufacturer->find_all_list_active(array(),"manufacturer_name");

        // $this->_list_data['product_color'] = $this->model_color->find_all_list_active(array(),"color_name");
        //debug($this->_list_data['product_category_id'],1 );

        /*$para['where']['category_type'] = 1;
        $this->_list_data['product_category_id'] = $this->model_category->find_all_list_active($para,"category_name");
        
        $para2['where']['category_type'] = 2;
        $this->_list_data['product_subcategory_id'] = $this->model_category->find_all_list_active($para2,"category_name");
        
        $para3['where']['category_type'] = 3;
        $this->_list_data['product_childcategory_id'] = $this->model_category->find_all_list_active($para3,"category_name");

        
        $para3['where']['category_type'] = 4;
        $this->_list_data['product_childcategory_id'] = $this->model_category->find_all_list_active($para3,"category_name");*/


        // Populating LISTDATA
        // $this->_list_data['product_brand_id'] = $this->model_brand->find_all_list_active(array(),"brand_name");
        // $this->_list_data['product_style_id'] = $this->model_style->find_all_list_active(array(),"style_name");

        // $this->_list_data['product_category_id'] = $this->model_category->find_all_list_active(array(),"category_name");
        // $this->_list_data['product_color_bridge'] = $this->model_product_color->find_all_list_active(array(),"product_color_name");

        /*$this->_list_data['product_kit'] = $this->model_kit->find_all_list_active(array('order'=>'kit_name ASC'),"kit_name");
        $this->_list_data['product_prep_size'] = $this->model_prep_size->find_all_list_active(array('order'=>'prep_size_name ASC'),"prep_size_name");*/

        // $this->_list_data['product_price'] = $this->model_pricing->find_all_list_active(array(),"pricing_amount");

        $_POST = $this->input->post(NULL, false);
    }

    public function index()
    {
        // Popluated LISTDATA in constructor
        
        global $config;
		
        parent::index();
    }
    
    public function csv()
    {
        global $config;
		
		$class_name = $this->router->class;
		$model_name = "model_".$class_name;

		$model_obj = $this->$model_name ;
		//$pg_config['order_field'] = $model_obj->get_order_field_name();

		$this->layout_data['bread_crumbs'] = array(
												array(
													"home/"=>"Home" , 
													$class_name => humanize($class_name)
												)
											);

		// $this->register_plugins( array(						
		// 								"jquery-ui",
		// 								"bootstrap",
		// 								"bootstrap-hover-dropdown",
		// 								"jquery-slimscroll",
		// 								"uniform",
		// 								"bootstrap-switch",
		// 								"bootstrap-datepicker",
		// 								"boots",
		// 								"font-awesome",
		// 								"simple-line-icons" ,
		// 								"select2",
		// 								"datatables",
		// 								"bootbox",
		// 								"bootstrap-toastr",

		// 						));

		// $this->add_script("pages/tasks.css");
		// $this->add_script(array("table-ajax.js" , "datatable.js") , "js");
        // $this->load_view('upload_excel');
        // debug("asdasdasd",1);
    }

    public function add($id='', $data=array())
	{
        $this->register_plugins(array(
            "jquery-file-upload",								
        ));
		parent::add($id, $data);
	}
    
    public function bg(){
        // gc_disable();
        $param002['order'] = 'queue_id ASC';
        $param002['where']['queue_status'] = 3;
        $data002 = $this->model_queue->find_one($param002);
        unset($param002);
        
        // debug(count($data002),1);
        if($data002 == '')
        {   
            $param004['order'] = 'queue_id ASC';
            $param004['where']['queue_status'] = 1;
            $param004['fields'] = 'queue_id';
            $data004 = $this->model_queue->find_one($param004);
            unset($param004);
            // debug($data004);
            if(count($data004))
            {
                session_destroy();
                echo "<h1 style='text-align:center'>!!Warning!!<br>Please do not close this window till completion...</h1>";
                $update['queue_status'] = 3;
                $update_stat = $this->model_queue->update_by_pk($data004['queue_id'],$update);
                
                $param001['where']['product_google_feeds'] = 1;
                $param001['fields'] = 'COUNT(*)';
                // $param001['limit'] = 10;                             /////////////Remove this for live as this will fetch only limited results
                $data001 = $this->model_product->find_all_active($param001);
                // debug($data001,1);
                $total_products = $data001[0]['COUNT(*)'];
                $limit = 1000;
                $total_pages = ceil($total_products/$limit);
                // debug('total pages== '.$total_pages);
                // $page = 1;
                unset($param001);
                unset($data001);
                
                for($abc = 1 ; $abc<=$total_pages ; $abc++)
                // for($page = 1 ; $page<=$total_pages ; $page++)
                {
                    $param003['joins'][0] = array(
                        'table' => 'manufacturer',
                        'joint' => 'manufacturer.manufacturer_id = product.product_manufacturer_id',
                        'type' => 'right'
                    );
                    $param003['joins'][1] = array(
                        'table' => 'category',
                        'joint' => 'category.category_id = product.product_category_id',
                        'type' => 'right'
                    );
                    $param003['where']['product_google_feeds'] = 1;
                    //  $param003['fields'] = 'product_id,product_name,product_detail,product_slug,product_image_path,product_image,product_in_stock,product_condition,product_supplier,manufacturer_name,product_price,product_sale_price,product_weight';
                    $param003['limit'] = $limit;
                    $param003['offset'] = ($abc-1)*$limit;
                    $data003 = $this->model_product->find_all_active($param003);
                    // debug("debugging".'--'.$page);
                    // debug($this->db->last_query());
                    unset($param003);
                    foreach($data003 as $key => $val):
                        $sale_price = intval($val['product_sale_price']);
                        $de = $this->db->query("SELECT pricing_name FROM fb_pricing WHERE {$sale_price} BETWEEN pricing_lower_range AND pricing_upper_range")->result_array();
                        $data003[$key]['range'] = $de[0]['pricing_name']; 
                    endforeach;
                    unset($de);
                    // debug($this->db->last_query());
                    // debug($data003,1);
                    // foreach($data002 as $key => $val)
                    // {
                        // debug($val['product_id']);
                        // debug($data003,1);
                        $products = new ProductsSample();
                        $prod[] = $products->createbatchProducts($data003);
                        
                    unset($prod);
                    unset($data003);
                    // }
                    
                // log_message('debug', 'Page No : '.$abc); 
                    $update['queue_percentage'] = ceil(($abc/$total_pages)*100);
                    $update_stat = $this->model_queue->update_by_pk($data004['queue_id'],$update);
                    // $page++;
                }
                // log_message('debug', 'Exiting Now...');
                $update['queue_status'] = 4;
                $update_stat = $this->model_queue->update_by_pk($data004['queue_id'],$update);
            }
            else{
                echo "<h1 style='text-align:center'>No job found..</h1>";
            }
        }
        else
        {
            echo "<h1 style='text-align:center'>Job already in progress, please wait till its completion</h1>";
            echo "<h4 style='text-align:center'>Current status of the job :".$data002['queue_percentage']."%</h4>";
        }
        
        
    }

    public function sync_all()
    {
        $param001['queue_name'] = "Google Sync";
        $param001['queue_status'] = 1;
        $param001['queue_percentage'] = 0;
        $param001['queue_createdon'] = date('Y-m-d H:i:s');
        $this->model_queue->set_attributes($param001);
        $data001 = $this->model_queue->save();
        if($data001)
        {
            // header('Location'.base_url().'admin/product/bg');
            // echo "<script type=\"text/javascript\">
            //     window.open(".base_url()."'admin/product/bg', '_blank')
            // </script>";
            $param['status'] = 1;
            $param['txt'] = "Job Added, executing now..";
            unset($param001);
            unset($data001);
            self::bg();
            echo json_encode($param);
            }
        else{
            $param['status'] = 0;
            $param['txt'] = "Failed to add job";
            echo json_encode($param);
        }
        // $param001['where']['product_google_feeds'] = 1;
        // $param001['limit'] = 1000;
        // $data001 = $this->model_product->find_all_active($param001);
        
        // $total_products = count($data001);
        // $limit = 50;
        // $total_pages = ceil($total_products/$limit);
        // $page = 1;
        
        // for($abc = 1 ; $abc<=$total_pages ; $abc++)
        // {
        //     $param002['where']['product_google_feeds'] = 1;
        //     $param002['limit'] = $limit;
        //     $param002['offset'] = ($page-1)*$limit;
        //     $data002 = $this->model_product->find_all_active($param002);
        //         $products = new ProductsSample();
        //         $prod[] = $products->createbatchProducts($data002);
        //         $page++;
        // }
        // $param['status'] = "1";
        // $param['message'] = "Success";
        // echo json_encode($param);
        
    }
    
    public function bg_desync(){
        $param002['order'] = 'queue_id ASC';
        $param002['where']['queue_status'] = 3;
        $data002 = $this->model_queue->find_one($param002);
        if(!isset($data002) || $data002=='')
        {   
            unset($param002);
            unset($data002);
            $param004['order'] = 'queue_id ASC';
            $param004['where']['queue_status'] = 1;
            $data004 = $this->model_queue->find_one($param004);
            if(isset($data004) && sizeof($data004)>0)
            {
                unset($param004);
                // session_destroy();
                echo "<h1 style='text-align:center'>!!Warning!!<br>Please do not close this window till completion...</h1>";
                $update['queue_status'] = 3;
                $update_stat = $this->model_queue->update_by_pk($data004['queue_id'],$update);
                
                $param001['where']['product_google_feeds'] = 1;
                $param001['fields'] = 'COUNT(*)';
                // $param001['limit'] = 10;                             /////////////Remove this for live as this will fetch only limited results
                $data001 = $this->model_product->find_all_active($param001);
                // $data001 = $this->db->query("SELECT COUNT(*) FROM `fb_product` WHERE fb_product.product_google_feeds = 1")->result_array();
                // debug($data001,1);
                
                $total_products = $data001[0]['COUNT(*)'];
                $limit = 1000;
                $total_pages = ceil($total_products/$limit);
                $page = 1;
                // debug($total_pages,1);
                unset($data001);
                unset($param001);
                for($abc = 1 ; $abc<=$total_pages ; $abc++)
                {
                    $param003['where']['product_google_feeds'] = 1;
                    $param003['limit'] = $limit;
                    $param003['offset'] = ($abc-1)*$limit;
                    $param003['fields'] = 'product_id';
                    $data003 = $this->model_product->find_all_active($param003);
                    // debug(count($data003),1);
                    // foreach($data002 as $key => $val)
                    // {
                        // debug($data003,1);
                        $products = new ProductsSample();
                        $prod[] = $products->deleteProductBatch($data003);
                    // }
                    $update['queue_percentage'] = ceil(($abc/$total_pages)*100);
                    $update_stat = $this->model_queue->update_by_pk($data004['queue_id'],$update);
                    // $page++;
                    // debug($prod);
                    unset($param003);
                    unset($data003);
                    unset($prod);
                    // log_message('debug', 'Page No: '); 
                    // log_message('debug', $page); 
                    // echo "<h4 style='text-align:center'>Deleted products : ".$update['queue_percentage']." %</h4>";
                    // $param005['where']['queue_id'] = $data004['queue_id'];
                    // $data005 = $this->model_queue->find_one($param005);
                    // if($data005['queue_status'] == 0)
                    // {
                        
                    //     exit();
                    //     break;
                    // }
                    log_message('debug', 'Page No. : '.$abc); 
                }
                log_message('debug', 'Exiting Now..'); 
                $update['queue_status'] = 4;
                $update_stat = $this->model_queue->update_by_pk($data004['queue_id'],$update);
            }
            else{
                echo "<h1 style='text-align:center'>No job found..</h1>";
            }
        }
        else
        {
            echo "<h1 style='text-align:center'>Job already in progress, please wait till its completion</h1>";
            echo "<h4 style='text-align:center'>Current status of the job :".$data002['queue_percentage']."%</h4>";
        }
        
        
    }
    
    public function desync_all()
    {
        $param001['queue_name'] = "Google De-Sync";
        $param001['queue_status'] = 1;
        $param001['queue_percentage'] = 0;
        $param001['queue_createdon'] = date('Y-m-d H:i:s');
        $this->model_queue->set_attributes($param001);
        $data001 = $this->model_queue->save();
        if($data001)
        {
            // header('Location'.base_url().'admin/product/bg');
            // echo "<script type=\"text/javascript\">
            //     window.open(".base_url()."'admin/product/bg', '_blank')
            // </script>";
            $param['status'] = 1;
            $param['txt'] = "Job Added, executing now..";
            unset($param001);
            unset($data001);
            self::bg_desync();
            echo json_encode($param);
            }
        else{
            $param['status'] = 0;
            $param['txt'] = "Failed to add job";
            echo json_encode($param);
        }
        // $param001['where']['product_google_feeds'] = 1;
        // $param001['limit'] = 1000;
        // $data001 = $this->model_product->find_all_active($param001);
        
        // $total_products = count($data001);
        // $limit = 50;
        // $total_pages = ceil($total_products/$limit);
        // $page = 1;
        
        // for($abc = 1 ; $abc<=$total_pages ; $abc++)
        // {
        //     $param002['where']['product_google_feeds'] = 1;
        //     $param002['limit'] = $limit;
        //     $param002['offset'] = ($page-1)*$limit;
        //     $data002 = $this->model_product->find_all_active($param002);
        //         $products = new ProductsSample();
        //         $prod[] = $products->createbatchProducts($data002);
        //         $page++;
        // }
        // $param['status'] = "1";
        // $param['message'] = "Success";
        // echo json_encode($param);
        
    }
    
    public function bulk_update(){
         global $config;
		
		$class_name = $this->router->class;
		$model_name = "model_".$class_name;

		$model_obj = $this->$model_name ;
		//$pg_config['order_field'] = $model_obj->get_order_field_name();

		$this->layout_data['bread_crumbs'] = array(
												array(
													"home/"=>"Home" , 
													$class_name => humanize($class_name),
													"bulk_update" => "Bulk Update"
												)
											);

		$this->register_plugins( array(						
										"jquery-ui",
										"bootstrap",
										"bootstrap-hover-dropdown",
										"jquery-slimscroll",
										"uniform",
										"bootstrap-switch",
										"bootstrap-datepicker",
										"boots",
										"font-awesome",
										"simple-line-icons" ,
										"select2",
										"datatables",
										"bootbox",
										"bootstrap-toastr",

								));

		$this->add_script("pages/tasks.css");
		$this->add_script(array("table-ajax.js" , "datatable.js") , "js");
        // debug('asdasdasd',1);
        $this->load_view('bulk_update');
    }
    
    public function bulk_update_submit(){
        // debug($_POST,1);
        if(strpos($_POST['sku_ed'],' ')){
            $json_param['txt'] = "Invalid characters found in string. Example spaces found..";
            $json_param['status'] = 0;
        }
        else
        {
            $sep = explode(',',$_POST['sku_ed']);
            $param['where_in']['product_sku'] = $sep;
            $param['fields'] = 'product_id';
            $data = $this->model_product->find_all($param);
            if(isset($_POST['product']['product_status']) && $_POST['product']['product_status'] == 1)
            {
                foreach($data as $key => $val):
                    $data_insert[$key]['product_id'] = $val['product_id'];
                    $data_insert[$key]['product_status'] = 1;
                endforeach;
                $result = $this->model_product->update_batch_record($data_insert,'product_id');
                if($result > 0)
                {
                    $json_param['txt'] = "Total {$result} no of records updated..";
                    $json_param['status'] = 1;
                }else
                {
                    $json_param['txt'] = "No record updated..";
                    $json_param['status'] = 0;
                }
            }else if(!isset($_POST['product']['product_status']))
            {
                foreach($data as $key => $val):
                    $data_insert[$key]['product_id'] = $val['product_id'];
                    $data_insert[$key]['product_status'] = 0;
                endforeach;
                $result = $this->model_product->update_batch_record($data_insert,'product_id');
                // debug($this->db->last_query(),1);
                if($result > 0)
                {
                    $json_param['txt'] = "Total {$result} no of records updated..";
                    $json_param['status'] = 1;
                }else
                {
                    $json_param['txt'] = "No record updated..";
                    $json_param['status'] = 0;
                }
            }
        }
        echo json_encode($json_param);
    }
    
    public function export_csv()
    {
        global $config;
		
		$class_name = $this->router->class;
		$model_name = "model_".$class_name;

		$model_obj = $this->$model_name ;
		//$pg_config['order_field'] = $model_obj->get_order_field_name();

		$this->layout_data['bread_crumbs'] = array(
												array(
													"home/"=>"Home" , 
													$class_name => humanize($class_name)
												)
											);

		$this->register_plugins( array(						
										"jquery-ui",
										"bootstrap",
										"bootstrap-hover-dropdown",
										"jquery-slimscroll",
										"uniform",
										"bootstrap-switch",
										"bootstrap-datepicker",
										"boots",
										"font-awesome",
										"simple-line-icons" ,
										"select2",
										"datatables",
										"bootbox",
										"bootstrap-toastr",

								));

		$this->add_script("pages/tasks.css");
		$this->add_script(array("table-ajax.js" , "datatable.js") , "js");
		$para010['fields'] = 'product_id,product_sku,product_partno,product_category_id,product_manufacturer_id,product_name,product_price,product_sale_price,product_supplier,product_supplier_url,product_condition,product_image,product_url,product_slug,product_stock_qty,product_in_stock,product_is_featured,product_most_selling,product_google_feeds,product_status';
		$data = $this->model_product->find_all($para010);
		
		 $file_name = $class_name.date('Ymd').'.csv'; 
         header("Content-Description: File Transfer"); 
         header("Content-Disposition: attachment; filename=$file_name"); 
         header("Content-Type: application/csv;");
       
         // get data 
    
         // file creation 
         $file = fopen('php://output', 'w');
     
         foreach($data[0] as $key => $val){
            $header[] = $key;
         }
         foreach($data as $key1 => $val1){
             $param001['where']['category_id'] = $val1['product_category_id'];
             $param001['fields'] = 'category_name';
             $data001 = $this->model_category->find_one($param001);
             $param002['where']['manufacturer_id'] = $val1['product_manufacturer_id'];
             $param002['fields'] = 'manufacturer_name';
             $data002 = $this->model_manufacturer->find_one($param002);
             $data[$key1]['product_manufacturer_id'] = $data002['manufacturer_name'].' | '.$val1['product_manufacturer_id'];
             $data[$key1]['product_category_id'] = $data001['category_name'].' | '.$val1['product_category_id'];
         }
        // debug($data,1);
         fputcsv($file, $header);
         foreach ($data as $key => $value)
         { 
          fputcsv($file, $value); 
         }
         fclose($file); 

        //  echo json_encode(array('status'=>1,'message'=>'Export Completed'));
         exit;
    }
    
    

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */