<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Prospective_clients extends MY_Controller {

	/**
	 * CSL Achievements page
	 *
	 * @package		prospective_clients
	 *
     * @version		1.0 --
     * @since		Version 1.0 2017
	 */

    public $_list_data = array();

	public function __construct() {

		global $config;
		
		parent::__construct();
        $this->dt_params['dt_headings'] = "
       prospective_clients_id,
       prospective_clients_firstname,
       prospective_clients_email,
       prospective_clients_status";
       
        $this->dt_params['searchable'] = array("prospective_clients_id","prospective_clients_firstname","prospective_clients_email","prospective_clients_status");
        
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
	}

	public function add($id='', $data=array())
	{
        // redirect(g('admin_base_url') . "prospective_clients");
        
		parent::add($id, $data=array());
	}

	public function ajax_view($id='')
	{
		if($id)
		{
			$this->model_prospective_clients->update_by_pk($id, array("prospective_clients_status" => 0));
		}
		parent::ajax_view($id);
	}
   
   public function pay_code_setup()
   {
          $check=$this->input->post('submit');
          $data['pay_code_setup_code_one']=$this->input->post('code1');
          $data['pay_code_setup_code_two']=$this->input->post('code2');
          $data['pay_code_setup_first_charge']=$this->input->post('first_charge');
          $data['pay_code_setup_second_charge']=$this->input->post('second_charge');
          $data['pay_code_setup_first_rate']=$this->input->post('first_rate');
          $data['pay_code_setup_second_rate']=$this->input->post('second_rate');
          $data['pay_code_setup_initial_pay']=$this->input->post('initial_pay');
          $data['pay_code_setup_list_order']=$this->input->post('list_order');
          $data['pay_code_setup_client_id']=$this->input->post('id');
          $data['pay_code_setup_createdAt']=date('Y-m-d H:i:s');
          
          $clientid=$this->input->post('id');



         if($check=='Save')
         {
         	$data['pay_code_setup_status']=$this->input->post('status');
            $this->db->set($data);
			$this->db->where('pay_code_setup_id', $this->input->post('editid'));
			$this->db->update('fb_pay_code_setup'); 
			redirect(base_url()."admin/prospective_clients/add/".$clientid);
         }
         else if($check=='SaveNNew')
         {
         	$data['pay_code_setup_status']=1;
           if($this->db->insert('fb_pay_code_setup',$data))
           {
               redirect(base_url()."admin/prospective_clients/add/".$clientid);
           }

         }
   }
   public function delet_pay_code_setup()
   {
   	  $clientid1=$this->input->get('clientid');
   	  $this->db->set('pay_code_setup_status',0);
	$this->db->where('pay_code_setup_id', $this->input->get('id'));
	if($this->db->update('fb_pay_code_setup'))
	{
       // redirect('admin/prospective_clients/add/$clientid/', 'refresh');
       redirect(base_url()."admin/prospective_clients/add/".$clientid1);

	} 
   }
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
