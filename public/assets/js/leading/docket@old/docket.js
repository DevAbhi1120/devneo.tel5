import { docket } from './docket_main.js';





$(document).ready(function () {

   $('#docket_list_table').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        columnDefs: [
            { orderable: false, targets: [7] } // Disable sorting on index 7 and 8
        ]
    });

    $.ajaxSetup({

       headers: {

          'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')

       }

    });


    $('#job_code').select2({
        placeholder: "Select Cost Code",
        allowClear: true
    });



     // Subcontractor list

     docket.DocketValidation('docket-add');

     docket.DocketValidation('docket-edit');

     docket.IsInvoiceValidation();

     docket.tooltip();

});