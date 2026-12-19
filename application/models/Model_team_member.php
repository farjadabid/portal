<?
class Model_team_member extends MY_Model {

	protected $_table    = 'team_member';
    protected $_field_prefix    = 'team_member_';
    protected $_pk    = 'team_member_id';
    protected $_status_field    = 'team_member_status';
    public $pagination_params = array();
    public $relations = array();
    public $dt_params = array();
    public $_per_page    = 20;

    function __construct()
    {  
        //  "inquiry_email,inquiry_id,inquiry_fullname,inquiry_address,inquiry_subject,inquiry_status";
		// Call the Model constructor
        $this->pagination_params['fields'] = "team_member_id,team_member_name,team_member_status";
		
        // Call the Model constructor
        parent::__construct();
    }

    public function get_fields( )
    {
        return array(

            'team_member_id'  => array(
                'table'   => $this->_table,
                'name'   => 'team_member_id',
                'label'   => 'ID',
                'primary'   => 'primary',
                'type'   => 'hidden',
                'attributes'   => array(),
                'js_rules'   => '',
                'rules'   => 'trim'
            ),

            'team_member_name'  => array(
                'table'   => $this->_table,
                'name'   => 'team_member_name',
                'label'   => 'Name',
                'type'   => 'text',
                'attributes'   => array("additional" => 'slugify="#' . $this->_table . '-' . $this->_field_prefix . 'slug"'),
                'js_rules'   => 'required',
                'rules'   => 'required'
            ),

            'team_member_status'  => array(
                'table'   => $this->_table,
                'name'   => 'team_member_status',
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