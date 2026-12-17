<section class="banner">
   <img src="<?= base_url() ?>assets/front_assets/images/banner.jpg" alt="">
   <div class="banner-cont">
      <div class="container">
         <div class="row justify-content-between align-items-center">
            <div class="col-lg-5">
               <h1>Accounts</h1>
               <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur cepteur sint occaecat cupidatat non proid.</p>
            </div>
         </div>
      </div>
   </div>
</section>
<!-- banner end -->
<section class="signin_sec">
   <div class="container">
      <div class="row align-items-center bg-from-clr">
         <div class="col-lg-7">
            <h3>Sign Up</h3>
            <!-- <form id="regForm" action="javascript:;" method="POST" class="signup_form">
               <div>
                  <div class="input-icons">
                     <i class="fa fa-user icon" aria-hidden="true"></i>
                     <input class="input-field" type="text" id="signup[signup_fullname]" name="signup[signup_fullname]" placeholder="Your Name">
                     <i class="fa fa-envelope icon" aria-hidden="true"></i>
                     <input class="input-field" type="email" id="signup[signup_email]" name="signup[signup_email]" placeholder="Your Email">

                     <i class="fas fa-lock icon" aria-hidden="true"></i>
                     <input class="input-field" name="signup[signup_password]" id="pass" type="password" placeholder="Your Password">
                     <i class="fas fa-lock icon" aria-hidden="true"></i>
                     <input class="input-field" id="cpass" type="password" placeholder="Confirm Password">
                     
                        <p id="message" style="text-align:center"></p>
                     
                  </div>
                  <div class="btn-wrapper">
                     <button class="btn-1" type="submit">Sign Up</button>
                  </div>
               </div>
            </form> -->
         </div>
         <div class="col-lg-5">
            <div class="login">
               <h3>Login</h3>
               <form class="login_form" id="loginForm" action="javascript:;" method="POST">

                  <div class="input-icons">
                     <i class="fa fa-envelope icon" aria-hidden="true"></i>
                     <input class="input-field" type="email" name="signup[signup_email]" placeholder="Your Email">
                     <i class="fas fa-lock icon" aria-hidden="true"></i>
                     <input class="input-field" type="password" name="signup[signup_password]" placeholder="Your Password">
                     <!-- <div class="remeber">
                        <input type="checkbox">
                        <label for="remeber">Remeber me</label>
                     </div> -->
                  </div>
                  <div class="forgot_pass">
                     <a href="javascript:;" data-toggle="modal" data-target=".forgot-dismiss">Forgot Password?</a>
                     <div class="btn-wrapper w-50">
                        <button class="btn-sign w-75" type="submit">Login <i class="fa-sharp fa-solid fa-paper-plane-top"></i></button>
                     </div>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</section>

<script>
   $(document).ready(function() {
      $('#regForm').submit(function() {
         if ($('#pass').val() != $('#cpass').val()) {
            AdminToastr.error('Entered passwords must be same!!', 'Error');
            return false
         }
         var fullname = document.getElementById('signup[signup_fullname]')
         var email = document.getElementById('signup[signup_email]')
         var type = document.getElementById('signup[signup_type]')
         var pass = document.getElementById('signup[signup_password]')

         if (fullname.value == '') {
            AdminToastr.error('Full Name is required', 'Error')
            return false
         }
         if (email.value == '') {
            AdminToastr.error('Email is required', 'Error')
            return false
         }
         if (pass == '') {
            AdminToastr.error('Passwword is required', 'Error')
            return false
         }
         const formData = new FormData(this)
         var url = "<?= base_url() ?>/user/save"
         $('.loader-container').show()
         $.ajax({
            url: url,
            data: formData,
            type: "POST",
            dataType: "json",
            async: false,
            processData: false,
            contentType: false,
            success: function(response) {
               if (response.status == 1) {
                  AdminToastr.success(response.txt, 'Success');
                  setTimeout(
                     window.location = '<?= base_url() ?>/dashboard', 3000)
               } else {
                  AdminToastr.error(response.txt, 'Attempt Failed')
                  $('.loader-container').hide()
               }
            }
         });
      });

      $('#pass, #cpass').on('keyup', function() {
         var msg1 = "Passwords Matched"
         var msg2 = "Please make sure your passwords match"
         if ($('#pass').val() != '' && $('#cpass').val() != '') {
            if ($('#pass').val() == $('#cpass').val()) {
               $('#message').html(msg1).css('font-size', '12px');
               $('#message').html(msg1).css('color', 'green');
               $('#message').html(msg1).css('width', 'fit-content');
            } else {
               $('#message').html(msg2).css('font-size', '12px');
               $('#message').html(msg2).css('color', 'red');
            }
         }

         if ($('#pass').val() == '' || $('#cpass').val() == '') {
            $('#message').html('');
         }
      });

      $('#forgotPassForm').submit(function() {
         const formData = new FormData(this)
         var url = "<?= base_url() ?>user/forgot"
         $.ajax({
            url: url,
            data: formData,
            type: "POST",
            dataType: "json",
            async: false,
            processData: false,
            contentType: false,
            success: function(response) {
               if (response.status == 1) {
                  AdminToastr.success(response.txt, 'Success');
                  $('.forgot-dismiss').click()
                  $('.loader-container').show()
               } else {
                  AdminToastr.error(response.txt, 'Attempt Failed');
                  $('.loader-container').hide()
               }
            }
         });
      });

      $('#loginForm').submit(function() {
         $('.loader-container').show()
         const formData = new FormData(this)
         var url = "<?= base_url() ?>user/login_process";
         $.ajax({
            url: url,
            data: formData,
            type: "POST",
            dataType: "json",
            async: false,
            processData: false,
            contentType: false,
            success: function(response) {
               if (response.status == 1) {
                  AdminToastr.success(response.txt, 'Success');
                  setTimeout(
                     window.location = '<?= base_url() ?>dashboard', 1500)
               } else {
                  $('.loader-container').hide()
                  AdminToastr.error(response.txt, 'Attempt Failed');
               }
            }
         });
      })

   })
</script>