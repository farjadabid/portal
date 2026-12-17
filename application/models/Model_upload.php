<?
class Model_upload extends MY_Model {

	protected $_table    = 'upload';
    protected $_field_prefix    = 'upload_';
    protected $_pk    = 'upload_id';
    protected $_status_field    = 'upload_status';
    public $pagination_params = array();
    public $relations = array();
    public $dt_params = array();
    public $_per_page    = 20;

    function __construct()
    {  
        //  "inquiry_email,inquiry_id,inquiry_fullname,inquiry_address,inquiry_subject,inquiry_status";
		// Call the Model constructor
        $this->pagination_params['fields'] = "upload_id, upload_name, upload_booking_id, upload_category_id, upload_status";
		
        // Call the Model constructor
        parent::__construct();
    }

    private function get_sorted_categories()
    {
        $this->db->order_by('upload_category_name', 'ASC');
        $result = $this->db->get('upload_category')->result();

        $sorted = array();
        foreach ($result as $row) {
            $sorted[$row->upload_category_id] = $row->upload_category_name;
        }

        return $sorted;
    }

    public function get_fields()
    {
        return array(

            'upload_id'  => array(
                'table'   => $this->_table,
                'name'   => 'upload_id',
                'label'   => 'ID',
                'primary'   => 'primary',
                'type'   => 'hidden',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => 'trim'
            ),

            'upload_booking_id'  => array(
                'table'   => $this->_table,
                'name'   => 'upload_booking_id',
                'label'   => 'Select Booking',
                'type'   => 'dropdown',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            'upload_category_id'  => array(
                'table'   => $this->_table,
                'name'   => 'upload_category_id',
                'label'   => 'Select Document Category',
                'type'   => 'dropdown',
                    'list_data'  => $this->get_sorted_categories(),
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            'upload_name'  => array(
                'table'   => $this->_table,
                'name'   => 'upload_name',
                'label'   => 'Upload Name',
                'type'   => 'text',
                // 'attributes'   => array("additional" => 'slugify="#' . $this->_table . '-' . $this->_field_prefix . 'slug"'),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            // 'miscellaneous_link'  => array(
            //     'table'   => $this->_table,
            //     'name'   => 'miscellaneous_link',
            //     'label'   => 'Link',
            //     'type'   => 'text',
            //     'attributes'   => array(),
            //     'js_rules'   => 'required',
            //     'rules'   => ''
            // ),

            // 'customer_flight_details'  => array(
            //     'table'   => $this->_table,
            //     'name'   => 'customer_flight_details',
            //     'label'   => 'Flight',
            //     'type'   => 'editor',
            //     'attributes'   => array(),
            //     'js_rules'   => 'required',
            //     'rules'   => ''
            // ),

            'upload_file'  => array(
                'table'   => $this->_table,
                'name'   => 'upload_file',
                'label'   => 'File',
                'name_path' => 'upload_image_path',
                'upload_config' => 'site_upload_files',
                'type'   => 'fileupload',
                // 'attributes'   => array(),
                'attributes' => array(
                    'allow_ext' => 'png|jpeg|jpg|pdf|docx|doc',
                ),
                'randomize' => true,
                'preview'   => 'true',
                'js_rules'   => '',
                'rules'   => ''
            ),
            
            // 'miscellaneous_slug' => array(
            //     'table' => $this->_table,
            //     'name' => 'miscellaneous_slug',
            //     'label' => 'Slug',
            //     'type' => 'readonly',
            //     'attributes' => array(),
            //     'js_rules' => array("is_slug" => array()),
            //     'rules' => 'required|htmlentities|strtolower|is_unique[' . $this->_table . '.' . $this->_field_prefix . 'slug]|callback_is_slug'
            // ),

            'upload_status'  => array(
                'table'   => $this->_table,
                'name'   => 'upload_status',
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
        );
    }
}

?>