export const docket = {
   DocketValidation:function(form_name){
      //$("#docket_date").flatpickr({dateFormat:'d-m-Y'});
      //$("#submitted_date").flatpickr({dateFormat:'d-m-Y',defaultDate: new Date(),});
      $("#docket_date").flatpickr({dateFormat:'d-m-Y',maxDate:"today",defaultDate: "today"});
      // $("#submitted_date").flatpickr({dateFormat:'d-m-Y',minDate:"today",defaultDate: "today"});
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

      $(document).ready(function(){
         $('.dropify').dropify();
      });
      
      $.validator.addMethod("multiFileRequired", function(value, element) {
         return element.files.length > 0;
      }, "Please upload at least one docket file.");
      
      $("form[name='"+form_name+"']").validate({
         ignore: "[contenteditable='true'].fr-element.fr-view",
         rules: {
            docket_number: {
               required: true
            }, 
            docket_date: {
               required: true
            }, 
            supplier: {
               required: true,
            },
            submitted_date: {
               required: true
            }, 
            job_code: {
               required: true
            },
            sub_contractor: {
               required: true
            },
            is_invoice: {
               required: true
            },
            category: {
               required: true
            },
            manager: {
               required: true
            },
            "docket_file": {
               multiFileRequired: true
            },
            // e_signature_file: {
            //    required: function(element) {
            //    return $(element).get(0).files.length === 0;
            //    }
            // }
         },
         messages: {
            docket_number: {
               required: "Please select docket number "
            },
            docket_date: {
               required: "Please select docket date "
            },
            supplier: {
               required: "Please select supplier "
            },
            job_code: {
               required: "Please select cost code "
            },
            sub_contractor: {
               required: "Please select cartage provider"
            },
            notes:{
            required:"Please enter notes"
            },
            is_invoice:{
               required:"Please checked add invoice"
            },
            category:{
               required:"Please select category"
            },
            manager:{
               required:"Please select manager"
            },
            "docket_file[]": {
               multiFileRequired: "Please upload docket file"
            },
            // e_signature_file:{
            //    required:"Please upload e-signature file"
            // },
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





     