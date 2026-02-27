$(document).ready(function () {
    // if ( ! $.fn.DataTable.isDataTable( '#leave_list_table' ) ) {
    //     $('#leave_list_table').dataTable({paging: false,info: false,
    //         "oLanguage": {
    //             "sEmptyTable": "No Leave Found!"
    //         },
    //         columnDefs: [
    //             { orderable: false, targets: [7, 8] } // Disable sorting on index 7 and 8
    //         ]
    //     });
    // }
    if (!$.fn.DataTable.isDataTable('#leave_list_table')) {
        $('#leave_list_table').dataTable({
            paging: true,
            bPaginate: true,
            searching: true,
            info: true,
            "oLanguage": {
                "sEmptyTable": "No Leave Found!"
            },
            columnDefs: [
                {
                    targets: [7,8], 
                    orderable: false
                }
            ]
        });
    }
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
        }
    });

    $(".flatpickr").flatpickr({minDate: "today",dateFormat:'d-m-Y'});
    // $("#date_recieved").flatpickr({minDate: "today",dateFormat:'d-m-Y', defaultDate: new Date()});
    let existingRecieveDate = $("#date_recieved").val(); 
    if (!existingRecieveDate) {
        const today = new Date();
        const dd = String(today.getDate()).padStart(2, '0');
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        const yyyy = today.getFullYear();
        existingRecieveDate = `${dd}-${mm}-${yyyy}`;
        $("#date_recieved").val(existingRecieveDate); 
    }

    $("#date_recieved").flatpickr({
        dateFormat: "d-m-Y",
        defaultDate: existingRecieveDate,
        minDate: existingRecieveDate,
        maxDate: existingRecieveDate,
        allowInput: false,
        clickOpens: false
    });

    // $("#apply_date").flatpickr({minDate: "today",dateFormat:'d-m-Y', defaultDate: new Date()});
    let existingDate = $("#apply_date").val(); 
    if (!existingDate) {
        const today = new Date();
        const dd = String(today.getDate()).padStart(2, '0');
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        const yyyy = today.getFullYear();
        existingDate = `${dd}-${mm}-${yyyy}`;
        $("#apply_date").val(existingDate); 
    }

    $("#apply_date").flatpickr({
        dateFormat: "d-m-Y",
        defaultDate: existingDate,
        minDate: existingDate,
        maxDate: existingDate,
        allowInput: false,
        clickOpens: false
    });
    var leave_date  = $('.flatpickr_leave_date');
    var return_date = $('.flatpickr_return_date');
    leave_date.flatpickr({
        dateFormat: "d-m-Y",
        minDate: "today",
        onChange: function(leave_date, dateStr, instance) {
            return_date.flatpickr({
                dateFormat: "d-m-Y",
                enableTime: false,
                minDate: new Date(leave_date).fp_incr(1),
                onChange: function(return_date, returndatestr, returninstance) {
                    CountLeaveDay(leave_date,return_date);
                }
            });
            return_date.val('');
            $("#no_of_day").val('');
            return_date.attr('placeholder','Enter return date')
            return_date.removeAttr('disabled');
        }
    });

    if($(document).find('.edit_flatpickr').length > 0){
        return_date.flatpickr({dateFormat: "d-m-Y",minDate: new Date($(".edit_flatpickr").val()).fp_incr(1)});
    }else{
        return_date.flatpickr({});
    }

    $('.textarea').wysihtml5();	
    $('.action-tooltip').tooltip()

    $('.dropify').dropify({
        tpl: {wrap:'<div class="dropify-wrapper"></div>',loader:'<div class="dropify-loader"></div>',message:'<div class="dropify-message"><span class="file-icon" /> <p>Attach Certificate</p><p>Drag and drop a multi certificate file here</p></div>',preview:'<div class="dropify-preview"><span class="dropify-render"></span><div class="dropify-infos"><div class="dropify-infos-inner"><p class="dropify-infos-message">{{ replace }}</p></div></div></div>',filename:'<p class="dropify-filename"><span class="file-icon"></span> <span class="dropify-filename-inner"></span></p>',clearButton:'<button type="button" class="dropify-clear">{{ remove }}</button>',errorLine:'<p class="dropify-error">{{ error }}</p>',errorsContainer: '<div class="dropify-errors-container"><ul></ul></div>'}
    });

    $('.dropify').on('change', function () {
        var files = $(this)[0].files;
         $(this).find('.dropify-preview').length;
         $(this).parent().find('.dropify-preview .dropify-render').remove();
         $(this).parent().find('.dropify-clear').css({"opacity":1});
         $(this).parent().find('.dropify-preview .dropify-infos').css({"opacity":1,'background':'#616362'});
         var count = files.length;
         if(count > 0){
            $(this).parent().find('.dropify-preview .dropify-infos .dropify-infos-inner .dropify-filename .dropify-filename-inner').remove();
            $(this).parent().find('.dropify-preview .dropify-infos .dropify-infos-inner .dropify-filename .dropify-filecount').remove();
            $(this).parent().find('.dropify-preview .dropify-infos .dropify-infos-inner .dropify-filename').append('<span class="dropify-filecount">You added your '+count+' certificates</span>');
        }
    });

    $('#user_signature').dropify({
        messages: {
            'default': 'Upload Signature',
            'remove':  'Remove',
        },
    });
    $('.select2').select2();
    var attach_certificate_format   = ['png','jpeg','jpg','pdf','doc','docx'];
    var signature_format            = ['png','jpeg','jpg','pdf','doc','docx'];
    jQuery.validator.addMethod("greaterThan", 
    function(value, element, params) {
        if (!/Invalid|NaN/.test(new Date(value))) {
            return new Date(value) > new Date($(params).val());
        }
        return isNaN(value) && isNaN($(params).val()) 
            || (Number(value) > Number($(params).val())); 
    },'Must be greater than leave date.');
    $("form[name='add-leave']").validate({
        ignore: "[contenteditable='true'].fr-element.fr-view",
        rules: {
            apply_date:{required: true},
            assigned_to:{required: true},
            leave_type:{required: true},
            leave_date:{required: true},
            return_date:{required: true, greaterThan: "#leave_date"},
            no_of_day:{required: true},
            reason:{required: true},
            "attach_certificate[]":{extension: attach_certificate_format.join('|')},
            user_signature:{ required: function () {
                return $('#signature_field').is(':visible');
            },extension: signature_format.join('|')},
        },
        messages: {
            apply_date:{
                required:"Please select date"
            },
            assigned_to:{
                required:"Please select assigned to"
            },
            leave_type:{
                required:"Please select type of leave"
            },
            leave_date:{
                required:"Please enter leave date"
            },
            return_date:{
                required:"Please enter return date"
            },
            no_of_day:{
                required:"Please enter no of days"
            },
            reason:{
                required:"Please enter reason"
            },
            "attach_certificate[]":{
                extension:"Only png,jpg,pdf,doc,docx format is allowed."
            },
            user_signature:{
                required:"Please upload signature",
                extension: "Only " + signature_format.join(', ') + " files are allowed"
            }
        },
    });

    $("form[name='edit-leave']").validate({
        ignore: "[contenteditable='true'].fr-element.fr-view",
        rules: {
            apply_date:{required: true},
            assigned_to:{required: true},
            leave_type:{required: true},
            leave_date:{required: true},
            return_date:{required: true,greaterThan: "#leave_date"},
            no_of_day:{required: true},
            reason:{required: true},
            "attach_certificate[]":{extension: attach_certificate_format.join('|')},
            user_signature:{extension: signature_format.join('|')},
        },
        messages: {
            apply_date:{
                required:"Please select date"
            },
            assigned_to:{
                required:"Please select assigned to"
            },
            leave_type:{
                required:"Please select type of leave"
            },
            leave_date:{
                required:"Please enter leave date"
            },
            return_date:{
                required:"Please enter return date"
            },
            no_of_day:{
                required:"Please enter no of days"
            },
            reason:{
                required:"Please enter reason"
            },
            "attach_certificate[]":{
                extension:"Only png,jpg,jpeg,pdf,doc,docx format is allowed."
            },
            user_signature:{
                extension: "Only " + signature_format.join(', ') + " files are allowed"
            }
        },
    });
    // const signatureExists = $('#existing_signature').length > 0;
    // $("form[name='action-leave']").validate({
    //     ignore: "[contenteditable='true'].fr-element.fr-view",
    //     rules: {
    //         date_recieved:{required: true},
    //         comment:{required: true},
    //         user_signature:{ 
    //         required: function () {
    //             return $('#signature_field').is(':visible');
    //         },extension: signature_format.join('|')},
    //         // user_signature: {
    //         //     required: function() {
    //         //         return !signatureExists;
    //         //     },
    //         //     extension: signature_format.join('|') // e.g., ['jpg', 'jpeg', 'png']
    //         // }
    //     },
    //     messages: {
    //         date_recieved:{
    //             required:"Please select recieved date"
    //         },
    //         user_signature:{
    //             required:"Please upload signature",
    //             extension:"Only png,jpg and jpeg format is allowed."
    //         }
    //     },
    // });


    const signatureExists = $('#existing_signature').length > 0;

    $("form[name='action-leave']").validate({
        ignore: "[contenteditable='true'].fr-element.fr-view",
        rules: {
            date_recieved: { required: true },
            comment: { required: true },
            user_signature: { 
                required: function () {
                    return $('#signature_field').is(':visible');
                },
                extension: signature_format.join('|')
            }
        },
        messages: {
            date_recieved: {
                required: "Please select received date"
            },
            user_signature: {
                required: "Please upload signature",
                extension: "Only png, jpg, and jpeg format is allowed."
            }
        },
        errorPlacement: function(error, element) {
            // Check if it is dropify
            if (element.hasClass('dropify')) {
                error.insertAfter(element.closest('.dropify-wrapper'));
            } else {
                error.insertAfter(element);
            }
        }
    });


    $( document ).delegate( ".view_certificate", "click", function() {
         var leave_id ,assigned_to,action;
         leave_id       = $(this).attr('data-leaveId');
         assigned_to    = $(this).attr('data-assignedTo');
         action         = $(this).attr('data-action');
         if(typeof(leave_id)  === "undefined" || typeof(assigned_to)  === "undefined" || typeof(action)  === "undefined") {
            $.toast({
                heading: '',
                text: 'Oops something went wrong please try again.Please refresh page',
                position: 'top-right',
                loaderBg: '#bb2d3b',
                icon: 'error',
                hideAfter: 3500,
                stack: 6,
            });
            return false;
         }
         $.ajax({
            type: "POST",
            url: action,
            data: {'leave_id':leave_id,'assigned_to':assigned_to},
            async:false,
            success: function(respone) {
                if(respone.success == true){
                    $("#show-certificates-modal").modal('show');
                    $("#show_certificate").empty();
                    $("#show_certificate").html(respone.html);
                }else if(respone.success == false){
                    $("#show-certificates-modal").modal('hide');
                    $("#show_certificate").empty();
                    $.toast({
                        heading: '',
                        text: respone.message,
                        position: 'top-right',
                        loaderBg: '#bb2d3b',
                        icon: 'error',
                        hideAfter: 3500,
                        stack: 6,
                    });
                }
            }
        });
    });

    function CountLeaveDay(leave_date,end_date){
        var end,start,days,count;
        end     = new Date (end_date);
        start   = new Date (leave_date);
        days    = (end- start) / (1000 * 60 * 60 * 24);
        count   = Math.round(days);
        if(count > 1){
            $("#no_of_day").parent('.form-group').find('label').html('No. Of days <span class="danger">*</span>');
            $("#no_of_day").val(count);
        }else if(count == 1){
            $("#no_of_day").parent('.form-group').find('label').html('No. Of day <span class="danger">*</span>');
            $("#no_of_day").val(count);
        }
    }
});

// $(document).ready(function() {
//     $('#status').on('change', function() {
//         var status = $(this).val();
//         if (status == '1') { // Amended
//             $('#signature_field').hide();
//             $('#remove_div_file').hide();
//             $('#user_signature').val(''); // Clear file input
//         } else {
//             $('#signature_field').show();
//             $('#remove_div_file').show();
//         }
//     });

//     // Trigger change on page load in case of validation error
//     $('#status').trigger('change');
// });

$(document).ready(function () {
    function toggleSignatureField() {
        var status = $('#status').val();
        if (status == '1') {
            $('#signature_field').hide();
            $('#remove_div_file').hide();
            $('#user_signature').val('');
            let drEvent = $('#user_signature').dropify();
            drEvent = drEvent.data('dropify');
            drEvent.resetPreview();
            drEvent.clearElement();
            $('#user_signature').removeClass('error');
            $('#user_signature-error').remove();
        } else {
            $('#signature_field').show();
            $('#remove_div_file').show();
            $('#user_signature').removeClass('error');
            $('#user_signature-error').remove();
            let drEvent = $('#user_signature').dropify();
            drEvent = drEvent.data('dropify');
            drEvent.resetPreview();
            drEvent.clearElement();
        }
    }
    $('#status').on('change', toggleSignatureField);
    toggleSignatureField(); 
});

// $(document).ready(function () {
//     function updateSubmitButton() {
//         let selectedText = $('#status option:selected').text();
//         $('input[name="submit"]').val(selectedText);
//     }
//     updateSubmitButton();
//     $('#status').on('change', updateSubmitButton);
// });

// $(document).ready(function () {
//     function updateSubmitButton() {
//         let selectedValue = $('#status').val();
//         let selectedText = $('#status option:selected').text();

//         if (selectedValue == '0') {
//             $('input[name="submit"]').val('Submit');
//         } else {
//             $('input[name="submit"]').val(selectedText);
//         }
//     }
//     updateSubmitButton();
//     $('#status').on('change', updateSubmitButton);
// });

$(document).ready(function () {
    function updateSubmitButton() {
        let selectedValue = $('#status').val();
        let selectedText = $('#status option:selected').text();
        let $submitBtn = $('input[name="submit"]');
        let btnText = 'Submit';
        let btnColor = '#799B3E';
        if (selectedValue == '1') {
            btnText = selectedText;
            btnColor = 'rgb(255 255 0)';
        } else if (selectedValue == '2') {
            btnText = selectedText;
            btnColor = '#799B3E';
        } else if (selectedValue == '3') {
            btnText = selectedText;
            btnColor = 'rgb(255 153 0)';
        }
        $submitBtn.val(btnText).css('background-color', btnColor);
    }
    updateSubmitButton();
    $('#status').on('change', updateSubmitButton);
});

$( window ).on("load", function() {
    if($(document).find('.edit_flatpickr').length > 0){
        $('.edit_flatpickr:visible').prop('readonly', false)
    }
});

