<? global $config;

$model_heads = explode(",", $dt_params['dt_headings']);

?>

<style>
  .inner-page-header {
    display: flex;
    justify-content: space-between;
}
</style>

<div class="inner-page-header">
  <h1><?= humanize($class_name) ?> <small>Record</small></h1>
  <div class="actions">
    <a href="<?= $config['base_url'] ?>admin/<?= $class_name ?>/add" class="btn default yellow-stripe">
      <i class="fa fa-plus"></i>
      <span class="hidden-480">
        Add New <? echo humanize($class_name); ?>
      </span>
    </a>
  </div>
</div>

<div class="row">

  <div class="col-md-12">

    <!-- BEGIN VALIDATION STATES-->

    <div class="portlet box green">

      <div class="portlet-title">

        <div class="caption">

          <i class="fa fa-shopping-cart"></i><?= humanize($class_name) ?>

          <small>Add Details to <?= humanize($class_name) ?></small>



        </div>



        <!--<div class="tools">

          <a href="javascript:;" class="collapse">

          </a>

          <a href="#portlet-config" data-toggle="modal" class="config">

          </a>

          <a href="javascript:;" class="reload">

          </a>

          <a href="javascript:;" class="remove">

          </a>

        </div>-->

      </div>
      <div class="portlet-body form">
        <? if ($class_name == 'quotations'): ?>
          <p><br>
            <b>Note:</b>
            To add multiple products in quotation, enter SKUs and their required quantity with comma separated values.
            Same for price also. Default prices will be loaded if not provided.
          </p>
        <? endif; ?>

        <? if ($class_name == 'order'): ?>
          <p style="text-align:center;"><br>
            <b style="background-color:red;color:#fff;margin: 0 50px;font-size: 20px">!!WARNING!!</b><br>
            Please be careful while editing the prices of the order. Any wrong update may break the functionality to capture, update or refund the charge from merchant for this particular order.
            <br>Also please update all the total and subtotal for this order manually after editing any amount.
          </p>
        <? endif; ?>
        <!-- BEGIN FORM-->

        <? $this->load->view("admin/widget/form_generator"); ?>

        <!-- END FORM-->

      </div>

      <!-- END VALIDATION STATES-->

    </div>



  </div>

</div>

<script>
  $(document).ready(function() {

    Metronic.init(); // init metronic core components

    QuickSidebar.init(); // init quick sidebar

    Demo.init(); // init demo features

    UIAlertDialogApi.init(); //UI Alert API

    <? if (isset($error))

      echo "AdminToastr.error('" . str_replace("\n", "", validation_errors('<div>', '</div></br>')) . "');";

    ?>

  });
</script>