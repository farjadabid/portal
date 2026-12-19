<?

class Model_signup extends MY_Model
{

    protected $_table = 'signup';
    protected $_field_prefix = 'signup_';
    protected $_pk = 'signup_id';
    protected $_status_field = 'signup_status';
    public $pagination_params = array();
    public $relations = array();
    public $dt_params = array();
    public $_per_page = 20;

    function __construct()
    {
        // Call the Model constructor
        $this->pagination_params['fields'] = "signup_id,signup_fullname,signup_email,signup_status";
        // $this->relations['tax_exempted_state'] = array(
        //     "type"=>"has_many",
        //     "own_key"=>"tax_exempted_signup_id",   // item_category column
        //     "other_key"=>"tax_exempted_state", // item_category column
        // );

        // Call the Model constructor
        parent::__construct();
    }

    public function login($data)
    {
        // Get CodeIgnier Instance
        $CI = &get_instance();

        $params['where']['signup_email'] = $data['signup_email'];
        $params['where']['signup_password'] = $data['signup_password'];
        $signup = $this->find_one($params, true);

        // debug('$signup');
        // debug($data,1);

        if (!$signup) {
            $CI->form_validation->set_message('signup_check', 'Incorrect signupname or ID');
            return FALSE;
        } else {
            $this->set_signup_session($signup);
            return true;
        }
    }

    public function auto_login($user_id)
    {
        // Set params
        $params['where']['signup_id'] = $user_id;
        // Query
        $user = $this->model_signup->find_one_active($params);
        // Get CodeIgnier Instance

        $this->set_user_session($user);
    }

    // Set Session for login user
    public function set_user_session($signup)
    {
        // debug($signup,1);
        // Set data
        $array = array(
            'signup_id' => $signup['signup_id'],
            'signup_type' => $signup['signup_type'],
            'signup_firstname' => ucfirst($signup['signup_firstname']),
            'signup_lastname' => ucfirst($signup['signup_lastname']),
            'signup_company' => $signup['signup_company'],
            'signup_email' => $signup['signup_email'],
            'signup_username' => $signup['signup_username'],
            'signup_address' => $signup['signup_address'],
            'signup_zip' => $signup['signup_zip'],
            'signup_city' => $signup['signup_city'],
            'signup_state' => $signup['signup_state'],
            'signup_country' => $signup['signup_country'],
            'signup_contact' => $signup['signup_contact'],
            'signup_image' => $signup['signup_logo_image_path'] . $signup['signup_logo_image'],
            'signup_createdon' => $signup['signup_createdon'],
            'signup_user' => $signup['signup_user'],
            'User_logged_in' => 1,

            //'type'=>'1' // for teacher and parents
        );
        // Set session
        $this->session->set_userdata('userdata', $array);
        // debug($this->session,1);
    }

    // Update user session
    public function update_user_session($signup)
    {
        // Get user session
        $user_session = $this->session->userdata('userdata');
        // Loop each session
        foreach ($signup as $key => $value):
            $user_session[$key] = $value;
            $this->session->set_userdata('userdata', $user_session);
        endforeach;
    }

    // Get total members
    public function get_total_members()
    {
        // Set params
        $params['where_string'] = " signup_status!=2";
        $result = $this->find_count($params);
        return $result;
    }

    public function get_fields($specific_field = "")
    {
        // Use when add new image
        $is_required_image = (($this->uri->segment(4) != null) && intval($this->uri->segment(4))) ? '' : 'required';

        $data =  array(

            'signup_id' => array(
                'table' => $this->_table,
                'name' => 'signup_id',
                'label' => 'ID',
                'primary' => 'primary',
                'type' => 'hidden',
                'attributes' => array(),
                'js_rules' => '',
                'rules' => 'trim'
            ),

            'signup_fullname' => array(
                'table' => $this->_table,
                'name' => 'signup_fullname',
                'label' => 'Full Name',
                'type' => 'text',
                'attributes' => array(),
                'js_rules' => '',
                'rules' => 'strtolower|trim|htmlentities|min_length[3]'
            ),

            'signup_email' => array(
                'table' => $this->_table,
                'name' => 'signup_email',
                'label' => 'Email',
                'type' => (!empty($is_required_image) ? 'text' : 'readonly'),
                'attributes'   => array('class' => 'readonlytxt'),
                'js_rules' => '',
                'rules' => 'valid_email|strtolower|trim|htmlentities|is_unique[' . $this->_table . '.' . $this->_field_prefix . 'email]'
            ),

            'signup_type' => array(
                'table' => $this->_table,
                'name' => 'signup_type',
                'label' => 'Signup Type',
                'type' => 'dropdown',
                'list_data' => array(
                    '1' => 'Agent',
                    '2' => 'Customer',
                    '3' => 'Admin',
                ),
                'attributes' => array(),
                'js_rules' => 'required',
                'rules' => 'required|strtolower|trim|htmlentities'
            ),

            'signup_password' => array(
                'table' => $this->_table,
                'name' => 'signup_password',
                'label' => 'Account Password',
                'type' => (!empty($is_required_image) ? 'password' : 'hidden'),
                'default' => '',

                'attributes' => array(),
                'rules' => 'trim|min_length[6]|md5'
            ),

            //      'signup_referal_code' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_referal_code',
            //     'label' => 'Refral Code',
            //     'type' => 'hidden',
            //     'attributes' => array(),
            //     'js_rules' => '',
            //     'rules' => ''
            // ),

            // 'signup_shipping_details' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_shipping_details',
            //     // 'label' => 'Billing ',
            //     'primary' => 'primary',
            //     'type' => 'label_custom3',
            //     'attributes' => array(),
            //     'js_rules' => '',
            //     'rules' => 'trim'
            // ),

            // 'signup_shipping_firstname' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_shipping_firstname',
            //     'label' => 'First Name',
            //     'type' => 'text',
            //     'attributes' => array(),
            //     'js_rules' => '',
            //     'rules' => 'strtolower|trim|htmlentities|min_length[3]'
            // ),



            // 'signup_shipping_lastname' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_shipping_lastname',
            //     'label' => 'Last Name',
            //     'type' => 'text',
            //     'attributes' => array(),
            //     'js_rules' => '',
            //     'rules' => 'strtolower|trim|htmlentities|min_length[3]'
            // ),

            // 'signup_shipping_email' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_shipping_email',
            //     'label' => 'Email',
            //     'type' => (!empty($is_required_image)?'text':'readonly'),
            //     'attributes'   => array('class'=>'readonlytxt'),
            //     'js_rules' => '',
            //     'rules' => 'valid_email|strtolower|trim|htmlentities|is_unique[' . $this->_table . '.' . $this->_field_prefix . 'email]'
            // ),


            // 'signup_shipping_company' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_shipping_company',
            //     'label' => 'Company',
            //     'type' => 'text',
            //     'attributes' => array(),
            //     // 'js_rules' => 'required',
            //     'rules' => 'strtolower|trim|htmlentities'
            // ),


            // 'signup_shipping_address1' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_shipping_address1',
            //     'label' => 'Address',
            //     'type' => 'text',
            //     'attributes' => array(),
            //     'js_rules' => '',
            //     'rules' => 'strtolower|trim|htmlentities|min_length[3]'
            // ),

            // 'signup_shipping_country' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_shipping_country',
            //     'label' => 'Country',
            //     'type' => 'dropdown',
            //     'attributes' => array(),
            //     // 'list_data' => $this->model_country->find_all_list_active(array(),"country_es"),
            //     'list_data' => array(
            //         '1'=>'USA',
            //     ),
            //     // 'js_rules' => 'required',
            //     'rules' => 'strtolower|trim|htmlentities'
            // ),   

            // 'signup_shipping_state' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_shipping_state',
            //     'label' => 'State',
            //     'type' => 'dropdown',
            //     'attributes' => array(),
            //     'js_rules' => '',
            //     'list_data' => $this->model_state->find_all_list_active(array(),"state_name"),
            //     'rules' => 'strtolower|trim|htmlentities'
            // ),


            // 'signup_shipping_city' => array(
            //         'table' => $this->_table,
            //         'name' => 'signup_shipping_city',
            //         'label' => 'City',
            //         'type' => 'text',
            //         'attributes' => array(),
            //         // 'js_rules' => 'required',
            //         'rules' => 'trim|htmlentities'
            //     ),



            //     'signup_shipping_zip' => array(
            //         'table' => $this->_table,
            //         'name' => 'signup_shipping_zip',
            //         'label' => 'Zip',
            //         'type' => 'text',
            //         'attributes' => array(),
            //         'js_rules' => '',
            //         'rules' => 'strtolower|trim|htmlentities'
            //     ),


            // 'signup_shipping_phone' => array(
            //         'table' => $this->_table,
            //         'name' => 'signup_shipping_phone',
            //         'label' => 'Phone',
            //         'type' => 'text',
            //         'attributes' => array(),
            //         'rules' => 'trim|htmlentities|regex_match[/^[\d\(\)\-+ ]+$/]'
            //     ),

            //     'signup_billing_details' => array(
            //         'table' => $this->_table,
            //         'name' => 'signup_billing_details',
            //         // 'label' => 'Billing ',
            //         'primary' => 'primary',
            //         'type' => 'label_custom2',
            //         'attributes' => array(),
            //         'js_rules' => '',
            //         'rules' => 'trim'
            //     ),

            //     'signup_id' => array(
            //         'table' => $this->_table,
            //         'name' => 'signup_id',
            //         'label' => 'ID',
            //         'primary' => 'primary',
            //         'type' => 'hidden',
            //         'attributes' => array(),
            //         'js_rules' => '',
            //         'rules' => 'trim'
            //     ),
            //     /*'signup_firstname' => array(
            //         'table' => $this->_table,
            //         'name' => 'signup_firstname',
            //         'label' => 'Name',
            //         'type' => 'text',
            //         'attributes' => array(),
            //         'js_rules' => 'required',
            //         'rules' => 'required|strtolower|trim|htmlentities|min_length[3]'
            //     ),*/



            // 'signup_lastname' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_lastname',
            //     'label' => 'Last Name',
            //     'type' => 'text',
            //     'attributes' => array(),
            //     'js_rules' => '',
            //     'rules' => 'strtolower|trim|htmlentities|min_length[3]'
            // ),


            // 'signup_type' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_type',
            //     'label' => 'Account Type',
            //     'type' => 'readonly',
            //     'attributes'   => array('class'=>'readonlytxt'),
            //     'js_rules' => '',
            //     'rules' => 'strtolower|trim|htmlentities'
            // ),


            //     'signup_company' => array(
            //         'table' => $this->_table,
            //         'name' => 'signup_company',
            //         'label' => 'Company',
            //         'type' => 'text',
            //         'attributes' => array(),
            //         // 'js_rules' => 'required',
            //         'rules' => 'strtolower|trim|htmlentities'
            //     ),


            //     'signup_address' => array(
            //         'table' => $this->_table,
            //         'name' => 'signup_address',
            //         'label' => 'Address',
            //         'type' => 'text',
            //         'attributes' => array(),
            //         'js_rules' => '',
            //         'rules' => 'strtolower|trim|htmlentities|min_length[3]'
            //     ),

            // 'signup_country' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_country',
            //     'label' => 'Country',
            //     'type' => 'dropdown',
            //     'attributes' => array(),
            //     // 'list_data' => $this->model_country->find_all_list_active(array(),"country_es"),
            //     'list_data' => array(
            //         '1'=>'USA',
            //     ),
            //     // 'js_rules' => 'required',
            //     'rules' => 'strtolower|trim|htmlentities'
            // ),   

            // 'signup_state' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_state',
            //     'label' => 'State',
            //     'type' => 'dropdown',
            //     'attributes' => array(),
            //     'js_rules' => '',
            //     'list_data' => $this->model_state->find_all_list_active(array(),"state_name"),
            //     'rules' => 'strtolower|trim|htmlentities'
            // ),


            // 'signup_city' => array(
            //         'table' => $this->_table,
            //         'name' => 'signup_city',
            //         'label' => 'City',
            //         'type' => 'text',
            //         'attributes' => array(),
            //         // 'js_rules' => 'required',
            //         'rules' => 'trim|htmlentities'
            //     ),



            // 'signup_zip' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_zip',
            //     'label' => 'Zip',
            //     'type' => 'text',
            //     'attributes' => array(),
            //     'js_rules' => '',
            //     'rules' => 'strtolower|trim|htmlentities'
            // ),


            // 'signup_contact' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_contact',
            //     'label' => 'Phone',
            //     'type' => 'text',
            //     'attributes' => array(),
            //     'rules' => 'trim|htmlentities|regex_match[/^[\d\(\)\-+ ]+$/]'
            // ),

            // 'signup_username' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_username',
            //     'label' => 'Username',
            //     'type' => (!empty($is_required_image)?'text':'readonly'),
            //     'attributes'   => array('class'=>'readonlytxt'),
            //     'js_rules' => 'required',
            //     'rules' => 'required|strtolower|trim|htmlentities|is_unique[' . $this->_table . '.' . $this->_field_prefix . 'username]'
            // ),
            //    'signup_user' => array(
            //         'table' => $this->_table,
            //         'name' => 'signup_user',
            //         'label' => 'User Type',
            //         'type' =>'dropdown',
            //         'list_data'=> array(
            //             // 'General User'=> 'General User',
            //             'Dispatcher'=> 'Dispatcher',

            //         ),
            //         'attributes'   => array(),
            //         'js_rules' => '',
            //         'rules' => ''
            //     ),

            //     'signup_techanican_type' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_techanican_type',
            //     'label' => 'Technician Type',
            //     'type' =>'dropdown',
            //     'list_data'=> array(
            //         'Technology Technician'=> 'Technology Technician',
            //         'Materials Technician'=> 'Materials Technician',
            //         'Telecommunications Technician'=> 'Telecommunications Technician',
            //         'Electronics Technician'=> 'Electronics Technician',
            //         'SECURITY SPECIALISTS'=> 'SECURITY SPECIALISTS',
            //         'Network Technician'=> 'Network Technician',
            //         'PC Technician'=> 'PC Technician',
            //         'Network Cabling Technician'=> 'Network Cabling Technician',
            //         'Help Desk Technician'=> 'Help Desk Technician',
            //         'Computer Technician'=> 'Computer Technician',
            //         'Desktop Support Technician'=> 'Desktop Support Technician',
            //         'NOC Technician'=> 'NOC Technician',
            //         'Security System Technician'=> 'Security System Technician',
            //         'Field Technician'=> 'Field Technician',
            //         'Repair Technicians'=> 'Repair Technicians',


            //     ),
            //     'attributes'   => array(),
            //     'js_rules' => '',
            //     'rules' => ''
            // ),




            // 'signup_localisation' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_localisation',
            //     'label' => 'Localisation',
            //     'type' => 'text',
            //     'attributes' => array(),
            //     'js_rules' => '',
            //     'rules' => 'strtolower|trim|htmlentities|min_length[3]'
            // ),












            /*'signup_industry' => array(
                'table' => $this->_table,
                'name' => 'signup_industry',
                'label' => ' Industry',
                'type' => 'text',
                'attributes' => array(),
                // 'js_rules' => 'required',
                'rules' => 'strtolower|trim|htmlentities'
            ),

             'signup_business_name' => array(
                'table' => $this->_table,
                'name' => 'signup_business_name',
                'label' => ' Business Name',
                'type' => 'text',
                'attributes' => array(),
                // 'js_rules' => 'required',
                'rules' => 'strtolower|trim|htmlentities'
            ),

             'signup_address2' => array(
                'table' => $this->_table,
                'name' => 'signup_address2',
                'label' => 'Business Address',
                'type' => 'text',
                'attributes' => array(),
                'js_rules' => 'required',
                'rules' => 'strtolower|trim|htmlentities|min_length[3]'
            ),*/
            // 'signup_winner_total_amount' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_winner_total_amount',
            //     'label' => 'Winning Amount',
            //     'type' => 'text',
            //     'attributes' => array(),
            //     'js_rules' => 'required',
            //     'rules' => ''
            // ),



            // 'signup_type' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_type',
            //     'label' => 'Signup Type',
            //     'type' => 'dropdown',
            //     'list_data'=>array(
            //         '1'=>'WholeSale Customer',
            //         '2'=>'Retail Customer',
            //         // '3'=>'Teacher',
            //     ),
            //     'attributes' => array(),
            //     'js_rules' => 'required',
            //     'rules' => 'required|strtolower|trim|htmlentities'
            // ),
            /*
            'signup_category' => array(
                'table' => $this->_table,
                'name' => 'signup_category',
                'label' => 'Category',
                'type' => 'dropdown',
                'attributes' => array(),
                'js_rules' => 'required',
                'rules' => 'required|strtolower|trim|htmlentities'
            ),

            'signup_level' => array(
                'table' => $this->_table,
                'name' => 'signup_level',
                'label' => 'Level',
                'type' => 'dropdown',
                'attributes' => array(),
                'js_rules' => 'required',
                'rules' => 'required|strtolower|trim|htmlentities'
            ),

            'signup_language' => array(
                'table' => $this->_table,
                'name' => 'signup_language',
                'label' => 'Language',
                'type' => 'text',
                'attributes' => array(),
                'js_rules' => 'required',
                'rules' => 'required|strtolower|trim|htmlentities'
            ),*/

            /* 'signup_item_type' => array(
                'table' => $this->_table,
                'name' => 'signup_item_type',
                'label' => 'Item Type',
                'type' => 'dropdown',
                'attributes' => array(),
                'list_data' => array(
                    '1' => 'Regular E-Book',
                    '2' => 'Special E-book1',
                    '3' => 'Special E-book2',
                    '4' => 'Audio Book',
                    '5' => 'Interactive Activities',
                    '6' => 'Pluralsight',
                ),
                'js_rules' => 'required',
                'rules' => 'required|strtolower|trim|htmlentities'
            ),*/

            // 'signup_token' => array(
            //     'table'   => $this->_table,
            //     'name'   => 'signup_token',
            //     'label'   => 'Signup Token',
            //     'type'   => 'hidden',
            //     'list_data' => array(
            //     ) ,
            //     'attributes'   => array(),
            //     'dt_attributes'   => array("width"=>"7%"),
            //     'rules'   => 'trim'
            // ),

            // 'signup_logo_image' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_logo_image',
            //     'label' => 'Image',
            //     'name_path' => 'signup_logo_image_path',
            //     'upload_config' => 'site_upload_signup',
            //     'type' => 'fileupload',
            //     'type_dt' => 'image',
            //     'randomize' => true,
            //     'preview' => 'true',
            //     'attributes'   => array(
            //         'image_size_recommended'=>'1024px × 640px',
            //         'allow_ext'=>'png|jpeg|jpg',
            //     ),
            //     'thumb'   => array(array('name'=>'signup_logo_image_thumb','max_width'=>150, 'max_height'=>150),),
            //     'dt_attributes' => array("width" => "10%"),
            //     'rules' => 'trim|htmlentities',
            //     'js_rules'=>''
            // ),

            /* 'signup_status' => array(
                'table' => $this->_table,
                'name' => 'signup_status',
                'label' => 'Status?as',
                'type' => 'switch',
                'default' => '1',
                'attributes' => array(),
                'list_data' => array(),
                'rules' => 'trim'
            ),*/

            // 'signup_tax_exempted_states' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_tax_exempted_states',
            //     'label' => 'Applied States ',
            //     'primary' => 'primary',
            //     'type' => 'textarea_custom',
            //     'attributes' => array(),
            //     'js_rules' => '',
            //     'rules' => 'trim'
            // ),

            // 'signup_tax_states' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_tax_states',
            //     'label' => 'Tax Exempted States',
            //     'type' => 'multiselect_custom',
            //     'attributes' => array(),
            //     'list_data' => $this->model_state->find_all_list_active(array(),"state_name"),
            //     'js_rules' => '',
            //     'rules' => 'strtolower|trim|htmlentities',
            // ),

            // 'signup_tax_document' => array(
            //     'table' => $this->_table,
            //     'name' => 'signup_tax_document',
            //     'label' => 'Tax Document',
            //     'name_path' => 'signup_tax_document_upload_path',
            //     'upload_config' => 'site_upload_signup',
            //     'type' => 'fileupload',
            //     'type_dt' => 'image2',
            //     'randomize' => true,
            //     'preview' => 'true',
            //     'attributes'   => array(
            //         'image_size_recommended'=>'1024px × 640px',
            //         'allow_ext'=>'jpg|png|pdf|docx|doc',
            //     ),
            //     'thumb'   => array(array('name'=>'signup_logo_image_thumb','max_width'=>150, 'max_height'=>150),),
            //     'dt_attributes' => array("width" => "10%"),
            //     'rules' => 'trim|htmlentities',
            //     'js_rules'=>''
            // ),

            'signup_status' => array(
                'table' => $this->_table,
                'name' => 'signup_status',
                'label' => 'Status',
                'type' => 'switch',
                'type_dt' => 'switch',
                'type_filter_dt' => 'dropdown',
                'list_data' => array(
                    0 => "<span class='label label-danger'>Inactive</span>",
                    1 =>  "<span class='label label-primary'>Active</span>"
                ),
                'default' => '1',
                'attributes' => array(),
                'dt_attributes' => array("width" => "7%"),
                'rules' => 'trim'
            ),

            /*'signup_social' => array(
                'table' => $this->_table,
                'name' => 'signup_social',
                'label' => 'Social Login',
                'type' => 'hidden',
                'default' => '0',
                'attributes' => array(),
                'rules' => 'trim'
            ),*/


            /*'signup_createdon' => array(
                'table' => $this->_table,
                'name' => 'signup_createdon',
                'label' => 'Createdon',
                'type' => 'created',
                'default'=>date("Y-m-d H:i:s"),
                'attributes' => array(),
                'rules' => 'trim'
            ),*/


        );

        if ($this->uri->segment(4) != null) {
            unset($data['signup_password']);
        }

        if ($specific_field)
            return $data[$specific_field];
        else
            return $data;
    }
}