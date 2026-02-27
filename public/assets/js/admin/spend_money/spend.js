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
    // $('#export_csv_button').on('click', function () {
    //     exportCSV();
    // });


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
            var codeMatch = code === '' || rowCode.split(',').map(c => c.trim()).includes(code);
            return (supplierBy === '' || rowSubmittedBy.includes(supplierBy)) &&
                    codeMatch &&
                    dateMatch;
        }).show();
    }


 $.validator.addMethod("matchSpendTotal", function (value, element) {
    if ($.trim(value) === '') {
        return true; // let "required" handle empty
    }

    var incGstValue = parseFloat(value) || 0;
    var debitTotalVal = parseFloat(
        $('#spend_total_val').text().replace(/[^0-9.-]+/g, "")
    ) || 0;

    return incGstValue === debitTotalVal;
}, "This value must match value (Inc. GST).");



$("form[name='add-spend']").validate({
    ignore: [],

    rules: {
        transaction_date: { required: true },
        supplier: { required: true },
        payment_date: { required: true },
        project_id: { required: true },
        detail: { required: true },

        value: {
            required: true,
            number: true,
            matchSpendTotal: true
        },

        value_ex_gst: {
            required: true,
            number: true
        }
    },

    messages: {
        value: {
            required: "Value (INC. GST) is required",
            matchSpendTotal: "This value must match value (Inc. GST)."
        }
    },

    errorElement: "span",
    errorClass: "text-danger error",

    errorPlacement: function (error, element) {
        if (element.attr("name") === "value") {
            error.insertAfter(element);
        } else if (element.hasClass('select2-hidden-accessible')) {
            error.insertAfter(element.next('.select2'));
        } else {
            error.insertAfter(element);
        }
    },

    submitHandler: function (form) {
        form.submit();
    }
});






    $(document).ready(function () {
    $('#export_csv_button').on('click', function () {
        var excludedFields = [7];
        exportTableToCSV('spend_money_list.csv', 'spend_money_register', excludedFields);
    });
});
 
function exportTableToCSV(filename, tableId, excludeIndices) {
    var csv = [];
    var rows = document.querySelectorAll('#' + tableId + ' tr');
 
    rows.forEach(function (row, rowIndex) {
        if (rowIndex === 1) return;
 
        var rowData = [];
        row.querySelectorAll("th, td").forEach(function (cell, cellIndex) {
            if (!excludeIndices.includes(cellIndex)) {
                let text = cell.innerText.replace(/(\r\n|\n|\r)/gm, '').trim();
                rowData.push('"' + text + '"');
            }
        });
        csv.push(rowData.join(","));
    });
 
    var csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
    var downloadLink = document.createElement("a");
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = "none";
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}
 

    // function exportCSV() {
    //     // Get column headers
    //     var headers = [];
    //     $('#spend_money_register thead th').each(function () {
    //         headers.push($(this).text().trim());
    //     });

    //     // Fetch filtered data
    //     var filteredData = [headers];
    //     $('#spend_money_register tbody tr:visible').each(function () {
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
});

$(document).ready(function () {
    const $input = $('#spend_money_search_input');
    const $rows = $('#spend_money_register tbody tr');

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
    const rawName = urlParams.get('name'); // example: ?name=Shania%20Smith

    if (rawName) {
        const supplierName = decodeURIComponent(rawName).trim();
        setTimeout(function () {
            $('#filter_supplier_by').val(supplierName);
            $input.val(supplierName);
            filterTable(supplierName);
        }, 500);
    }
});