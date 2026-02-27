$(document).ready(function () {
    if ( ! $.fn.DataTable.isDataTable( '#user_title_list' ) ) {
        let hide_modal  = '';
        let form_action = 'user_title_form_action';
        let datatable   = '#user_title_list';
        if($("#user_title").find('.action-button .clear-title-filter').length == 0){
            $("#user_title").find('.action-button').prepend('<button class="clear-title-filter btn btn-danger">Clear filter</button>');
            $('.clear-title-filter').hide(); 
        }
        UsertitleloadDataTable(datatable,hide_modal,form_action);
    }

    if ( ! $.fn.DataTable.isDataTable( '#user_certificate_list' ) ) {
        let hide_modal  = '';
        let form_action = 'user_certificate_form_action';
        let datatable  = '#user_certificate_list';
        if($("#user_c_q_title").find('.action-button .clear-certificate-title-filter').length == 0){
            $("#user_c_q_title").find('.action-button').prepend('<button class="clear-certificate-title-filter btn btn-danger">Clear filter</button>');
            $('.clear-certificate-title-filter').hide(); 
        }
        UsertitleloadDataTable(datatable,hide_modal,form_action);
    }

    $('.filters  input').on('click', function(e) {
        e.stopPropagation();
    });

    $(document).on('click', '.clear-title-filter', function() {
        let hide_modal  = '';
        let form_action = 'user_title_form_action';
        let datatable   = '#user_title_list';
        $("#"+form_action).val('');
        $(datatable).dataTable().fnDestroy();
        UsertitleloadDataTable(datatable,hide_modal,form_action);
        $('.clear-title-filter').hide(); 
    });

    $(document).on('click', '.clear-certificate-title-filter', function() {
        let hide_modal  = '';
        let form_action = 'user_certificate_form_action';
        let datatable   = '#user_certificate_list';
        $("#"+form_action).val('');
        $(datatable).dataTable().fnDestroy();
        UsertitleloadDataTable(datatable,hide_modal,form_action);
        $('.clear-certificate-title-filter').hide(); 
    });

    if (!$.fn.DataTable.isDataTable('#user_list_table')) {
        $('#user_list_table').dataTable({
            paging: true,
            bPaginate: false,
            searching: true,
            info: false,
            oLanguage: {
                sEmptyTable: "No Leave Found!"
            },
            columnDefs: [{ 
                orderable: false, targets: [4] 
            }]
        });
    }
   $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
        }
    });

    $( document ).delegate( ".action-form", "click", function() {
       let form     = $(this).data('form');
       let modal    = $(this).data('modal');
       if(form == 'edit-user-title'){
            let action   = $(this).data('action');
            let route    = $(this).data('route');
            editUserModal(form,modal,action,route);
       } else if(form == 'edit-user-certificate-title'){
            let action   = $(this).data('action');
            let route    = $(this).data('route');
            editUserCertificateModal(form,modal,action,route);
       } else if(form == 'edit-user-employment-type'){
            let action   = $(this).data('action');
            let route    = $(this).data('route');
            editUserEmploymentTypeModal(form,modal,action,route);
        } else {
            $("#"+modal).modal('show');
            $("#"+modal).find('button[type="submit"]').prop('disabled', false);
       }
    });

    $("#user-title-form").validate({
        rules : {
            title : {
                required:true
            }
        },
        messages:{
            title:{
                required:"Please enter title"
            }
        },
        submitHandler: function(form) {
            $(form).find('button[type="submit"]').prop('disabled', true);
            let action      =  $("#user-title-form").attr('action');
            let hide_modal  =  '#add-user-title-modal';
            $.ajax({
                type: "POST",
                url: action,
                data: new FormData(form),
                contentType: false,
                processData: false,
                success: function(response) {
                    console.log('response',response);
                    $("#server_error").empty();
                    if (response.success == true) {
                        ResponseMessage(response.message,true);
                        $("#user_title_list").dataTable().fnDestroy();
                        UsertitleloadDataTable("#user_title_list",hide_modal,'add');
                    } else if(response.success == false) {
                        ResponseMessage(response.message,false);
                    }
                },error: function (err) {
                    if (err.status == 422) { // when status code is 422, it's a validation issue
                        $.each(err.responseJSON.errors, function (i, error) {
                            var el = $(document).find('[name="'+i+'"]');
                            el.after($('<span style="color: red;">'+error[0]+'</span>'));
                        });
                    }
                }
            });
        },
    });

    $("#edit-user-title-form").validate({
        rules : {
            title : {
                required:true
            }
        },
        messages:{
            title:{
                required:"Please enter title"
            }
        },
        submitHandler: function(form) {
            $(form).find('button[type="submit"]').prop('disabled', true);
            let action      =  $("#edit-user-title-form").attr('action');
            let hide_modal  =  '#edit-user-title-modal';
            $.ajax({
                type: "POST",
                url: action,
                data: new FormData(form),
                contentType: false,
                processData: false,
                success: function(response) {
                    $("#server_error").empty();
                    if (response.success == true) {
                        $("#user_title_list").dataTable().fnDestroy();
                        UsertitleloadDataTable("#user_title_list",hide_modal,'edit');
                        ResponseMessage(response.message,true);
                    } else if(response.success == false) {
                        ResponseMessage(response.message,false);
                    }
                },error: function (err) {
                    if (err.status == 422) { 
                        $.each(err.responseJSON.errors, function (i, error) {
                            var el = $(document).find('[name="'+i+'"]');
                            el.after($('<span style="color: red;">'+error[0]+'</span>'));
                        });
                    }
                }
            });
        },
    });

    function editUserModal(form,modal,action,update_route){
        $.ajax({
            type: "get",
            url: action,
            data: {'form':form},
            dataType: "json",
            async:false,
            success: function(response) {
            if(response.success == true){
                $("#"+modal).modal('show');
                $("#"+modal).find('button[type="submit"]').prop('disabled', false);
                $("#edit_title").val(response.value.title);
                $("#"+modal).find('form').attr('action',update_route);
            }
            },error: function (err) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="'+i+'"]');
                        el.next('span').remove();
                        el.after($('<span style="color: red;">'+error[0]+'</span>'));
                    });
                }
            }
        });
    }

    $( document ).delegate( ".delete-user-title", "click", function() {
        let obj            = $(this);
        let action         = obj.attr('data-action');
        let confirm_msg    = 'Are you sure delete this title?';
        ConfirmBox(obj,action,confirm_msg);
     });

    $("#user-certificate-form").validate({
        rules : {
            title : {
                required:true
            }
        },
        messages:{
            title:{
                required:"Please enter title"
            }
        },
        submitHandler: function(form) {
            $(form).find('button[type="submit"]').prop('disabled', true);
            let action      =  $("#user-certificate-form").attr('action');
            let hide_modal  =  '#add-user-certificate-modal';
            $.ajax({
                type: "POST",
                url: action,
                data: new FormData(form),
                contentType: false,
                processData: false,
                success: function(response) {
                    $("#server_error").empty();
                    if (response.success == true) {
                        ResponseMessage(response.message,true);
                        $("#user_certificate_list").dataTable().fnDestroy();
                        UsertitleloadDataTable("#user_certificate_list",hide_modal,'add');
                    } else if(response.success == false) {
                        ResponseMessage(response.message,false);
                    }
                },error: function (err) {
                    if (err.status == 422) { // when status code is 422, it's a validation issue
                        $.each(err.responseJSON.errors, function (i, error) {
                            var el = $(document).find('[name="'+i+'"]');
                            el.after($('<span style="color: red;">'+error[0]+'</span>'));
                        });
                    }
                }
            });
        },
    });

    $("#edit-user-certificate-form").validate({
        rules : {
            title : {
                required:true
            }
        },
        messages:{
            title:{
                required:"Please enter title"
            }
        },
        submitHandler: function(form) {
            $(form).find('button[type="submit"]').prop('disabled', true);

            let action      =  $("#edit-user-certificate-form").attr('action');
            let hide_modal  =  '#edit-user-certificate-modal';
            $.ajax({
                type: "POST",
                url: action,
                data: new FormData(form),
                contentType: false,
                processData: false,
                success: function(response) {
                    $("#server_error").empty();
                    if (response.success == true) {
                        $("#user_certificate_list").dataTable().fnDestroy();
                        UsertitleloadDataTable("#user_certificate_list",hide_modal,'edit');
                        ResponseMessage(response.message,true);
                    } else if(response.success == false) {
                        ResponseMessage(response.message,false);
                    }
                },error: function (err) {
                    if (err.status == 422) {
                        $.each(err.responseJSON.errors, function (i, error) {
                            var el = $(document).find('[name="'+i+'"]');
                            el.after($('<span style="color: red;">'+error[0]+'</span>'));
                        });
                    }
                }
            });
        },
    });

    function editUserCertificateModal(form,modal,action,update_route){
        $.ajax({
            type: "get",
            url: action,
            data: {'form':form},
            dataType: "json",
            async:false,
            success: function(response) {
            if(response.success == true){
                $("#"+modal).modal('show');
                $("#"+modal).find('button[type="submit"]').prop('disabled', false);
                $("#edit_certificate_title").val(response.value.title);
                $("#"+modal).find('form').attr('action',update_route);
            }
            },error: function (err) {
                if (err.status == 422) { 
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="'+i+'"]');
                        el.next('span').remove();
                        el.after($('<span style="color: red;">'+error[0]+'</span>'));
                    });
                }
            }
        });
    }

    $( document ).delegate( ".delete-user-certificate-title", "click", function() {
        let obj            = $(this);
        let action         = obj.attr('data-action');
        let confirm_msg    = 'Are you sure delete this title?';
        ConfirmBox(obj,action,confirm_msg);
     });

    var whitelist = ['png','jpeg','jpg','pdf','doc','docx'];
    $(".certificates-form").validate({
        rules : {
            attachment : {
                extension: whitelist.join('|')
            }
        },
        messages:{
            attachment:{
                extension:"Only png,jpg,pdf,doc,docx format is allowed."
            }
        },
        submitHandler: function(form) {
            var formData = new FormData();
            console.log('form',form);
            formData.append('user_id', $("#user_id").val());
            formData.append('title', $("#title").val());
            formData.append('other_title', $("#other_title").val());
            formData.append('expiry_date', $("#expiry_date").val());
            formData.append('attachment', $('input[name=attachment]')[0].files[0]);
            var action = $("#certificates-add").attr('action');
            $.ajax({
                type: "POST",
                url: action,
                data: formData,
                contentType: false,
                processData: false,
                success: function(respone) {
                    $("#server_error").empty();
                    if(respone.success == true){
                        $("#certificates-qualifications-modal").modal('hide');
                        $("#certificates_success_msg").html('<span>'+respone.message+'</span>');
                        $("#certificates").empty();
                        $("#certificates").html(respone.html);
                        form.reset();
                        $('.dropify-clear').click();
                    } else {
                        $("#server_error").html('<span style="color: red;">'+respone.message+'</span>')
                    }
                },error: function (err) {
                    if (err.status == 422) { 
                        $.each(err.responseJSON.errors, function (i, error) {
                            var el = $(document).find('[name="'+i+'"]');
                            if(i == 'attachment'){
                                $("#attachment_file_error").empty();
                                $("#attachment_file_error").html('<span style="color: red;">'+error[0]+'</span>');
                                return false;
                            } else {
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

    $(document).delegate('#employment', "change", function() {
        var val = $(this).val();
        if(val == 6){
            $('.danger.payment_made').hide();
            $("#payment_made").removeClass('required');
        } else if(val == 7){
            $('.danger.timesheet_required').hide();
            $("#timesheet_required").removeClass('required');
            $('.danger.payment_made').hide();
            $("#payment_made").removeClass('required');
        } else{
            $('.danger.payment_made').show();
            $("#payment_made").addClass('required');
            $('.danger.timesheet_required').show();
            $("#timesheet_required").addClass('required');
        }
    });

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
                success: function(respone) {
                    $("#certificate_server_error").empty();
                    if(respone.success == true){
                        $("#edit-certificates-qualifications-modal").modal('hide');
                        $("#certificates_success_msg").html('<span>'+respone.message+'</span>');
                        $("#certificates").empty();
                        $("#certificates").html(respone.html);
                    } else {
                        $("#certificate_server_error").html('<span style="color: red;">'+respone.message+'</span>')
                    }
                },error: function (err) {
                    if (err.status == 422) { 
                        $.each(err.responseJSON.errors, function (i, error) {
                            var el = $(document).find('[name="'+i+'"]');
                            if(i == 'certificate_attachment'){
                                $("#certificate_attachment_file_error").empty();
                                $("#certificate_attachment_file_error").html('<span style="color: red;">'+error[0]+'</span>');
                                return false;
                            } else {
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
            success: function(respone) {
                if(respone.success == true){
                    $("#edit-certificates-qualifications-modal").modal('show');
                    $("#show_certificate").empty();
                    $("#show_certificate").html(respone.html);
                    $("#certificates-edit").attr('action',respone.action)
                    $('.dropify').dropify({
                        messages: {
                            'default': 'Drag and drop a certificate/qualification here or click to browse and add from your local computer',
                            'remove':  'Remove',
                        }
                    });
                }
            }
        });
    });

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
            success: function(respone) {
                if(respone.success == true){
                    $("#show-attachment-modal").modal('show');
                    $("#show_attachment").empty();
                    $("#show_attachment").html(respone.attachment);
                }
            }
        });
    });

    $(document).on('click', '.delete-attachment', function() {
        var attachmentID = $(this).data('attachment-id');
        var userID = $(this).data('user-id');
        var cid = $(this).data('cid');
        if (confirm('Are you sure you want to delete this attachment?')) {
            $.ajax({
                type: 'POST',
                url: deleteAttachmentUrl,  
                data: {
                    user_id: userID,
                    cid: cid,
                    attachment_id: attachmentID
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('a[data-attachment-id="'+attachmentID+'"]').closest('tr').remove();
                    } else {
                        alert(response.message);
                    }
                }
            });
        }
    });

    $( "body" ).delegate( ".add_attachment", "click", function() {
        $("#add-attachment-modal").modal('show');
        $("#add-attachment-modal").find("#cid").val($(this).attr('data-cid'));
    });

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
                success: function(respone) {
                    $("#server_error").empty();
                    if(respone.success == true){
                        $("#add-attachment-modal").modal('hide');
                        $("#certificates_success_msg").html('<span>'+respone.message+'</span>');
                    } else {
                        $("#server_error").html('<span style="color: red;">'+respone.message+'</span>')
                    }
                }
            });
            return false;
        },
    });
    
    $( "body" ).delegate( ".delete_certificate", "click", function() {
        var userID,cid,action;
        userID  = $(this).attr('data-userID');
        cid     = $(this).attr('data-cid');
        action  = $(this).attr('data-action');
        swal({
            title: "Are you sure?",
            text: "Are you sure ? If Yes, this entry will be removed including the attachement.",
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
                        swal("Done!", "Certificates/Qualifications successfully deleted!", "success");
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

    var contract_file_format = ['pdf','doc','docx'];
    var form      = $(".validation-wizard").show();
    var step_mode = $("#step_mode").val();
    $(".validation-wizard").steps({
        onInit: function(event, currentIndex) {
            if(step_mode != '' && step_mode == 'edit'){
                $(".steps ul li").removeClass("disabled").addClass('done');
            }
            if(step_mode != '' && step_mode == 'add'){
                var form_step = $("#form_step").val();
                if(form_step > 1){
                    for(var i=0; i<form_step; i++) {
                        $(".steps ul li").eq(i).removeClass("disabled").addClass('done');
                    }
                    $("#steps-uid-0-t-"+form_step).trigger('click');
                }
            }
            if (form.find('input[type="file"]').length > 0) {
                form.attr('enctype', 'multipart/form-data');
            } else {
                form.removeAttr('enctype');
            }
        }
        ,headerTag: "h6"
        ,autoFocus: true
        ,saveState: true
        , bodyTag: "section"
        , transitionEffect: "none"
        , titleTemplate: '#title#'
        , labels: {
            finish: "Submit"
        }
        , onStepChanging: function (event, currentIndex, newIndex) {
            if(newIndex == 1){
                $('.dropify').dropify({
                    messages: {
                        'default': 'Drag and drop a certificate/qualification here or click to browse and add from your local computer',
                        'remove':  'Remove',
                    }
                });
            }
            if( currentIndex > newIndex){
                return true;
            }
            if((currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form.validate().settings.ignore = ":disabled,:hidden", form.valid())){
                SaveProfile(currentIndex,form);
                return flag;
            }
        }
        , onFinishing: function (event, currentIndex) {
            return form.validate().settings.ignore = ":disabled", form.valid()
        }
        , onFinished: function (event, currentIndex) {
            SaveProfile(currentIndex,form);
            var message = 'Profile Added Successfully';
            if(step_mode != '' && step_mode == 'edit'){
                var message = 'Profile Updated Successfully';
            }
            $.toast({
                heading: '',
                text: message,
                position: 'top-right',
                loaderBg: '#ff6849',
                icon: 'success',
                hideAfter: 3500,
                stack: 6,
                afterHidden: function() {
                    window.location.href = $("#final_step").val();
                }
            });
        },
        saveState: true
    }), $(".validation-wizard").validate({
        ignore: "input[type=hidden]"
        , errorClass: "text-danger"
        , successClass: "text-success"
        , highlight: function (element, errorClass) {
            $(element).removeClass(errorClass)
        }
        , unhighlight: function (element, errorClass) {
            $(element).removeClass(errorClass)
        }
        , errorPlacement: function (error, element) {
            error.insertAfter(element)
        }
        , rules: {
            contract_file:{
                required: function(element){
                    return $("#contract_file_path").val() =="";
                },
                extension: contract_file_format.join('|')
            },
            messages:{
                contract_file:{
                    extension:"Only pdf,doc,docx format is allowed."
                }
            },
        }

    })

    $('#contract_file').dropify({
            messages: {
                'default': 'Drag and drop a file here or click to browse and add from your local computer',
                'remove':  'Remove',
            }
        });
        $('body').tooltip({selector: '[data-toggle="tooltip"]'});
    });

    var flag = false;
    function SaveProfile(step,form){
        if(form.valid()){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                }
            });
            switch(step) {
                case 0:
                    var form_step = parseInt(step)+1;
                    SaveData(form_step,form);
                break;
                case 1:
                    var form_step = parseInt(step)+1;
                    SaveData(form_step,form);
                break;
                case 2:
                    var form_step = parseInt(step)+1;
                    SaveData(form_step,form);
                break;
                case 3:
                    var form_step = parseInt(step)+1;
                    SaveData(form_step,form);
                break;
            }
        }
    }

    function nextStepMove(){
        var step = $("#form_step").val();
        if(step > 0){
            $(".validation-wizard").steps("next",step);
        }
    }

    function beforeAjaxStart(form_step) {
        if ($(document).find('.spinner').length > 0 && form_step == 4) {
            $(document).find('.spinner').removeClass('d-none').addClass('d-block');
            var validationWizard = $(".validation-wizard");
            validationWizard.css({
                'opacity': '0.5',
                'pointer-events': 'none',
                'cursor': 'none'
            });
        }
    }

    function hideLoader() {
        $(document).find('.spinner').removeClass('d-block').addClass('d-none');
        var validationWizard = $(".validation-wizard");
        validationWizard.css({
            'opacity': '1',
            'pointer-events': 'auto',
            'cursor': 'auto'
        });
    }

    function SaveData(form_step,form){
        var action = form[0].action;
        var formData    = new FormData(form[0]);
        if (!formData.has('step')) {
            formData.append('step', form_step);
        }
        beforeAjaxStart(form_step);
        $.ajax({
            type: "POST",
            url: action,
            data:formData,
            contentType: false,
            processData: false,
            dataType: "json",
            async:false,
            success: function(respone) {
                if(respone.success == true){
                    $("#user_id").val(respone.user.id);
                    $("#form_step").val(respone.user.step);
                    flag = true;
                }
            },error: function (err) {
                if (err.status == 422) { 
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="'+i+'"]');
                        el.next('span').remove();
                        el.after($('<span style="color: red;">'+error[0]+'</span>'));
                    });
                    flag = false;
                }
            }
        });
    }
    function UsertitleloadDataTable(datatable,hide_modal,form_action){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });
        let action      =  $(datatable).data('action');
        var table = $(datatable).DataTable({
        "columnDefs": [{ 
            "orderable": true, "targets": 0 
        },
        { 
            "orderable": false, "targets": '_all' 
        }],
        processing: true,
        "pageLength": 20,
        'language': {
            'loadingRecords': '&nbsp;',
            'processing': '<div class="ajaxspinner"></div>'
        },
        serverSide: true,
        responsive: true,
        dom: 'lfrtip',
        searching: true,
        bLengthChange : true,
        ajax: {
            url: action,
            type: "post",
            dataType: "json",

        },
        aoColumns: [{
            "mData": "id"
        },
        {
            "mData": "title"
        },
        {
            "mData": "action"
        }],
        orderCellsTop: false,
        fixedHeader: false,
        initComplete: function () {
            var api = this.api();
            api
                .columns([1])
                .eq(0)
                .each(function (colIdx) {
                    var cell = $(datatable).find('.filters th').eq(
                    $(api.column(colIdx).header()).index()
                    );
                    var title = $(cell).text();
                    $(cell).html('<input type="text" id="'+form_action+'" class="form-control" placeholder="Search ' + title + '" />');
                    $(datatable).find(
                        '#'+form_action,
                        $('.filters th').eq($(api.column(colIdx).header()).index())
                    )
                    .off('keyup change')
                    .on('keyup change', function (e) {
                        e.stopPropagation();
                        $(this).attr('title', $(this).val());
                        var regexr = '{filter_search}';
                        var cursorPosition = this.selectionStart;
                        api
                            .column(colIdx)
                            .search(
                                this.value != '' ?
                                this.value :
                                '',
                                this.value != '',
                                this.value == ''
                            )
                            .draw();
                        if (this.value.length > 0) {
                            if(form_action == 'user_title_form_action'){
                                $('.clear-title-filter').show();
                            }else{
                                $('.clear-certificate-title-filter').show();
                            }
                        } else {
                            if(form_action == 'user_title_form_action'){
                                $('.clear-title-filter').hide();
                            }else{
                                $('.clear-certificate-title-filter').show();
                            }
                        }
                    });
                });
            },
        });

        var count = $(datatable).data('count');
        if (count > 0) {
            if($(datatable).find('.filters').length == 0){
                $(datatable + ' thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo(datatable+' thead');
                $('.filters').find('th:eq(0),th:eq(2)').empty();
            }
        }
        if(hide_modal !='' && hide_modal !=null && hide_modal != undefined){
            setTimeout(function() {
                if(form_action == 'add'){
                    $(hide_modal).find('form')[0].reset();
                }
                $(hide_modal).modal('hide')
            }, 1000);
        }
    }

    if ( ! $.fn.DataTable.isDataTable( '#user_employment_type_list' ) ) {
        let hide_modal  = '';
        let form_action = 'user_employment_type_form_action';
        let dataTable   = '#user_employment_type_list';
        if($("#user_employment_type").find('.action-button .clear-employment-type-filter').length == 0){
            $("#user_employment_type").find('.action-button').prepend('<button class="clear-employment-type-filter btn btn-danger">Clear filter</button>');
            $('.clear-employment-type-filter').hide(); 
        }
        UserEmploymentTypeLoadDataTable(dataTable,hide_modal,form_action);
    }

    function UserEmploymentTypeLoadDataTable(dataTable,hide_modal,form_action){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });
        let action      =  $(dataTable).data('action');
        var table2 = $(dataTable).DataTable({
            "columnDefs": [{ 
                "orderable": true, "targets": 0 
            },
            { 
                "orderable": false, "targets": '_all' 
            }],
            processing: true,
            "pageLength": 20,
            'language': {
                'loadingRecords': '&nbsp;',
                'processing': '<div class="ajaxspinner"></div>'
            },
            serverSide: true,
            responsive: true,
            searching: true,
            bLengthChange : false,
            ajax: {
                url: action,
                type: "post",
                dataType: "json",
            },
            aoColumns: [{
                "mData": "id"
            },
            {
                "mData": "name"
            },
            {
                "mData": "action"
            }],
            orderCellsTop: false,
            fixedHeader: false,
            initComplete: function () {
            var api = this.api();
            api
                .columns([1])
                .eq(0)
                .each(function (colIdx) {
                    var cell = $(dataTable).find('.filters th').eq(
                    $(api.column(colIdx).header()).index()
                    );
                    var title = $(cell).text();
                    $(cell).html('<input type="text" id="'+form_action+'" class="form-control" placeholder="Search ' + title + '" />');
                    $(dataTable).find(
                        '#'+form_action,
                        $('.filters th').eq($(api.column(colIdx).header()).index())
                    )
                    .off('keyup change')
                    .on('keyup change', function (e) {
                        e.stopPropagation();
                        $(this).attr('title', $(this).val());
                        var regexr = '{filter_search}';
                        var cursorPosition = this.selectionStart;
                        api
                            .column(colIdx)
                            .search(
                                this.value != '' ?
                                this.value :
                                '',
                                this.value != '',
                                this.value == ''
                            )
                            .draw();
                        if (this.value.length > 0) {
                            if(form_action == 'user_employment_type_form_action'){
                                $('.clear-employment-type-filter').show();
                                $('.clear-title-filter').hide();
                                $('.clear-certificate-title-filter').hide();
                            }
                        }
                    });
                });
            },
        });
        var count = $(dataTable).data('count');
        if (count > 0) {
            if($(dataTable).find('.filters').length == 0){
                $(dataTable + ' thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo(dataTable+' thead');
                $('.filters').find('th:eq(0),th:eq(2)').empty();
            }
        }

        if(hide_modal !='' && hide_modal !=null && hide_modal != undefined){
            setTimeout(function() {
                if(form_action == 'add'){
                    $(hide_modal).find('form')[0].reset();
                }
                $(hide_modal).modal('hide')
            }, 1000);
        }
    }

    function editUserEmploymentTypeModal(form,modal,action,update_route){
        $.ajax({
            type: "get",
            url: action,
            data: {'form':form},
            dataType: "json",
            async:false,
            success: function(response) {
            if(response.success == true){
                $("#"+modal).modal('show');
                $("#"+modal).find('button[type="submit"]').prop('disabled', false);
                $("#edit_name").val(response.value.name);
                $("#"+modal).find('form').attr('action',update_route);
            }
            },error: function (err) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="'+i+'"]');
                        el.next('span').remove();
                        el.after($('<span style="color: red;">'+error[0]+'</span>'));
                    });
                }
            }
        });
    }
    $("#edit-user-employment-type-frm").validate({
        rules : {
            name : {
                required:true
            }
        },
        submitHandler: function(form) {
            $(form).find('button[type="submit"]').prop('disabled', true);
            let action      =  $("#edit-user-employment-type-frm").attr('action');
            let hide_modal  =  '#edit-user-employment-type-modal';
            $.ajax({
                type: "POST",
                url: action,
                data: new FormData(form),
                contentType: false,
                processData: false,
                success: function(response) {
                    $("#server_error").empty();
                    if (response.success == true) {
                        $("#user_employment_type_list").dataTable().fnDestroy();
                        UserEmploymentTypeLoadDataTable("#user_employment_type_list",hide_modal,'edit');
                        ResponseMessage(response.message,true);
                    } else if(response.success == false) {
                        ResponseMessage(response.message,false);
                    }
                },error: function (err) {
                    if (err.status == 422) { 
                        $.each(err.responseJSON.errors, function (i, error) {
                            var el = $(document).find('[name="'+i+'"]');
                            el.after($('<span style="color: red;">'+error[0]+'</span>'));
                        });
                    }
                }
            });
        },
    });

    $( document ).delegate( ".delete-user-employee-type", "click", function() {
        let obj            = $(this);
        let action         = obj.attr('data-action');
        let confirm_msg    = 'Are you sure delete this name?';
        ConfirmEmployeeTypeBox(obj,action,confirm_msg);
    });
    
    $("#user-employment-type-frm").validate({
        rules : {
            name : {
                required:true
            }
        },
        submitHandler: function(form) {
            $(form).find('button[type="submit"]').prop('disabled', true);
            let action      =  $("#user-employment-type-frm").attr('action');
            let hide_modal  =  '#add-user-employment-type-modal';
            $.ajax({
                type: "POST",
                url: action,
                data: new FormData(form),
                contentType: false,
                processData: false,
                success: function(response) {
                    $("#server_error").empty();
                    if (response.success == true) {
                        ResponseMessage(response.message,true);
                        $("#user_employment_type_list").dataTable().fnDestroy();
                        UserEmploymentTypeLoadDataTable("#user_employment_type_list",hide_modal,'add');
                    } else if(response.success == false) {
                        ResponseMessage(response.message,false);
                    }
                },error: function (err) {
                    if (err.status == 422) {
                        $.each(err.responseJSON.errors, function (i, error) {
                            var el = $(document).find('[name="'+i+'"]');
                            el.after($('<span style="color: red;">'+error[0]+'</span>'));
                        });
                    }
                }
            });
        },
    });

    $(document).on('click', '.clear-employment-type-filter', function() {
        let hide_modal  = '';
        let form_action = 'user_employment_type_form_action';
        let datatable   = '#user_employment_type_list';
        $("#"+form_action).val('');
        $(datatable).dataTable().fnDestroy();
        UserEmploymentTypeLoadDataTable(datatable,hide_modal,form_action);
        $('.clear-employment-type-filter').hide(); 
    });

    function ResponseMessage(message,type) {
        $.toast({
        heading: '',
        text: message,
        position: 'top-right',
        loaderBg: (type == true) ? "#ff6849" : "#bb2d3b",
        icon: (type == true) ? "success" : "error",
        hideAfter: 3500,
        stack: 6,
        });
    }

    function ConfirmEmployeeTypeBox(obj,action,message) {
        swal({
            title: message,
            text: "",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes",
            cancelButtonText: "No",
            closeOnConfirm: false,
            closeOnCancel: false
        },
        function (isConfirm) {
            if (isConfirm) {
                $.ajax({
                    type: "get",
                    url: action,
                    data: {
                        'action': 'delete'
                    },
                    async: false,
                    success: function (response) {
                        if (response.success == true) {
                            $("#user_employment_type_list").dataTable().fnDestroy();
                            UserEmploymentTypeLoadDataTable("#user_employment_type_list");
                            ResponseMessage(response.message,true);
                            swal.close();
                        } else if (response.success == false) {
                            ResponseMessage(response.message,false);
                            swal.close();
                        }
                    }
                });
            }
            swal.close();
        });
    }

    function ConfirmBox(obj,action,message) {
        swal({
            title: message,
            text: "",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes",
            cancelButtonText: "No",
            closeOnConfirm: false,
            closeOnCancel: false
        },
        function (isConfirm) {
            if (isConfirm) {
                $.ajax({
                    type: "get",
                    url: action,
                    data: {
                        'action': 'delete'
                    },
                    async: false,
                    success: function (response) {
                        if (response.success == true) {
                            $("#user_certificate_list").dataTable().fnDestroy();
                            UsertitleloadDataTable("#user_certificate_list");
                            ResponseMessage(response.message,true);
                            swal.close();
                        }else if (response.success == false) {
                            ResponseMessage(response.message,false);
                            swal.close();
                        }
                    }
                });
            }
            swal.close();
        });
    }

    window.addEventListener('load', function() {
        var tabList     = document.querySelector('.tabs-vertical');
        var tabContent  = document.querySelector('.tab-content');
        var data        = document.querySelectorAll('.tabs-vertical');
        if(data > 0){
            var maxHeight = Math.max(tabList.clientHeight, tabContent.clientHeight);
            if (tabList.clientHeight < maxHeight) {
                tabList.style.height = maxHeight + 'px';
            } else if (tabContent.clientHeight < maxHeight) {
                tabContent.style.height = maxHeight + 'px';
            }
        }
    });

    $(document).ready(function () {
        $("form[name='change_password']").validate({
            rules: {
                old_password: "required",
                password_new: {
                    required: true,
                    minlength: 8 
                },
                password_confirm: {
                    required: true,

                    equalTo: "#password_new" 
                }
            },
            messages: {
                old_password: {
                    required: "Please Enter Old Password",
                },
                password_new: {
                    required: "Please Enter New Password",
                },
                password_confirm: {
                    required: "Please Enter Confirm Password",
                    equalTo: "Password do not match"
                }
            }
        });
    });

    $(document).ready(function () {
        $('body').on('change','#title',function () {
            let that = $(this);
            let value = that.val();
            if (value == 7){ 
                $('.other_title').removeClass('d-none'); 
            } else {
                $('.other_title').addClass('d-none'); 
            }
        });
    });

    $(document).ready(function () {
        const $expiryInput = $('#expiry_date');
        const $errorMessage = $('#error-message');
        const today = new Date();
        today.setDate(today.getDate() + 1);
        const dd = String(today.getDate()).padStart(2, '0');
        const mm = String(today.getMonth() + 1).padStart(2, '0'); 
        const yyyy = today.getFullYear();
        const formattedTomorrow = yyyy + '-' + mm + '-' + dd; 
        $expiryInput.attr('min', formattedTomorrow); 
        $expiryInput.on('change', function () {
            if ($expiryInput.val() < formattedTomorrow) {
                $errorMessage.show();
                $expiryInput.val(''); 
            } else {
                $errorMessage.hide();
            }
        });
    });

    $(document ).delegate( "input[name='staff']", "click", function() {
        if($(this).attr('id') == 'md_checkbox_4'){
            $("#md_checkbox_3").prop('checked',false);
        }else if($(this).attr('id') == 'md_checkbox_3'){
            $("#md_checkbox_4").prop('checked',false);
        }
    });
