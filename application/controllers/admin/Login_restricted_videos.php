<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Login_restricted_videos extends MY_Controller {

	/**
	 * login_restricted_videos page
	 *
	 * @package		login_restricted_videos
	 * @author		-
     * @version		1.0 --
     * @since		Version 1.0 2017
	 */

    public $_list_data = array();

	public function __construct() {

		global $config;
		
		parent::__construct();
        $this->dt_params['dt_headings'] = "login_restricted_videos_id,login_restricted_videos_title,login_restricted_videos_status";
        
        $this->dt_params['searchable'] = array("login_restricted_videos_id","login_restricted_videos_title","login_restricted_videos_status");

        $this->dt_params['action'] = array(
										"hide_add_button" => false ,
                                        "hide" => false ,
                                        "show_delete" => true ,
                                        "show_edit" => true ,
                                        "order_field" => false ,
                                        "show_view" => false ,
                                        "hide_save_new" => false,
                                        "extra" => array() ,
                                      );
        
        $this->_list_data['login_restricted_videos_status'] = array( 
                                        STATUS_INACTIVE => "<span class=\"label label-danger\">Inactive</span>" ,
                                        STATUS_ACTIVE =>  "<span class=\"label label-primary\">Active</span>"
                                    );

         $this->form_params['action'] = array(
						        	'hide_save' => true,
						        	'hide_save_new' => false
						    	);

		
		// $this->_list_data['story_gallery_name'] = array(
		// 	'home'=>'Home',
		// 	'about_us'=>'About Us',
		// 	);
		
	// Following are common so, defined in MY_Controller_Admin
		// $this->dt_params['paginate']['class'] = $config['js_config']['ci_class'];
		// $this->dt_params['paginate']['uri'] = "paginate";
		// $this->dt_params['paginate']['update_status_uri'] = "update_status";

		// For use IN JS Files
		$config['js_config']['paginate'] = $this->dt_params['paginate'];
		
		// Populating LISTDATA

		//$_POST = $this->input->post(NULL, true);  // return POST with xss filter
		$_POST = $this->input->post(NULL, false); // return POST without xss filter
	}
	

	public function before_add_render(&$data)
	{
		$this->layout_data['bread_crumbs'] = array(
											array(
												"home/"=>"Home" , 
												'login_restricted_videos/' => "Cms Page",
												//$class_name."/add/" => "Add ".humanize($class_name),
											)
										);

		return true;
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
		$this->register_plugins("bootstrap-fileupload");
		//$this->form_data['data'] = 1;

		if(!$id)
		{
			$this->form_params = array(
				"action" => array(
					"save_edit_attr" => "#tab_1" ,
					"hide_save" => true ,
					"hide_save_new" => true ,
					"hide_cancel" => true ,
				),
			);
		}
		parent::add($id, $data=array());
	}

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
