<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Quiz_questions extends MY_Controller {

	/**
	 *
	 * @package		Quiz_questions
	 *
     * @version		1.0 --
     * @since		Version 1.0 2019
	 */

    public $_list_data = array();

	public function __construct() {

		global $config;
		
		parent::__construct();
        $this->dt_params['dt_headings'] = "
        quiz_questions_id ,
        quiz_questions_title,
        quiz_questions_status";
        $this->dt_params['searchable'] = array("quiz_questions_id","quiz_questions_title","quiz_questions_status",);
        $this->dt_params['action'] = array(
										"hide_add_button" => false ,
                                        "hide" => false ,
                                        "show_delete" => true ,
                                        "order_field" => false ,
                                        "show_view" => false ,
										"show_edit" => true,
                                        "extra" => array() ,
                                      );
        // Following are common so, defined in MY_Controller_Admin
		// $this->dt_params['paginate']['class'] = $config['js_config']['ci_class'];
		// $this->dt_params['paginate']['uri'] = "paginate";
		// $this->dt_params['paginate']['update_status_uri'] = "update_status";

		// For use IN JS Files
		$this->_list_data['quiz_questions_quiz_id'] = $this->model_quiz->find_all_list_active(array(),"quiz_title");
		$config['js_config']['paginate'] = $this->dt_params['paginate'];

		$_POST = $this->input->post(NULL, false);
	}

	public function add($id='', $data=array())
	{
		parent::add($id, $data=array());
	}

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
