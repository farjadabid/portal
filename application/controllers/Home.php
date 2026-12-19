<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Home extends MY_Controller
{

    /**
     * Default Controller
     */

    public function __construct()
    {
        // Call the Model constructor latest_product
        parent::__construct();
    }

    // Default Home Page
    public function index()
    {

        $data['serviceData'] = $this->model_service->find_all_active();
        $data['bookingData'] = $this->model_booking->find_all_active();

        $data['userData'] = $this->model_signup->find_by_pk($this->userid);

        if ($data['userData']['signup_type'] == 3) { // Admin user
            // Get all bookings
            $this->load_view("index", $data);
        } else {
            redirect(g('base_url') . 'dashboard');
        }

        // if ($this->userid > 0) {
        //     redirect(g('base_url') . 'dashboard');
        // } else {
        //     redirect(g('base_url') . 'login');
        // }

        // debug($data['serviceData'], 1);

        // $this->load_view("index", $data);
    }



    public function all_booking()
    {

        if ($this->userid > 0) {

            $data['bookingData'] = $this->model_booking->find_all_active();

            usort($data['bookingData'], function ($a, $b) {
                return strcmp(strtolower($a['booking_name']), strtolower($b['booking_name']));
            });

            $data['uploadsData'] = $this->model_upload->find_all_active();
            $data['uploadCategory'] = $this->model_upload->find_all_active();

            $param['where']['upload_category_id'] = 1;
            $data['clientVoucherVisas'] = $this->model_upload->find_all_active($param);

            $param01['where']['upload_category_id'] = 2;
            $data['flightDocuments'] = $this->model_upload->find_all_active($param01);

            $param02['where']['upload_category_id'] = 3;
            // $param02['CONCAT']['upload_customer_id'] = $data['customerData']['customer_id'];
            $data['clientDocumentsPassportsEtc'] = $this->model_upload->find_all_active($param02);

            // debug($data['customerData'], 1);

            $this->load_view("all_booking", $data);
        } else {
            redirect(g('base_url') . '404');
        }
    }



    public function search_customers()
    {
        $keyword = trim($this->input->post('search'));

        if (!empty($keyword)) {
            $results = $this->model_customer->search_by_name($keyword);
            $count = count($results);

            if ($count === 1) {
                // Redirect directly to the customer detail page
                $unique_id = $results[0]['customer_unique_id'];
                redirect(base_url('customer_detail/' . $unique_id));
            } else {
                // Show search results view
                $data['customerData'] = $results;
                $data['searchKeyword'] = $keyword;
                $this->load_view("search_results", $data);
            }
        } else {
            redirect(g('base_url'));
        }
    }


    // public function search_customers()
    // {
    //     $keyword = trim($this->input->post('search'));

    //     if (!empty($keyword)) {
    //         $data['customerData'] = $this->model_customer->search_by_name($keyword);
    //         $data['searchKeyword'] = $keyword;
    //         $this->load_view("search_results", $data);
    //     } else {
    //         redirect(g('base_url'));
    //     }
    // }

    public function client()
    {
        $data['customerData'] = $this->model_customer->find_all_active();
        $this->load_view('client', $data);
    }

    // public function customer_detail($slug = "")
    // {

    //     $slug = $this->uri->segment(2);

    //     // $param['where']['brand_slug'] = $slug;
    //     $param['where']['customer_unique_id'] = $slug;

    //     // $data['brandDetail'] = $this->model_brand->find_one($param);
    //     $data['customerData'] = $this->model_customer->find_one($param);

    //     // $param01['where']['upload_category_id'] = 1;
    //     $data['uploadData'] = $this->model_upload->find_all_active();

    //     $data['loginData'] = $this->model_user->find_all_active();

    //     // debug($this->db->last_query(),1);
    //     debug($data['uploadData'],1);

    //     // $data['categoryItem'] = $this->model_category->find_all_active();

    //     if ($data['customerData']) {
    //         // debug($data['customerData'],1);
    //         // Generate a unique random customer ID
    //         // $data['random_customer_id'] = 'CID-' . strtoupper(bin2hex(random_bytes(5)));
    //         $data['meta_dat']['title'] = 'Brand | TC';
    //         $this->load_view('customer_detail', $data);
    //     } else {
    //         redirect(g('base_url') . '404');
    //     }
    // }

    public function customer_detail($slug = "")
    {
        $slug = $this->uri->segment(2);

        $param['where']['customer_unique_id'] = $slug;
        $data['customerData'] = $this->model_customer->find_one($param);

        if ($data['customerData']) {
            $paramUploads['where']['upload_customer_id'] = $data['customerData']['customer_id'];
            $data['uploadData'] = $this->model_upload->find_all_active($paramUploads);

            $data['loginData'] = $this->model_user->find_all_active();
            // $data['meta_dat']['title'] = 'Brand | TC';
            $data['meta_dat']['title'] = $data['customerData']['customer_name'];

            // debug($data['uploadData'],1);

            $this->load_view('customer_detail', $data);
        } else {
            redirect(g('base_url') . '404');
        }
    }

    public function all_voucher()
    {

        if ($this->userid > 0) {

            $data['customerData'] = $this->model_customer->find_all_active();

            usort($data['customerData'], function ($a, $b) {
                return strcmp(strtolower($a['customer_name']), strtolower($b['customer_name']));
            });

            // $data['uploadsData'] = $this->model_upload->find_all_active();
            // $data['uploadCategory'] = $this->model_upload->find_all_active();

            // $param['where']['upload_category_id'] = 1;
            // $data['clientVoucherVisas'] = $this->model_upload->find_all_active($param);

            // $param01['where']['upload_category_id'] = 2;
            // $data['flightDocuments'] = $this->model_upload->find_all_active($param01);

            // $param02['where']['upload_category_id'] = 3;
            // $param02['CONCAT']['upload_customer_id'] = $data['customerData']['customer_id'];
            // $data['clientDocumentsPassportsEtc'] = $this->model_upload->find_all_active($param02);

            // debug($data['customerData'], 1);

            $this->load_view("all_voucher", $data);
        } else {
            redirect(g('base_url') . '404');
        }
    }

    public function voucher_detail($slug = "")
    {
        $slug = $this->uri->segment(2);

        $param['where']['customer_unique_id'] = $slug;
        $data['customerData'] = $this->model_customer->find_one($param);

        // if ($data['customerData']) {
            $paramUploads['where']['upload_customer_id'] = $data['customerData']['customer_id'];
            $data['uploadData'] = $this->model_upload->find_all_active($paramUploads);

            $paramBooking['where']['booking_customer_id'] = $data['customerData']['customer_id'];
            $data['bookingData'] = $this->model_booking->find_all_active($paramBooking);

            // $data['loginData'] = $this->model_user->find_all_active();
            // $data['meta_dat']['title'] = 'Brand | TC';
            $data['meta_dat']['title'] = $data['customerData']['customer_name'];

            // debug($data['bookingData'],1);

            $this->load_view('voucher_detail', $data);
        // } else {
        //     redirect(g('base_url') . '404');
        // }
    }

    public function agency()
    {
        $data['agencyData'] = $this->model_agency->find_all_active();
        $this->load_view('agency', $data);
    }

    public function agency_client($slug = "")
    {

        $slug = $this->uri->segment(2);
        $param['where']['agency_slug'] = $slug;
        $data['agencyData'] = $this->model_agency->find_all_active($param);

        $data['customerData'] = $this->model_customer->find_all_active();

        $param03['where']['upload_category_id'] = 3;
        $data['clientVoucherVisas'] = $this->model_upload->find_all_active($param03);

        $param01['where']['upload_category_id'] = 1;
        $data['flightDocuments'] = $this->model_upload->find_all_active($param01);

        $param02['where']['upload_category_id'] = 2;
        $data['clientDocumentsPassportsEtc'] = $this->model_upload->find_all_active($param02);

        // debug($data['clientDocumentsPassportsEtc'],1);

        if ($data['customerData']) {
            $data['meta_dat']['title'] = 'Brand | TC';
            $this->load_view('agency_client', $data);
        } else {
            redirect(g('base_url') . '404');
        }
    }

    public function search()
    {

        // Get the keyword from GET input
        $keyword = $this->input->post('search');

        if (!empty($keyword)) {
            $this->session->set_userdata('search_keyword', $keyword);
        } else {
            if ($this->session->userdata('search_keyword') == null) {
                redirect(g('base_url'));
            } else {
                $keyword = $this->session->userdata('search_keyword');
            }
        }

        $data['search_data'] = $this->_search_pagination($keyword);
        // Load view
        $this->load_view("search", $data);
    }

    // Blog search pagination
    private function _search_pagination($keyword)
    {
        $this->load->library('mypagination');

        $pagination["base_url"] = g('base_url') . $this->router->fetch_class() . "/search/page/";
        $pagination["total_rows"] = $this->model_blog->get_total_count(array(), $keyword);
        $pagination["per_page"] = 10;
        $pagination['use_page_numbers']  = TRUE;
        $pagination["uri_segment"] = 4;
        $pagination['last_tag_open'] = '';

        $this->mypagination->initialize($pagination);

        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
        $vars["data"] = $this->model_blog
            ->get_pagination_data($pagination["per_page"], (($page > 0) ? ($page - 1) : ($page)) * $pagination["per_page"], array(), $keyword);

        $vars["links"] = $this->mypagination->create_links();

        return $vars;
    }

    public function vendor()
    {

        if ($this->userid > 0) {

            $data['vendorData'] = $this->model_vendor->find_all_active();
            $data['vendorCountry'] = $this->model_vendor_country->find_all_active();
            $data['vendorFiles'] = $this->model_vendor_file->find_all_active();
            $data['meta_dat']['title'] = 'Data Keeper | Vendors';
            $this->load_view('vendor', $data);
        } else {
            redirect(g('base_url') . '404');
        }
    }

    public function service(){
        // $data['meta_dat']['title'] = 'Contact Us | GIG Engineer';
        // $data['cms_contact'] = $this->model_cms_page->find_by_pk(6);
        $data['bookingData'] = $this->model_booking->find_all_active();
        $this->register_plugins(array('select2'));
        // debug($data['bookingData'],1);

        $this->load_view('service', $data);
    }

    public function serviceEntry(){
        $formData = $_POST;
        $inserted_id = $this->model_service->insert_record($formData);    
        if($inserted_id){    
            $param['status'] = 1;
            $param['txt'] = "Form Submitted Sucessfully";
        }else {
            $param['status'] = 0;
            $param['txt'] = "Form Not Submitted";    
        }        
        echo json_encode($param);    
    }

    // public function inquirySubmit(){
    //     $formData = $_POST;
    //     // debug($_POST,1);
    //     $inserted_id = $this->model_inquiry->insert_record($formData);

    //     if($inserted_id){

    //         $param['status'] = 1;
    //         $param['txt'] = "Form Submitted Sucessfully";

    //     }else {
    //         $param['status'] = 0;
    //         $param['txt'] = "Form Not Submitted";

    //     }

    //     echo json_encode($param);

    // }

    public function page_not_found()
    {
        $this->load_view('404');
    }
}