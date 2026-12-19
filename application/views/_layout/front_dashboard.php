<? global $config;?>

<!DOCTYPE html>
<html class="no-js" lang="en">

<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Dashboard</title>
    <link rel="shortcut icon" type="image/png" href="<?=Links::img($layout_data['logo']['logo_image_path'],$layout_data['logo']['logo_favicon'])?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/prismjs@1.23.0/themes/prism.css">

    <!--===================== CSS LOADING STARTS HERE ======================-->
    <? foreach ($css_files AS $css) { ?>
        <link href="<?= g('css_root') . $css ?>" rel="stylesheet" type="text/css"/>
        <!-- FOR LAZY LOADING CSS UNCOMMENT BELOW CODE AND COMMENT THE ABOVE LINE -->
        <!-- <link rel="preload" href="<?= g('css_root') . $css ?>" as="style" onload="this.onload=null;this.rel='stylesheet'"/>
        <noscript><link rel="stylesheet" href="<?= g('css_root') . $css ?>"></noscript> -->
    <?}
    //=======================  JS INITIAL FILES LOADS HERE ======================//
    if (is_array($js_files_init)) {
        foreach ($js_files_init as $js) { ?>
            <script src="<?= g('js_root') . $js ?>"></script>
        <?}
    }
    // Load additional files css
    if (is_array($additional_tools) && count($additional_tools)) {
        foreach ($additional_tools AS $tool) {
            if (is_array($my_tools[$tool]['css']))
                foreach ($my_tools[$tool]['css'] AS $script) {
                    if ($script) {
                        ?>
                        <link rel="stylesheet" href="<?= g('plugins_root') . $tool . "/" . $script; ?>"/><?
                    }
                }
        }
    }
    // Load additional files js
    if (array_filled($additional_tools)) {
        foreach ($additional_tools AS $tool) {
            if (is_array($my_tools[$tool]['js']))
                foreach ($my_tools[$tool]['js'] AS $script) {
                    $tool_activators .= "toolset.tool_" . str_replace("-", "_", $tool) . " = true;";
                    ?>
                    <script src="<?= g('plugins_root') . $tool . "/" . $script; ?>" defer></script>
                <?
                }
        }
    }
    ?>
  </head>
<body>
    
<!--========================= LOADER STARTS HERE =========================-->
    <div class="loader-container">
        <div class="loader-backdrop"></div>
        <div class="loader">
            <div class='d-flex align-items-center justify-content-center h-100'>
                <div style="width: 50px;height: 50px;color: #00abec;" class="spinner-border" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div style="width: 85px;height: 85px;color: #00abec;" class="spinner-border" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div style="width: 50px;height: 50px;color: #00abec;" class="spinner-border" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        </div>
    </div>
<!--========================= LOADER ENDS HERE =========================-->

<!--========================= LOAD SIDEBAR HERE =============================-->

<?
   
    $this->load->view("_layout/front_dashboard/sidebar"); 
  
?>

<!-- Wrapper Start -->
<div class="wrapper d-flex flex-column min-vh-100 bg-light">
<!--========================= LOAD HEAEDER HERE =============================-->
<?$this->load->view("_layout/front_dashboard/header");?>
<div style="padding: 0 0 50px 0;">
<?echo $content_block?>
</div>
<!--========================= LOAD FOOTER HERE =============================-->
<?$this->load->view("_layout/front_dashboard/footer");?>

<!-- // Search
// $this->load->view("_layout/search");

// Load js files -->

<?foreach ($js_files as $js) { ?>
    <script src="<?= g('js_root') . $js ?>"defer></script>
<?
}
?>
</div>
 <!-- Wrapper End -->
 
<script>
    $(window).on('load',function(){
        $('.loader-container').hide();
    });
    $(document).ready(function(){
        <?if((isset($_GET['msgtype'])) && ($_GET['msgtype']) && ($_GET['msg'])){?>
        AdminToastr.<?=$_GET['msgtype']?>("<?=$_GET['msg']?>", "<?=$_GET['msgtype']?>" , {positionClass:"toast-top-full-width"} );
        <?}?>
    });
</script>
 </body>
 
</html>