<?
class Model_brand extends MY_Model {

	protected $_table    = 'brand';
    protected $_field_prefix    = 'brand_';
    protected $_pk    = 'brand_id';
    protected $_status_field    = 'brand_status';
    public $pagination_params = array();
    public $relations = array();
    public $dt_params = array();
    public $_per_page    = 20;

    function __construct()
    {  
        //  "inquiry_email,inquiry_id,inquiry_fullname,inquiry_address,inquiry_subject,inquiry_status";
		// Call the Model constructor
        $this->pagination_params['fields'] = "brand_id,brand_name,brand_status";
		
        // Call the Model constructor
        parent::__construct();
    }

    public function get_fields( )
    {
        return array(

            'brand_id'  => array(
                'table'   => $this->_table,
                'name'   => 'brand_id',
                'label'   => 'ID',
                'primary'   => 'primary',
                'type'   => 'hidden',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => 'trim'
            ),

            'brand_name'  => array(
                'table'   => $this->_table,
                'name'   => 'brand_name',
                'label'   => 'Name',
                'type'   => 'text',
                'attributes'   => array("additional" => 'slugify="#' . $this->_table . '-' . $this->_field_prefix . 'slug"'),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            'brand_image' => array(
                'table' => $this->_table,
                'name' => 'brand_image',
                'label' => 'Image',
                'name_path' => 'brand_image_path',
                'upload_config' => 'site_upload_brand',
                'type' => 'fileupload',
                'type_dt' => 'image',
                'randomize' => true,
                'preview' => 'true',
                'attributes' => array(
                    'allow_ext' => 'png|jpeg|jpg',
                ),
                'rules' => ''
            ),

            // 'brand_form_name'  => array(
            //     'table'   => $this->_table,
            //     'name'   => 'brand_form_name',
            //     'label'   => 'Form Title',
            //     'type'   => 'textarea',
            //     'attributes'   => array(),
            //     'js_rules'   => 'required',
            //     'rules'   => 'required'
            // ),

            // 'brand_form_url'  => array(
            //     'table'   => $this->_table,
            //     'name'   => 'brand_form_url',
            //     'label'   => 'Form URL',
            //     'type'   => 'textarea',
            //     'attributes'   => array(),
            //     'js_rules'   => 'required',
            //     'rules'   => 'required'
            // ),

            

            'brand_slug' => array(
                'table' => $this->_table,
                'name' => 'brand_slug',
                'label' => 'Slug',
                'type' => 'readonly',
                'attributes' => array(),
                'js_rules' => array("is_slug" => array()),
                'rules' => 'required|htmlentities|strtolower|is_unique[' . $this->_table . '.' . $this->_field_prefix . 'slug]|callback_is_slug'
            ),

            'brand_status'  => array(
                'table'   => $this->_table,
                'name'   => 'brand_status',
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