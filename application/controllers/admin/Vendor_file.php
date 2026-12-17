<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Vendor_file extends MY_Controller {

    /**
     * customer page
     *
     * @package		TKD
     * @author		Babar Hussaini
     * @version		2.0 -- Robust , Advanced And More Frustating...
     * @since		Version 2.0 2014
     */

    public $_list_data = array();

    public function __construct() {

        global $config;

        parent::__construct();
        $this->dt_params['dt_headings'] = "vendor_file_id, vendor_file_name, vendor_file_status";
        $this->dt_params['searchable'] = array("vendor_file_id","vendor_file_name","vendor_file_status");
        $this->dt_params['action'] = array(
            "hide_add_button" => false ,
            "hide" => false ,
            "show_delete" => true ,
            "show_edit" => true ,
            "order_field" => false ,
            "show_view" => false ,
            "extra" => array() ,
        );

        $this->_list_data['vendor_file_vendor_id'] = $this->model_vendor->find_all_list_active(array(),'vendor_name');
        $config['js_config']['paginate'] = $this->dt_params['paginate'];

        $this->_list_data['vendor_file_country_id'] = $this->model_vendor_country->find_all_list_active(array(),'vendor_country_name');
        $config['js_config']['paginate'] = $this->dt_params['paginate'];

        // For use IN JS Files
        $config['js_config']['paginate'] = $this->dt_params['paginate'];

        // Populating LISTDATA

        $_POST = $this->input->post(NULL, false);
    }

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */