<!-- ------------------------------------------------------------------------------------- -->
<!-- FOR ICONS NAME CHECK THIS FILE assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg -->
<!-- ------------------------------------------------------------------------------------- -->


<?
  $class = $this->router->fetch_class();
  $method = $this->router->fetch_method();
  $user = $this->model_signup->find_by_pk($this->userid);
?>
<style>
/* .logo_filter{
  filter: brightness(0) saturate(100%) invert(100%) sepia(0%) saturate(0%) hue-rotate(190deg) brightness(102%) contrast(103%);
} */
.sidebar-brand.d-none.d-md-flex {
    background-color: #fff;
    margin: 35px 0 0;
}
</style>
<div class="sidebar sidebar-dark sidebar-fixed" id="sidebar">
      <div class="sidebar-brand d-none d-md-flex">
        <a href="<?=base_url()?>">
          <!-- <img class="sidebar-brand-full logo_filter" width="100" style="padding:5px 0" alt="<?=$title?>" src="<?= base_url().$logo['logo_image_path'].$logo['logo_image']?>"> -->
          <!-- <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/brand/coreui.svg#full"></use> -->
        </a>
        <a href="<?=base_url()?>">
          <img class="sidebar-brand-narrow logo_filter" width="30" height="30" alt="<?=$title?>" src="<?= base_url().$logo['logo_image_path'].$logo['logo_favicon']?>">
          <!-- <svg class="sidebar-brand-narrow" width="46" height="46" alt="CoreUI Logo">
            <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard//brand/coreui.svg#signet"></use>
          </svg> -->
        </a>
      </div>
      <ul class="sidebar-nav" data-coreui="navigation" data-simplebar="">
        <!-- DASHBOARD -->
        <li class="nav-item"><a class="nav-link" href="<?=base_url()?>">
            <svg class="nav-icon">
              <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-home"></use>
            </svg> Website</a>
        </li>

        <li class="nav-item"><a class="nav-link" href="<?=base_url()?>dashboard/booking">
            <svg class="nav-icon">
              <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-user"></use>
            </svg> Bookings</a>
        </li>

        <!-- <li class="nav-title">Class Settings</li>
      
        <li class="nav-item"><a class="nav-link" href="<?=base_url()?>dashboard/myclass">
          <svg class="nav-icon">
            <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-calendar"></use>
          </svg> Manage Class</a>
        </li>

        <li class="nav-title">Quiz</li>
        <li class="nav-item"><a class="nav-link" href="javascript:;">
            <svg class="nav-icon">
              <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-description"></use>
            </svg> Add Quiz</a>
        </li>
        <li class="nav-item"><a class="nav-link" href="javascript:;">
            <svg class="nav-icon">
              <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-history"></use>
            </svg> Quiz History</a>
        </li> -->

        <!--<li class="nav-title nav_link_border">Subscription</li>-->
        <!--  <li class="nav-item nav_link_border"><a class="nav-link" href="<?=base_url()?>dashboard/addspotsubscription">-->
        <!--      <svg class="nav-icon">-->
        <!--        <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-dollar"></use>-->
        <!--      </svg>Add Spot Subscription</a>-->
        <!--  </li>-->
       

        <!-- PROFILE SETTINGS -->
        <li class="nav-title">Profile Settings</li>
        <!-- PROFILE INFO -->
        <li class="nav-item"><a class="nav-link" href="<?=base_url()?>dashboard">
          <svg class="nav-icon">
            <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-user"></use>
          </svg> Profile Info</a>
        </li>
        <!-- <li class="nav-item"><a class="nav-link" href="#">
          <svg class="nav-icon">
            <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-av-timer"></use>
          </svg> Set Availability</a></li>
        </li>
                   -->
        <!-- <li class="nav-title">Theme</li>
        <li class="nav-item"><a class="nav-link" href="colors.html">
            <svg class="nav-icon">
              <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-drop"></use>
            </svg> Colors</a></li>
        <li class="nav-item"><a class="nav-link" href="typography.html">
            <svg class="nav-icon">
              <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-pencil"></use>
            </svg> Typography</a></li>
        <li class="nav-title">Components</li>
        <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-puzzle"></use>
            </svg> Base</a>
          <ul class="nav-group-items">
            <li class="nav-item"><a class="nav-link" href="base/accordion.html"><span class="nav-icon"></span> Accordion</a></li>
            <li class="nav-item"><a class="nav-link" href="base/breadcrumb.html"><span class="nav-icon"></span> Breadcrumb</a></li>
            <li class="nav-item"><a class="nav-link" href="base/cards.html"><span class="nav-icon"></span> Cards</a></li>
            <li class="nav-item"><a class="nav-link" href="base/carousel.html"><span class="nav-icon"></span> Carousel</a></li>
            <li class="nav-item"><a class="nav-link" href="base/collapse.html"><span class="nav-icon"></span> Collapse</a></li>
            <li class="nav-item"><a class="nav-link" href="base/list-group.html"><span class="nav-icon"></span> List group</a></li>
            <li class="nav-item"><a class="nav-link" href="base/navs-tabs.html"><span class="nav-icon"></span> Navs &amp; Tabs</a></li>
            <li class="nav-item"><a class="nav-link" href="base/pagination.html"><span class="nav-icon"></span> Pagination</a></li>
            <li class="nav-item"><a class="nav-link" href="base/placeholders.html"><span class="nav-icon"></span> Placeholders</a></li>
            <li class="nav-item"><a class="nav-link" href="base/popovers.html"><span class="nav-icon"></span> Popovers</a></li>
            <li class="nav-item"><a class="nav-link" href="base/progress.html"><span class="nav-icon"></span> Progress</a></li>
            <li class="nav-item"><a class="nav-link" href="base/scrollspy.html"><span class="nav-icon"></span> Scrollspy</a></li>
            <li class="nav-item"><a class="nav-link" href="base/spinners.html"><span class="nav-icon"></span> Spinners</a></li>
            <li class="nav-item"><a class="nav-link" href="base/tables.html"><span class="nav-icon"></span> Tables</a></li>
            <li class="nav-item"><a class="nav-link" href="base/tooltips.html"><span class="nav-icon"></span> Tooltips</a></li>
          </ul>
        </li>
        <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-cursor"></use>
            </svg> Buttons</a>
          <ul class="nav-group-items">
            <li class="nav-item"><a class="nav-link" href="buttons/buttons.html"><span class="nav-icon"></span> Buttons</a></li>
            <li class="nav-item"><a class="nav-link" href="buttons/button-group.html"><span class="nav-icon"></span> Buttons Group</a></li>
            <li class="nav-item"><a class="nav-link" href="buttons/dropdowns.html"><span class="nav-icon"></span> Dropdowns</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="charts.html">
            <svg class="nav-icon">
              <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-chart-pie"></use>
            </svg> Charts</a></li>
        <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-notes"></use>
            </svg> Forms</a>
          <ul class="nav-group-items">
            <li class="nav-item"><a class="nav-link" href="forms/form-control.html"> Form Control</a></li>
            <li class="nav-item"><a class="nav-link" href="forms/select.html"> Select</a></li>
            <li class="nav-item"><a class="nav-link" href="forms/checks-radios.html"> Checks and radios</a></li>
            <li class="nav-item"><a class="nav-link" href="forms/range.html"> Range</a></li>
            <li class="nav-item"><a class="nav-link" href="forms/input-group.html"> Input group</a></li>
            <li class="nav-item"><a class="nav-link" href="forms/floating-labels.html"> Floating labels</a></li>
            <li class="nav-item"><a class="nav-link" href="forms/layout.html"> Layout</a></li>
            <li class="nav-item"><a class="nav-link" href="forms/validation.html"> Validation</a></li>
          </ul>
        </li>
        <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-star"></use>
            </svg> Icons</a>
          <ul class="nav-group-items">
            <li class="nav-item"><a class="nav-link" href="icons/coreui-icons-free.html"> CoreUI Icons<span class="badge badge-sm bg-success ms-auto">Free</span></a></li>
            <li class="nav-item"><a class="nav-link" href="icons/coreui-icons-brand.html"> CoreUI Icons - Brand</a></li>
            <li class="nav-item"><a class="nav-link" href="icons/coreui-icons-flag.html"> CoreUI Icons - Flag</a></li>
          </ul>
        </li>
        <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-bell"></use>
            </svg> Notifications</a>
          <ul class="nav-group-items">
            <li class="nav-item"><a class="nav-link" href="notifications/alerts.html"><span class="nav-icon"></span> Alerts</a></li>
            <li class="nav-item"><a class="nav-link" href="notifications/badge.html"><span class="nav-icon"></span> Badge</a></li>
            <li class="nav-item"><a class="nav-link" href="notifications/modals.html"><span class="nav-icon"></span> Modals</a></li>
            <li class="nav-item"><a class="nav-link" href="notifications/toasts.html"><span class="nav-icon"></span> Toasts</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="widgets.html">
            <svg class="nav-icon">
              <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-calculator"></use>
            </svg> Widgets<span class="badge badge-sm bg-info ms-auto">NEW</span></a></li>
        <li class="nav-divider"></li>
        <li class="nav-title">Extras</li>
        <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-star"></use>
            </svg> Pages</a>
          <ul class="nav-group-items">
            <li class="nav-item"><a class="nav-link" href="login.html" target="_top">
                <svg class="nav-icon">
                  <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-account-logout"></use>
                </svg> Login</a></li>
            <li class="nav-item"><a class="nav-link" href="register.html" target="_top">
                <svg class="nav-icon">
                  <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-account-logout"></use>
                </svg> Register</a></li>
            <li class="nav-item"><a class="nav-link" href="404.html" target="_top">
                <svg class="nav-icon">
                  <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-bug"></use>
                </svg> Error 404</a></li>
            <li class="nav-item"><a class="nav-link" href="500.html" target="_top">
                <svg class="nav-icon">
                  <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-bug"></use>
                </svg> Error 500</a></li>
          </ul>
        </li>
        <li class="nav-item mt-auto"><a class="nav-link" href="https://coreui.io/docs/templates/installation/" target="_blank">
            <svg class="nav-icon">
              <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-description"></use>
            </svg> Docs</a></li>
        <li class="nav-item"><a class="nav-link nav-link-danger" href="https://coreui.io/pro/" target="_top"> -->
            <!-- <svg class="nav-icon">
              <use xlink:href="<?= base_url()?>assets/front_assets/front_dashboard/vendors/@coreui/icons/svg/free.svg#cil-layers"></use>
            </svg> Try CoreUI
            <div class="fw-semibold">PRO</div>
          </a></li> -->
      </ul>
      <button class="sidebar-toggler" type="button" data-coreui-toggle="unfoldable"></button>
    </div>

<!-- <div class="sidebar col-md-3 col-sm-3 myaccount-sidebar">
    <ul class="list-group margin-bottom-25 sidebar-menu">
        <li class="list-group-item clearfix <?=($method=='info'  && $class=="account")?'active':''?>">
            <a href="<?=($method=='info'  && $class=="account")?'javascript:void(0)':g('base_url').'account/info'?>"><i class="fa fa-angle-right"></i> My Account Info</a></li>
        <li class="list-group-item clearfix <?=($method=='orderhistory'  && $class=="account")?'active':''?>">
            <a href="<?=($method=='orderhistory'  && $class=="account")?'javascript:void(0)':g('base_url').'account/orderhistory'?>"><i class="fa fa-angle-right"></i> Order History</a></li>
         <li class="list-group-item clearfix <?=($method=='tax'  && $class=="account")?'active':''?>">
            <a href="<?=($method=='tax'  && $class=="account")?'javascript:void(0)':g('base_url').'account/tax'?>"><i class="fa fa-angle-right"></i>Tax Exemption</a></li>
        <li class="list-group-item clearfix <?=($method=='change_password'  && $class=="account")?'active':''?>"><a href="<?=($method=='change_password' && $class=="account")?'javascript:void(0)':g('base_url').'account/change-password'?>"><i
                    class="fa fa-angle-right"></i> Change Password</a></li>
        <li class="list-group-item clearfix"><a href="<?= g('base_url') ?>user/logout"><i class="fa fa-angle-right"></i>
                Logout</a></li>
    </ul>
</div> -->