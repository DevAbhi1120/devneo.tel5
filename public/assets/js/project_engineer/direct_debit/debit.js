// Manager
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

        paging: false,

        searching: false,

    });

});

$(document).ready(function () {

    // Example for handling filtering based on user input
    $(document).on('change','#filter_start_date, #filter_end_date, #filter_recurring_type', function(){
        applyFilters();
    })

    $('#filter_supplier_by').on('keyup', function () {
        applyFilters();
    });


    $("#filter_start_date").flatpickr({
        dateFormat: 'd-m-Y',
     });

    $("#filter_end_date").flatpickr({
        dateFormat: 'd-m-Y',
     });

    // Event listener for export button click

    $('#export_csv_button').on('click', function () {

        exportCSV();

    });



//    function applyFilters() {
//     var filterSupplier = $('#filter_supplier_by').val().toLowerCase();
//     var filterStartDate = $('#filter_start_date').val();
//     var filterEndDate = $('#filter_end_date').val();
//     var filterRecurringType = $('#filter_recurring_type').val();

//     $('#direct_list tbody tr').hide().filter(function () {
//         // Get the text values from each row
//         var rowSupplier = $(this).find('td:eq(0)').text().toLowerCase();
//         var rowPaymentDate = $(this).find('td:eq(1)').text();
//         var rowRecurringType = $(this).find('td:eq(2)').text();

//         // Convert payment date to the same format as the filters
//         var paymentDate = new Date(rowPaymentDate.split("-").reverse().join("-"));
//         var startDate = filterStartDate ? new Date(filterStartDate) : null;
//         var endDate = filterEndDate ? new Date(filterEndDate) : null;

//         // Date filtering logic
//         var dateMatch = (!startDate || paymentDate >= startDate) && 
//                         (!endDate || paymentDate <= endDate);

//         return (filterSupplier === '' || rowSupplier.includes(filterSupplier)) && // Supplier filter
//                (filterRecurringType === '' || rowRecurringType.includes(filterRecurringType)) && // Recurring Type filter
//                dateMatch; // Date filter
//     }).show();
// }



    // function applyFilters() {
    //     var filterSupplier = $('#filter_supplier_by').val().toLowerCase();
    //     var filterStartDate = $('#filter_start_date').val();
    //     var filterEndDate = $('#filter_end_date').val();
    //     var filterRecurringType = $('#filter_recurring_type').val();
 
    //     $('#direct_list tbody tr').hide().filter(function () {
    //         var rowSupplier = $(this).find('td:eq(0)').text().toLowerCase();
    //         var rowPaymentDate = $(this).find('td:eq(1)').text();
    //         var rowRecurringType = $(this).find('td:eq(2)').text();
 
    //         var dateMatch = true;
    //         if (filterStartDate || filterEndDate) {
    //             var paymentDate = new Date(rowPaymentDate.split("-").reverse().join("-"));
    //             var startDate = filterStartDate ? new Date(filterStartDate) : null;
    //             var endDate = filterEndDate ? new Date(filterEndDate) : null;
 
    //             if (startDate && paymentDate < startDate) dateMatch = false;
    //             if (endDate && paymentDate > endDate) dateMatch = false;
    //         }
 
    //         return (filterSupplier === '' || rowSupplier.includes(filterSupplier)) &&
    //                (filterRecurringType === '' || rowRecurringType === filterRecurringType) &&
    //                dateMatch;
    //     }).show();

    //   }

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
        var filterSupplier = $('#filter_supplier_by').val().toLowerCase();
        var filterStartDate = $('#filter_start_date').val();
        var filterEndDate = $('#filter_end_date').val();
        var filterRecurringType = $('#filter_recurring_type').val();
    
        $('#direct_list tbody tr').hide().filter(function () {
            var rowSupplier = $(this).find('td:eq(0)').text().toLowerCase();
            var rowPaymentDate = $(this).find('td:eq(1)').text();
            var rowRecurringType = $(this).find('td:eq(2)').text();
    
            // Date parsing
            var dateMatch = true;
            if (filterStartDate || filterEndDate) {
                var paymentDateParts = rowPaymentDate.split("-");
                var paymentDate = new Date(paymentDateParts[2], paymentDateParts[1] - 1, paymentDateParts[0]); // Assuming DD-MM-YYYY format
                var startDate = filterStartDate ? new Date(filterStartDate) : null;
                var endDate = filterEndDate ? new Date(filterEndDate) : null;
    
                // Normalize dates to remove time components
                paymentDate.setHours(0, 0, 0, 0);
                if (startDate) startDate.setHours(0, 0, 0, 0);
                if (endDate) endDate.setHours(0, 0, 0, 0);
    
                if (startDate && paymentDate < startDate) dateMatch = false;
                if (endDate && paymentDate > endDate) dateMatch = false;
            }
    
            return (filterSupplier === '' || rowSupplier.includes(filterSupplier)) &&
                   (filterRecurringType === '' || rowRecurringType === filterRecurringType) &&
                   dateMatch;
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








