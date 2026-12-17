<?php if (! defined('BASEPATH')) exit('No direct script access allowed');



class Customer_single extends MY_Controller
{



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

		$this->layout_data['bread_crumbs'] = array(array("home/" => "Home"));

		$this->layout_data['additional_tools'] = array(

			"jquery-ui",

			"bootstrap",

			"bootstrap-hover-dropdown",

			"jquery-slimscroll",

			"boots",

			"font-awesome",

			"simple-line-icons",

		);



		$this->add_script(array("pages/tasks.css", "agent_analytics.css"));

		$this->add_script(array("tasks.js", "index.js", "real-time.js", "canvasjs.min.js"), "js");



		$this->register_plugins(array('fullcalendar2'));


		$data['customerData'] = $this->model_customer->find_all_active();

		// debug($data['customerData'],1);

		$data['config'] = $this->config->config;
		// 		debug($data);

		$this->load_view("index", $data);
	}

	public function detail($slug = "")
	{
		$this->layout_data['additional_tools'] = array(

			"jquery-ui",

			"bootstrap",

			"bootstrap-hover-dropdown",

			"jquery-slimscroll",

			"boots",

			"font-awesome",

			"simple-line-icons",

		);





		$slug = $this->uri->segment(4);

		$param['where']['customer_unique_id'] = $slug;

		$data['customerData'] = $this->model_customer->find_one($param);

		$data['uploadData'] = $this->model_upload->find_all_active();

		// debug($data['customerData'],1);

		$this->load_view("detail", $data);
	}

	public function search_customers()
	{

		// $this->layout_data['additional_tools'] = array(
		// 	"jquery-ui",
		// 	"bootstrap",
		// 	"bootstrap-hover-dropdown",
		// 	"jquery-slimscroll",
		// 	"boots",
		// 	"font-awesome",
		// 	"simple-line-icons",
		// );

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