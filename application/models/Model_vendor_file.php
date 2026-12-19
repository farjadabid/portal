<?
class Model_vendor_file extends MY_Model {

	protected $_table    = 'vendor_file';
    protected $_field_prefix    = 'vendor_file_';
    protected $_pk    = 'vendor_file_id';
    protected $_status_field    = 'vendor_file_status';
    public $pagination_params = array();
    public $relations = array();
    public $dt_params = array();
    public $_per_page    = 20;

    function __construct()
    {  
        //  "inquiry_email,inquiry_id,inquiry_fullname,inquiry_address,inquiry_subject,inquiry_status";
		// Call the Model constructor
        $this->pagination_params['fields'] = "vendor_file_id, vendor_file_name, vendor_file_status";
		
        // Call the Model constructor
        parent::__construct();
    }

    public function get_fields()
    {
        return array(

            'vendor_file_id'  => array(
                'table'   => $this->_table,
                'name'   => 'vendor_file_id',
                'label'   => 'ID',
                'primary'   => 'primary',
                'type'   => 'hidden',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => 'trim'
            ),

            'vendor_file_vendor_id'  => array(
                'table'   => $this->_table,
                'name'   => 'vendor_file_vendor_id',
                'label'   => 'Select Vendor',
                'type'   => 'dropdown',
                // 'list_data'  => $this->get_sorted_categories(),  
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => ''
            ),

            'vendor_file_country_id'  => array(
                'table'   => $this->_table,
                'name'   => 'vendor_file_country_id',
                'label'   => 'Select Vendor Country',
                'type'   => 'dropdown',
                // 'list_data'  => $this->get_sorted_categories(),  
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            'vendor_file_name'  => array(
                'table'   => $this->_table,
                'name'   => 'vendor_file_name',
                'label'   => 'File Name',
                'type'   => 'text',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            'vendor_file_upload'  => array(
                'table'   => $this->_table,
                'name'   => 'vendor_file_upload',
                'label'   => 'File',
                'name_path' => 'vendor_file_image_path',
                'upload_config' => 'site_upload_files',
                'type'   => 'fileupload',
                // 'attributes'   => array(),
                'attributes' => array(
                    'allow_ext' => 'png|jpeg|jpg|pdf|docx',
                ),
                'randomize' => true,
                'preview'   => 'true',
                'js_rules'   => '',
                'rules'   => ''
            ),

            'vendor_file_status'  => array(
                'table'   => $this->_table,
                'name'   => 'vendor_file_status',
                'label'   => 'Status',
                'type' => 'switch',
                'type_dt' => 'switch',
                'type_filter_dt' => 'dropdown',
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