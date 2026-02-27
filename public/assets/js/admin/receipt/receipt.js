import { ReceiptUpload } from './receipt_custom.js';

$(document).ready(function () {
    ReceiptUpload.InitializeDatatable();
    ReceiptUpload.AddReceiptFormValidation();
});

$(document).ready(function() {
    $('.select2').select2();

    var table = $('#reciept_summary_list').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        lengthMenu: [5, 10, 25, 50],
        pageLength: 10,
    });

    // Add filter event listeners
    $('#filter_date, #filter_receipt_type, #filter_submitted_by, #filter_status').on('change keyup', function() {
        table.draw();
    });

    // Custom filter logic
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        var filterDate = $('#filter_date').val();
        var filterReceiptType = $('#filter_receipt_type').val();
        var filterSubmittedBy = $('#filter_submitted_by').val().toLowerCase();
        var filterStatus = $('#filter_status').val();

        var date = data[1].trim();            
        var receiptType = data[2].trim();     
        var submittedBy = data[5].toLowerCase().trim(); 
        var status = data[8].trim();          

        // Date filter
        if (filterDate) {
            let formattedFilterDate = filterDate.split('-').reverse().join('-'); // yyyy-mm-dd -> dd-mm-yyyy
            if (formattedFilterDate !== date) return false;
        }

        if (filterReceiptType && receiptType !== filterReceiptType) return false;
        if (filterSubmittedBy && !submittedBy.includes(filterSubmittedBy)) return false;
        if (filterStatus && status.toUpperCase() !== filterStatus.toUpperCase()) return false;

        return true;
    });
});

$("#filter_date ").flatpickr({
    dateFormat: 'd-m-Y',
});

$(document).ready(function () {
    $('.select2').select2();
});