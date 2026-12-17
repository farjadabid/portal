<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Booking extends MY_Controller
{

    /**
     * customer page
     *
     * @package		TKD
     * @author		Babar Hussaini
     * @version		2.0 -- Robust , Advanced And More Frustating...
     * @since		Version 2.0 2014
     */

    public $_list_data = array();

    public function __construct()
    {

        global $config;

        parent::__construct();

        $this->dt_params['dt_headings'] = "booking_id, booking_name, booking_status";
        $this->dt_params['searchable'] = array("booking_id", "booking_name" , "booking_status");
        $this->dt_params['action'] = array(
            "hide_add_button" => false,
            "hide" => false,
            "show_delete" => true,
            "show_edit" => true,
            "order_field" => false,
            "show_view" => false,
            "extra" => array(),
        );

        // $this->_list_data['customer_agency_id'] = $this->model_agency->find_all_list_active(array(), 'agency_name');
        // $config['js_config']['paginate'] = $this->dt_params['paginate'];

        $this->_list_data['booking_signup_type_id'] = $this->model_signup->find_all_list_active(array(), 'signup_fullname');
        $config['js_config']['paginate'] = $this->dt_params['paginate'];

        // $this->_list_data['team_status'] = array(
        //     STATUS_INACTIVE => "<span class=\"label label-default\">Inactive</span>" ,
        //     STATUS_ACTIVE =>  "<span class=\"label label-primary\">Active</span>"
        // );
        // Following are common so, defined in MY_Controller_Admin
        // $this->dt_params['paginate']['class'] = $config['js_config']['ci_class'];
        // $this->dt_params['paginate']['uri'] = "paginate";
        // $this->dt_params['paginate']['update_status_uri'] = "update_status";
        
        // For use IN JS Files
        $config['js_config']['paginate'] = $this->dt_params['paginate'];

        // Populating LISTDATA        

        $post_data = $this->input->post(NULL, false);
        if (!empty($post_data) && empty($post_data['booking_unique_id'])) {
            $post_data['booking_unique_id'] = 'CID-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 10));
        }
        $_POST = $post_data;
    }
    
    public function fetchUserDocs()
    {  
      $id = $_POST['id'];
      $data['userData'] = $this->model_booking->find_by_pk($id);
      $findParam['order'] = 'upload_id DESC';
      $findParam['where']['upload_booking_id'] = $id;
    //   if($data['userData']['signup_work_interest']){
    //     $data['work_interest'] = explode(",",$data['userData']['signup_work_interest']); 
    //   }
      $data['userDocs'] = $this->model_upload->find_all($findParam);
    //   debug($data['userDocs'],1);
      $this->load->view('admin/booking/docListing', $data);
    }
    
}


/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
