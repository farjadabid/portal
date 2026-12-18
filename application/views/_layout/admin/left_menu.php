<? global $config;
// debug($unread_rfq);
$menu_links = array(

    array("title" => "Website", "icon" => "clip-world", "action" => "", "link"=>"",
        "additionals" => array(
            //array("link" => "", "title" => "Dashboard", "icon" => "bar-chart"),
        ),
    ),
    
    array("title" => "Dashboard", "icon" => "clip-home-3", "action" => "home", "link"=>"home",
        "additionals" => array(
            //array("link" => "", "title" => "Dashboard", "icon" => "bar-chart"),
        ),
    ),

    // array("title" => "Brands", "icon" => "fa fa-calendar", "action" => "brand",
    //     "additionals" => array(
    //         array("link"=>"brand","title"=>"Manage Brands", "icon"=>"speech"),
    //     ),
    // ),

    // array("title" => "Category", "icon" => "fa fa-calendar", "action" => "category",
    //     "additionals" => array(
    //         array("link"=>"category","title"=>"Manage Category", "icon"=>"speech"),
    //     ),
    // ),

    // array("title" => "Assets", "icon" => "fa fa-calendar", "action" => "asset",
    //     "additionals" => array(
    //         array("link"=>"asset","title"=>"Manage Assets", "icon"=>"speech"),
    //     ),
    // ),

    // array("title" => "Miscellaneous", "icon" => "fa fa-calendar", "action" => "miscellaneous",
    //     "additionals" => array(
    //         array("link"=>"miscellaneous","title"=>"Manage Miscellaneous", "icon"=>"speech"),
    //     ),
    // ),

    array("title" => "Upload Categories", "icon" => "fa fa-list", "action" => "upload_category", "link"=>"upload_category"
        // "additionals" => array(
        //     array("link"=>"upload_category","title"=>"Manage Upload Categories", "icon"=>"speech"),
        // ),
    ),

    array("title" => "Upload", "icon" => "fa fa-file", "action" => "upload", "link"=>"upload"
        // "additionals" => array(
        //     array("link"=>"upload","title"=>"Manage Upload", "icon"=>"speech"),
        // ),
    ),

    array("title" => "Bookings", "icon" => "fa fa-user", "action" => "booking", "link"=>"booking"
        // "additionals" => array(
        //     array("link"=>"customer","title"=>"Manage Customers", "icon"=>"speech"),
        // ),
    ),

    array("title" => "Services", "icon" => "fa fa-user", "service" => "booking", "link"=>"service"
        // "additionals" => array(
        //     array("link"=>"customer","title"=>"Manage Customers", "icon"=>"speech"),
        // ),
    ),
    
    array("title" => "Vendors", "icon" => "fa fa-calendar", "action" => "vendor",
        "additionals" => array(
            array("link"=>"vendor","title"=>"Manage Vendors", "icon"=>"speech"),
            array("link"=>"vendor_country","title"=>"Manage Countries", "icon"=>"speech"),
            array("link"=>"vendor_file","title"=>"Manage Files", "icon"=>"speech"),
        ),
    ),

    array("title" => "Signups", "icon" => "fa fa-user", "action" => "signup", "link"=>"signup"
        // "additionals" => array(
        //     array("link"=>"customer","title"=>"Manage Customers", "icon"=>"speech"),
        // ),
    ),
    
    array("title" => "Logo", "icon" => "fa fa-bookmark", "action" => "logo", "link"=>"logo"
    ),

    // array("title" => "Team Members", "icon" => "fa fa-calendar", "action" => "team_member",
    //     "additionals" => array(
    //         array("link"=>"team_member","title"=>"Manage Team Members", "icon"=>"speech"),
    //     ),
    // ),

);
?>

<div class="pos-f-t" style="display:none;">
    <div class="collapse" id="navbarToggleExternalContent">
        <div class="bg-light p-4">
            <ul class="main-navigation-menu" style="background-color: #fff;">
                <?
    foreach ($menu_links as $key=> $menu) {
        if (has_value($config['ci_class'], $menu['action']) || has_value($config['ci_index_page'], $menu['action'])) {
            $active = "active";
            $open = "open";
            //$selected = '<span class="selected"></span>';
        } else {
            $open = "";
            $active = "";
            //$selected = "";
        }
    ?>
                <?php
        if($key==0){?>
                <li class="">
                    <a href="<?php echo $config['base_url']?>" target="_blank"><i class="<?= $menu['icon'] ?>"></i>
                        <span class="title"> <?= $menu['title'] ?>
                        </span><?php if(array_filled($menu['additionals'])){?> <i class="icon-arrow"></i> <?php }?>
                        <span class="selected"></span>
                    </a>
                    <?php
                if(array_filled($menu['additionals'])){
                    ?>
                    <ul class="sub-menu">
                        <?php
                        foreach ($menu['additionals'] as $add) {
                            if(has_value($config['ci_class'], $add['link']) || ($config['ci_class']=='logo' && $add['link']=='logo/add/1') || ($config['ci_class']=='config' && $add['link']=='config/update')){
                                $active1 = "active";
                                $open1 = "open";
                            }
                            else{
                                $active1 = "";
                                $open1 = "";
                            }
                            ?>
                        <li class="<?php echo $active1; ?> <?php echo $open1; ?>">
                            <a href="<?php echo $config['base_url'] . "admin/" . $add['link']; ?>">
                                <span class="title"> <?php echo $add['title']; ?> </span>
                                <!--<span class="badge badge-new">new</span>-->
                            </a>
                        </li>
                        <?php }
                        ?>
                    </ul>
                    <?php
                }
                ?>
                </li>
                <?php }
        else{?>
                <li class="<?php echo $active; ?> <?php echo $open; ?>">
                    <a
                        href="<?php echo (array_filled($menu['additionals'])) ? 'javascript:void' : $config['base_url'] . "admin/" . $menu['link']?>"><i
                            class="<?= $menu['icon'] ?>"></i>
                        <span class="title"> <?= $menu['title'] ?>
                        </span><?php if(array_filled($menu['additionals'])){?> <i class="icon-arrow"></i> <?php }?>
                        <span class="selected"></span>
                    </a>
                    <?php
                if(array_filled($menu['additionals'])){
                    ?>
                    <ul class="sub-menu">
                        <?php
                        foreach ($menu['additionals'] as $add) {
                            
                            if(has_value($config['ci_class'], $add['link']) || ($config['ci_class']=='logo' && $add['link']=='logo/add/1') || ($config['ci_class']=='config' && $add['link']=='config/update')){
                                $active1 = "active";
                                $open1 = "open";
                            }
                            else{
                                $active1 = "";
                                $open1 = "";
                            }
                            ?>
                        <li class="<?php echo $active1; ?> <?php echo $open1; ?>">
                            <a href="<?php echo $config['base_url'] . "admin/" . $add['link']; ?>">
                                <span class="title"> <?php echo $add['title']; ?> </span>
                                <!--<span class="badge badge-new">new</span>-->
                            </a>
                        </li>
                        <?php }
                        ?>
                    </ul>
                    <?php }
                ?>
                </li>
                <?php }
        ?>
                <?php }
    ?>
            </ul>
        </div>
    </div>
    <nav class="navbar navbar-light bg-light">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarToggleExternalContent"
            aria-controls="navbarToggleExternalContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="glyphicon glyphicon-align-left"></span>
        </button>
    </nav>
</div>
<div class="navbar-content">

    <div class="main-navigation navbar-collapse collapse">
        <!-- start: MAIN MENU TOGGLER BUTTON -->
        <div class="navigation-toggler">
            <i class="clip-chevron-left"></i>
            <i class="clip-chevron-right"></i>
        </div>
        <!-- end: MAIN MENU TOGGLER BUTTON -->
        <!-- start: MAIN NAVIGATION MENU -->
        <ul class="main-navigation-menu">
            <?
    foreach ($menu_links as $key=> $menu) {
        if (has_value($config['ci_class'], $menu['action']) || has_value($config['ci_index_page'], $menu['action'])) {
            $active = "active";
            $open = "open";
            //$selected = '<span class="selected"></span>';
        } else {
            $open = "";
            $active = "";
            //$selected = "";
        }
    ?>
            <?php
        if($key==0){?>
            <li class="">
                <a href="<?php echo $config['base_url']?>" target="_blank"><i class="<?= $menu['icon'] ?>"></i>
                    <span class="title"> <?= $menu['title'] ?> </span><?php if(array_filled($menu['additionals'])){?> <i
                        class="icon-arrow"></i> <?php }?>
                    <span class="selected"></span>
                </a>
                <?php
                if(array_filled($menu['additionals'])){
                    ?>
                <ul class="sub-menu">
                    <?php
                        foreach ($menu['additionals'] as $add) {
                            if(has_value($config['ci_class'], $add['link']) || ($config['ci_class']=='logo' && $add['link']=='logo/add/1') || ($config['ci_class']=='config' && $add['link']=='config/update')){
                                $active1 = "active";
                                $open1 = "open";
                            }
                            else{
                                $active1 = "";
                                $open1 = "";
                            }
                            ?>
                    <li class="<?php echo $active1; ?> <?php echo $open1; ?>">
                        <a href="<?php echo $config['base_url'] . "admin/" . $add['link']; ?>">
                            <span class="title"> <?php echo $add['title']; ?> </span>
                            <!--<span class="badge badge-new">new</span>-->
                        </a>
                    </li>
                    <?php }
                        ?>
                </ul>
                <?php
                }
                ?>
            </li>
            <?php }
        else{?>
            <li class="<?php echo $active; ?> <?php echo $open; ?>">
                <a
                    href="<?php echo (array_filled($menu['additionals'])) ? 'javascript:void' : $config['base_url'] . "admin/" . $menu['link']?>"><i
                        class="<?= $menu['icon'] ?>"></i>
                    <span class="title"> <?= $menu['title'] ?> </span><?php if(array_filled($menu['additionals'])){?> <i
                        class="icon-arrow"></i> <?php }?>
                    <span class="selected"></span>
                </a>
                <?php
                if(array_filled($menu['additionals'])){
                    ?>
                <ul class="sub-menu">
                    <?php
                        foreach ($menu['additionals'] as $add) {
                            
                            if(has_value($config['ci_class'], $add['link']) || ($config['ci_class']=='logo' && $add['link']=='logo/add/1') || ($config['ci_class']=='config' && $add['link']=='config/update')){
                                $active1 = "active";
                                $open1 = "open";
                            }
                            else{
                                $active1 = "";
                                $open1 = "";
                            }
                            ?>
                    <li class="<?php echo $active1; ?> <?php echo $open1; ?>">
                        <a href="<?php echo $config['base_url'] . "admin/" . $add['link']; ?>">
                            <span class="title"> <?php echo $add['title']; ?> </span>
                            <!--<span class="badge badge-new">new</span>-->
                        </a>
                    </li>
                    <?php }
                        ?>
                </ul>
                <?php }
                ?>
            </li>
            <?php }
        ?>
            <?php }
    ?>
            <!--    <li class="">
                <a href="<?php echo base_url();?>admin/Query" ><i class="clip-world"></i>
                    <span class="title"> Query/Complaint </span>                    <span class="selected"></span>
                </a>
                </li> -->
            <!--Start Query & complain module -->
            <!--      <li class="">
                <a href="javascript:void"><i class=" fa fa-edit"></i>
                    <span class="title">  Query/Complaint  </span> <i class="icon-arrow"></i>                     <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: block;">
                <li class=" ">
                     <a href="<?php echo base_url();?>admin/Query/pendingqueries">
                        <span class="title"> Pending </span>
                     </a>
                    </li>
                       <li class=" ">
                             <a href="<?php echo base_url();?>admin/Query/progress">
                                <span class="title"> Progress </span>
                             </a>
                    </li>
                       <li class=" ">
                             <a href="<?php echo base_url();?>admin/Query/completequeries">
                                <span class="title"> Completed </span>
                             </a>
                    </li>
                        </ul>
                 </li> -->
            <!--end Query & complain module -->


        </ul>
        <!-- end: MAIN NAVIGATION MENU -->
    </div>
    <!-- end: SIDEBAR -->
</div>

<script>
var $windowWidth;
var $windowHeight;
var $pageArea;
var isMobile = false;
$(function() {
    if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
        isMobile = true;
    }
    runElementsPosition();
    runNavigationToggler();
});
$('.main-navigation-menu li.active').addClass('open');
$('.main-navigation-menu > li a').on('click', function() {
    if ($(this).parent().children('ul').hasClass('sub-menu') && ((!$('body').hasClass('navigation-small') ||
            $windowWidth < 767) || !$(this).parent().parent().hasClass('main-navigation-menu'))) {
        if (!$(this).parent().hasClass('open')) {
            $(this).parent().addClass('open');
            $(this).parent().parent().children('li.open').not($(this).parent()).not($(
                '.main-navigation-menu > li.active')).removeClass('open').children('ul').slideUp(200);
            $(this).parent().children('ul').slideDown(200, function() {
                runContainerHeight();
            });
        } else {
            if (!$(this).parent().hasClass('active')) {
                $(this).parent().parent().children('li.open').not($('.main-navigation-menu > li.active'))
                    .removeClass('open').children('ul').slideUp(200, function() {
                        runContainerHeight();
                    });
            } else {
                $(this).parent().parent().children('li.open').removeClass('open').children('ul').slideUp(200,
                    function() {
                        runContainerHeight();
                    });
            }
        }
    }
});

//function to adapt the Main Content height to the Main Navigation height
var runContainerHeight = function() {
    mainContainer = $('.main-content > .container');
    mainNavigation = $('.main-navigation');
    if ($pageArea < 760) {
        $pageArea = 760;
    }
    if (mainContainer.outerHeight() < mainNavigation.outerHeight() && mainNavigation.outerHeight() > $pageArea) {
        mainContainer.css('min-height', mainNavigation.outerHeight());
    } else {
        mainContainer.css('min-height', $pageArea);
    }
    if ($windowWidth < 768) {
        mainNavigation.css('min-height', $windowHeight - $('body > .navbar').outerHeight());
    }
    //$("#page-sidebar .sidebar-wrapper").css('height', $windowHeight - $('body > .navbar').outerHeight()).scrollTop(0).perfectScrollbar('update');
};

//function to adjust the template elements based on the window size
var runElementsPosition = function() {
    $windowWidth = $(window).width();
    $windowHeight = $(window).height();
    $pageArea = $windowHeight - $('body > .navbar').outerHeight() - $('body > .footer').outerHeight();
    if (!isMobile) {
        $('.sidebar-search input').removeAttr('style').removeClass('open');
    }
    runContainerHeight();

};

//function to reduce the size of the Main Menu
var runNavigationToggler = function() {
    $('.navigation-toggler').on('click', function() {
        if (!$('body').hasClass('navigation-small')) {
            $('body').addClass('navigation-small');
        } else {
            $('body').removeClass('navigation-small');
        };
    });
};
</script>