import { ProjectConfiguration } from './project_configuration.js';

import { ProjectMultiStep } from './project_multi_step.js';

import { ProjectManage } from './manage_project.js';

import { ClaimPaymentSummary } from './claim_payment_summary.js';

import { ProjectVariation } from './project_variation.js';

import { ProjectEot } from './project_eot.js';

import { ProjectPlant } from './project_plant.js';

import { ProjectRegionConfiguration } from './project_region_configuration.js';

import { ClaimProgressSchedule } from './claim_progress_schedule.js';

import { ProjectInvoice } from './project_invoice.js';

import { MyProjectRegister } from './my_project_register.js';

$(document).ready(function () {

    $.ajaxSetup({

       headers: {

          'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')

       }

    });

     ProjectConfiguration.LoadDataTable('code_category_list');

     ProjectConfiguration.ModalCodeCategory('insert','add-code-category-modal');

     ProjectConfiguration.ModalCodeCategory('edit','edit-code-category-modal');

     ProjectConfiguration.CodeCategoryValidation('code_category_list','insert_category');

     ProjectConfiguration.CodeCategoryValidation('code_category_list','update_category');

     ProjectConfiguration.DeleteCodeCategory('code_category_list');

     ProjectConfiguration.ClearFilterCodeCategory('code_category_list');

     ProjectConfiguration.ModalPlantType('insert','plant-type-modal');

     ProjectConfiguration.ModalPlantType('edit','edit-plant-type-modal');

     ProjectConfiguration.PlantTypeValidation('edit','plant_type_list');

     ProjectConfiguration.PlantTypeValidation('insert','plant_type_list');

     ProjectConfiguration.DeletePlantType('plant_type_list');

     ProjectConfiguration.PlantTypeInitializeDataTable();

     ProjectConfiguration.ClearFilterPlantType('plant_type_list');

     ProjectConfiguration.PlantCapacityInitializeDataTable();

     ProjectConfiguration.ClearFilterPlantCapacity('plant_capacity_list');

     ProjectConfiguration.ModalPlantCapacity('insert','plant-capacity-modal');

     ProjectConfiguration.ModalPlantCapacity('edit','edit-plant-capacity-modal');

     ProjectConfiguration.PlantCapacityValidation('insert','plant_capacity_list');

     ProjectConfiguration.PlantCapacityValidation('edit','plant_capacity_list');

     ProjectConfiguration.DeletePlantCapacity('plant_capacity_list');

     ProjectRegionConfiguration.ModalProjectRegion('insert','add-project-region-modal');

     ProjectRegionConfiguration.ModalProjectRegion('edit','edit-project-region-modal');

     ProjectRegionConfiguration.ProjectRegionValidation('edit','project_region_list');

     ProjectRegionConfiguration.ProjectRegionValidation('insert','project_region_list');

     ProjectRegionConfiguration.ProjectRegionInitializeDataTable();

     ProjectRegionConfiguration.ClearFilterProjectRegion('project_region_list');

     ProjectRegionConfiguration.DeleteProjectRegion('project_region_list');

     ProjectMultiStep.InitiationStepForm();

     ProjectMultiStep.LoadProjectMultiStepDataTable('project_materials');

     ProjectMultiStep.LoadProjectMultiStepDataTable('project_plant');

     ProjectMultiStep.LoadProjectMultiStepDataTable('project_labour');

     ProjectManage.loadProjectDataTable();

     ClaimPaymentSummary.ClaimPaymentSummaryValidation();

     ClaimPaymentSummary.InitializeDataTable();

     ClaimPaymentSummary.PaymentFilter();

      ProjectVariation.MultiStepForm();

      ProjectVariation.AddMoreVariation();

      ProjectVariation.InitializeDataTable();

      ProjectVariation.VariationFilter();

      ProjectEot.EOTMultiStepForm();

      ProjectEot.EOTInitializeDataTable();

      ProjectEot.EotFilter();

      ProjectPlant.PlantValidation();

      ProjectPlant.InitializeDataTable();

      ProjectPlant.DeletePlantAttachment();
      
      ProjectPlant.PlantFilter();

      $('.action-tooltip').tooltip();

      ProjectInvoice.InitializeDataTable();

      ProjectInvoice.InvoiceDate();

      ProjectInvoice.AddMoreInvoiceQty();

      ProjectInvoice.InvoiceCalculation();

      ProjectInvoice.InvoiceMultiAddEditFormValidation();

      ProjectInvoice.PaymentTermOnchange();

      ProjectInvoice.AddMoreJobDetail();

      ProjectInvoice.InvoiceFilter();
      
      ProjectInvoice.JobCostFilter();

      ClaimProgressSchedule.ClaimProgressScheduleValidation();

      ClaimProgressSchedule.ClaimProgressScheduleFilter();

      MyProjectRegister.InitializeDataTable();

      MyProjectRegister.onChangeJccProject();

  document.addEventListener('DOMContentLoaded', function() {
          var lumpSum = document.getElementById('lump_sum');
          var scheduleOfRate = document.getElementById('schedule_of_rate');
          
          if (lumpSum) {
              lumpSum.addEventListener('change', function() {
                  if (this.checked) {
                      scheduleOfRate.checked = false;
                  }
              });
          }

          if (scheduleOfRate) {
              scheduleOfRate.addEventListener('change', function() {
                  if (this.checked) {
                      lumpSum.checked = false;
                  }
              });
          }
      });

  $(document).ready(function() {
    $('#categorySelect, #edit_material_category').on('change', function(event) {
        var categoryId = $(this).val();
        var targetId = event.target.id;
        if(targetId == 'categorySelect') {
            $('#product_name').hide();
        } else {
            $('#edit_product_name').hide();
        }
        $.ajax({
            url: getProductUrl,
            method: 'POST',
            data: { categoryId: categoryId },
            success: function(data) {
                if (targetId == 'categorySelect') {
                $('#productSelect').empty();
                } else {
                    $('#edit_material_item').empty();
                }
                if (data.length > 0) {
                    $.each(data, function(index, product) {
                        if(targetId == 'categorySelect') {
                            $('#productSelect').append($('<option>', {
                                value: product.id,
                                text: product.name
                            }));
                        } else {
                            $('#edit_material_item').append($('<option>', {
                                value: product.id,
                                text: product.name
                            }));
                        }
                        
                    });
                    if(targetId == 'categorySelect') {
                            // Add the additional option at the end
                        $('#productSelect').append($('<option>', {
                            value: 'other',
                            text: 'Other'
                        }));    
                    } else {
                        $('#edit_material_item').append($('<option>', {
                            value: 'other',
                            text: 'Other'
                        }));    
                    }
                    
                } else {
                    if(targetId == 'categorySelect') {
                        $('#productSelect').append($('<option>', {
                            value: '',
                            text: 'No products available'
                        }));
                    }else {
                        $('#edit_material_item').append($('<option>', {
                            value: '',
                            text: 'No products available'
                        }));
                    }
                }
            },
            error: function(xhr, textStatus, errorThrown) {
                console.error('Error: ' + errorThrown);
            }
        });
    });

    $('#productSelect, #edit_material_item').on('change', function() {

        var productValue = $(this).val();
        if (productValue == 'other') {
            $('#product_name').show();
            $('#edit_product_name').show();
        } else {
            $('#product_name').hide();
            $('#edit_product_name').hide();
        }
    });

});

   $(document).ready(function() {

      var bankValue = $('input[name="bank_guarantee_required"]:checked').val();
      var cashValue = $('input[name="cash_retentions_required"]:checked').val();

      bank_guarantee(bankValue);
      cashRetention(cashValue);

        // Attach change event listener to the radio buttons
        $('input[name="bank_guarantee_required"]').change(function() {
            if ($(this).is(':checked')) {
               var bank_value=$(this).val();
                bank_guarantee(bank_value)
            }
        });


        $('input[name="cash_retentions_required"]').change(function() {
            if ($(this).is(':checked')) {
               var cash_value=$(this).val();
               cashRetention(cash_value)
            }
        });

        function bank_guarantee(bank_value){
            if(bank_value == 1){
                  $('.practical_completion').show();
                  $('.final_completion').show();
             }else{
                  $('.practical_completion').hide();
                  $('.final_completion').hide();
             }
        }

        function cashRetention(cash_value){
            if(cash_value == 1){
                     $('.cash_final_completion').show();
                     $('.cash_practical_completion').show();
             }else{
                  $('.cash_final_completion').hide();
                  $('.cash_practical_completion').hide();
             }
        }


   });

   $( document ).delegate( "#client_id", "change", function() {

      let client_id  = $(this).val();

      let client_url = $(this).data('url');

      if(client_id !== null && client_id !== undefined){

         $.ajax({

            type: "get",

            url: client_url,

            data: {'client_id':client_id},

            dataType: "json",

            async:false,

            success: function(response) {

              if(response.success == true){

                  $("#client_representative").val(response.client.client_representative);

                  $("#client_rep_email").val(response.client.client_rep_email);

               }

               if(response.success == false){

                  $("#client_id-error").empty();

                  $("#client_id-error").html(response.message);

               }

            },error: function (err) {

               $("#client_id-error").empty();

               $("#client_id-error").html(response.message);

            }

        });

      }

    });

    $( document ).delegate( ".add-client", "click", function(event) {

        event.preventDefault();

        $("#add-client-modal").modal('show');

        $('#client_logo').dropify({

            messages: {

               'default': 'Add Logo',

               'remove': 'Remove',

            },

         });

    });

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

          // client_logo: {

          //    required: true,

          //    extension: logo_format.join('|')

          // },

       },

       messages: {

          client_name: {

             required: "Please enter client name"

          },

          client_abn: {

             required: "Please enter client ABN number",

          },

          client_phone: {

             required: "Please enter client phone"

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

          // client_logo: {

          //    required: "Please upload logo",

          //    extension: "Only png,jpg format is allowed."

          // }

       },

       submitHandler: function(form) {

        var action = $("#client-add").attr('action');

            $.ajax({

                type: "POST",

                url: action,

                data: new FormData(form),

                contentType: false,

                processData: false,

                success: function(response) {

                    $("#server_error").hide();

                    $("#server_error").empty();

                    if (response.success == true) {

                        $('#add-client-modal').modal('hide');

                        $('#client_id option:selected').removeAttr('selected');

                        $('#client_id').append('<option value="'+response.client.id+'" selected="selected">'+response.client.client_name+'</option>');

                        $("#client_representative").val(response.client.client_representative);

                        $("#client_rep_email").val(response.client.client_rep_email);

                        form.reset();

                        $(".dropify-clear").trigger("click");

                        StatusMessage(response.message);

                    }else if(response.success == false) {

                        $("#server_error").show();

                        ("#server_error").html('<p>'+response.message+'</p>')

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

            return false;

        },

    });

    $( document ).delegate( ".add_new_contract_type", "click", function() {

       $("#add-contract-type-modal").modal('show');

       $("#contract-type-form").find('button[type="submit"]').prop('disabled',false);

    });



    $( document ).delegate( ".edit-contract", "click", function() {

         let contract   = $(this).data('contract');

         let modal      = $("#edit-contract-type-modal");

         $("#edit_contract_type_name").val(contract.value);

         modal.modal('show');

         modal.find('button[type="submit"]').prop('disabled',false);

         modal.find(".modal-footer").attr('id',contract.id);

         modal.find("input[name='action_type']").remove();

         modal.find("input[name='action_edit']").remove();

         modal.find("input[name='contract_id']").remove();

   });



   $( document ).delegate( ".delete-contract", "click", function() {

      let obj            = $(this);

      let id             = obj.attr('data-id');

      let action         = obj.attr('data-action');

      let confirm_msg    = 'Are you sure delete this contract type?';

      let row_id         = 'edit_'+id;



      ConfirmBox(obj,id,action,confirm_msg,row_id);

   });



   $("form[name='contract-type-form']").validate({

      ignore: ":hidden",

      rules: {

         "project[contract_type_name]": {

            required: true,

         },

      },

      messages: {

         "project[contract_type_name]":{

             required:"Please enter contract type name"

         }

      },

      submitHandler: function(form) {

         var action        = $("#contract-type-form").attr('action');

         let delete_action = $(form).find(".modal-footer button[type='submit']").data('delaction');

         $(form).find('button[type="submit"]').prop('disabled',true);

         $(form).find("input[name='action_type']").remove();

         $(form).append('<input type="hidden" name="action_type" value="contract">');

         $.ajax({

            type: "POST",

            url: action,

            data: new FormData(form),

            contentType: false,

            processData: false,

            success: function(response) {

               if (response.success == true) {

                     $("#add-contract-type-modal").modal('hide');

                     form.reset();

                     if($("#contract_list").find('#empty_row').length > 0){

                        $("#contract_list").find('#empty_row').remove();

                     }



                     let tableBody  = $("#contract_type_list tbody");

                     let newRow     = $("<tr id='edit_"+response.value.id+"'>");

                     let tlength    = $("#contract_type_list tbody tr").length;

                     tlength        = parseInt(tlength)+1;

                     newRow.append("<td>"+tlength+"</td>");

                     newRow.append("<td>"+response.value.value+"</td>");

                     newRow.append("<td> <a href='javascript:void(0)' data-contract='"+JSON.stringify(response.value)+"' data-toggle='tooltip' data-placement='top' title='Edit Contract Type' class='action-tooltip edit-contract'><i class='fa fa-pencil'></i></a><a href='javascript:void(0)' data-toggle='tooltip' data-placement='top' data-id='"+response.value.id+"' data-action='"+delete_action+"' title='Delete Contract Type' class='action-tooltip delete-contract'><i class='fa fa-trash'></i></a></td>");

                     tableBody.append(newRow);



                     $('.action-tooltip').tooltip();



                     ResponseMessage(response.message,response.success);

               }else if(response.success == false) {

                     ResponseMessage(response.message,response.success);

               }

            },error: function (err) {

               if (err.status == 422) { // when status code is 422, it's a validation issue

                     $.each(err.responseJSON.errors, function (i, error) {

                  
                        var el = $(document).find('[name="project[contract_type_name]"]');

                        el.next('span').remove();

                        el.after($('<span style="color: red;">'+error[0]+'</span>'));

                     });

               }

            }

         });

         return false;

      },

   });



   let c_id = '';

   $("form[name='edit-contract-type-form']").validate({

      ignore: ":hidden",

      rules: {

         "project[contract_type_name]": {

            required: true,

         },

      },

      messages: {

         "project[contract_type_name]":{

             required:"Please enter contract type name"

         }

      },

      submitHandler: function(form) {

            let contract_id = $(form).find(".modal-footer").attr('id');

            let action      = $("#contract-type-form").attr('action');

            $(form).find('button[type="submit"]').prop('disabled',true);



            $("#edit-contract-type-form").append('<input type="hidden" name="action_type" value="contract">');

            $("#edit-contract-type-form").append('<input type="hidden" name="action_edit" value="edit">');

            $("#edit-contract-type-form").append('<input type="hidden" name="contract_id" value="'+contract_id+'">');



         $.ajax({

            type: "POST",

            url: action,

            data: new FormData(form),

            contentType: false,

            processData: false,

            success: function(response) {



               if (response.success == true) {

                     $("#edit-contract-type-modal").modal('hide');



                     let tableBody  = $("#contract_type_list tbody #edit_"+contract_id);

                     tableBody.find('td:nth-child(2)').text(response.value.value);

                     tableBody.find('td:nth-child(3) a:nth-child(1)').removeAttr('contract');



                     tableBody.find('td:nth-child(3) a:nth-child(1)').data('contract',response.value);

                     $('.action-tooltip').tooltip();

                     ResponseMessage(response.message,response.success);

               }else if(response.success == false) {

                     ResponseMessage(response.message,response.success);

               }

            },error: function (err) {

               if (err.status == 422) { // when status code is 422, it's a validation issue

                     $.each(err.responseJSON.errors, function (i, error) {



                        var el = $(document).find('[name="project[contract_type_name]"]');

                        el.next('span').remove();

                        el.after($('<span style="color: red;">'+error[0]+'</span>'));

                     });

               }

            }

         });

         return false;

      },

   });



   /** Payment Term */

      $( document ).delegate( ".add_new_payment_term", "click", function() {

         $("#add-payment-term-modal").modal('show');

         $("#payment-term-form").find('button[type="submit"]').prop('disabled',false);

      });

      $( document ).delegate( ".edit-payment-term", "click", function() {

            let term =  $(this).data('term');

            if (typeof term == 'object') {
                term = term.value;
            }

            let term_id =  $(this).data('id');

            $("#edit_payment_term_day").next('span').remove();

            let modal =  $("#edit-payment-term-modal");

            let payment_term_day =  term;

            let value;

            let dataType = $.type(payment_term_day);

            if(dataType == 'string'){

               if (payment_term_day.indexOf("EOM") >= 0) {

                  value = payment_term_day.split('EOM');

                  if(value[0]){

                     value = $.trim(value[0]);

                     $("input[name='project[payment_eom]']").prop('checked',true);

                  }else{

                     $("input[name='project[payment_eom]']").prop('checked',false);

                  }

               }

            }

            else{

               value = payment_term_day;

               $("input[name='project[payment_eom]']").prop('checked',false);

            }

            $("#edit_payment_term_day").val(value);

            if($("#payment_term_id").length > 0){

               $("#payment_term_id").val(term_id);

            }

            modal.modal('show');

            modal.find('button[type="submit"]').prop('disabled',false);

            modal.find(".modal-footer button[type='submit']").attr('data-id',term_id);

      });

      $( document ).delegate( ".delete-payment-term", "click", function() {

         let obj            = $(this);

         let id             = obj.attr('data-id');

         let action         = obj.attr('data-action');

         let confirm_msg    = 'Are you sure delete this payment term?';

         let row_id         = 'edit_term_'+id;

         ConfirmBox(obj,id,action,confirm_msg,row_id);

      });



     $.validator.addMethod("notOnlyZero", function (value, element, param) {

         return this.optional(element) || parseInt(value) > 0;

     });

      $("form[name='payment-term-form']").validate({

         ignore: ":hidden",

         rules: {

            "project[payment_term_day]": {

               required: true,

               number: true,

               notOnlyZero:true

            },

         },

         messages: {

            "project[payment_term_day]":{

                required:"Please enter payment term day",

                notOnlyZero:'Please enter a valid number between 1 and 31. Day 0 is not a valid day in the Gregorian calendar.'

            }

         },

         submitHandler: function(form) {

            var action        = $("#payment-term-form").attr('action');

            $("#payment-term-form").find('button[type="submit"]').prop('disabled',true);

            let delete_action = $(form).find(".modal-footer button[type='submit']").data('delaction');

            $(form).find("input[name='action_type']").remove();

            $(form).append('<input type="hidden" name="action_type" id="action_type" value="payment_term">');

            $.ajax({

               type: "POST",

               url: action,

               data: new FormData(form),

               contentType: false,

               processData: false,

               success: function(response) {

                  if (response.success == true) {

                        $("#add-payment-term-modal").modal('hide');

                        form.reset();

                        if($("#term_list").find('#empty_row').length > 0){

                           $("#term_list").find('#empty_row').remove();

                        }

                        let tableBody  = $("#payment_term_list tbody");

                        let newRow     = $("<tr id='edit_term_"+response.value.id+"'>");

                        let tlength    = $("#payment_term_list tbody tr").length;

                        tlength        = parseInt(tlength)+1;

                        newRow.append("<td>"+tlength+"</td>");

                        newRow.append("<td>"+response.value.value+"</td>");

                        newRow.append("<td> <a href='javascript:void(0)' data-term='"+JSON.stringify(response.value)+"' data-toggle='tooltip' data-placement='top' title='Edit Payment Term' class='action-tooltip edit-payment-term'><i class='fa fa-pencil'></i></a><a href='javascript:void(0)' data-toggle='tooltip' data-placement='top' data-id='"+response.value.id+"' data-action='"+delete_action+"' title='Delete Payment Term' class='action-tooltip delete-payment-term'><i class='fa fa-trash'></i></a></td>");

                        tableBody.append(newRow);



                        $('.action-tooltip').tooltip();



                        ResponseMessage(response.message,response.success);

                  }else if(response.success == false) {

                        ResponseMessage(response.message,response.success);

                  }

               },error: function (err) {

                  if (err.status == 422) { // when status code is 422, it's a validation issue



                        $.each(err.responseJSON.errors, function (i, error) {

                           var el = $(document).find('[name="project[payment_term_day]"]');

                           el.next('span').remove();

                           el.after($('<span style="color: red;">'+error[0]+'</span>'));

                        });

                  }

               }

            });

            return false;

         },

      });



      $("form[name='edit-payment-term-form']").validate({

         ignore: ":hidden",

         rules: {

            "project[payment_term_day]": {

               required: true,

               number: true,

               notOnlyZero:true

            },

         },

         messages: {

            "project[payment_term_day]":{

               required:"Please enter payment term day",

               notOnlyZero:'Please enter a valid number between 1 and 31. Day 0 is not a valid day in the Gregorian calendar.'

            }

         },

         submitHandler: function(form) {

            let term = $(form).find(".modal-footer button[type='submit']").data('id');

            $(form).find('button[type="submit"]').prop('disabled',true);

            var action = $("#edit-payment-term-form").attr('action');

            $(form).find("input[name='action_type']").remove();

            $(form).find("input[name='action_edit']").remove();

            $(form).find("input[name='payment_term_id']").remove();



            $(form).append('<input type="hidden" name="action_type" value="payment_term">');

            $(form).append('<input type="hidden" name="action_edit" value="edit">');

            $(form).append('<input type="hidden" name="payment_term_id" value="'+term+'">');



            $.ajax({

               type: "POST",

               url: action,

               data: new FormData(form),

               contentType: false,

               processData: false,

               success: function(response) {



                  if (response.success == true) {

                        $("#edit-payment-term-modal").modal('hide');



                        let tableBody  = $("#payment_term_list tbody #edit_term_"+term);

                        tableBody.find('td:nth-child(2)').text(response.value.value);

                        tableBody.find('td:nth-child(3) a:nth-child(1)').removeAttr('term');



                        tableBody.find('td:nth-child(3) a:nth-child(1)').data('term',response.value);

                        $('.action-tooltip').tooltip();

                        ResponseMessage(response.message,response.success);

                  }else if(response.success == false) {

                        ResponseMessage(response.message,response.success);

                  }

               },error: function (err) {

                  if (err.status == 422) { // when status code is 422, it's a validation issue

                        $.each(err.responseJSON.errors, function (i, error) {



                           var el = $(document).find('[name="project[payment_term_day]"]');

                           el.next('span').remove();

                           el.after($('<span style="color: red;">'+error[0]+'</span>'));

                        });

                  }

               }

            });

            return false;

         },

      });



   /** Project configuration  */





   $( document ).delegate( ".project-number-save ,.project-prefix-save", "click", function() {

      $("form[name='add-configuration']").submit();



   });



    $("form[name='add-configuration']").validate({

        ignore: ":hidden",

        rules: {

            "project[project_number_start]": {

                required: {

                  depends: function(element) {

                     if($("#project_number_configuration").hasClass('active') == true){

                        return true;

                     }

                  }

                }

              },

            "project[project_number_prefix]": {

               required: {

                  depends: function(element) {

                     if($("#project_prefix").hasClass('active') == true){

                        return true;

                     }

                  }

                }

            },

         },

         messages: {

            "project[project_number_start]":{

                required:"Please enter project number start"

            },

            "project[project_number_prefix]":{

                required:"Please enter project number prefix"

            }

         },

         submitHandler: function(form) {

            var action = $("#add-configuration").attr('action');



                $.ajax({

                    type: "POST",

                    url: action,

                    data: new FormData(form),

                    contentType: false,

                    processData: false,

                    success: function(response) {

                        if (response.success == true) {

                            ResponseMessage(response.message,response.success);

                        }else if(response.success == false) {

                            ResponseMessage(response.message,response.success);

                        }

                    },error: function (err) {

                        if (err.status == 422) { // when status code is 422, it's a validation issue

                            $.each(err.responseJSON.errors, function (i, error) {

                              let name = i.split('.');

                              if (typeof name[1] !== 'undefined') {

                                 var el = $(document).find('[name="project['+name[1]+']"]');

                                 el.next('span').remove();

                                 el.after($('<span style="color: red;">'+error[0]+'</span>'));

                              }

                            });

                        }

                    }

                });

                return false;

         },

    });





     /*** For contract commencement date and completion date field */

     var commencement_date  = $('.commencement_date');

     var completion_date    = $('.completion_date');

     commencement_date.flatpickr({

     dateFormat: "d-m-Y",

     minDate: "today",

         onChange: function(commencement_date, dateStr, instance) {

          completion_date.flatpickr({

                 dateFormat: "d-m-Y",

                 enableTime: false,

                 minDate: new Date(commencement_date).fp_incr(1), // add 1 day

             });

             completion_date.val('');

             completion_date.removeAttr('disabled');

         }

     });



       if ($('.edit_commencement_date').length > 0) {
        var commencementDateVal = $(".edit_commencement_date").val();
        var commencementDate = new Date(commencementDateVal);

        if (!isNaN(commencementDate)) {
            // If the commencement date is valid, initialize flatpickr with minDate
            completion_date.flatpickr({
                dateFormat: "d-m-Y",
                minDate: commencementDate.fp_incr(1)
            });
        } else {
            // If the commencement date is invalid, initialize flatpickr without minDate
            //console.error("Invalid commencement date:", commencementDateVal);
            completion_date.flatpickr({});
        }
    } else {
        // If the .edit_commencement_date element doesn't exist, initialize flatpickr without minDate
        completion_date.flatpickr({});
    }





 /***  For contract commencement date and completion date field */



});











function ConfirmBox(obj,id,action,message,row_id) {

   let dataTable = obj.parent().parent().parent().parent().attr('id');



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

                  'id': id

               },

               async: false,

               success: function (response) {

                  swal.close();

                  if (response.success == true) {

                     $("#"+row_id).remove();

                     $('#'+dataTable+' tbody tr').each(function(index, row) {

                     $(row).find('td:first').text(index + 1);

                     });

                     StatusMessage(response.message);

                  } else if (response.success == false) {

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



function StatusMessage(message) {

    $.toast({

       heading: '',

       text: message,

       position: 'top-right',

       loaderBg: '#ff6849',

       icon: 'success',

       hideAfter: 3500,

       stack: 6,

    });

 }



 function ResponseMessage(message,type) {

   message = message.charAt(0).toUpperCase() + message.slice(1);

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

$('.region_select').on('change', function() 
{
   var regionValue = $(this).val();
   if (regionValue == 6) {
       $('#region_name').show();
       $('#edit_region_name').show();
   } else {
       $('#region_name').hide();
       $('#edit_region_name').hide();
   }
});

   $(document).ready(function () {
      function fetchLabourList(query = '') {
         $.ajax({
            url: projectLabourSearchURL,
            type: 'GET',
            data: { search: query },
            success: function (data) {
               $('#project_labour tbody').html(data);
            },
         });
      }

      // Initial load
      fetchLabourList();

      $('#labour_search').on('keyup', function () {
         let query = $(this).val();
         fetchLabourList(query);
      });
   });

   $(document).ready(function () {
      function fetchMaterialList(query = '') {
         $.ajax({
            url: projectMaterialSearchURL,
            type: 'GET',
            data: { search: query },
            success: function (data) {
               $('#project_materials tbody').html(data);
            },
         });
      }

      // Initial load
      fetchMaterialList();

      $('#material_search').on('keyup', function () {
         let query = $(this).val();
         fetchMaterialList(query);
      });
   });

   $(document).on('change', '.project-status', function() {
      let projectId = $(this).data('id');
      let newStatus = $(this).val();

      $.ajax({
         url: updateProductStatusURL,
         type: "POST",
         data: {
               id: projectId,
               status: newStatus
         },
         success: function(response) {
               if (response.success) {
                  toastr.success(response.message);
               } else {
                  toastr.error(response.message);
               }
         },
         error: function(xhr) {
               toastr.error("Something went wrong. Try again.");
         }
      });
   });