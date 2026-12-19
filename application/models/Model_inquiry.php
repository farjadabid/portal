<?
class Model_inquiry extends MY_Model {

	protected $_table    = 'inquiry';
    protected $_field_prefix    = 'inquiry_';
    protected $_pk    = 'inquiry_id';
    protected $_status_field    = 'inquiry_status';
    public $pagination_params = array();
    public $relations = array();
    public $dt_params = array();
    public $_per_page    = 20;

    function __construct()
    {  
        //  "inquiry_email,inquiry_id,inquiry_fullname,inquiry_address,inquiry_subject,inquiry_status";
		// Call the Model constructor
        $this->pagination_params['fields'] = "inquiry_id,inquiry_email,inquiry_status";
		
        // Call the Model constructor
        parent::__construct();
    }

 
    // public function set_inquiry_session($inquiry)
    // {
    //     $CI = & get_instance();
    //     $sess_array = array(
    //                     'id' => $inquiry->inquiry_id, 
    //                     'fullname' => $inquiry->inquiry_fullname, 
    //                     'first_name' => $inquiry->inquiry_firstname, 
    //                     'last_name' => $inquiry->inquiry_lastname, 
    //                     'nameprefix' => $inquiry->inquiry_nameprefix, 
    //                     'email' => $inquiry->inquiry_email, 
    //                     'country' => $inquiry->inquiry_country,
    //                     'dob' => $inquiry->inquiry_dob,
    //                     'inquiry_title'  => $inquiry->inquiry_title,
    //                     'profile_image' => $inquiry->inquiry_profile_image_path . $inquiry->inquiry_profile_image,
    //                     'is_admin'  => $inquiry->inquiry_is_admin,
    //                 );
    //     $CI->session->set_inquirydata('logged_in', $sess_array);
    // }

    public function get_fields( )
    {
        return array(

            'inquiry_id'  => array(
                'table'   => $this->_table,
                'name'   => 'inquiry_id',
                'label'   => 'ID',
                'primary'   => 'primary',
                'type'   => 'hidden',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => 'trim'
            ),

            'inquiry_email'  => array(
                'table'   => $this->_table,
                'name'   => 'inquiry_email',
                'label'   => 'Email',
                'type'   => 'text',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => 'required|valid_email|strtolower|trim|htmlentities|is_unique['.$this->_table.'.'.$this->_field_prefix.'email]'
            ),

            'inquiry_fullname'  => array(
                'table'   => $this->_table,
                'name'   => 'inquiry_fullname',
                'label'   => 'Full Name',
                'type'   => 'text',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => 'required|strtolower|trim|htmlentities|is_unique['.$this->_table.'.'.$this->_field_prefix.'fullname]'
            ),

            'inquiry_service'  => array(
                'table'   => $this->_table,
                'name'   => 'inquiry_service',
                'label'   => 'Service',
                'type'   => 'text',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => 'required|strtolower|trim|htmlentities'
            ),

            'inquiry_about'  => array(
                'table'   => $this->_table,
                'name'   => 'inquiry_about',
                'label'   => 'Message',
                'type'   => 'text',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => 'required|strtolower|trim|htmlentities|'
            ),
            

            'inquiry_status'  => array(
                'table'   => $this->_table,
                'name'   => 'inquiry_status',
                'label'   => 'Status',
                'type'   => 'switch',
                'type_dt'   => 'dropdown',
                'type_filter_dt' => 'dropdown',
                // 'list_data_key' => "inquiry_status" ,
                 'list_data' => array(
                     0 => "<span class='label label-danger'>Read</span>" ,
                     1 =>  "<span class='label label-primary'>Unread</span>"
                 ) ,
                'default'   => '1',
                'attributes'   => array(),
                'rules'   => 'trim'
            ),
       
			'inquiry_createdon'  => array(
                'table'   => $this->_table,
                'name'   => 'inquiry_createdon',
                'label'   => 'Createdon',
                'type'   => 'label',
                'attributes'   => array(),
                'rules'   => 'trim'
            ),


        );

    //     if($specific_field)

    //     return $fields[ $specific_field ];

    // else

    //     return $fields;


    }
}
?>