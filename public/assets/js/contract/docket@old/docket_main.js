export const docket = {

    // your configuration object here

    DocketValidation:function(form_name){

      $("#docket_date").flatpickr({dateFormat:'d-m-Y',maxDate:"today",defaultDate: "today"});
      $("#submitted_date").flatpickr({dateFormat:'d-m-Y',minDate:"today",defaultDate: "today"});


        $("form[name='"+form_name+"']").validate({

            ignore: "[contenteditable='true'].fr-element.fr-view",

            rules: {

               docket_date: {

                    required: true

                 }, 

                              

                 supplier: {

                    required: true,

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

                

            },

            messages: {

               docket_date: {

                    required: "Please select docket date "

                 },

                 supplier: {

                    required: "Please select supplier "

                 },

                 job_code: {

                    required: "Please select job code "

                 },

                 sub_contractor: {

                    required: "Please select sub contractor"

                 },

                 notes:{

                  required:"Please enter notes"

                 },

                 is_invoice:{

                  required:"Please checked add invoice"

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





     