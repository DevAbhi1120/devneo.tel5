export const ClaimProgressSchedule = {
    ClaimProgressScheduleValidation:function(){
        $("#period_end").flatpickr({minDate: "today", dateFormat: 'd-m-Y',});
        $(".variation_date").flatpickr({
            dateFormat: 'd-m-Y',
        });
        $(".payment_received").flatpickr({
            dateFormat: 'd-m-Y',
        });
        $(".claim_date").flatpickr({
            dateFormat: 'd-m-Y',
        });

        $('#claim_user_signature').dropify({
            messages: {
                'default': 'Upload Signature',
                'remove':  'Remove',
            },
        });
        var signature_format    = ['png','jpeg','jpg'];

        $("#claim-progress-schedule").validate({
            ignore: "[contenteditable='true'].fr-element.fr-view",
            rules: {
                period_end: {
                    required: true
                },
                original_contract_value: {
                    required: true,
                },
                total_amount_claim: {
                    required: true,
                },
                invoice_total: {
                    required: true,
                },
                claim_date: {
                    required: true,
                },
                claim_user_signature:{
                    required:true,
                    extension: signature_format.join('|')
                },
            }
        });

        (function () {
            'use strict'
            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            var forms = document.querySelectorAll('.needs-validation')
            // Loop over them and prevent submission
            Array.prototype.slice.call(forms)
              .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                  if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                  }
          
                  form.classList.add('was-validated')
                }, false)
              })
        })()
    },
}