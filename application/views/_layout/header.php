<? if ($this->userid > 0) : ?>
    <header>
        <div class="container">
            <div class="main-navigate">
                <div class="row align-items-center">
                    <div class="col-12">
                        <div class="logo text-center">
                            <a href="<?= base_url() ?>">
                                <!-- <img alt="" class="img-responsive" src="</?= base_url() . $this->layout_data['logo']['logo_image_path'] . $this->layout_data['logo']['logo_image'] ?>"> -->
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-12 d-md-block">
                        <ul id="menu">
                            <li class="active"><a href="<?= base_url() ?>">Upcoming Services</a></li>
                            <li class=""><a href="<?= base_url() ?>/service">Add Service</a></li>
                            <li class=""><a href="<?= base_url() ?>all_booking">All Bookings</a></li>
                            <li><a href="<?= base_url() . 'admin/booking/add/' ?>" target="_blank">Add New Booking</a></li>
                            <li><a href="<?= base_url() ?>vendor">Vendors</a></li>                            
                            <!-- </? if ($this->userid > 0) : ?>
                                <li><a href="</?= base_url() ?>logout" class="logout_btn">Logout<i class="fa-solid fa-arrow-right" style="color: #fff;"></i></a></li>
                            </? endif; ?> -->
                            <!-- </? if ($userData['signup_type'] == 3) : ?>
                                    ADMIN
                            </? endif ; ?> -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>
<? endif; ?>