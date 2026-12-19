<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Product_category extends MY_Controller {

    /**
     * Achievements page
     *
     * @package     product_category
     *
     * @version     1.0
     * @since       Version 1.0 2017
     */

    public $_list_data = array();

    public function __construct() {

        global $config;

        parent::__construct();
        $this->dt_params['dt_headings'] = "product_category_id,product_category_name,product_category_image,product_category_status";
        $this->dt_params['searchable'] = array("product_category_name","product_category_status");
        $this->dt_params['action'] = array(
            "hide_add_button" => false ,
            "hide" => false ,
            "show_delete" => false ,
            "show_edit" => true ,
            "order_field" => false ,
            "show_view" => false ,
            "extra" => array() ,
        );

        /*$this->_list_data['product_category_is_featured'] = array(
            STATUS_INACTIVE => "<span class=\"label label-default\">Inactive</span>" ,
            STATUS_ACTIVE =>  "<span class=\"label label-primary\">Active</span>"
        );*/



        // Following are common so, defined in MY_Controller_Admin
        // $this->dt_params['paginate']['class'] = $config['js_config']['ci_class'];
        // $this->dt_params['paginate']['uri'] = "paginate";
        // $this->dt_params['paginate']['update_status_uri'] = "update_status";

        // For use IN JS Files
        $config['js_config']['paginate'] = $this->dt_params['paginate'];

        $_POST = $this->input->post(NULL, false);
    }

    public function add($id='',$data = array())
    {
        $this->add_script(array( "jquery.validate.js" , "form-validation-script.js") , "js" );
        //$params = array(
        //  'order'=>'product_category_parent_id,product_category_name', 
        //  'where_in'=>array('product_category_parent_id' => array(0,1))
        //);
        // $this->_list_data['product_category_parent_id'] = $this->model_product_category->find_all_list_active(array(),"product_category_name");
        
        //$this->_list_data['product_category_parent_id'] = $this->model_product_category->find_all_list_active($params,"product_category_name");
        parent::add($id);
    }

    public function index($data = array())
    {
        // $this->_list_data['product_category_parent_id'] = $this->model_product_category->find_all_list_active(array(),"product_category_name");
        parent::index();
    }

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
