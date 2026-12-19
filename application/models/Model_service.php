<?
class Model_service extends MY_Model
{

    protected $_table    = 'service';
    protected $_field_prefix    = 'service_';
    protected $_pk    = 'service_id';
    protected $_status_field    = 'service_status';
    public $pagination_params = array();
    public $relations = array();
    public $dt_params = array();
    public $_per_page    = 20;

    function __construct()
    {
        //  "inquiry_email,inquiry_id,inquiry_fullname,inquiry_address,inquiry_subject,inquiry_status";
        // Call the Model constructor
        $this->pagination_params['fields'] = "service_id, service_name, service_status";

        // Call the Model constructor
        parent::__construct();
    }

    // public function search_by_name($keyword)
    // {
    //     $this->db->from($this->_table);
    //     $this->db->where($this->_status_field, 1); // Only active services
    //     $this->db->like('service_name', $this->db->escape_like_str($keyword));
    //     $query = $this->db->get();
    //     return $query->result_array();
    // }

    public function get_fields()
    {
        return array(

            'service_id'  => array(
                'table'   => $this->_table,
                'name'   => 'service_id',
                'label'   => 'ID',
                'primary'   => 'primary',
                'type'   => 'hidden',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => 'trim'
            ),

            'service_booking_id'  => array(
                'table'   => $this->_table,
                'name'   => 'service_booking_id',
                'label'   => 'Select Booking',
                'type'   => 'dropdown',
                'default' => '1',
                'attributes'   => array('class' => 'select2me'),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            'service_name'  => array(
                'table'   => $this->_table,
                'name'   => 'service_name',
                'label'   => 'Service Name',
                'type'   => 'text',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            'service_start_date'  => array(
                'table'   => $this->_table,
                'name'   => 'service_start_date',
                'label'   => 'Service Start Date',
                'type'   => 'custom_date',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => ''
            ),

            'service_end_date'  => array(
                'table'   => $this->_table,
                'name'   => 'service_end_date',
                'label'   => 'Service End Date',
                'type'   => 'custom_date',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => ''
            ),          

            'service_notes'  => array(
                'table'   => $this->_table,
                'name'   => 'service_notes',
                'label'   => 'Notes',
                'type'   => 'editor',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => ''
            ),

            'service_status'  => array(
                'table'   => $this->_table,
                'name'   => 'service_status',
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
        );
    }

    // public function set_attributes($data)
    // {
    //     // Inject the unique ID if it's missing
    //     if (empty($data['booking_unique_id'])) {
    //         do {
    //             $unique_id = 'BID-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 10));
    //             // $unique_id = 'CID-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 10));
    //             $exists = $this->db
    //                 ->where('booking_unique_id', $unique_id)
    //                 ->get($this->_table)
    //                 ->num_rows() > 0;
    //         } while ($exists);

    //         $data['booking_unique_id'] = $unique_id;
    //     }

    //     // Now call the parent method to handle other attributes
    //     parent::set_attributes($data);
    // }
}

