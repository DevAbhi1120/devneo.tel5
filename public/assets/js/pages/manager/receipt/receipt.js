import { ReceiptUpload } from './receipt_custom.js';

$(document).ready(function () {
    ReceiptUpload.InitializeDatatable();
    ReceiptUpload.AddReceiptFormValidation();
});


$(document).ready(function() {
    $('#reciept_summary_list').DataTable({
        paging: false,
        searching: false,
    });
});


$(document).ready(function () {
    // Add your logic here to initialize datepicker, populate dropdowns, and handle filtering

    // Example for initializing datepicker (assuming you have a datepicker library included)


    // Example for handling filtering based on user input
    $('#filter_receipt_type, #filter_submitted_by, #filter_date, #filter_status').on('change', function () {
        applyFilters();
    });

    // Event listener for real-time search on "Submitted By"
    $('#filter_submitted_by').on('keyup', function () {
        applyFilters();
    });

    function applyFilters() {
        // Get selected values from filters
        var receiptType = $('#filter_receipt_type').val();
        var submittedBy = $('#filter_submitted_by').val().toLowerCase();
        var date = $('#filter_date').val();
        var status = $('#filter_status').val();

        // Add your logic to filter the table rows based on the selected values
        // You may need to modify this based on your specific implementation
        $('#reciept_summary_list tbody tr').hide().filter(function () {
            var rowReceiptType = $(this).find('td:eq(2)').text();
            var rowSubmittedBy = $(this).find('td:eq(3)').text().toLowerCase();
            var rowDate = $(this).find('td:eq(1)').text();
            var rowStatus = $(this).find('td:eq(4)').text();

            return (receiptType === '' || rowReceiptType === receiptType) &&
                           (submittedBy === '' || rowSubmittedBy.includes(submittedBy)) &&
                           (date === '' || rowDate === date) &&
                           (status === '' || rowStatus.includes(status));
        }).show();
    }
    
    function exportCSV() {
        // Get column headers
        var headers = [];
        $('#reciept_summary_list thead th').each(function () {
            headers.push($(this).text().trim());
        });

        // Fetch filtered data
        var filteredData = [headers];
        $('#reciept_summary_list tbody tr:visible').each(function () {
            var rowData = [];
            $(this).find('td').each(function () {
                rowData.push($(this).text().trim());
            });
            filteredData.push(rowData);
        });

        // Convert data to CSV format
        var csvContent = "data:text/csv;charset=utf-8," + filteredData.map(row => row.join(',')).join('\n');

        // Create a download link and trigger the download
        var encodedUri = encodeURI(csvContent);
        var link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "exported_data.csv");
        document.body.appendChild(link); // Required for Firefox
        link.click();
        document.body.removeChild(link);
    }
});
