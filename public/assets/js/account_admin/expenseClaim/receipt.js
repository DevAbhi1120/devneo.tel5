import { ReceiptUpload } from './receipt_custom.js';

$(document).ready(function () {
    ReceiptUpload.InitializeDatatable();
    ReceiptUpload.AddReceiptFormValidation();
});

$(document).ready(function() {
     $(document).ready(function() {
        // Initialize Select2
        $('.select2').select2();

        // Initialize DataTable
        var table = $('#expense_claim_summary_list').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            lengthMenu: [5, 10, 25, 50],
            pageLength: 10,
        });

        // Custom Filters
        $('#filter_date, #filter_receipt_type, #filter_submitted_by, #filter_status').on('change keyup', function() {
            table.draw();
        });

        // Custom Search Logic
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            var filterDate = $('#filter_date').val();
            var filterReceiptType = $('#filter_receipt_type').val();
            var filterSubmittedBy = $('#filter_submitted_by').val().toLowerCase();
            var filterStatus = $('#filter_status').val();

            var date = data[1]; // Date column
            var receiptType = data[2]; // Receipt Type column
            var submittedBy = data[3].toLowerCase(); // Submitted By column
            var status = data[4]; // Status column

            // Filter conditions
            if (filterDate && date !== filterDate) return false;
            if (filterReceiptType && receiptType !== filterReceiptType) return false;
            if (filterSubmittedBy && !submittedBy.includes(filterSubmittedBy)) return false;
            if (filterStatus && status !== filterStatus) return false;

            return true;
        });
    });
});

$("#filter_date ").flatpickr({
    dateFormat: 'd-m-Y',
});

$(document).ready(function () {
    $('.select2').select2();
});

$('#upload_photo').dropify({
    messages: {
        'default': 'Drag and drop a upload photo here or click to browse and add from your local computer',
        'remove':  'Remove',
    },
});

$('#e_signature_upload').dropify({
    messages: {
        'default': 'Drag and drop a e-signature upload here or click to browse and add from your local computer',
        'remove':  'Remove',
    },
});

$('#approved_e_signature_upload').dropify({
    messages: {
        'default': 'Drag and drop a approved e-signature upload here or click to browse and add from your local computer',
        'remove':  'Remove',
    },
});