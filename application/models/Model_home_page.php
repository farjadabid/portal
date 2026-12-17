<?

class Model_home_page extends MY_Model {

    /**

     * Client MODEL

     *

     * @package     Client Model

     * @version     1.0

     * @since       2017

     */



    protected $_table    = 'home_page';

    protected $_field_prefix    = '';

    protected $_pk    = 'id';

    protected $_status_field    = 'home_page_status';

    public $relations = array();

    public $pagination_params = array();

    public $dt_params = array();

    public $_per_page    = 20;

    

    function __construct()

    {

        // Call the Model constructor

        $this->pagination_params['fields'] = "id,CaseNumber, Customer,Vendor,Tech,AppointmentDate,AppointmentTime,home_page_status";

        

        parent::__construct();



    }



    public function get_clients()

    {

       return $this->model_client->find_all_active();

    }



    /*

    * table             Table Name

    * Name              FIeld Name

    * label             Field Label / Textual Representation in form and DT headings

    * type              Field type : hidden, text, textarea, editor, etc etc. 

    *                                 Implementation in form_generator.php

    * type_dt           Type used by prepare_datatables method in controller to prepare DT value

    *                                 If left blank, prepare_datatable Will opt to use 'type'

    * type_filter_dt    Used by DT FILTER PREPRATION IN datatables.php

    * attributes        HTML Field Attributes

    * js_rules          Rules to be aplied in JS (form validation)

    * rules             Server side Validation. Supports CI Native rules



    * list_data         For dropdown etc, data in key-value pair that will populate dropdown 

    *                   -----USED IN ADMIN_CONTROLLER AND admin's database.php

    * list_data_key     For dropdown etc, if you want to define list_data in CONTROLLER (public _list_data[$key]) list_data_key is the $key which identifies it

    *                   -----Incase list_data_key is not defined, it will look for field_name as a $key

    *                   -----USED IN ADMIN_CONTROLLER AND admin's database.php

    */

    public function get_fields( $specific_field = "" )

    {

        $is_required_image = (($this->uri->segment(4)!=null) && intval($this->uri->segment(4)))?'':'required';



        $fields = array(

        

              'id' => array(

                     'table'   => $this->_table,

                     'name'   => 'id',

                     'label'   => 'id #',

                     'type'   => 'hidden',

                     'type_dt'   => 'text',

                     'attributes'   => array(),

                     'dt_attributes'   => array("width"=>"5%"),

                     'js_rules'   => '',

                     'rules'   => 'trim'

                ),



              'CaseNumber' => array(

                     'table'   => $this->_table,

                     'name'   => 'CaseNumber',

                     'label'   => 'CaseNumber',

                     'type'   => 'text',

                     'attributes'   => array(),

                     'js_rules'   => 'required',

                     'rules'   => 'required|trim|htmlentities'

                  ),
              
                'AppointmentDate' => array(

                     'table'   => $this->_table,

                     'name'   => 'AppointmentDate',

                     'label'   => 'AppointmentDate person',

                     'type'   => 'date',

                     'attributes'   => array(),

                     'js_rules'   => '',

                     'rules'   => 'trim|htmlentities'

                  ),
                
              'AppointmentTime' => array(

                     'table'   => $this->_table,

                     'name'   => 'AppointmentTime',

                     'label'   => 'Appointment Time',

                     'type'   => 'time',

                     'attributes'   => array(),

                     'js_rules'   => '',

                     'rules'   => 'trim|htmlentities'

                  ),

                'Vendor' => array(

                     'table'   => $this->_table,

                     'name'   => 'Vendor',

                     'label'   => 'Vendor',

                     'type'   => 'text',

                     'attributes'   => array(),

                     'js_rules'   => '',

                     'rules'   => 'trim|htmlentities'

                  ),
              
               
                'Tech' => array(

                     'table'   => $this->_table,

                     'name'   => 'Tech',

                     'label'   => 'Tech',

                     'type'   => 'text',

                     'attributes'   => array(),

                     'js_rules'   => '',

                     'rules'   => 'trim|htmlentities'

                  ),

                 'Customer' => array(

                     'table'   => $this->_table,

                     'name'   => 'Customer',

                     'label'   => 'Customer',

                     'type'   => 'text',

                     'attributes'   => array(),

                     'js_rules'   => '',

                     'rules'   => 'trim|htmlentities'

                  ),

                  'City' => array(

                     'table'   => $this->_table,

                     'name'   => 'City',

                     'label'   => 'City',

                     'type'   => 'text',

                     'attributes'   => array(),

                     'js_rules'   => '',

                     'rules'   => 'trim|htmlentities'

                  ),
                        'Sate' => array(

                     'table'   => $this->_table,

                     'name'   => 'Sate',

                     'label'   => 'Sate',

                     'type'   => 'text',

                     'attributes'   => array(),

                     'js_rules'   => '',

                     'rules'   => 'trim|htmlentities'

                  ),
                              'zipcode' => array(

                     'table'   => $this->_table,

                     'name'   => 'zipcode',

                     'label'   => 'zipcode',

                     'type'   => 'text',

                     'attributes'   => array(),

                     'js_rules'   => '',

                     'rules'   => 'trim|htmlentities'

                  ),
              // 'client_image' => array(

              //        'table'   => $this->_table,

              //        'name'   => 'client_image',

              //        'label'   => 'Image',

              //        'name_path'   => 'client_image_path',

              //        'upload_config'   => 'site_upload_client',

              //        'type'   => 'fileupload',

              //        'type_dt'   => 'image',

              //        'randomize' => true,

              //        'preview'   => 'true',

              //        'attributes'   => array('image_size'=>'Image size : 192px × 44px','allow_ext'=>'png|jpeg|jpg',),

              //        'dt_attributes'   => array("width"=>"10%"),

              //        'rules'   => 'trim|htmlentities',

              //        'js_rules'=>$is_required_image

              //     ),

             

              'home_page_status' => array(

                     'table'   => $this->_table,

                     'name'   => 'home_page_status',

                     'label'   => 'Status',

                     'type'   => 'switch',

                     'type_dt'   => 'dropdown',

                     'type_filter_dt' => 'dropdown',

                     'list_data_key' => "home_page_status" ,

                     'list_data' => array(),

                     'default'   => '1',

                     'attributes'   => array(),

                     'dt_attributes'   => array("width"=>"7%"),

                     'rules'   => 'trim'

                  ),

              

            );

        

        if($specific_field)

            return $fields[ $specific_field ];

        else

            return $fields;

    }



}

?>