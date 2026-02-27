export const PaymentFrequency = {

   LoadDataTable:function(){
      
      if ( ! $.fn.DataTable.isDataTable( '#user_payment_frequency_list' ) ) {
         let hide_modal  = '';
         let form_action = 'user_payment_frequency_form_action';
         let dataTable   = '#user_payment_frequency_list';
         if($("#user_payment_frequency").find('.action-button .clear-payment-frequency-filter').length == 0){
            $("#user_payment_frequency").find('.action-button').prepend('<button class="clear-payment-frequency-filter btn btn-danger">Clear filter</button>');
            $('.clear-payment-frequency-filter').hide(); // hide the "clear" button initially
         }
         PaymentFrequency.UserPaymentFrequencyDataTable(dataTable,hide_modal,form_action);
      }
   },

   UserPaymentFrequencyDataTable:function(dataTable,hide_modal,form_action){
      let action      =  $(dataTable).data('action');
      var table       = $(dataTable).DataTable({
      "columnDefs"   : [
                           { "orderable": true, "targets": 0 },
                           { "orderable": false, "targets": '_all' }
                        ],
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
         }
      ],
      orderCellsTop: false,
      fixedHeader: false,
      initComplete: function () {
         var api = this.api();
   
         // For each column
         api
            .columns([1])
            .eq(0)
            .each(function (colIdx) {
               // Set the header cell to contain the input element
               var cell = $(dataTable).find('.filters th').eq(
                  $(api.column(colIdx).header()).index()
               );
               var title = $(cell).text();
               
               $(cell).html('<input type="text" id="'+form_action+'" class="form-control" placeholder="Search ' + title + '" />');
               // On every keypress in this input
               $(dataTable).find(
                     '#'+form_action,
                     $('.filters th').eq($(api.column(colIdx).header()).index())
                  )
                  .off('keyup change')
                  .on('keyup change', function (e) {
                     e.stopPropagation();
                     // Get the search value
                     $(this).attr('title', $(this).val());
                     var regexr = '{filter_search}';
                     var cursorPosition = this.selectionStart;
                     // Search the column for that value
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
   
                     //   $(this)
                     //      .focus()[0]
                     //      .setSelectionRange(cursorPosition, cursorPosition);

                     if (this.value.length > 0) {
                        if(form_action == 'user_employment_type_form_action'){
                           // show the "clear" button if the search filter has a value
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
   },

   LoadPaymentFrequencyModal:function(){
      $( document ).delegate( ".payment-frequency-action-form", "click", function() {
        
         let form     = $(this).data('form');
         let modal    = $(this).data('modal');
         if(form == 'edit-payment-frequency'){
              let action   = $(this).data('action');
              let route    = $(this).data('route');
              PaymentFrequency.editPaymentFrequencyModal(form,modal,action,route);
         }
         else{
              $("#"+modal).modal('show');
              $("#"+modal).find('button[type="submit"]').prop('disabled', false);
         }
      });  
    },
    AddPaymentFrequencyValidation:function(){
      $("#user-payment-frequency-frm").validate({
         rules : {
             name : {
                 required:true
             }
         },
         
         submitHandler: function(form) {
             $(form).find('button[type="submit"]').prop('disabled', true);
 
             let action      =  $("#user-payment-frequency-frm").attr('action');
             let hide_modal  =  '#add-user-payment-frequency-modal';
             $.ajax({
                 type: "POST",
                 url: action,
                 data: new FormData(form),
                 contentType: false, 
                 processData: false,
                 success: function(response) {
                     $("#server_error").empty();
                     if (response.success == true) {
                        PaymentFrequency.ResponseMessage(response.message,true);
                         $("#user_payment_frequency_list").dataTable().fnDestroy();
                         PaymentFrequency.UserPaymentFrequencyDataTable("#user_payment_frequency_list",hide_modal,'add');
                     }
                     else if(response.success == false) {
                        PaymentFrequency.ResponseMessage(response.message,false);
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
    },
    editPaymentFrequencyModal:function(form,modal,action,update_route){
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
              $("#edit_frequency").val(response.value.name);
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
  },
  UpdatePaymentFrequencyValidation:function(){
   $("#edit-user-payment-frequency-frm").validate({
      rules : {
          name : {
              required:true
          }
      },
      
      submitHandler: function(form) {
          $(form).find('button[type="submit"]').prop('disabled', true);
          let action      =  $("#edit-user-payment-frequency-frm").attr('action');
          let hide_modal  =  '#edit-user-payment-frequency-modal';
          $.ajax({
              type: "POST",
              url: action,
              data: new FormData(form),
              contentType: false, 
              processData: false,
              success: function(response) {
                  $("#server_error").empty();
                  if (response.success == true) {
                     PaymentFrequency.ResponseMessage(response.message,true);
                      $("#user_payment_frequency_list").dataTable().fnDestroy();
                      PaymentFrequency.UserPaymentFrequencyDataTable("#user_payment_frequency_list",hide_modal,'add');
                  }
                  else if(response.success == false) {
                     PaymentFrequency.ResponseMessage(response.message,false);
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
 },
 DeletePaymentFrequency:function(){
   $( document ).delegate( ".delete-user-payment-frequency", "click", function() {
      let obj            = $(this);
      let action         = obj.attr('data-action');
      let confirm_msg    = 'Are you sure delete this frequency?';
      PaymentFrequency.ConfirmBox(action,confirm_msg);
   });
  },
  ConfirmBox:function(action,message) {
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
                       $("#user_payment_frequency_list").dataTable().fnDestroy();
                       PaymentFrequency.UserPaymentFrequencyDataTable("#user_payment_frequency_list");
                       PaymentFrequency.ResponseMessage(response.message,true);
                       swal.close();
                  }else if (response.success == false) {
                        PaymentFrequency.ResponseMessage(response.message,false);
                        swal.close();
                  }
               }
            });
         }
         swal.close();
      }
   );
},
   ResponseMessage:function(message,type){
   $.toast({
      heading: '',
      text: message,
      position: 'top-right',
      loaderBg: (type == true) ? "#ff6849" : "#bb2d3b",
      icon: (type == true) ? "success" : "error",
      hideAfter: 3500,
      stack: 6,
   });
   },
   ClearFilter:function(){
      $(document).on('click', '.clear-payment-frequency-filter', function() {
         let hide_modal  = '';
         let form_action = 'user_payment_frequency_form_action';
         let datatable   = '#user_payment_frequency_list';
         $("#"+form_action).val('');
         $(datatable).dataTable().fnDestroy();
         PaymentFrequency.UserPaymentFrequencyDataTable(datatable,hide_modal,form_action);
         $('.clear-payment-frequency-filter').hide(); // hide the "clear" button after clearing the search filter
       });
   }

};