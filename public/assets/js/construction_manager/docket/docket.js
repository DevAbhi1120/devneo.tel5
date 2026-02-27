import { docket } from './docket_main.js';


$(document).ready(function () {
    $.ajaxSetup({
       headers: {
          'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
       }
    });

     // Subcontractor list
     docket.DocketValidation('docket-add');
     docket.DocketValidation('docket-edit');
     docket.IsInvoiceValidation();
     docket.tooltip();

    //  $('#docket_list_table').DataTable({

    //   "columnDefs": [
    //         { "orderable": false, "targets": 7 }
    //     ]
    // });
    $('#docket_list_table').DataTable({
        "columnDefs": [
            // { "orderable": true, "targets": [6, 7, 8] }
            { "orderable": false, "targets": [7] }
        ]
    });
});