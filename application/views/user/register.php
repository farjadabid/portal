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

                        <img src="assets/front_assets/images/foot-logo-nw.png" class="img-005" alt="images" />
                    </div>
                </div>

                <div class="col-md-12 col-lg-6">
                    <div class="mn-bnr-txt">
                        <div class="waviy">
                            <h1>
                                <span style="--i: 2;">S</span>
                                <span style="--i: 3;">i</span>
                                <span style="--i: 4;">g</span>
                                <span style="--i: 5;">n</span>
                                <span style="--i: 6;"> </span>
                                <span style="--i: 7;">u</span>
                                <span style="--i: 8;">p</span>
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
                    <h4>Register Your Account</h4>
                    <form id="signup-form" action="javascript:void(0)">
                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" name="signup[signup_firstname]" id="signup_firstname" placeholder="First Name" required />
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="signup[signup_lastname]" id="signup_lastname" placeholder="Last Name" required />
                            </div>
                            <div class="col-md-4">
                            <select name="signup[signup_type]" id="signup_type">
                                <option disabled selected>Select Type</option>
                                <option value="1">Wholesaler</option>
                                <option value="2">Retailer</option>
                            </select>
                            </div>
                        </div>
                        <input type="email" name="signup[signup_email]" id="signup_email" placeholder="Email Address" required />
                        <input type="password" name="signup[signup_password]" id="signup_password" placeholder="Password" required />
                        <input type="password" id="confirm_signup_password" placeholder="Retype Password" required />
                        <p id="message"></p>
                        <ul class="d-flex">
                            <li><span>By creating an account, You agree to our</span></li>
                            <li><a href="javascript:;" class="trms_bline">Term & Condition</a></li>
                        </ul>
                        <button id="btn-signup1" type="submit" class="btn-nw">Create Account</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>


    
<script>

$('#signup_password, #confirm_signup_password').on('keyup', function () {
    var msg1 = "Passwords Matched"
    var msg2 = "Please make sure your passwords match"
    if ($('#signup_password').val() != '' && $('#confirm_signup_password').val() != '')
    {
  if ($('#signup_password').val() == $('#confirm_signup_password').val()) {      
    $('#message').html(msg1).css('font-size', '12px');
    $('#message').html(msg1).css('color', 'green');
    $('#message').html(msg1).css('background-color', '#fff');
    $('#message').html(msg1).css('width', 'fit-content');
  } 
  
  else {
    $('#message').html(msg2).css('font-size', '12px');
    $('#message').html(msg2).css('color', 'red');}
  }

  if ($('#signup_password').val() == '' || $('#confirm_signup_password').val() == '')
  {
    $('#message').html('');
  }
});

$('#btn-signup1').click(function(){
    var $form = $('#signup-form');
    
    var signup_firstname = $('#signup_firstname').val();
    var signup_lastname = $('#signup_lastname').val();
    var signup_email = $('#signup_email').val();
    var signup_password = $('#signup_password').val();
    var confirm_password = $('#confirm_signup_password').val();
    var signup_type = $('#signup_type').val();
        // alert(signup_email);
        var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;

    if ((signup_email == '') && (signup_password == '') && (signup_firstname == '') && (signup_lastname == '')) {
        AdminToastr.error('<span for="%s" style="color:#fff" class="has-error help-block">Required fields are empty.</span>', 'Error');
        return false;
        }

    else if(signup_firstname == '')
    {
      AdminToastr.error('<span for="%s" style="color:#fff" class="has-error help-block">First name is required</span>');
        return false;
    } 
      // Email validation
    else if (signup_lastname == '') {
        AdminToastr.error('<span for="%s" style="color:#fff" class="has-error help-block">Last name is required.</span>');
        return false;
    }

    else if(signup_password == '' || confirm_password == '')
    {
      AdminToastr.error('<span for="%s" style="color:#fff" class="has-error help-block">Password required.</span>');
        return false;
    } 

    else if(signup_password != confirm_password)
    {
      AdminToastr.error('<span for="%s" style="color:#fff" class="has-error help-block">Password not matched</span>');
        return false;
    } 

      // Email validation
      else if (signup_email == '') {
        AdminToastr.error('<span for="%s" style="color:#fff" class="has-error help-block">Email field is required.</span>');
        return false;
  
    } else if (!regex.test(signup_email)) {
        AdminToastr.error('<span for="%s" style="color:#fff" class="has-error help-block">Invalid email address</span>');
        return false;

      }
      // Password validation
      else if (signup_password == '') {
        AdminToastr.error('<span for="%s" style="color:#fff" class="has-error help-block">Password field is required.</span>');
      return false;
    }  else if (signup_type == null) {
        AdminToastr.error('<span for="%s" style="color:#fff" class="has-error help-block">Account type is required.</span>');
      return false;
    } 

      else 
      {
        $form.find('#btn-signup1').prop('disabled', true);
        var data = jQuery("#signup-form").serialize();
        // alert(data);  
        var url = "<?= base_url()?>user/save";
        response = AjaxRequest.formrequest(url, data) ;
        if(response.status == 1)
        {
            $('#signup-form')[0].reset()
            $form.find('#btn-signup1').prop('disabled', false);
            AdminToastr.success(response.txt, 'Success'); 
            setTimeout(function() 
            {
                window.location =  signup_type == 1 ? '<?=base_url()?>login' : '<?=base_url()?>login'
            }, 4000);
        }
        else
        {
           $form.find('#btn-signup1').prop('disabled', false);

        AdminToastr.error(response.txt, 'Error');
        setTimeout(function() 
        {
            var email=$('#signup_email').val('');
        },3000);
        }
        
    }
    
  });

  ///////////////////////////////////////////////////////

</script>