<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Technicians extends MY_Controller {

    /**
     * CSL Achievements page
     *
     * @package     technicians
     *
     * @version     1.0 --
     * @since       Version 1.0 2017
     */

    public $_list_data = array();

    public function __construct() {

        global $config;
        
        parent::__construct();
        $this->dt_params['dt_headings'] = "
       technicians_id,
       technicians_fullname,
       technicians_email,
       technicians_status";
       
        $this->dt_params['searchable'] = array("technicians_id","technicians_fullname","technicians_email","technicians_status","technicians_availablity");
        // $this->dt_params['action'] = array(
        //                                 "hide_add_button" => true ,
        //                                 "show_delete" => true ,
        //                                 "hide" => false ,
        //                                 "order_field" => false ,
        //                                 "show_view" => true ,
        //                                 "extra" => array() ,
        //                               );


        $this->dt_params['action'] = array(

                                        "hide_add_button" => false ,

                                        "hide" => false ,

                                        "show_delete" => true ,

                                        "show_edit" => true ,

                                        "order_field" => false ,

                                        "show_view" => false ,

                                        "extra" => array() ,

                                      );
        // Following are common so, defined in MY_Controller_Admin
        // $this->dt_params['paginate']['class'] = $config['js_config']['ci_class'];
        // $this->dt_params['paginate']['uri'] = "paginate";
        // $this->dt_params['paginate']['update_status_uri'] = "update_status";

        // For use IN JS Files

        $config['js_config']['paginate'] = $this->dt_params['paginate'];

        $_POST = $this->input->post(NULL, false);
        // $tech_id = $this->db->query("SELECT `technicians_id` From `fb_technicians` ORDER BY `technicians_id` DESC LIMIT 1 ")->row();
        // echo "dfdsfsdfsdf".$tech_id->technicians_id;
        // $this->_list_data['technicians_feid'] = $tech_id->technicians_id;
        // $this->_list_data['quotations_feid'] = $this->model_technicians->find_all_list_active(array(),"technicians_feid,technicians_fullname");
     
    }

    public function add($id='', $data=array())
    {
        // redirect(g('admin_base_url') . "technicians");
        parent::add($id, $data=array());
    }

    public function ajax_view($id='')
    {
        if($id)
        {
            $this->model_technicians->update_by_pk($id, array("technicians_status" => 0));
        }
        parent::ajax_view($id);
    }

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
