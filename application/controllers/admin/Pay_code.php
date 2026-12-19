<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Pay_code extends MY_Controller {

	/**
	 * CSL Achievements page
	 *
	 * @package		pay_code
	 *
     * @version		1.0 --
     * @since		Version 1.0 2017
	 */

    public $_list_data = array();

	public function __construct() {

		global $config;
		
		parent::__construct();
        $this->dt_params['dt_headings'] = "
        pay_code_id,
        pay_code_name,
        pay_code_status";
        $this->dt_params['searchable'] = array("pay_code_id","pay_code_name","pay_code_status");
        $this->dt_params['action'] = array(
									  "hide_add_button" => false ,
            "hide" => false ,
            "show_delete" => true ,
            "show_edit" => true ,
            "order_field" => false ,
            "show_view" => false ,
                                      );
        // Following are common so, defined in MY_Controller_Admin
		// $this->dt_params['paginate']['class'] = $config['js_config']['ci_class'];
		// $this->dt_params['paginate']['uri'] = "paginate";
		// $this->dt_params['paginate']['update_status_uri'] = "update_status";

		// For use IN JS Files

		$config['js_config']['paginate'] = $this->dt_params['paginate'];

		$_POST = $this->input->post(NULL, false);
	}

	public function index()
    {
        // Popluated LISTDATA in constructor
        parent::index();
    }

    public function add($id='', $data=array())
    {
        // Popluated LISTDATA in constructor
        $this->add_script(array( "jquery.validate.js" , "form-validation-script.js") , "js" );
        $this->register_plugins("jquery-file-upload");


/*
        if(!$id)
        {
            $this->form_params = array(
                "action" => array(
                    "save_edit_attr" => "#tab_1" ,
                    "hide_save" => false ,
                    "hide_save_new" => false ,
                    "hide_cancel" => false ,
                ),
            );
        }*/



        parent::add($id, $data);
    }


}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
