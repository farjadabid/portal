<?
class Model_vendor_country extends MY_Model {

	protected $_table    = 'vendor_country';
    protected $_field_prefix    = 'vendor_country_';
    protected $_pk    = 'vendor_country_id';
    protected $_status_field    = 'vendor_country_status';
    public $pagination_params = array();
    public $relations = array();
    public $dt_params = array();
    public $_per_page    = 20;

    function __construct()
    {  
        //  "inquiry_email,inquiry_id,inquiry_fullname,inquiry_address,inquiry_subject,inquiry_status";
		// Call the Model constructor
        $this->pagination_params['fields'] = "vendor_country_id, vendor_country_name, vendor_country_status";
		
        // Call the Model constructor
        parent::__construct();
    }

    public function get_fields()
    {
        return array(

            'vendor_country_id'  => array(
                'table'   => $this->_table,
                'name'   => 'vendor_country_id',
                'label'   => 'ID',
                'primary'   => 'primary',
                'type'   => 'hidden',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => 'trim'
            ),

            'vendor_country_name'  => array(
                'table'   => $this->_table,
                'name'   => 'vendor_country_name',
                'label'   => 'Vendor Country Name',
                'type'   => 'text',
                'attributes'   => array("additional" => 'slugify="#' . $this->_table . '-' . $this->_field_prefix . 'slug"'),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            // 'agency_slug' => array(
            //     'table' => $this->_table,
            //     'name' => 'agency_slug',
            //     'label' => 'Slug',
            //     'type' => 'readonly',
            //     'attributes' => array(),
            //     'js_rules' => array("is_slug" => array()),
            //     'rules' => 'required|htmlentities|strtolower|is_unique[' . $this->_table . '.' . $this->_field_prefix . 'slug]|callback_is_slug'
            // ),

            'vendor_country_status'  => array(
                'table'   => $this->_table,
                'name'   => 'vendor_country_status',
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