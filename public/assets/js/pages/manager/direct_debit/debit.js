import { debit } from './debit_main.js';


$(document).ready(function () {
    $.ajaxSetup({
       headers: {
          'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
       }
    });

    debit.DirectDebitDataTable();
    debit.DebitValidation('add-debit');
    //  docket.DocketValidation('docket-edit');
    //  docket.IsInvoiceValidation();
    //  docket.tooltip();
});

$(document).ready(function() {
    $('#direct_list').DataTable({
        paging:false,
        searching:false
    });
});

$(document).ready(function () {
    // Add your logic here to initialize datepicker, populate dropdowns, and handle filtering

    // Example for initializing datepicker (assuming you have a datepicker library included)


    // Example for handling filtering based on user input
    $('#filter_supplier_by,#filter_recurring_type,#filter_start_date,#filter_end_date').on('change', function () {
        applyFilters();
    });

    // Event listener for real-time search on "Submitted By"
    $('#filter_supplier_by').on('keyup', function () {
        applyFilters();
    });

    // Event listener for export button click
    $('#export_csv_button').on('click', function () {
        exportCSV();
    });

    function applyFilters() {
        var recurringType = $('#filter_recurring_type').val();
        var supplierBy = $('#filter_supplier_by').val().toLowerCase();
        var startDate = $('#filter_start_date').val();
        var endDate = $('#filter_end_date').val();
        // Add your logic to filter the table rows based on the selected values
        // You may need to modify this based on your specific implementation

        $('#direct_list tbody tr').hide().filter(function () {
            var rowDate = $(this).find('td:eq(1)').text();
            var rowRecurringType = $(this).find('td:eq(2)').text();
            var rowSubmittedBy = $(this).find('td:eq(0)').text().toLowerCase();
            return (recurringType === '' || rowRecurringType === recurringType) &&
                (startDate === '' || rowDate >= startDate) &&
                (endDate === '' || rowDate <= endDate) &&
                (supplierBy === '' || rowSubmittedBy.includes(supplierBy));
        }).show();

    }

    function exportCSV() {
        // Get column headers
        var headers = [];
        $('#direct_list thead th').each(function () {
            headers.push($(this).text().trim());
        });

        // Fetch filtered data
        var filteredData = [headers];
        $('#direct_list tbody tr:visible').each(function () {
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


