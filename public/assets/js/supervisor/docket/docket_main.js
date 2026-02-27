export const docket = {
   DocketValidation:function(form_name){
      //$("#docket_date").flatpickr({dateFormat:'d-m-Y'});
      //$("#submitted_date").flatpickr({dateFormat:'d-m-Y',defaultDate: new Date(),});
      $("#docket_date").flatpickr({dateFormat:'d-m-Y',maxDate:"today",defaultDate: "today"});
    //   $("#submitted_date").flatpickr({dateFormat:'d-m-Y',minDate:"today",defaultDate: "today"});
        let existingDate = $("#submitted_date").val(); 
        if (!existingDate) {
            const today = new Date();
            const dd = String(today.getDate()).padStart(2, '0');
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const yyyy = today.getFullYear();
            existingDate = `${dd}-${mm}-${yyyy}`;
            $("#submitted_date").val(existingDate); 
        }

        $("#submitted_date").flatpickr({
            dateFormat: "d-m-Y",
            defaultDate: existingDate,
            minDate: existingDate,
            maxDate: existingDate,
            allowInput: false,
            clickOpens: false
        });
      $("#docket_date_edit").flatpickr({dateFormat:'d-m-Y',minDate:"today"});
      $("#submitted_date_edit").flatpickr({dateFormat:'d-m-Y',minDate:"today"});

      $(document).ready(function(){
         $('.dropify').dropify();
      });

       // Read hidden field values
       let hasDocketFile = $('#has_docket_file').val() === "1";
       let hasESignature = $('#has_e_signature').val() === "1";
      

      $.validator.addMethod("multiFileRequired", function(value, element) {
         return element.files.length > 0;
      }, "Please upload at least one docket file.");

      // Setup validation rules
       let docketRules = {
           docket_number: { required: true },
           docket_date: { required: true },
           supplier: { required: true },
           submitted_date: { required: true },
           job_code: { required: true },
           sub_contractor: { required: true },
           is_invoice: { required: true },
           category: { required: true },
           manager_id: { required: true },
       };

       let docketMessages = {
           docket_number: { required: "Please enter docket number" },
           docket_date: { required: "Please select docket date" },
           supplier: { required: "Please select supplier" },
           job_code: { required: "Please select cost code" },
           sub_contractor: { required: "Please select cartage provider" },
           is_invoice: { required: "Please check add invoice" },
           category: { required: "Please select category" },
           manager_id: { required: "Please select manager" },
       };


       if (!hasDocketFile) {
           docketRules['docket_file[]'] = { multiFileRequired: true };
           docketMessages['docket_file'] = { multiFileRequired: "Please upload docket file" };
       }

       if (!hasESignature) {
           docketRules.e_signature_file = { required: true };
           docketMessages.e_signature_file = { required: "Please upload e-signature file" };
       }


       $("form[name='" + form_name + "']").validate({
           ignore: "[contenteditable='true'].fr-element.fr-view",
           rules: docketRules,
           messages: docketMessages,
           errorPlacement: function(error, element) {
                // For Dropify file fields, place error below the dropify wrapper
                if (element.hasClass('dropify')) {
                    element.closest('.dropify-wrapper').after(error);
                } else {
                    error.insertAfter(element);
                }
            }
       });
   },

   IsInvoiceValidation:function(){
      $('input[name="is_invoice"]').on('change', function() {
            $('input[name="is_invoice"]').not(this).prop('checked', false);
      });
   },
   tooltip:function(){
      $('.action-tooltip').tooltip();
   }
};




     