// Admin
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

// $(document).ready(function() {
//     $('#direct_list').DataTable({
//         paging:false,
//         searching:false
//     });
// });

$(document).ready(function () {
    // Add your logic here to initialize datepicker, populate dropdowns, and handle filtering

    // Example for initializing datepicker (assuming you have a datepicker library included)


    // Example for handling filtering based on user input
    // $('#filter_supplier_by,#filter_recurring_type,#filter_start_date,#filter_end_date').on('change', function () {
    //     applyFilters();
    // });

    $(document).on('change','#filter_supplier_by,#filter_recurring_type,#filter_start_date,#filter_end_date', function(){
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
            dateFormat: "d-m-Y", // Set date format to dd-mm-yyyy
            onChange: function(selectedDates) {
                if (selectedDates.length) {
                    var startDate = selectedDates[0];
                    endDatePicker.set('minDate', startDate);
                }
            }
        });

        const endDatePicker = flatpickr("#filter_end_date", {
            dateFormat: "d-m-Y", // Set date format to dd-mm-yyyy
            onChange: function(selectedDates) {
                if (selectedDates.length) {
                    var endDate = selectedDates[0];
                    startDatePicker.set('maxDate', endDate);
                }
            }
        });
    });

    $(document).ready(function () {
        $('.select2').select2();
    });

    function applyFilters() {
        var filterSupplier = $('#filter_supplier_by').val().toLowerCase();
        var filterStartDate = $('#filter_start_date').val();
        var filterEndDate = $('#filter_end_date').val();
        var filterRecurringType = $('#filter_recurring_type').val();

        // if (filterStartDate && filterEndDate) {
        //     if (filterStartDate > filterEndDate) {
        //         alert("Start date cannot be greater than end date.");
        //         return; 
        //     }
        // }
 
        $('#direct_list tbody tr').hide().filter(function () {
            var rowSupplier = $(this).find('td:eq(0)').text().toLowerCase();
            var rowPaymentDate = $(this).find('td:eq(1)').text();
            var rowRecurringType = $(this).find('td:eq(3)').text();
 
            var dateMatch = true;
            if (filterStartDate || filterEndDate) {
                var paymentDate = new Date(rowPaymentDate.split("-").reverse().join("-"));
                var startDate = filterStartDate ? new Date(filterStartDate) : null;
                var endDate = filterEndDate ? new Date(filterEndDate) : null;
 
                if (startDate && paymentDate < startDate) dateMatch = false;
                if (endDate && paymentDate > endDate) dateMatch = false;
            }
 
            return (filterSupplier === '' || rowSupplier.includes(filterSupplier)) &&
                   (filterRecurringType === '' || rowRecurringType === filterRecurringType) &&
                   dateMatch;
        }).show();
    }

    function exportCSV() {
        var headers = [];
        $('#direct_list thead th').each(function () {
            headers.push($(this).text().trim());
        });
        var filteredData = [headers];
        $('#direct_list tbody tr:visible').each(function () {
            var rowData = [];
            $(this).find('td').each(function () {
                rowData.push($(this).text().trim());
            });
            filteredData.push(rowData);
        });
        var csvContent = "data:text/csv;charset=utf-8," + filteredData.map(row => row.join(',')).join('\n');
        var encodedUri = encodeURI(csvContent);
        var link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "exported_data.csv");
        document.body.appendChild(link); 
        link.click();
        document.body.removeChild(link);
    }
});

$(document).ready(function () {
    const $input = $('#direct_search_input');
    const $rows = $('#direct_list tbody tr');

    function filterTable(searchValue) {
        const value = searchValue.toLowerCase();
        $rows.each(function () {
            const rowText = $(this).text().toLowerCase();
            $(this).toggle(rowText.includes(value));
        });
    }
    $input.on('keyup', function () {
        filterTable($(this).val());
    });
    const urlParams = new URLSearchParams(window.location.search);
    const rawName = urlParams.get('name'); 
    if (rawName) {
        const supplierName = decodeURIComponent(rawName).trim();
        setTimeout(function () {
            $('#filter_supplier_by').val(supplierName);
            $input.val(supplierName);
            filterTable(supplierName);
        }, 500);
    }
});