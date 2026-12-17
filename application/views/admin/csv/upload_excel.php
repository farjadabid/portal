<style>
.loader1 {
    display: none;
  border: 5px solid #f3f3f3; /* Light grey */
  border-top: 5px solid #3498db; /* Blue */
  border-radius: 50% !important;
  width: 28px;
  height: 28px;
  animation: spin 2s linear infinite;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
.file-upload {
  background-color: #ffffff;
  width: 600px;
  margin: 0 auto;
  padding: 20px;
}

.file-upload-btn {
    width: 100%;
    margin: 0;
    color: #fff;
    background: #7ebbff;
    border: none;
    padding: 10px;
    border-radius: 4px;
    border-bottom: 4px solid #528ccd;
    transition: all .5s ease;
    outline: none;
    text-transform: uppercase;
    margin-top: 5px;
    font-weight: 700;
    position: relative;
}

.file-upload-btn:hover {
    background: #fff;
    color: #7ebbff;
    transition: all .2s ease;
    cursor: pointer;
    border-bottom: 4px solid #528ccd;
}

.file-upload-btn:active {
  border: 0;
  transition: all .5s ease;
}

.file-upload-content {
  display: none;
  text-align: center;
}

.file-upload-input {
  position: absolute;
  margin: 0;
  padding: 0;
  width: 100%;
  height: 100%;
  outline: none;
  opacity: 0;
  cursor: pointer;
}

.image-upload-wrap {
    margin-top: 20px;
    border: 4px dashed #7ebbff;
    position: relative;
}

.image-dropping,
.image-upload-wrap:hover {
    background-color: #7ebbff29;
    border: 4px dashed #7ebbff;
}

.image-title-wrap {
  padding: 0 15px 15px 15px;
  color: #222;
}

.drag-text {
  text-align: center;
}

.drag-text h3 {
  font-weight: 100;
  text-transform: uppercase;
  color: #7ebbff;
  padding: 60px 0;
}

.file-upload-image {
  max-height: 200px;
  max-width: 200px;
  margin: auto;
  padding: 20px;
}

.remove-image {
  width: 200px;
  margin: 0;
  color: #fff;
  background: #cd4535;
  border: none;
  padding: 10px;
  border-radius: 4px;
  border-bottom: 4px solid #b02818;
  transition: all .2s ease;
  outline: none;
  text-transform: uppercase;
  font-weight: 700;
}

.remove-image:hover {
  background: #c13b2a;
  color: #ffffff;
  transition: all .2s ease;
  cursor: pointer;
}

.remove-image:active {
  border: 0;
  transition: all .2s ease;
}
.upload_loader{
    position: absolute;
    top: 5px;
    bottom: 5px;

    
}
</style>

<?global $config;?>
<section class="wrapper">
              <!-- page start-->
              <div class="row">
                  <div class="col-lg-12">
                      <section class="panel">
                          	        <p><span style="color:red">Note:</span> Use UTF-8 Encoded CSV in case your data contains special characters(For example: Chinese language characters)</p>
                                    <p><strong>Please do not close this window till the progress is 100% else process will fail..<strong></p>
                          <div class="panel-body">
	        <form class="cmxform form-horizontal tasi-form" id="fr" method="POST" action="javascript:void(0)" enctype="multipart/form-data">
	          <div class="form-body">
							            

				<div class="form-group <?=$field_error?>">
						<!--<label class="control-label col-md-2 <?=$label_class ?>" for="<?=$id ?>"> -->
						<!--		Excel :-->
						<!--</label>-->
	              	<div class="<?=$wrap_class?>">
                    	<div class="">
							<!--<div class="uploadfile uploadfile-new" data-provides="uploadfile">-->
							<!--	<div>-->
							<!--		<span class="btn btn-file blue">-->
							<!--			<span class="uploadfile-new"><i class="fa fa-paper-clip"></i> Select File</span>-->
										<!--<span class="uploadfile-exists"><i class="fa fa-undo"></i> Change</span>-->
							<!--			<input type="file" class="default <?=$field_class?>" id="file" name="userfile" />-->
							<!--		</span>-->
										<!--<a href="#" class="btn btn-danger uploadfile-exists" data-dismiss="uploadfile"><i class="fa fa-trash"></i> Remove</a>-->
							<!--			<button type="submit" class="btn green">Submit<div class="loader1"></div></button>-->
		                                <!--<button type="button" class="btn default">Cancel</button>-->
							<!--	</div>-->
								
							<!--</div>-->
							
							
							
							
							
							<div class="uploadfile uploadfile-new file-upload" data-provides="uploadfile">
                              
                              <div class="image-upload-wrap">
                                <input class="file-upload-input" type='file' id="file" name="userfile" onchange="readURL(this);"/>
                                <div class="drag-text">
                                  <h3>Drag and drop a file</h3>
                                </div>
                              </div>
                              <div class="file-upload-content">
                                <!--<img class="file-upload-image" src="#" alt="your image" />-->
                                <div class="image-title-wrap">
                                  <button type="button" onclick="removeUpload()" class="remove-image">Remove <span class="image-title">Uploaded Image</span></button>
                                </div>
                              </div>
                              
                              <button id="bt" class="file-upload-btn" type="submit">Upload
                              <div class="loader1 upload_loader"></div>
                              </button>
                              
                            </div>
							
							
							
							
							
							
							<div class="row align-items-center">
          <div class="col">
            <div class="progress">
              <div id="file-progress-bar" class="progress-bar"></div>
           </div>
         </div>
        </div>
        <div class="row align-items-center">  
          <div class="col">
            <div id="uploaded_file"></div>
        </div>
      </div>
							
						</div>
                    </div>
                </div>
							          			
  				<!--<div class="form-actions">-->
		    <!--        <div class="row">-->
		    <!--          <div class="col-md-offset-3 col-md-9">-->
		    <!--            <button type="submit" class="btn green">Submit<div class="loader1"></div></button>-->
		    <!--            <button type="button" class="btn default">Cancel</button>-->
		    <!--          </div>-->
		    <!--        </div>-->
	     <!--     	</div>-->
	        </form>

	        </div>
          </section>
      </div>
  </div>
  <!-- page end-->
</section>
<script>

$('#fr').submit(function(){
    $('.loader1').show();
   var formData = new FormData($('#fr')[0]);
        var len = $('#file')[0].files.length;
        var fileName = $('input[type=file]').val();
        var clean=fileName.split('\\').pop(); // clean from C:\fakepath OR C:\fake_path 
        // alert(clean);
    var url = base_url + 'upload/do_upload';
    $("#bt").prop('disabled',true);
    $('#bt').css('cursor', 'not-allowed');
    setTimeout(function(){ 
        $.ajax({ 
            xhr: function() {
                    var xhr = new window.XMLHttpRequest();         
                    xhr.upload.addEventListener("progress", function(element) {
                        if (element.lengthComputable) {
                            var percentComplete = ((element.loaded / element.total) * 100).toFixed(2);
                            $("#file-progress-bar").width(percentComplete + '%');
                            $("#file-progress-bar").html(percentComplete+'%');
                        }
                    }, false);
                    return xhr;
                },
            url : url,
            type: 'POST',
            data: formData,
            async: true,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (response) {
                if (response.status === 1) {
                    // AdminToastr.success(response.txt);
                    // $('.loader1').hide();
                    // setTimeout(function(){ 
                    // //   location.reload();  
                        
                    // }, 100);
                    
                    if(response.again == 1)
                    {
                        again();    
                    }else{
                        $('.loader1').hide();
                        AdminToastr.success(response.txt);
                        removeUpload();
                        $("#bt").prop('disabled',false);
                        $('#bt').css('cursor', 'pointer');
                        $('#file').val('');
                    }
                  }
                else if(response.status === 0){
                    AdminToastr.error(response.txt);
                    $('.loader1').hide();
                  }
                },
              }); }, 100);
    
});

function again(){
    // alert('again');
    var url = base_url + 'upload/do_upload';
    var data = 1;
    $.ajax({
                url: url,
                type: "POST",
                data: {"again":data},
                async: false,
                cache: false,
                contentType: false,
                processData: false,
                dataType: "json",  // Has to be false to be able to return response
                success: function(response) {
                    if(response.again == 1)
                    {
                        and_again();
                    }
                    else
                    {
                        AdminToastr.success("Complete");;
                        $('.loader1').hide();
                    }
                    // to_return = response;
                },
            });  // JQUERY Native Ajax End
}

function and_again(){
    // alert('haha');
    // var data = [];
    // data['a'] = 1;
    var data = 1;
    var url = base_url + 'upload/do_upload';
    $.ajax({
                url: url,
                type: "POST",
                data: {"again":data},
                async: false,  // Has to be false to be able to return response
                dataType: "json",  // Has to be false to be able to return response
                success: function(response) {
                    if(response.again == 1)
                    {
                        again();
                    }
                    else
                    {
                        AdminToastr.success("Complete");
                        $('.loader1').hide();
                    }
                },
            });  // JQUERY Native Ajax End
}

function readURL(input) {
  if (input.files && input.files[0]) {

    var reader = new FileReader();

    reader.onload = function(e) {
      $('.image-upload-wrap').hide();

      $('.file-upload-image').attr('src', e.target.result);
      $('.file-upload-content').show();

      $('.image-title').html(input.files[0].name);
    };

    reader.readAsDataURL(input.files[0]);

  } else {
    removeUpload();
  }
}

function removeUpload() {
  $('.file-upload-input').replaceWith($('.file-upload-input').clone());
  $('.file-upload-content').hide();
  $('.image-upload-wrap').show();
}
$('.image-upload-wrap').bind('dragover', function () {
    $('.image-upload-wrap').addClass('image-dropping');
  });
  $('.image-upload-wrap').bind('dragleave', function () {
    $('.image-upload-wrap').removeClass('image-dropping');
});
    
</script>