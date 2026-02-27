export const docket = {

    // your configuration object here

    DocketValidation:function(form_name){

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





     