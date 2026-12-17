<div class="col-12">
    <div class="card mb-4">
        <div class="card-header"><strong>Password Setting</strong><span class="small ms-1">Update</span></div>
        <div class="card-body">
            <form class="row g-3" action="javascript:;" method="POST" id="changePass">
                <div class="col-md-6">
                    <label for="signup[signup_password]" class="form-label">Password</label>
                    <input type="password" class="form-control form-control-sm" id="password" name="password">
                    <label for="signup[signup_password]" class="form-label mt-3">Confirm Password</label>
                    <input type="password" class="form-control form-control-sm" id="confirmPassword"
                        name="confirmPassword">
                </div>

                <div class="col-md-6">
                    <!-- <h4>Update Profile Picture</h4> -->
                    <div class="avatar-upload">
                        <div class="avatar-edit">
                            <input type='file' id="imageUpload" accept=".png, .jpg, .jpeg" />
                            <label for="imageUpload"><img style="width: 35px"
                                    src="<?= base_url() ?>assets/front_assets/front_dashboard/img/upload.png"></label>
                        </div>
                        <div class="avatar-preview">


                            <? if ($userdata['signup_logo_image']) { ?>
                                <div id="imagePreview"
                                    style="background-image: url('<?= get_image($userdata['signup_logo_image_path'], $userdata['signup_logo_image']) ?>');">
                                </div>
                            <? } else { ?>
                                <div id="imagePreview"
                                    style="background-image: url('<?= base_url() ?>assets/front_assets/images/noprofileimage.png');">
                                </div>
                            <? } ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-6">
                    <button type="submit" class="btn btn-info btn-sm " style="width:100%">Update
                        Password</button>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-6">
                    <div class="d-flex justify-content-center"><span
                            style="margin-right: 20px;font-size: 15px;font-weight: 400;" class="badge text-bg-light">
                            <b>Email : </b>
                            <?= $userdata['signup_email'] ?>
                        </span></div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="col-12">
    <div class="card mb-4">
        <div class="card-header"><strong>General Info.</strong><span class="small ms-1">Update</span></div>
        <div class="card-body">

            <form class="row g-3" action="javascript:;" method="POST" id="changeInfo">
                <div class="col-md-4">
                    <div class="row">
                        <div class="col-md-12">
                            <label for="signup[signup_firstname]" class="form-label">First Name</label>
                            <input type="text" class="form-control  form-control-sm" id="signup[signup_firstname]"
                                name="signup[signup_firstname]"
                                value="<?= isset($userdata['signup_firstname']) ? $userdata['signup_firstname'] : '' ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mt-3">
                            <label for="signup[signup_lastname]  form-control-sm" class="form-label">Last Name</label>
                            <input type="text" class="form-control form-control-sm" id="signup[signup_lastname]"
                                name="signup[signup_lastname]"
                                value="<?= isset($userdata['signup_lastname']) ? $userdata['signup_lastname'] : '' ?>">
                        </div>
                    </div>

                </div>

                <div class="col-md-8 mt-3">
                    <label for="signup[signup_description]" class="form-label">About yourself</label>
                    <textarea rows="5" class="form-control fixed-text-area  form-control-sm"
                        id="signup[signup_description]" name="signup[signup_description]" maxlength="500"
                        required><?= $userdata['signup_description'] ?></textarea>
                </div>
                <!-- <div class="col-12">
                    <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="gridCheck">
                    <label class="form-check-label" for="gridCheck">
                        Check me out
                    </label>
                    </div>
                </div> -->
                <!-- <div class="row"> -->
                <div class="col-12 mt-3">
                    <label for="signup[signup_address]" class="form-label">Address</label>
                    <input type="text" class="form-control  form-control-sm" name="signup[signup_address]"
                        id="signup[signup_address]" placeholder="1234 Main St"
                        value="<?= isset($userdata['signup_address']) ? $userdata['signup_address'] : '' ?>">
                </div>
                <!-- </div> -->
                <div class="col-12 mt-3">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label for="signup[signup_city]" class="form-label">City</label>
                            <input type="text" class="form-control  form-control-sm" id="signup[signup_city]"
                                name="signup[signup_city]"
                                value="<?= isset($userdata['signup_city']) ? $userdata['signup_city'] : '' ?>">
                        </div>

                        <div class="col-md-4">
                            <label for="signup[signup_state]" class="form-label">State</label>
                            <select id="signup[signup_state]" name="signup[signup_state]"
                                class="form-select  form-control-sm">
                                <option disabled>Choose...</option>
                                <? foreach ($state as $key => $val): ?>
                                    <option <?= $val['state_name'] == $userdata['signup_state'] ? 'selected' : '' ?>>
                                        <?= $val['state_name'] ?></option>
                                <? endforeach ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="signup_zip" class="form-label">Zip</label>
                            <input type="text" class="form-control  form-control-sm" id="signup[signup_zip]"
                                name="signup[signup_zip]"
                                value="<?= isset($userdata['signup_zip']) ? $userdata['signup_zip'] : '' ?>">
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-info btn-sm">Update Info.</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        //UPDATE GENERAL INFO FORM
        $('#changeInfo').submit(function(e) {
            event.preventDefault();
            let form = document.getElementById('changeInfo')
            const data = new FormData(form)
            const url = '<?= base_url() ?>' + 'dashboard/update_info'
            // for (const value of data.values()) {

            // }
            $.ajax({
                type: "POST",
                processData: false,
                contentType: false,
                url: url,
                data: data,
                dataType: "json",
                success: function(data) {
                    if (data.status == 1) {
                        AdminToastr.success(data.txt, 'Success')
                    } else {
                        AdminToastr.error(data.txt, 'Error')
                    }
                }
            });
        })
        //UPDATE PASSWORD
        $('#changePass').submit(function(e) {
            event.preventDefault();
            let form = document.getElementById('changePass')
            const data = new FormData(form)
            const url = '<?= base_url() ?>' + 'dashboard/update_password'
            // for (const value of data.values()) {

            // }
            $.ajax({
                type: "POST",
                processData: false,
                contentType: false,
                url: url,
                data: data,
                dataType: "json",
                success: function(data) {
                    if (data.status == 1) {
                        AdminToastr.success(data.txt, 'Success')
                        $('#changePass')[0].reset()
                    } else {
                        AdminToastr.error(data.txt, 'Error')
                    }
                }
            });
        })
    })

    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').css('background-image', 'url(' + e.target.result + ')');
                $('#imagePreview').hide();
                $('#imagePreview').fadeIn(650);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    $("#imageUpload").change(function() {
        // readURL(this);

        var fd = new FormData();
        var files = $('#imageUpload')[0].files;
        if (files.length > 0) {

            fd.append('file', files[0]);

            $.ajax({
                url: '<?= base_url() ?>dashboard/update_profile_image',
                type: 'post',
                data: fd,
                dataType: 'json',
                contentType: false,
                processData: false,
                success: function(response) {
                    //   console.log(response)
                    if (response.status == 1) {
                        AdminToastr.success(response.txt, 'Success')
                        // $('#imagePreview').css('background-image', 'url(<? //= base_url() 
                                                                            ?>' + response.url.signup_image + ')');
                        // $('.avatar-img').attr('src', '<? //= base_url() 
                                                            ?>' + response.url.signup_image);
                        location.reload()
                    } else {
                        // $('#imagePreview').css('background-image', 'url(' + '<? //= get_image($userdata['signup_logo_image_path'], $userdata['signup_logo_image']) 
                                                                                ?>' + ')');
                        AdminToastr.error(response.txt, 'Error')

                    }
                }
            });
        } else {
            alert("Please select a file.");
        }
    });
</script>