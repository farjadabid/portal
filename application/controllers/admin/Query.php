<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Query extends MY_Controller {


	public function __construct() {

		parent::__construct();
      
	}

	public function index()
	{
     $data['queries']=$this->db->query("SELECT * FROM `fb_query`")->result();
        $this->load->view("portal/portal_header"); 
        $this->load->view("_layout/admin/left_menu"); 
        $this->load->view("admin/query/query_lists", $data); 
        $this->load->view("_layout/admin/footer"); 

	}
	public function assign()
	{
         $data['query_id']=$_GET['id'];
        $data['users']=$this->db->query("SELECT `signup_id`,`signup_firstname`,`signup_lastname` FROM `fb_signup` WHERE `signup_user`!= 'General User'")->result();
        $this->load->view("portal/portal_header"); 
        $this->load->view("_layout/admin/left_menu"); 
        $this->load->view("admin/query/assign", $data); 
        $this->load->view("_layout/admin/footer"); 

	}
	public function assignto()
	{
		$post = $this->input->post();
       
         if (count($post) > 0) {
         	$assign=$post['assign'];
         	  $query_id=$assign['query_id'];
         	  $data['query_assign_to']=$assign['query_user_id'];
         	  $data['query_status']='RECEIVED';

     	  
                    // Save record
			         	 $this->db->set($data);
			            $this->db->where('query_id ', $query_id);
                    $inserted_id = $this->db->update('fb_query'); 
                    // Insert successfully
                    if ($inserted_id > 0) {
                        // Send Inquiry email to admin
                        $this->json_param['status'] = 1;
                        $this->json_param['txt'] = 'Thank you for your PROSPECTIVE .';
                    } else {
                        $this->json_param['status'] = 0;
                        $this->json_param['txt'] = 'Something went wrong.Please try later.';
                    }

                }
                else {
            $this->json_param['status'] = 0;
            $this->json_param['txt'] = 'No parameters found';
	}
   }
	   public function pendingqueries()
     {

        $data['queries_pending']=$this->db->query("SELECT * FROM `fb_query` WHERE `query_status`='PENDING'")->result();
        $this->load->view("portal/portal_header"); 
        $this->load->view("_layout/admin/left_menu"); 
        $this->load->view("admin/query/query_lists", $data); 
        $this->load->view("_layout/admin/footer"); 
     }


    public function completequeries()
     {

        $data['queries_complete']=$this->db->query("SELECT * FROM `fb_query` q Join `fb_signup` s on s.`signup_id`= q.`query_assign_to` WHERE  q.`query_status`='CLOSED'")->result();
    $this->load->view("portal/portal_header"); 
        $this->load->view("_layout/admin/left_menu"); 
        $this->load->view("admin/query/completequeries", $data); 
        $this->load->view("_layout/admin/footer"); 
     }
    
    public function progress()
     {

        $data['queries_complete']=$this->db->query("SELECT * FROM `fb_query` q Join `fb_signup` s on s.`signup_id`= q.`query_assign_to` WHERE q.`query_status`!='CLOSED' AND q.`query_status`!='PENDING'")->result();
       $this->load->view("portal/portal_header"); 
        $this->load->view("_layout/admin/left_menu"); 
        $this->load->view("admin/query/progressquery", $data); 
        $this->load->view("_layout/admin/footer"); 
     }
     public function queryView()
    {
        $queryid=$this->input->get('id');
    $data['query_edit']=$this->db->query("SELECT * FROM `fb_query` WHERE `query_id`='".$queryid."'")->row();
       $this->load->view("portal/portal_header"); 
        $this->load->view("_layout/admin/left_menu");
        $this->load->view("admin/query/viewEdit", $data); 
           $this->load->view("_layout/admin/footer"); 
    }

    public function addqueryamount()
    {
         $post = $this->input->post();
       
         if (count($post) > 0) {
              $query_id=$post['query_id'];
              $data['query_id']=$post['query_id'];
              $data['query_amount']=$post['Amount'];
              $data['query_currency']=$post['Currency'];
             

          
                    // Save record
                         $this->db->set($data);
                        $this->db->where('query_id ', $query_id);
                    $inserted_id = $this->db->update('fb_query'); 
                    // Insert successfully
                    if ($inserted_id > 0) {
                        // Send Inquiry email to admin
                        // $this->json_param['status'] = 1;
                        // $this->json_param['txt'] = 'Thank you for your PROSPECTIVE .';
                        echo "Amount Added!";
                    } else {
                        $this->json_param['status'] = 0;
                        $this->json_param['txt'] = 'Something went wrong.Please try later.';
                    }

                }
                else {
            $this->json_param['status'] = 0;
            $this->json_param['txt'] = 'No parameters found';
    }
    }

}

