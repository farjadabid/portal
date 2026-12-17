<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed'); 

class Inquiry extends MY_Controller {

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
        $this->dt_params['dt_headings'] = "inquiry_id,inquiry_email,inquiry_status";
        $this->dt_params['searchable'] = array("inquiry_email","inquiry_status");
        $this->dt_params['action'] = array(
            "hide_add_button" => true ,
            "hide_upload_button" => true ,
            "hide" => false ,
            "show_delete" => true ,
            "show_edit" => false ,
            "order_field" => false ,
            "show_view" => true ,
            "extra" => array() ,
        );

        $this->_list_data['inquiry_status'] = array(
            STATUS_INACTIVE => "<span class=\"label label-default\">Inactive</span>" ,
            STATUS_ACTIVE =>  "<span class=\"label label-primary\">Active</span>"
        );

        // For use IN JS Files
        $config['js_config']['paginate'] = $this->dt_params['paginate'];

        //$para['where']['category_id > '] = 2;
        // $this->_list_data['product_category_id'] = $this->model_category->find_all_list_active(array(),"category_name");
        $_POST = $this->input->post(NULL, false);
    }

  

    public function add($id='', $data=array())
	{
		parent::add($id, $data);
	}

    public function ajax_view($id='')
	{
		if($id)
		{
			$this->model_inquiry->update_by_pk($id, array("inquiry_status" => 0));
		}
		parent::ajax_view($id);
	}
    

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */