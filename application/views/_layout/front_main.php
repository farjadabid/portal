<? 
global $config;
// Define plugins for page
$my_tools = array(
    "datetime-picker" => array(
        "css" => array("css/jquery.datetimepicker.css"),
        "js" => array("js/jquery.datetimepicker.js"),
    ),
    "datatables" => array(
        "css" => array("datatables.min.css"),
        "js" => array("datatables.min.js"),
    ),
    "select2" => array(
        "css" => array("select2.css"),
        "js" => array("select2.js","select2_custom.js"),
    ),
    // "fb" => array(
    //     "css" => array("style.css"),
    //     "js" => array("jquery.fancybox.min.js"),
    // ),
    // "fancybox" => array(
    //     "css" => array("jquery.fancybox.min.css"),
    //     "js" => array("jquery.fancybox.min.js"),
    // ),
    // "owl-carousel" => array(
    //     "css" => array("owl.carousel.css","owl.theme.css"),
    //     "js" => array("owl.carousel.js"),
    // ),
    "slick" => array(
        "css" => array("slick.css","slick-theme.css"),
        "js" => array("slick.js"),
    ),
);

?>

<!DOCTYPE html>
<html class="no-js" lang="en">
<head>
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="<?=Links::img($layout_data['logo']['logo_image_path'],$layout_data['logo']['logo_favicon'])?>">
    <link rel="alternate" href="<?=base_url()?>" hreflang="en-us">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <!-- <title>.::Deep Untold::.</title> -->
    <title><?= (isset($meta_dat['title']) ?  $meta_dat['title']  : "Data Keeper" ) ?></title>
    <meta name="description" content="">
    <meta name="keywords" content="">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <? foreach ($css_files AS $css) { ?>
        <link href="<?= g('css_root') . $css ?>" rel="stylesheet" type="text/css"/>
        <!-- <link rel="preload" href="<?= g('css_root') . $css ?>" as="style" onload="this.onload=null;this.rel='stylesheet'"/> -->
        <!-- <noscript><link rel="stylesheet" href="<?= g('css_root') . $css ?>"></noscript> -->
    <?
    }
    // Load js file
    if (is_array($js_files_init)) {
        foreach ($js_files_init as $js) { ?>
            <script src="<?= g('js_root') . $js ?>"></script>
        <?
        }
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
                    <script src="<?= g('plugins_root') . $tool . "/" . $script; ?>"></script>
                <?
                }
        }
    }
    ?>
   
</head>
<body>


    
<!-- Wrapper Start -->
    <?$this->load->view("_layout/header");
    // Page content Start
    echo $content_block;
    // Page content End
    $this->load->view("_layout/footer");?>

<!-- // Load js files -->

<?foreach ($js_files as $js) { ?>
    <script src="<?= g('js_root') . $js ?>"></script>
<?}?>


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


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
 </body>
 
</html>