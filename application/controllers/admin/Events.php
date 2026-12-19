<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed'); 

class Events extends MY_Controller {

    /**
     * events page
     *
     *
     * @version     1.0
     * @since       2017
     */

    public $_list_data = array();

    public function __construct() {

        global $config;
        parent::__construct();
        
        $this->dt_params['dt_headings'] = "events_id,events_name,events_status";
        $this->dt_params['searchable'] = array("events_id","events_name","events_status");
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
      

        // For use IN JS Files
        $config['js_config']['paginate'] = $this->dt_params['paginate'];
      

        $_POST = $this->input->post(NULL, false);
    }

    public function index()
    {
       
        
        global $config;
		
        parent::index();
    }
    
   

    public function add($id='', $data=array())
	{
        $this->register_plugins("jquery-file-upload");
		parent::add($id, $data);
	}
     

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */