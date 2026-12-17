<?
class Model_asset extends MY_Model {

	protected $_table    = 'asset';
    protected $_field_prefix    = 'asset_';
    protected $_pk    = 'asset_id';
    protected $_status_field    = 'asset_status';
    public $pagination_params = array();
    public $relations = array();
    public $dt_params = array();
    public $_per_page    = 20;

    function __construct()
    {  
        //  "inquiry_email,inquiry_id,inquiry_fullname,inquiry_address,inquiry_subject,inquiry_status";
		// Call the Model constructor
        $this->pagination_params['fields'] = "asset_id,asset_name,asset_brand_id,asset_category_id,asset_status";
		
        // Call the Model constructor
        parent::__construct();
    }

    public function get_fields()
    {
        return array(

            'asset_id'  => array(
                'table'   => $this->_table,
                'name'   => 'asset_id',
                'label'   => 'ID',
                'primary'   => 'primary',
                'type'   => 'hidden',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => 'trim'
            ),

            'asset_name'  => array(
                'table'   => $this->_table,
                'name'   => 'asset_name',
                'label'   => 'Name',
                'type'   => 'text',
                'attributes'   => array("additional" => 'slugify="#' . $this->_table . '-' . $this->_field_prefix . 'slug"'),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            'asset_brand_id'  => array(
                'table'   => $this->_table,
                'name'   => 'asset_brand_id',
                'label'   => 'Select Brand',
                'type'   => 'dropdown',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            'asset_category_id'  => array(
                'table'   => $this->_table,
                'name'   => 'asset_category_id',
                'label'   => 'Select Category',
                'type'   => 'dropdown',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            'asset_form_name'  => array(
                'table'   => $this->_table,
                'name'   => 'asset_form_name',
                'label'   => 'Form Title',
                'type'   => 'text',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => ''
            ),

            'asset_form_link'  => array(
                'table'   => $this->_table,
                'name'   => 'asset_form_link',
                'label'   => 'Form Link',
                'type'   => 'text',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => ''
            ),
            
            'asset_email_name'  => array(
                'table'   => $this->_table,
                'name'   => 'asset_email_name',
                'label'   => 'Email Name',
                'type'   => 'text',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => ''
            ),

            'asset_email_subject'  => array(
                'table'   => $this->_table,
                'name'   => 'asset_email_subject',
                'label'   => 'Email Subject',
                'type'   => 'text',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => ''
            ),

            'asset_email_body'  => array(
                'table'   => $this->_table,
                'name'   => 'asset_email_body',
                'label'   => 'Email Body',
                'type'   => 'editor',
                'attributes'   => array(),
                'js_rules'   => 'required',
                'rules'   => ''
            ),

            'asset_status'  => array(
                'table'   => $this->_table,
                'name'   => 'asset_status',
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