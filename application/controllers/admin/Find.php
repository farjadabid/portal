<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Find extends MY_Controller {

	/**
	 * CSL Achievements page
	 *
	 * @package		find
	 *
     * @version		1.0 --
     * @since		Version 1.0 2017
	 */

    public $_list_data = array();

	public function __construct() {

		global $config;
		
		parent::__construct();
        $this->dt_params['dt_headings'] = "
        find_id,
        find_email,
        find_status";
        $this->dt_params['searchable'] = array("find_id","find_email","find_status");
        $this->dt_params['action'] = array(
                                        "hide_upload_button" => true,
										"hide_add_button" => true ,
                                        "show_delete" => true ,
                                        "hide" => false ,
                                        "order_field" => false ,
                                        "show_view" => true ,
                                        "extra" => array() ,
                                      );
        // Following are common so, defined in MY_Controller_Admin
		// $this->dt_params['paginate']['class'] = $config['js_config']['ci_class'];
		// $this->dt_params['paginate']['uri'] = "paginate";
		// $this->dt_params['paginate']['update_status_uri'] = "update_status";

		// For use IN JS Files

		$config['js_config']['paginate'] = $this->dt_params['paginate'];

		$_POST = $this->input->post(NULL, false);
	}

	public function add($id='', $data=array())
	{
        redirect(g('admin_base_url') . "find");
		//parent::add($id, $data=array());
	}

	public function ajax_view($id='')
	{
		if($id)
		{
			$this->model_find->update_by_pk($id, array("find_status" => 0));
		}
		parent::ajax_view($id);
	}

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
