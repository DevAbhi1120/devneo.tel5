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
});
$(document).ready(function() {
    $('.select2').select2();
    $("#date_of_purchase").flatpickr({dateFormat:'d-m-Y',maxDate:"today",defaultDate: 'today'});
    $("#date_of_purchase_edit").flatpickr({dateFormat:'d-m-Y',maxDate:"today"});
    $('#fuel_docket_list_table').DataTable({

      "columnDefs": [
            { "orderable": false, "targets": 8 }
        ]
    });
});

$('.upload_photo_of_receipt').dropify({
    messages: {
        'default': 'Drag and drop a upload photo here or click to browse and add from your local computer',
        'remove':  'Remove',
    },
});