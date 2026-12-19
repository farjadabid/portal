<?
class Model_category extends MY_Model {

	protected $_table    = 'category';
    protected $_field_prefix    = 'category_';
    protected $_pk    = 'category_id';
    protected $_status_field    = 'category_status';
    public $pagination_params = array();
    public $relations = array();
    public $dt_params = array();
    public $_per_page    = 20;

    function __construct()
    {  
        //  "inquiry_email,inquiry_id,inquiry_fullname,inquiry_address,inquiry_subject,inquiry_status";
		// Call the Model constructor
        $this->pagination_params['fields'] = "category_id,category_name,category_status";
		
        // Call the Model constructor
        parent::__construct();
    }

    public function get_fields( )
    {
        return array(

            'category_id'  => array(
                'table'   => $this->_table,
                'name'   => 'category_id',
                'label'   => 'ID',
                'primary'   => 'primary',
                'type'   => 'hidden',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => 'trim'
            ),

            'category_name'  => array(
                'table'   => $this->_table,
                'name'   => 'category_name',
                'label'   => 'Name',
                'type'   => 'text',
                'attributes'   => array("additional" => 'slugify="#' . $this->_table . '-' . $this->_field_prefix . 'slug"'),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            'category_image' => array(
                'table' => $this->_table,
                'name' => 'category_image',
                'label' => 'Image',
                'name_path' => 'category_image_path',
                'upload_config' => 'site_upload_category',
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

            

            'category_slug' => array(
                'table' => $this->_table,
                'name' => 'category_slug',
                'label' => 'Slug',
                'type' => 'readonly',
                'attributes' => array(),
                'js_rules' => array("is_slug" => array()),
                'rules' => 'required|htmlentities|strtolower|is_unique[' . $this->_table . '.' . $this->_field_prefix . 'slug]|callback_is_slug'
            ),

            'category_status'  => array(
                'table'   => $this->_table,
                'name'   => 'category_status',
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