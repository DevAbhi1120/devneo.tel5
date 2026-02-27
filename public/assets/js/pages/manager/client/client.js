$(document).ready(function () {
    $.ajaxSetup({
       headers: {
          'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
       }
    });
 
    if (!$.fn.DataTable.isDataTable('#client_list_table')) {
       $('#client_list_table').dataTable({        
          "oLanguage": {
             "sEmptyTable": "No Client Found!"
          },
          responsive: true,
          rowReorder: {
             selector: 'td:nth-child(2)'
          },
          dom: 'Bfrtip',
          buttons: [
              {
                  extend: 'excelHtml5',
                  title: 'Client List'
              },
              {
                  extend: 'pdfHtml5',
                  title: 'Client List'
              }
          ] 
       });
    }
 
    $('.textarea').wysihtml5();
    $('.action-tooltip').tooltip()

    if ($(document).find('section.content.edit').length > 0) {
       $('#client_logo').dropify({
          messages: {
             'default': 'Update Logo',
             'remove': 'Remove',
          },
       });
    } else {
       $('#client_logo').dropify({
          messages: {
             'default': 'Add Logo',
             'remove': 'Remove',
          },
       });
    }
 
    var logo_format = ['png', 'jpeg', 'jpg'];
 
    $("form[name='client-add']").validate({
       ignore: "[contenteditable='true'].fr-element.fr-view",
       rules: {
          client_name: {
             required: true
          },
          client_abn: {
             required: true,
             maxlength: 11,
             minlength: 11,
             number: true
          },
          client_phone: {
             required: true,
             maxlength: 9,
             minlength: 9,
             number: true
          },
          client_representative: {
             required: true
          },
          client_rep_email: {
             required: true,
             email: true
          },
          client_account_email: {
             required: true,
             email: true
          },
          client_terms: {
             required: true
          },
          client_address: {
             required: true
          },
          client_logo: {
             required: true,
             extension: logo_format.join('|')
          },
       },
       messages: {
          client_name: {
             required: "Please enter client name"
          },
          client_abn: {
             required: "Please enter client ABN number",
          },
          client_phone: {
             required: "Please enter client phone",
             minlength: "Phone number should have a minimum of 9 digits",
             maxlength: "Phone number should have a maximum of 9 digits"
          },
          client_representative: {
             required: "Please enter client representative"
          },
          client_rep_email: {
             required: "Please enter client rep email address"
          },
          client_account_email: {
             required: "Please enter client account email address"
          },
          client_terms: {
             required: "Please enter client terms"
          },
          client_address: {
             required: "Please enter client address"
          },
          client_logo: {
             required: "Please upload logo",
             extension: "Only png,jpg format is allowed."
          }
       },
 
    });
 
 
    $("form[name='client-edit']").validate({
       ignore: "[contenteditable='true'].fr-element.fr-view",
       rules: {
          client_name: {
             required: true
          },
          client_abn: {
             required: true,
             maxlength: 11,
             minlength: 11,
             number: true
          },
          client_phone: {
             required: true,
             maxlength: 9,
             minlength: 9,
             number: true
          },
          client_representative: {
             required: true
          },
          client_rep_email: {
             required: true,
             email: true
          },
          client_account_email: {
             required: true,
             email: true
          },
          client_terms: {
             required: true
          },
          client_address: {
             required: true
          },
          client_logo: {
             extension: logo_format.join('|')
          },
       },
       messages: {
          client_name: {
             required: "Please enter client name"
          },
          client_abn: {
             required: "Please enter client ABN number",
          },
          client_phone: {
             required: "Please enter client phone",
             minlength: "Phone number should have a minimum of 9 digits",
             maxlength: "Phone number should have a maximum of 9 digits"
          },
          client_representative: {
             required: "Please enter client representative"
          },
          client_rep_email: {
             required: "Please enter client rep email address"
          },
          client_account_email: {
             required: "Please enter client account email address"
          },
          client_terms: {
             required: "Please enter client terms"
          },
          client_address: {
             required: "Please enter client address"
          },
          client_logo: {
             extension: "Only png,jpg format is allowed."
          }
       },
 
    });
 
    $(document).delegate(".switch", "click", function () {
       var obj = $(this);
       var status = obj.find("input").attr('data-status');
       var action = obj.find("input").attr('data-action');
       ConfirmBox(obj, status, action);
    });
 
 
    function ConfirmBox(obj, status, action) {
       swal({
             title: "Are you sure change client status?",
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
                   type: "POST",
                   url: action,
                   data: {
                      'status': status
                   },
                   async: false,
                   success: function (respone) {
                      swal.close();
                      if (respone.success == true) {
                         obj.find("input").removeAttr('checked');
                         if (status == 0) {
                            obj.find("input").attr('data-status', 1);
                            if (obj.hasClass("btn-success")) {
                               obj.removeClass('btn-success');
                            }
                            if (obj.hasClass("on")) {
                               obj.removeClass('on');
                            }
                            obj.addClass('btn-danger off');
                            StatusMessage();
                         } else if (status == 1) {
                            obj.find("input").attr('data-status', 0);
                            if (obj.hasClass("btn-danger")) {
                               obj.removeClass('btn-danger');
                            }
                            if (obj.hasClass("off")) {
                               obj.removeClass('off');
                            }
                            obj.addClass('btn-success on');
                            StatusMessage();
                         }
 
                      } else if (respone.success == false) {
                         $.toast({
                            heading: '',
                            text: 'Oops something went wrong please try again.Please refresh page',
                            position: 'top-right',
                            loaderBg: '#bb2d3b',
                            icon: 'error',
                            hideAfter: 3500,
                            stack: 6,
                         });
 
                      }
                   }
 
                });
 
 
             }
 
             swal.close();
          }
       );
    }
 
    function StatusMessage() {
       $.toast({
          heading: '',
          text: 'Client status changed successfully',
          position: 'top-right',
          loaderBg: '#ff6849',
          icon: 'success',
          hideAfter: 3500,
          stack: 6,
       });
    }
 });