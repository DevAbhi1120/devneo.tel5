import { debit } from './recieve_main.js';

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
    $('#receive_money_register').DataTable({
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

    function applyFilters() {
        var code = $('#filter_code').val().trim(); // value from filter dropdown/input
        var supplierBy = ($('#filter_supplier_by').val() || '').toLowerCase();
        var filterStartDate = $('#filter_start_date').val();
        var filterEndDate = $('#filter_end_date').val();

        $('#receive_money_register tbody tr').hide().filter(function () {
            var rowDate = $(this).find('td:eq(0)').text();
            var rowSubmittedBy = ($(this).find('td:eq(1)').text() || '').toLowerCase();
            var rowCode = ($(this).find('td:eq(5)').text() || '').trim(); // “Coded To” column = index 3

            // ✅ handle comma-separated codes
            var rowCodesArray = rowCode.split(',').map(c => c.trim().toLowerCase());

            var dateMatch = true;
            if (filterStartDate || filterEndDate) {
                var transactionDate = new Date(rowDate.split("-").reverse().join("-"));
                var startDate = filterStartDate ? new Date(filterStartDate) : null;
                var endDate = filterEndDate ? new Date(filterEndDate) : null;
                if (startDate && transactionDate < startDate) dateMatch = false;
                if (endDate && transactionDate > endDate) dateMatch = false;
            }

            // ✅ match if any of the codes in the row include the searched code
            var codeMatch = code === '' || rowCodesArray.includes(code.toLowerCase());

            return (supplierBy === '' || rowSubmittedBy.includes(supplierBy)) &&
                codeMatch &&
                dateMatch;
        }).show();
    }

    // function applyFilters() {
    //     var code = $('#filter_code').val();
    //     var supplierBy = ($('#filter_supplier_by').val() || '').toLowerCase();
    //     var filterStartDate = $('#filter_start_date').val();
    //     var filterEndDate = $('#filter_end_date').val();

    //     $('#receive_money_register tbody tr').hide().filter(function () {
    //         var rowDate = $(this).find('td:eq(0)').text();
    //         var rowCode = $(this).find('td:eq(4)').text();
    //         var rowSubmittedBy = ($(this).find('td:eq(1)').text() || '').toLowerCase();

    //         var dateMatch = true;
    //         if (filterStartDate || filterEndDate) {
    //             var transactionDate = new Date(rowDate.split("-").reverse().join("-"));
    //             var startDate = filterStartDate ? new Date(filterStartDate) : null;
    //             var endDate = filterEndDate ? new Date(filterEndDate) : null;

    //             if (startDate && transactionDate < startDate) dateMatch = false;
    //             if (endDate && transactionDate > endDate) dateMatch = false;
    //         }

    //         var codeMatch = code === '' || rowCode.split(',').map(c => c.trim()).includes(code);

    //         return (supplierBy === '' || rowSubmittedBy.includes(supplierBy)) &&
    //             codeMatch &&
    //             dateMatch;
    //     }).show();
    // }

    // function applyFilters() {
    //     var code = $('#filter_code').val();
    //     var supplierBy = $('#filter_supplier_by').val().toLowerCase();
    //     var filterStartDate = $('#filter_start_date').val();
    //     var filterEndDate = $('#filter_end_date').val();
    //     $('#receive_money_register tbody tr').hide().filter(function () {
    //         var rowDate = $(this).find('td:eq(0)').text();
    //         var rowCode = $(this).find('td:eq(4)').text();
    //         var rowSubmittedBy = $(this).find('td:eq(1)').text().toLowerCase();
    //         var dateMatch = true;
    //         if (filterStartDate || filterEndDate) {
    //             var transactionDate = new Date(rowDate.split("-").reverse().join("-"));
    //             var startDate = filterStartDate ? new Date(filterStartDate) : null;
    //             var endDate = filterEndDate ? new Date(filterEndDate) : null;
 
    //             if (startDate && transactionDate < startDate) dateMatch = false;
    //             if (endDate && transactionDate > endDate) dateMatch = false;
    //         }
    //         var codeMatch = code === '' || rowCode.split(',').map(c => c.trim()).includes(code);
    //         return (supplierBy === '' || rowSubmittedBy.includes(supplierBy)) &&
    //                codeMatch &&
    //                dateMatch;
    //     }).show();
    // }

    // function exportCSV() {
    //     // Get column headers
    //     var headers = [];
    //     $('#receive_money_register thead th').each(function () {
    //         headers.push($(this).text().trim());
    //     });

    //     // Fetch filtered data
    //     var filteredData = [headers];
    //     $('#receive_money_register tbody tr:visible').each(function () {
    //         var rowData = [];
    //         $(this).find('td').each(function () {
    //             rowData.push($(this).text().trim());
    //         });
    //         filteredData.push(rowData);
    //     });

    //     // Convert data to CSV format
    //     var csvContent = "data:text/csv;charset=utf-8," + filteredData.map(row => row.join(',')).join('\n');

    //     // Create a download link and trigger the download
    //     var encodedUri = encodeURI(csvContent);
    //     var link = document.createElement("a");
    //     link.setAttribute("href", encodedUri);
    //     link.setAttribute("download", "exported_data.csv");
    //     document.body.appendChild(link); // Required for Firefox
    //     link.click();
    //     document.body.removeChild(link);
    // }


  $(document).ready(function () {
    $('#export_csv_button').on('click', function () {
        var excludedFields = [9];
        exportTableToCSV('receive_money_list.csv', 'receive_money_register', excludedFields);
    });
});

function exportTableToCSV(filename, tableId, excludeIndices) {
    var csv = [];
    var rows = document.querySelectorAll('#' + tableId + ' tr');

    rows.forEach(function (row, rowIndex) {
        var rowData = [];

        row.querySelectorAll("th, td").forEach(function (cell, cellIndex) {
            // Skip excluded columns
            if (!excludeIndices.includes(cellIndex)) {
                let text = cell.innerText.replace(/(\r\n|\n|\r)/gm, '').trim();

                // ✅ Detect and reformat date (MM/DD/YYYY or M/D/YYYY → DD-MM-YYYY)
                if (/^\d{1,2}[\/\-]\d{1,2}[\/\-]\d{4}$/.test(text)) {
                    let parts = text.split(/[\/\-]/);
                    if (parts.length === 3) {
                        let month = parts[0].padStart(2, '0');
                        let day = parts[1].padStart(2, '0');
                        let year = parts[2];
                        // Convert to dd-mm-yyyy
                        text = `${month}-${day}-${year}`;
                    }
                }

                // Handle colspan (repeat the cell text if needed)
                let colspan = parseInt(cell.getAttribute('colspan')) || 1;
                for (let i = 0; i < colspan; i++) {
                    rowData.push('"' + text + '"');
                }
            }
        });

        // Skip empty rows
        if (rowData.length > 0) {
            csv.push(rowData.join(","));
        }
    });

    // Add total row manually if needed
    var totalCell = document.querySelector('#' + tableId + ' #total_amount');
    if (totalCell) {
        var totalText = totalCell.innerText.trim();
        csv.push('"","","","' + totalText + '"');
    }

    // Create CSV file and trigger download
    var csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
    var downloadLink = document.createElement("a");
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = "none";
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}


});

$(document).ready(function() {
    $("#clearButton").click(function() {
        location.reload(); // Page refresh karega
    });
});