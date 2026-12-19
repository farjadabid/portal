<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class Home extends MY_Controller {



	/**

	 * Index Page for this controller.

	 *

	 * @see http://codeigniter.com/user_guide/general/urls.html

	 */

	public function index()

	{

		global $config;

		//Set template configurations before calling load_template

		//Visit MY_Controller for details

		$this->layout_data['page_title'] = "Dashboard";

		//$this->layout_data['page_title_min'] = "Dashboard";

		$this->layout_data['bread_crumbs'] = array(array("home/"=>"Home"));

		$this->layout_data['additional_tools'] = array(						

														"jquery-ui",

														"bootstrap",

														"bootstrap-hover-dropdown",

														"jquery-slimscroll",

														"boots",

														"font-awesome",

														"simple-line-icons" ,

													);



		$this->add_script(array("pages/tasks.css","agent_analytics.css"));

		$this->add_script(array("tasks.js" , "index.js","real-time.js","canvasjs.min.js") , "js");



        $this->register_plugins(array('fullcalendar2'));

		$data['signupData'] = $this->model_signup->find_all_active();

        $data['bookingData'] = $this->model_booking->find_all_active();
        $signupData = $this->model_signup->find_all_active();

        // debug($data['bookingData'], 1);

        // usort($data['bookingData'], function ($a, $b) {
        //     return strtotime($a['booking_checkin_date']) - strtotime($b['booking_checkin_date']);
        // });

        $signups = [];

        foreach ($signupData as $signup) {
            $signup[$signup['signup_id']] = $signup['signup_fullname'];
        }

        foreach ($data['bookingData'] as &$booking) {
            $booking['signup_fullname'] = $signups[$booking['booking_signup_type_id']] ?? '';
        }

        // $param['where']['customer_unique_id'] = $slug;
        // $data['customerData'] = $this->model_customer->find_one($param);

        $paramUploads['where']['upload_booking_id'] = $data['bookingData']['booking_id'];
        $data['uploadData'] = $this->model_upload->find_all_active($paramUploads);

        // $data['loginData'] = $this->model_user->find_all_active();
            // $data['meta_dat']['title'] = 'Brand | TC';
        // $data['meta_dat']['title'] = $data['customerData']['customer_name'];

            // debug($data['uploadData'],1);

        unset($booking);

        // debug($data['bookingData'], 1);


		// debug($data['customerData'],1);

		//$data[ 'products' ] = $this->model_product->find_count_active();

		

		

		//$profit_params = array();

		//$profit_params[ 'fields' ] = "SUM(order_total - order_discount) AS total";

		//$data[ 'profit' ] = $this->model_order->find_one_active($profit_params);

		

		//$data[ 'orders' ] = $this->model_order->find_count_active();

		

		//$params_today = array() ;

		//$params_today['where']['DATE(order_created_on)'] = date("Y-m-d") ;

		//$data[ 'today_orders' ] = $this->model_order->find_count_active($params_today);



        // $data[ 'total_members' ] = $this->model_signup->get_total_members();

        // $data[ 'unread_inquiry' ] = $this->model_inquiry->get_unread_inquiry();
        // $data[ 'unread_rfq' ] = $this->model_rfq->get_unread_rfq();
        // $data[ 'unread_rfq' ] = $data[ 'unread_rfq' ] + $data[ 'unread_inquiry' ];
        // debug($data[ 'unread_rfq' ]);

        // $data[ 'subscribe' ] = $this->model_subscribe->find_count();
        
        // $param001['where']['order_dispatch_status'] = 0;
        // $param001['where']['order_status'] = 1;
        
        // $data[ 'orders_approved' ] = count($this->model_order->find_all($param001));
        // $param010['where']['order_status'] != 2;
        
        // $this->db->select('COUNT(*)');
        // $this->db->where('order_status !=', 2);
        // $query = $this->db->get('fb_order')->result_array();
        // $data['total_orders'] = $query[0]['COUNT(*)'];
        // debug($query);
        // debug($this->db->last_query());
        
		// $param002['where']['order_payment_status'] = 2;
		// $temp = $this->model_order->find_all($param002);
		// $data['orders_new'] = count($temp);

		// $param003['where']['order_payment_status'] = 3;
		// $param003['or_where']['order_payment_status'] = 4;
		// $temp = $this->model_order->find_all($param003);
		// // echo ($this->db->last_query());
		// $data['orders_current'] = count($temp);

        // $pa['where_like'][] = array(
        //     'column' => 'order_createdon',
        //     'value' => date('Y-m-d'),
        //     'type' => 'after');
        // $data['orders_today_paid'] = count($this->model_order->find_all_active($pa));
        // $param005['where']['order_payment_status'] = 1;
        // $data['completed_orders'] = count($this->model_order->find_all($param005));
        // // debug($this->db->last_query());
        // $pa2['where_like'][] = array(
        //     'column' => 'order_createdon',
        //     'value' => date('Y-m'),
        //     'type' => 'after');
        // $data['thismonth_orders'] = count($this->model_order->find_all($pa2));
        
        // $param006['where_like'][] = array(
        //     'column' => 'order_createdon',
        //     'value' => date('Y-m'),
        //     'type' => 'after');
        // $param006['where']['order_payment_status'] = 1;
		// $param006['fields'] = 'order_amount';
		// $temp2 = $this->model_order->find_all($param006);
		// foreach ($temp2 as $key => $value):
		// 	$data['thismonth_sales'] = floatval($data['thismonth_sales']) + floatval($value['order_amount']);
		// endforeach;
		
		// $param007['where_like'][] = array(
        //     'column' => 'order_createdon',
        //     'value' => date('Y-m'),
        //     'type' => 'after');
        // $param007['where']['order_payment_status'] = 1;
		// $param007['fields'] = 'order_profit';
		// $temp3 = $this->model_order->find_all($param007);
		// foreach ($temp3 as $key => $value):
		// 	$data['thismonth_profit'] = floatval($data['thismonth_profit']) + floatval($value['order_profit']);
		// endforeach;
		
        // $param008['where']['order_payment_status'] = 1;
		// $param008['fields'] = 'order_profit';
		// $temp4 = $this->model_order->find_all($param008);
		// foreach ($temp4 as $key => $value):
		// 	$data['overall_profit'] = floatval($data['overall_profit']) + floatval($value['order_profit']);
		// endforeach;
		
        // // debug(count($data['orders_approved']),1);

        // //$data[ 'total_company' ] = $this->model_company->get_total_company();

        // $param009['where_like'][] = array(
        //     'column' => 'order_createdon',
        //     'value' => date('Y-m'),
        //     'type' => 'after');
        // $param009['where']['order_payment_status'] = 1;
        // $data['thismonth_completed_orders'] = count($this->model_order->find_all($param009));
        // // Get all calendar events

        // $data['events'] = $this->model_admin_event->get_admin_event_list();

        // // Get all records (total users, Desktop , mobile)

        // // $data['agent'] = $this->model_agent->get_records();

        // //$data['subscribers_list'] = $this->model_subscribe->get_records();

        // $data['order_history'] = $this->model_order->get_records();

		// $param004['where']['order_payment_status'] = 1;
		// $param004['fields'] = 'order_amount';
		// $temp = $this->model_order->find_all($param004);
		
		// foreach ($temp as $key => $value):
		// 	$data['total_sales'] = floatval($data['total_sales']) + floatval($value['order_amount']);
		// endforeach;
		
		$data['config'] = $this->config->config;
// 		debug($data);

		$this->load_view("dashboard",$data);

	}

    public function search_customers()
    {
        // Remove layout dependencies since this won't load a full view
        $keyword = trim($this->input->post('search'));

        if (!empty($keyword)) {
            $customers = $this->model_customer->search_by_name($keyword);

            // Optional: Limit fields to prevent unnecessary data exposure
            $result = [];
            foreach ($customers as $customer) {
                $result[] = [
                    'customer_name' => $customer['customer_name'],
                    'customer_id' => $customer['customer_id'],
                    'customer_unique_id' => $customer['customer_unique_id']
                ];
            }

            echo json_encode($result);
        } else {
            echo json_encode([]); // Return empty array for empty input
        }
    }

	



}



/* End of file welcome.php */

/* Location: ./application/controllers/welcome.php */