<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Clan_level extends MY_Controller {

	/**
	 * CSL Achievements page
	 *
	 * @package		clans
	 *
     * @version		1.0 --
     * @since		Version 1.0 2023
	 */

    public $_list_data = array();

	public function __construct() {

		global $config;
		
		parent::__construct();
        $this->dt_params['dt_headings'] ="clan_level_id,clan_level_title,clan_level_status";
        $this->dt_params['searchable'] = array("clan_level_id","clan_level_title","clan_level_status");
        
        $this->dt_params['action'] = array(
                                    "hide_add_button" => false ,
                                    "hide" => false ,
                                    "show_delete" => true ,
                                    "show_edit" => true ,
                                    "order_field" => false ,
                                    "show_view" => false ,
                                    "extra" => array() ,
                                    );
        $this->_list_data['clan_level_status'] = array( 
                                        STATUS_INACTIVE => "<span class=\"label label-default\">Inactive</span>" ,
                                        STATUS_ACTIVE =>  "<span class=\"label label-primary\">Active</span>"
                                    );
        
		// For use IN JS Files

		$config['js_config']['paginate'] = $this->dt_params['paginate'];

		$_POST = $this->input->post(NULL, false);
	}

	public function add($id='', $data=array())
	{
		parent::add($id, $data);
	}

}

/* End of file welcome.php */
/* auction: ./application/controllers/welcome.php */