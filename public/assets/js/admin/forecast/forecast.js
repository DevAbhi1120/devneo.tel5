$(document).delegate(".add-more-invoice-value", "click", function() {
    var row         = $(this).closest('tr').clone();
    var row_count   = $('#invoice_table_list tr').length-1;

    var mode        = $(this).data('mode');
    if(mode == 'edit'){
        row_count = parseInt(row_count) + 1;
    }
    row.find('select,input[type="text"]').val('').each(function() {

      var name  = $(this).attr('name');
      name      = name.replace(/\d+/, row_count);
      $(this).attr('name', name);
      var id    = $(this).attr('id');
      id        = id.replace(/\d+/, row_count);

      $(this).attr('id', id);
    });
    row.find('.add-more-invoice-value').replaceWith('<a href="javascript:void(0)" class="btn btn-danger remove-invoice-value"><i class="fa fa-trash"></i></a>');
    $('#invoice_table_list').append(row);
    // Remove the existing rows before adding new ones
    $('#total_invoice_row, #invoice_gst_row,#invoice_total_row').remove();

    // Append three new rows at the end
    $('#invoice_table_list').append('<tr id="total_invoice_row"><td></td><td class="text-center sub_total">Total Percentage</td><td id="invoice_subtotal_val"></td><td></td></tr><tr id="invoice_total_row"><td></td><td class="text-center">Total Value</td><td id="invoice_total_val"></td><td></td></tr>');
    InvoiceTotalCalculation();
  });

  $(document).delegate(".remove-invoice-value", "click", function() {
    $(this).closest('tr').remove();
    InvoiceTotalCalculation();
  });


$(document).ready(function() {
    $('#description').on('change', function() {
        var description_id = $(this).val();
        InvoiceTotalCalculation()
        getUpdatedBudgetAjaz()

    });

    $('#project_id').change(function(){
        var project_id=$(this).val();
        InvoiceTotalCalculation()
        getUpdatedBudgetAjaz(project_id)


    });

    $('#forecat_datatable').dataTable({
        "columnDefs": [
            { 
                "orderable": false, 
                "targets": 4 
            }
        ]
    });
});


$("#invoice_table_list").delegate(".claim", "keyup", function() {
    var cv=$('#contract_value').val();
    var claim  = $(this).val();
    var row  = $($(this).parent().siblings()[1]).children();
    var inputAttrId=row.attr('id');
    var total =   parseFloat(cv) * parseFloat(claim)/100;
    $('#'+inputAttrId).val(total);
    InvoiceTotalCalculation()
});

document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("invoice_frm");
    const subtotalElement = document.getElementById("invoice_subtotal_val");

    if (form && subtotalElement) {
        form.addEventListener("submit", function (event) {
            const subtotalValue = parseFloat(subtotalElement.textContent);

            if (subtotalValue > 100) {
                event.preventDefault();
                alert("Total percentage cannot be greater than 100%");
            }
        });
    }
});


function InvoiceTotalCalculation(){
    var total       =  0;
    var grand_total =  0;
    var total_percent= 0;
    var percent =0;
    $( "#invoice_table_list tr" ).each(function() {
        total           = $(this).find('td:nth-child(3) input').val();
        percent           = $(this).find('td:nth-child(2) input').val();
        if(typeof total !== 'undefined' && $.trim(total) !== ''){
            grand_total   +=  parseFloat(total);
            total_percent +=parseFloat(percent);
        }
    });

    if(grand_total > 0 && typeof grand_total !== 'undefined'){
        $("#total_invoice_row").find('td:nth-child(3)').text(total_percent + '%');
        $("#invoice_total_row").find('td:nth-child(3)').text('$' + grand_total);
        $('#total_percent').val(total_percent + '%');
        $("#grand_total").val('$' + grand_total);
    }
}

function getUpdatedBudgetAjaz(project_id){
    $.ajax({
        type: 'GET',
        url: getBudgetValueRoute, 
        data:{ 
            project_id:project_id 
        },
        dataType: 'json',
        success: function(data) 
        { 
            $('#budget_value').val(data.budget_value)
            // var budget_value = (data.contract_value * 100 / 114).toFixed(2);
            // $('#budget_value').val(budget_value)
            $('#contract_value').val(data.contract_value)
        }
    });
}

//report section
// Attach the keyup event listener to each "month_claim" input
// var monthClaimInputs = document.querySelectorAll('input[name^="invoice[0][month_claim]"]');

// monthClaimInputs.forEach(function(input) {
//     input.addEventListener('keyup', function() {
//         var key = input.id.split('_')[2];
//         updateDifference(key);
//     });
// });

// function updateDifference(key) {
//     var monthClaimInput = document.getElementById('month_claim_' + key);
//     console.log(monthClaimInput);
//     var forecastClaimValue = parseFloat(document.getElementById('selectedVal_' + key).value);
//     var differenceInput = document.getElementById('difference_' + key);

//     if (!isNaN(forecastClaimValue) && !isNaN(parseFloat(monthClaimInput.value))) {
//         differenceInput.value = (forecastClaimValue - parseFloat(monthClaimInput.value)).toFixed(2);
//     } else {
//         differenceInput.value = '';
//     }

//     calculateTotalReportClaim();
//     calculateTotalReportClaimDifference();
// }

// function calculateTotalReportClaim() {
//     var differenceInputs = document.querySelectorAll('input[name^="invoice[0][month_claim]"]');
//     var total = 0;

//     differenceInputs.forEach(function(input) {
//         if (!isNaN(parseFloat(input.value))) {
//             total += parseFloat(input.value);
//         }
//     });
//     document.getElementById('invoice_total_val').textContent = total.toFixed(2);
//     document.getElementById('total_actual_claim').value=total.toFixed(2);
// }
// function calculateTotalReportClaimDifference() {
//     var differenceInputs = document.querySelectorAll('input[name^="invoice[0][difference]"]');
//     var total = 0;

//     differenceInputs.forEach(function(input) {
//         if (!isNaN(parseFloat(input.value))) {
//             total += parseFloat(input.value);
//         }
//     });

//     document.getElementById('total_difference').textContent = total.toFixed(2);
// }

document.addEventListener('DOMContentLoaded', function() {
    // Function to update differences and total calculations
    function updateDifference(key) {
        var monthClaimInput = document.getElementById('month_claim_' + key);
        var forecastClaimInput = document.getElementById('selectedVal_' + key);
        var differenceInput = document.getElementById('difference_' + key);

        if (!monthClaimInput || !forecastClaimInput || !differenceInput) {
            console.error('One or more elements not found for key:', key);
            return;
        }

        var forecastClaimValue = parseFloat(forecastClaimInput.value);
        var monthClaimValue = parseFloat(monthClaimInput.value);

        if (!isNaN(forecastClaimValue) && !isNaN(monthClaimValue)) {
            differenceInput.value = (forecastClaimValue - monthClaimValue).toFixed(2);
        } else {
            differenceInput.value = '';
        }

        calculateTotalReportClaim();
        calculateTotalReportClaimDifference();
    }

    // Function to calculate and update total actual claims
    function calculateTotalReportClaim() {
        var monthClaimInputs = document.querySelectorAll('input[id^="month_claim_"]');
        var total = 0;

        monthClaimInputs.forEach(function(input) {
            var value = parseFloat(input.value);
            if (!isNaN(value)) {
                total += value;
            }
        });

        var totalValElem = document.getElementById('invoice_total_val');
        if (totalValElem) {
            totalValElem.textContent = total.toFixed(2);
        }

        var totalClaimElem = document.getElementById('total_actual_claim');
        if (totalClaimElem) {
            totalClaimElem.value = total.toFixed(2);
        }
    }

    // Function to calculate and update total claim differences
    function calculateTotalReportClaimDifference() {
        var differenceInputs = document.querySelectorAll('input[id^="difference_"]');
        var total = 0;

        differenceInputs.forEach(function(input) {
            var value = parseFloat(input.value);
            if (!isNaN(value)) {
                total += value;
            }
        });

        var totalDifferenceElem = document.getElementById('total_difference_value');
        if (totalDifferenceElem) {
            totalDifferenceElem.value = total.toFixed(2);
        }

        var totalDifferenceElem = document.getElementById('total_difference');
        if (totalDifferenceElem) {
            totalDifferenceElem.textContent = total.toFixed(2);
        }
    }

    // Add event listeners to each month claim input field
    var monthClaimInputs = document.querySelectorAll('input[id^="month_claim_"]');
    monthClaimInputs.forEach(function(input) {
        input.addEventListener('keyup', function() {
            var key = input.id.split('_')[2];
            updateDifference(key);
        });
    });
});


 $(document).ready(function () {
    // Add your logic here to initialize datepicker, populate dropdowns, and handle filtering

    // Example for initializing datepicker (assuming you have a datepicker library included)


    // Example for handling filtering based on user input
    $('#filter_description, #filter_status,#filter_start_date,#filter_end_date').on('change', function () {
     
        applyFilters();
    });

    $('#filter_description').on('keyup',function(){
        applyFilters();
    });


    // Event listener for export button click
    $('#export_csv_button').on('click', function () {
        downloadForcastReport();
    });


    function applyFilters() {
        // Get selected values from filters
        var description = $('#filter_description').val().toLowerCase();

        $('#forecat_datatable tbody tr').hide().filter(function () {
            var rowDescription = $(this).find('td:eq(0)').text().toLowerCase();
            return description === '' || rowDescription.includes(description);
        }).show();
    }

    function downloadForcastReport() {
       // Get column headers excluding the last one
       var headers = [];
       $('#forecat_datatable thead th:not(:last-child)').each(function () {
           headers.push($(this).text().trim());
       });

       // Fetch filtered data
       var filteredData = [headers];
       $('#forecat_datatable tbody tr:visible').each(function () {
           var rowData = [];
           // Exclude the last column
           $(this).find('td:not(:last-child)').each(function () {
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
       link.setAttribute("download", "Forcast Report.csv");
       document.body.appendChild(link); // Required for Firefox
       link.click();
       document.body.removeChild(link);
    }
});


