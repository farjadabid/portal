<?
class Model_miscellaneous extends MY_Model {

	protected $_table    = 'miscellaneous';
    protected $_field_prefix    = 'miscellaneous_';
    protected $_pk    = 'miscellaneous_id';
    protected $_status_field    = 'miscellaneous_status';
    public $pagination_params = array();
    public $relations = array();
    public $dt_params = array();
    public $_per_page    = 20;

    function __construct()
    {  
        //  "inquiry_email,inquiry_id,inquiry_fullname,inquiry_address,inquiry_subject,inquiry_status";
		// Call the Model constructor
        $this->pagination_params['fields'] = "miscellaneous_id,miscellaneous_name,miscellaneous_status";
		
        // Call the Model constructor
        parent::__construct();
    }

    public function get_fields()
    {
        return array(

            'miscellaneous_id'  => array(
                'table'   => $this->_table,
                'name'   => 'miscellaneous_id',
                'label'   => 'ID',
                'primary'   => 'primary',
                'type'   => 'hidden',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => 'trim'
            ),

            'miscellaneous_name'  => array(
                'table'   => $this->_table,
                'name'   => 'miscellaneous_name',
                'label'   => 'Name',
                'type'   => 'text',
                'attributes'   => array("additional" => 'slugify="#' . $this->_table . '-' . $this->_field_prefix . 'slug"'),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            'miscellaneous_link'  => array(
                'table'   => $this->_table,
                'name'   => 'miscellaneous_link',
                'label'   => 'Link',
                'type'   => 'text',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => ''
            ),

            'miscellaneous_text_body'  => array(
                'table'   => $this->_table,
                'name'   => 'miscellaneous_text_body',
                'label'   => 'Text',
                'type'   => 'editor',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),
            
            'miscellaneous_slug' => array(
                'table' => $this->_table,
                'name' => 'miscellaneous_slug',
                'label' => 'Slug',
                'type' => 'readonly',
                'attributes' => array(),
                'js_rules' => array("is_slug" => array()),
                'rules' => 'required|htmlentities|strtolower|is_unique[' . $this->_table . '.' . $this->_field_prefix . 'slug]|callback_is_slug'
            ),

            'miscellaneous_status'  => array(
                'table'   => $this->_table,
                'name'   => 'miscellaneous_status',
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