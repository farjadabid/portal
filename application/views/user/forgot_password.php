<!-- banner start -->

<section class="main-banner-sc inner-banner-sc">
    <!-- <img src="assets/front_assets/images/banner-img-mn.png" class="img-001" alt="images"> -->

    <img src="assets/front_assets/images/banner-img-3.png" class="img-002" alt="images" />

    <img src="assets/front_assets/images/moon.png" class="img-003" alt="images" />

    <div class="main-bnr-mn">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-lg-5">
                    <div class="mn-bnr-img">
                        <!-- <img src="assets/front_assets/images/banner-img-1.png" class="img-004" alt="images"> -->

                        <img src="<?=base_url()?>assets/front_assets/images/foot-logo-nw.png" class="img-005" alt="images" />
                    </div>
                </div>

                <div class="col-md-12 col-lg-6">
                    <div class="mn-bnr-txt">
                        <div class="waviy">
                            <h1>
                                <span style="--i: 1;">C</span>
                                <span style="--i: 2;">h</span>
                                <span style="--i: 3;">a</span>
                                <span style="--i: 4;">n</span>
                                <span style="--i: 5;">g</span>
                                <span style="--i: 6;">e</span>
                                <span style="--i: 7;"> </span><br>
                                <span style="--i: 8;">P</span>
                                <span style="--i: 9;">a</span>
                                <span style="--i: 10;">s</span>
                                <span style="--i: 11;">s</span>
                                <span style="--i: 12;">w</span>
                                <span style="--i: 13;">o</span>
                                <span style="--i: 14;">r</span>
                                <span style="--i: 15;">d</span>
                            </h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- banner end -->

<!-- login -->
<section class="login_pg_secc">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="login_form_wrp">
                    <h4>Reset You Password Now</h4>
                    <form method="post" action="javascript:void(0)" id="update-pa">
                        <input type="hidden" name="token" value="<?=$token_user?>">
                        <input type="hidden" name="user_id" value="<?=$user_id?>">
                        <input type="password" name="password" placeholder="Password..." />
                        <button type="submit" id="submitInfo" class="btn btn-reset-password btn-nw">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- body-content -->
<!--end body-content -->
<script>
    // On submit action start (all tabs form)
    $('#update-pa').submit(function() {
        var pass = $('input[name="password"]').val();
        if(pass.length<6){
            AdminToastr.error('Minimum Password length is 6 characters','Error');
            return false;
        }
        else{
            const formData =  new FormData(this);
            var url = "<?=g('base_url')?>user/reset-password"
            $.ajax({
                url: url,
                data: formData,
                type: "POST",
                dataType: "json",
                async: false,
                processData: false,
                contentType: false,
                success: function(response){
                    if(response.status == 1){
                        AdminToastr.success(response.txt, 'Success');
                        setTimeout(
                            window.location = '<?=base_url()?>login'
                            ,2000)
                    }else{
                        AdminToastr.error(response.txt, 'Attempt Failed');
                    }
                }
            });
        }
        return false;
    });
    // On submit action end
</script>
