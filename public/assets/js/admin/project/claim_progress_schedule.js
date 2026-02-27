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
            minDate: 'today'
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
     ClaimProgressScheduleFilter:function(){

        $(document).ready(function() {
            // $('#claim_progress_schedule_table').DataTable({
            //     paging: false,
            //     searching: false,
            // });
            $('#claim_progress_schedule_table').DataTable({
                paging: false,
                searching: false,
                scrollX: false,  
                autoWidth: false 
            });
            
            $(document).on('click', '#clear-claim-progress-filter', function(){
                var dataTable = $('#claim_progress_schedule_table').DataTable();
                var item_number = $('#item_number').val('');
                var schedule_description = $('#schedule_description').val('');
                var unit = $('#unit').val('');
                var code = $('#code').val('');
                dataTable.search('').columns().search('').draw();
              $("#progress-schedule-filter-modal").modal('hide');
            });
        });
       
        $(document).delegate( ".progress-schedule-filter", "click", function() {
            //ProjectEot.ClearEotFilter(dataTable);
            $("#progress-schedule-filter-modal").modal('show');
        });

        // Event listener for export button click
        // $('#downlaod_claim_progress_schedule_report_button').on('click', function () {
        //     ClaimProgressSchedule.DownlaodReport();
        // });

        /** Filter datatable processed */
        $('#filter-progress-schedule').on('click', function() {
            $("#variation_loader").show();
            var item_number = $('#item_number').val();
            var schedule_description = $('#schedule_description').val();
            var unit = $('#unit').val();
            var code = $('#code').val();
             $('#claim_progress_schedule_table tbody tr').hide().filter(function () {
                var rowItemNumber = $(this).find('td:eq(0)').text();
                var rowDescription = $(this).find('td:eq(1)').text();
                var rowUnit = $(this).find('td:eq(3)').text();
                var rowCode = $(this).find('td:eq(6)').text();
                // Parse and format rowDate using moment.js


                return (item_number === '' || rowItemNumber === item_number) &&
                    (schedule_description === '' || rowDescription.includes(schedule_description)) &&
                    (unit === '' || rowUnit === unit) &&
                    (code === '' || rowCode === code);
            }).show();
             $("#variation_loader").hide();
             $("#progress-schedule-filter-modal").modal('hide');
        });

    },

    // DownlaodReport: function () {
    //     var headers = [];
    //     $('#claim_progress_schedule_table thead th:not(:last-child)').each(function () {
    //         headers.push($(this).text().trim());
    //     });
    //     var filteredData = [headers];
    //     $('#claim_progress_schedule_table tbody tr').each(function () {
    //         var rowData = [];
    //         $(this).find('td:not(:last-child)').each(function () {
    //             var $cell = $(this);
    //             var $input = $cell.find('input');

    //             if ($input.length > 0) {
    //                 rowData.push($input.val().trim());
    //             } else {
    //                 rowData.push($cell.text().trim());
    //             }
    //         });
    //         filteredData.push(rowData);
    //     });
    //     var csvContent = "data:text/csv;charset=utf-8," +
    //         filteredData.map(row => row.map(cell => `"${cell}"`).join(',')).join('\n');
    //     var encodedUri = encodeURI(csvContent);
    //     var link = document.createElement("a");
    //     link.setAttribute("href", encodedUri);
    //     link.setAttribute("download", "Claim Progress Schedule Report.csv");
    //     document.body.appendChild(link); 
    //     link.click();
    //     document.body.removeChild(link);
    // }

}

$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('.claim-qty-input').on('change', function () {
        let $input = $(this);
        let qty = $input.val();
        let claimId = $input.data('claim-id');
        let codeId = $input.data('code-id');
        let projectId = $input.data('project-id');

        $.ajax({
            url: updateClaimScheduleUrl,
            type: 'POST',
            data: {
                claim_id: claimId,
                code_id: codeId,
                project_id: projectId,
                qty: qty
            },
            success: function (response) {
                toastr.success('Claim updated successfully', 'Success');
                setTimeout(function () {
                    location.reload();
                }, 1000);
            },
            error: function (xhr) {
                toastr.error('Failed to update claim. Please try again.', 'Error');
            }
        });
    });
});
