$(document).ready(function () {


      $('#user_id').change(function() {
         var selectedOption = $(this).find('option:selected');
            $('#last_name').val(selectedOption.data('last_name'));
            $('.emp_fname').val(selectedOption.data('first_name'));
            $('.emp_lname').val(selectedOption.data('last_name'));
      });

      var initialSelectedOption = $('#user_id').find('option:selected');
      $('#last_name').val(initialSelectedOption.data('last_name'));
      $('.emp_fname').val(initialSelectedOption.data('first_name'));
      $('.emp_lname').val(initialSelectedOption.data('last_name'));




    var commencement_date  = $('.emp_checklist_date');
     commencement_date.flatpickr();  

     var completed_by_date  = $('.completed_by_date');
     completed_by_date.flatpickr();

     var employee_date  = $('.employee_date');
     employee_date.flatpickr();

    $.ajaxSetup({
       headers: {
          'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
       }
    });
 
    if (!$.fn.DataTable.isDataTable('#checklist_table')) {
       $('#checklist_table').dataTable({
          paging: false,
          bPaginate: false,
          searching: false,
          info: false,
          "oLanguage": {
             "sEmptyTable": "No Checklist Found!"
          },
          responsive: true,
          rowReorder: {
             selector: 'td:nth-child(2)'
          },
 
 
       });
    }
 
    // $('.textarea').wysihtml5();
    // $('.action-tooltip').tooltip()


    if ($(document).find('section.content.edit').length > 0) {
       $('#completed_by_signature').dropify({
          messages: {
             'default': 'Sign Here',
             'remove': 'Remove',
          },
       });
    } else {
       $('#completed_by_signature').dropify({
          messages: {
             'default': 'Sign Here',
             'remove': 'Remove',
          },
       });
    }

    if ($(document).find('section.content.edit').length > 0) {
       $('#supporting_doc').dropify({
          messages: {
             'default': 'Drag and drop files here or click',
             'remove': 'Remove',
          },
       });
    } else {
       $('#supporting_doc').dropify({
          messages: {
             'default': 'Drag and drop files here or click',
             'remove': 'Remove',
          },
       });
    }

    if ($(document).find('section.content.edit').length > 0) {
       $('#employee_signature').dropify({
          messages: {
             'default': 'Drag and drop files here or click',
             'remove': 'Remove',
          },
       });
    } else {
       $('#employee_signature').dropify({
          messages: {
             'default': 'Drag and drop files here or click',
             'remove': 'Remove',
          },
       });
    }
 
    var s_doc_format = ['png', 'jpeg', 'jpg', 'pdf'];
    var c_sign_format = ['png', 'jpeg', 'jpg'];
 
    $("form[name='client-add']").validate({
       ignore: "[contenteditable='true'].fr-element.fr-view",
       rules: {
          user_id: {
             required: true
          },
          supporting_doc: {
             //required: true,
             extension: s_doc_format.join('|')
          },
          completed_by_signature: {
             //required: true,
             extension: c_sign_format.join('|')
          },
       },
       messages: {
          user_id: {
             required: "Please select employee name"
          },
          supporting_doc: {
             //required: "Please upload logo",
             extension: "Only png,jpg,jpeg,pdf format is allowed."
          },
          completed_by_signature: {
             //required: "Please upload logo",
             extension: "Only png,jpg,jpeg format is allowed."
          }
       },
 
    });
 
 
    $("form[name='client-edit']").validate({
       ignore: "[contenteditable='true'].fr-element.fr-view",
       rules: {
             user_id: {
             required: true
          },
          supporting_doc: {
             //required: true,
             extension: s_doc_format.join('|')
          },
          completed_by_signature: {
             //required: true,
             extension: c_sign_format.join('|')
          },
       },
       messages: {
          user_id: {
             required: "Please select employee name"
          },
          supporting_doc: {
             //required: "Please upload logo",
             extension: "Only png,jpg,jpeg,pdf format is allowed."
          },
          completed_by_signature: {
             //required: "Please upload logo",
             extension: "Only png,jpg,jpeg format is allowed."
          }
       },
 
    });
 
    // $(document).delegate(".switch", "click", function () {
    //    var obj = $(this);
    //    var status = obj.find("input").attr('data-status');
    //    var action = obj.find("input").attr('data-action');
    //    ConfirmBox(obj, status, action);
    // });
 
 
    // function ConfirmBox(obj, status, action) {
    //    swal({
    //          title: "Are you sure change client status?",
    //          text: "",
    //          type: "warning",
    //          showCancelButton: true,
    //          confirmButtonColor: "#DD6B55",
    //          confirmButtonText: "Yes",
    //          cancelButtonText: "No",
    //          closeOnConfirm: false,
    //          closeOnCancel: false
    //       },
    //       function (isConfirm) {
    //          if (isConfirm) {
 
    //             $.ajax({
    //                type: "POST",
    //                url: action,
    //                data: {
    //                   'status': status
    //                },
    //                async: false,
    //                success: function (respone) {
    //                   swal.close();
    //                   if (respone.success == true) {
    //                      obj.find("input").removeAttr('checked');
    //                      if (status == 0) {
    //                         obj.find("input").attr('data-status', 1);
    //                         if (obj.hasClass("btn-success")) {
    //                            obj.removeClass('btn-success');
    //                         }
    //                         if (obj.hasClass("on")) {
    //                            obj.removeClass('on');
    //                         }
    //                         obj.addClass('btn-danger off');
    //                         StatusMessage();
    //                      } else if (status == 1) {
    //                         obj.find("input").attr('data-status', 0);
    //                         if (obj.hasClass("btn-danger")) {
    //                            obj.removeClass('btn-danger');
    //                         }
    //                         if (obj.hasClass("off")) {
    //                            obj.removeClass('off');
    //                         }
    //                         obj.addClass('btn-success on');
    //                         StatusMessage();
    //                      }
 
    //                   } else if (respone.success == false) {
    //                      $.toast({
    //                         heading: '',
    //                         text: 'Oops something went wrong please try again.Please refresh page',
    //                         position: 'top-right',
    //                         loaderBg: '#bb2d3b',
    //                         icon: 'error',
    //                         hideAfter: 3500,
    //                         stack: 6,
    //                      });
 
    //                   }
    //                }
 
    //             });
 
 
    //          }
 
    //          swal.close();
    //       }
    //    );
    // }
 
    // function StatusMessage() {
    //    $.toast({
    //       heading: '',
    //       text: 'Client status changed successfully',
    //       position: 'top-right',
    //       loaderBg: '#ff6849',
    //       icon: 'success',
    //       hideAfter: 3500,
    //       stack: 6,
    //    });
    // }
 });