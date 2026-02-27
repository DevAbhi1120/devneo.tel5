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
     //docket.IsInvoiceValidation();
     docket.tooltip();
});
$(document).ready(function() {
    $('#docket_list_table').DataTable({

      "columnDefs": [
            { "orderable": false, "targets": 7 }
        ]
    });
});
