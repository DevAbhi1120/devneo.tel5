$(document).ready(function () {



    $.ajaxSetup({

        headers: {

            'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')

        }

    });



    $(document ).delegate( "input[name='staff']", "click", function() {

        if($(this).attr('id') == 'office_staff'){

            $("#field_staff").prop('checked',false);

        }else if($(this).attr('id') == 'field_staff'){

            $("#office_staff").prop('checked',false);

        }

    });



    

    $('#attachment').dropify();





    /***

    * Edit Certificate modal

    */





    $( "body" ).delegate( ".edit_certificate", "click", function() {

        var userID,cid,action;

        userID  = $(this).attr('data-userID');

        cid     = $(this).attr('data-cid');

        action  = $(this).attr('data-action');

        $.ajax({

            type: "POST",

            url: action,

            data: {'user_id':userID,'cid':cid},

            dataType: "json",

            async:false,

            success: function(response) {

                if(response.success == true){

                    $("#edit-certificates-qualifications-modal").modal('show');

                    $("#show_certificate").empty();

                    $("#show_certificate").html(response.html);

                    $("#certificates-edit").attr('action',response.action)

                    const today = new Date();
                    today.setDate(today.getDate() + 1);
                    const minDate = today.toISOString().split('T')[0];
                    document.querySelectorAll(".expiry_date").forEach(el => {
                        el.setAttribute("min", minDate);
                    });
                    
                    $('.dropify').dropify({

                        messages: {

                            'default': 'Drag and drop a certificates/qualifications here or click',

                            'remove':  'Remove',

                        }

                    });

                }

            }

            

        });

    });



    /**

    * View Attachment

    */



  $( "body" ).delegate( ".view_attachment", "click", function() {

    var userID,cid,action;

    userID  = $(this).attr('data-userID');

    cid     = $(this).attr('data-cid');

    action  = $(this).attr('data-action');

	

    $.ajax({

        type: "POST",

        url: action,

        data: {'user_id':userID,'cid':cid},

        dataType: "json",

        async:false,

        success: function(response) {

            if(response.success == true){

                $("#show-attachment-modal").modal('show');

                $("#show_attachment").empty();

                $("#show_attachment").html(response.attachment);

            }

        }

        

    });

  });



   /**

   * Show Add more attachment modal 

   */

    $( "body" ).delegate( ".add_attachment", "click", function() {

        $("#add-attachment-modal").modal('show');

        $("#add-attachment-modal").find("#cid").val($(this).attr('data-cid'));

        $('.dropify').dropify();

    });



    /**

     * 

     * Delete Certificates

     */

  

    $( "body" ).delegate( ".delete_certificate", "click", function() {

        var userID,cid,action;

        userID  = $(this).attr('data-userID');

        cid     = $(this).attr('data-cid');

        action  = $(this).attr('data-action');



        swal({

            title: "Are you sure?",

            text: "If yes all certificates/qualifications data will be removed included attachments.",

            type: "warning",

            showCancelButton: true,

            confirmButtonColor: "#DD6B55",

            confirmButtonText: "Yes",

            cancelButtonText: "No",

            

          },

          function(isConfirm){

            if (isConfirm) {

                $.ajax({

                        url: action,

                        type: "POST",

                        data: {

                            cid: cid,

                            userID: userID,

                        },

                        dataType: "json",

                        success: function (respone) {

                            swal("Done!", "Certificates/Qualifications succesfully deleted!", "success");

                            $(".certificate_"+cid).remove();

                        },

                        error: function (xhr, ajaxOptions, thrownError) {

                            console.log(thrownError);

                            swal("Error deleting!", "Please try again", "error");

                        }

                });

              } 

          });



    });



    /** Add More Attachments */

    var extension_format = ['png','jpeg','jpg','pdf','doc','docx'];



    $("#attachments-add").validate({

        rules : {

            "attachment[]" : {

                extension: extension_format.join('|')

                }

        },

        messages:{

            "attachment[]":{

                extension:"Only png,jpg,pdf,doc,docx format is allowed."

            }

        },

        submitHandler: function(form) {

            var action = $("#attachments-add").attr('action');

            $.ajax({

                type: "POST",

                url: action,

                data: new FormData(form),

                contentType: false,

                cache: false,

                processData:false,

                success: function(response) {

                    $("#server_error").empty();

                    if(response.success == true){

                        $("#add-attachment-modal").modal('hide');

                        $("#certificates_success_msg").html('<span>'+response.message+'</span>');

                    }else{

                        $("#server_error").html('<span style="color: red;">'+response.message+'</span>')

                    }

                }

            });

            return false;

        },



    });





    /**** Update Certificates */

    var whitelist = ['png','jpeg','jpg','pdf','doc','docx'];

    $(".certificates-edit-form").validate({

        rules : {

            certificates_attachment : {

                extension: whitelist.join('|')

            }

        },

        messages:{

            certificates_attachment:{

                extension:"Only png,jpg,pdf,doc,docx format is allowed."

            }

        },

        submitHandler: function(form) {

            var action = $("#certificates-edit").attr('action');

            $.ajax({

                type: "POST",

                url: action,

                data: new FormData(form),

                contentType: false, 

                processData: false,

                success: function(response) {

                    $("#certificate_server_error").empty();

                    if(response.success == true){

                        $("#edit-certificates-qualifications-modal").modal('hide');

                        $("#certificates_success_msg").html('<span>'+response.message+'</span>');

                        $("#certificates").empty();

                        $("#certificates").html(response.html);

                    }else{

                        $("#certificate_server_error").html('<span style="color: red;">'+response.message+'</span>')

                    }

                },error: function (err) {

                    if (err.status == 422) { // when status code is 422, it's a validation issue

                        $.each(err.responseJSON.errors, function (i, error) {

                            var el = $(document).find('[name="'+i+'"]');

                            if(i == 'certificate_attachment'){

                                $("#certificate_attachment_file_error").empty();

                                $("#certificate_attachment_file_error").html('<span style="color: red;">'+error[0]+'</span>');

                                return false;

                            }else{

                                $("#attachment_file_error").empty();

                                el.after($('<span style="color: red;">'+error[0]+'</span>'));

                                return false;

                            }

                            

                        });

                    }

                }

            });

        },



    });



});