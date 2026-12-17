<?
class Model_booking extends MY_Model
{

    protected $_table    = 'booking';
    protected $_field_prefix    = 'booking_';
    protected $_pk    = 'booking_id';
    protected $_status_field    = 'booking_status';
    public $pagination_params = array();
    public $relations = array();
    public $dt_params = array();
    public $_per_page    = 20;

    function __construct()
    {
        //  "inquiry_email,inquiry_id,inquiry_fullname,inquiry_address,inquiry_subject,inquiry_status";
        // Call the Model constructor
        $this->pagination_params['fields'] = "booking_id, booking_name, booking_status";

        // Call the Model constructor
        parent::__construct();
    }

    public function search_by_name($keyword)
    {
        $this->db->from($this->_table);
        $this->db->where($this->_status_field, 1); // Only active bookings
        $this->db->like('booking_name', $this->db->escape_like_str($keyword));
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_fields()
    {
        return array(

            'booking_id'  => array(
                'table'   => $this->_table,
                'name'   => 'booking_id',
                'label'   => 'ID',
                'primary'   => 'primary',
                'type'   => 'hidden',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => 'trim'
            ),

            'booking_signup_type_id'  => array(
                'table'   => $this->_table,
                'name'   => 'booking_signup_type_id',
                'label'   => 'Select Account',
                'type'   => 'dropdown',
                'default' => '1',
                'attributes'   => array('class' => 'select2me'),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            // 'booking_agency_id'  => array(
            //     'table'   => $this->_table,
            //     'name'   => 'booking_agency_id',
            //     'label'   => 'Select Agency',
            //     'type'   => 'dropdown',
            //     'default' => '1',
            //     'attributes'   => array('class' => 'select2me'),
            //     'js_rules'   => 'required',
            //     'rules'   => 'required'
            // ),

            // 'booking_agent_id'  => array(
            //     'table'   => $this->_table,
            //     'name'   => 'booking_agent_id',
            //     'label'   => 'Select Agent',
            //     'type'   => 'dropdown',
            //     'default' => '1',
            //     'attributes'   => array(),
            //     'js_rules'   => 'required',
            //     'rules'   => 'required'
            // ),

            'booking_unique_id'  => array(
                'table'   => $this->_table,
                'name'   => 'booking_unique_id',
                'label'   => 'Booking Unique ID',
                'type'   => 'hidden',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => ''
            ),

            //             'asd' => array(
            //     'name'   => 'asd',
            //     'label'  => 'Button Link',
            //     'type'   => 'custom_make',
            //     'attributes' => array(),
            //     'list_data' => array(
            //         '<a href="' . base_url('customer_detail') . '" class="btn btn-info">View Details</a>'
            //     ),
            //     'js_rules' => 'required',
            //     'rules'    => 'required'
            // ),


            'booking_name'  => array(
                'table'   => $this->_table,
                'name'   => 'booking_name',
                'label'   => 'Booking Name',
                'type'   => 'text',
                'attributes'   => array("additional" => 'slugify="#' . $this->_table . '-' . $this->_field_prefix . 'slug"'),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            'booking_phone_number'  => array(
                'table'   => $this->_table,
                'name'   => 'booking_phone_number',
                'label'   => 'Booking Phone Number',
                'type'   => 'text',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => ''
            ),

            'booking_start_date'  => array(
                'table'   => $this->_table,
                'name'   => 'booking_start_date',
                'label'   => 'Service Start Date',
                'type'   => 'custom_date',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => ''
            ),

            // 'booking_slug' => array(
            //     'table' => $this->_table,
            //     'name' => 'booking_slug',
            //     'label' => 'Slug',
            //     'type' => 'readonly',
            //     'attributes' => array(),
            //     'js_rules' => array("is_slug" => array()),
            //     'rules' => 'required|htmlentities|strtolower|is_unique[' . $this->_table . '.' . $this->_field_prefix . 'slug]|callback_is_slug'
            // ),            

            'booking_package'  => array(
                'table'   => $this->_table,
                'name'   => 'booking_package',
                'label'   => 'Package',
                'type'   => 'editor',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => ''
            ),

            'booking_flight_details'  => array(
                'table'   => $this->_table,
                'name'   => 'booking_flight_details',
                'label'   => 'Flight',
                'type'   => 'editor',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => ''
            ),

            'booking_hotel_hcn'  => array(
                'table'   => $this->_table,
                'name'   => 'booking_hotel_hcn',
                'label'   => 'Hotels HCNs',
                'type'   => 'editor',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => ''
            ),

            'booking_status'  => array(
                'table'   => $this->_table,
                'name'   => 'booking_status',
                'label'   => 'Status',
                'type' => 'switch',
                'type_dt' => 'switch',
                'type_filter_dt' => 'dropdown',
                // 'list_data_key' => "news_status" ,
                'list_data' => array(
                    0 => "<span class='label label-danger'>Inactive</span>",
                    1 =>  "<span class='label label-primary'>Active</span>"
                ),
                'default' => '1',
                'attributes' => array(),
                'dt_attributes' => array("width" => "7%"),
                'rules' => 'trim'
            ),

            'booking_service_status'  => array(
                'table'   => $this->_table,
                'name'   => 'booking_service_status',
                'label'   => 'Service Completed?',
                'type' => 'switch',
                'type_dt' => 'switch',
                'type_filter_dt' => 'dropdown',
                // 'list_data_key' => "news_status" ,
                'list_data' => array(
                    0 => "<span class='label label-danger'>Complete</span>",
                    1 =>  "<span class='label label-primary'>Upcoming</span>"
                ),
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
        if (empty($data['booking_unique_id'])) {
            do {
                $unique_id = 'BID-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 10));
                // $unique_id = 'CID-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 10));
                $exists = $this->db
                    ->where('booking_unique_id', $unique_id)
                    ->get($this->_table)
                    ->num_rows() > 0;
            } while ($exists);

            $data['booking_unique_id'] = $unique_id;
        }

        // Now call the parent method to handle other attributes
        parent::set_attributes($data);
    }
}

