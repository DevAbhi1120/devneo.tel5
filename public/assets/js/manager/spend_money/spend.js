import { debit } from './spend_main.js';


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
    $('#spend_money_register').DataTable({
        paging: false,
        searching: false,
    });
});


$(document).ready(function () {
    // Add your logic here to initialize datepicker, populate dropdowns, and handle filtering

    // Example for initializing datepicker (assuming you have a datepicker library included)


    // Example for handling filtering based on user input
    // $('#filter_supplier_by,#filter_code,#filter_start_date,#filter_end_date').on('change', function () {
    //     applyFilters();
    // });

    $(document).on('change','#filter_supplier_by,#filter_code,#filter_start_date,#filter_end_date', function(){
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

    $(document).ready(function() {
        const startDatePicker = flatpickr("#filter_start_date", {
            dateFormat: 'd-m-Y',
            onChange: function(selectedDates) {
                if (selectedDates.length) {
                    var startDate = selectedDates[0];
                    endDatePicker.set('minDate', startDate);
                }
            }
        });
    
        const endDatePicker = flatpickr("#filter_end_date", {
            dateFormat: 'd-m-Y',
            onChange: function(selectedDates) {
                if (selectedDates.length) {
                    var endDate = selectedDates[0];
                    startDatePicker.set('maxDate', endDate);
                }
            }
        });
    });

    function applyFilters() {
        var code = $('#filter_code').val();
        var supplierBy = $('#filter_supplier_by').val().toLowerCase();
        var filterStartDate = $('#filter_start_date').val();
        var filterEndDate = $('#filter_end_date').val();
        
        // if (filterStartDate && filterEndDate) {
        //     if (filterStartDate > filterEndDate) {
        //         alert("Start date cannot be greater than end date.");
        //         return; 
        //     }
        // }

        $('#spend_money_register tbody tr').hide().filter(function () {
            var rowDate = $(this).find('td:eq(0)').text();
            var rowCode = $(this).find('td:eq(5)').text();
            var rowSubmittedBy = $(this).find('td:eq(1)').text().toLowerCase();
 
            var dateMatch = true;
            if (filterStartDate || filterEndDate) {
                var transactionDate = new Date(rowDate.split("-").reverse().join("-"));
                var startDate = filterStartDate ? new Date(filterStartDate) : null;
                var endDate = filterEndDate ? new Date(filterEndDate) : null;
 
                if (startDate && transactionDate < startDate) dateMatch = false;
                if (endDate && transactionDate > endDate) dateMatch = false;
            }
 
            return (supplierBy === '' || rowSubmittedBy.includes(supplierBy)) &&
                   (code === '' || rowCode === code) &&
                   dateMatch;
        }).show();
    }

    function exportCSV() {
        // Get column headers
        var headers = [];
        $('#spend_money_register thead th').each(function () {
            headers.push($(this).text().trim());
        });

        // Fetch filtered data
        var filteredData = [headers];
        $('#spend_money_register tbody tr:visible').each(function () {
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

