<?
class Model_voucher extends MY_Model {

	protected $_table    = 'voucher';
    protected $_field_prefix    = 'voucher_';
    protected $_pk    = 'voucher_id';
    protected $_status_field    = 'voucher_status';
    public $pagination_params = array();
    public $relations = array();
    public $dt_params = array();
    public $_per_page    = 20;

    function __construct()
    {  
        //  "inquiry_email,inquiry_id,inquiry_fullname,inquiry_address,inquiry_subject,inquiry_status";
		// Call the Model constructor
        $this->pagination_params['fields'] = "voucher_id, voucher_customer_id, voucher_status";
		
        // Call the Model constructor
        parent::__construct();
    }

    public function search_by_name($keyword)
    {
        $this->db->from($this->_table);
        $this->db->where($this->_status_field, 1); // Only active customers
        $this->db->like('customer_name', $this->db->escape_like_str($keyword));
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_fields()
    {
        return array(

            'voucher_id'  => array(
                'table'   => $this->_table,
                'name'   => 'voucher_id',
                'label'   => 'ID',
                'primary'   => 'primary',
                'type'   => 'hidden',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => 'trim'
            ),

            'voucher_customer_id'  => array(
                'table'   => $this->_table,
                'name'   => 'voucher_customer_id',
                'label'   => 'Select Customer',
                'type'   => 'dropdown',
                'default' => '1',
                'attributes'   => array('class' => 'select2me'),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            'customer_phone_number'  => array(
                'table'   => $this->_table,
                'name'   => 'customer_phone_number',
                'label'   => 'Customer Phone Number',
                'type'   => 'text',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => ''
            ),
            
            'customer_start_date'  => array(
                'table'   => $this->_table,
                'name'   => 'customer_start_date',
                'label'   => 'Service Start Date',
                'type'   => 'custom_date',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => ''
            ),

            // 'customer_slug' => array(
            //     'table' => $this->_table,
            //     'name' => 'customer_slug',
            //     'label' => 'Slug',
            //     'type' => 'readonly',
            //     'attributes' => array(),
            //     'js_rules' => array("is_slug" => array()),
            //     'rules' => 'required|htmlentities|strtolower|is_unique[' . $this->_table . '.' . $this->_field_prefix . 'slug]|callback_is_slug'
            // ),            

            'customer_package'  => array(
                'table'   => $this->_table,
                'name'   => 'customer_package',
                'label'   => 'Package',
                'type'   => 'editor',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => ''
            ),

            'customer_flight_details'  => array(
                'table'   => $this->_table,
                'name'   => 'customer_flight_details',
                'label'   => 'Flight',
                'type'   => 'editor',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => ''
            ),

            'customer_hotel_hcn'  => array(
                'table'   => $this->_table,
                'name'   => 'customer_hotel_hcn',
                'label'   => 'Hotels HCNs',
                'type'   => 'editor',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => ''
            ),
            
            'customer_status'  => array(
                'table'   => $this->_table,
                'name'   => 'customer_status',
                'label'   => 'Status',
                'type' => 'switch',
                'type_dt' => 'switch',
                'type_filter_dt' => 'dropdown',
                // 'list_data_key' => "news_status" ,
                'list_data' => array(
                    0 => "<span class='label label-danger'>Inactive</span>" ,
                    1 =>  "<span class='label label-primary'>Active</span>"
                ) ,
                'default' => '1',
                'attributes' => array(),
                'dt_attributes' => array("width" => "7%"),
                'rules' => 'trim'
            ),
            
            'customer_service_status'  => array(
                'table'   => $this->_table,
                'name'   => 'customer_service_status',
                'label'   => 'Service Completed?',
                'type' => 'switch',
                'type_dt' => 'switch',
                'type_filter_dt' => 'dropdown',
                // 'list_data_key' => "news_status" ,
                'list_data' => array(
                    0 => "<span class='label label-danger'>Complete</span>" ,
                    1 =>  "<span class='label label-primary'>Upcoming</span>"
                ) ,
                'default' => '1',
                'attributes' => array(),
                'dt_attributes' => array("width" => "7%"),
                'rules' => 'trim'
            ),
        );
    }

    public function set_attributes($data)
{
    // Inject the unique ID if it's missing
    if (empty($data['customer_unique_id'])) {
        do {
            $unique_id = 'CID-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 10));
            $exists = $this->db
                ->where('customer_unique_id', $unique_id)
                ->get($this->_table)
                ->num_rows() > 0;
        } while ($exists);

        $data['customer_unique_id'] = $unique_id;
    }

    // Now call the parent method to handle other attributes
    parent::set_attributes($data);
}


}

?>