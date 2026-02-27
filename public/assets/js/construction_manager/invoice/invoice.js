// Manager
$(document).ready(function() {

    $('#invoice_summary_register').DataTable({

        paging: false,

        searching: false,

    });

});

$(document).ready(function () {

    // Example for handling filtering based on user input
    $(document).on('change','#filter_status,#filter_start_date,#filter_end_date', function(){
        applyFilters();
    })

    $('#filter_invoice').on('keyup', function () {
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



    // function applyFilters() {

    //     // Get selected values from filters

    //     var category = $('#filter_invoice').val().toLowerCase();;

    //     var startDate = $('#filter_start_date').val();

    //     var endDate = $('#filter_end_date').val();

    //     var status = $('#filter_status').val();
        
    //     $('#invoice_summary_register tbody tr').hide().filter(function () {

    //         var rowCategory = $(this).find('td:eq(2)').text();

    //         var rowDate = $(this).find('td:eq(0)').text();

    //         var rowStatus = $(this).find('td:eq(4)').text();

    //         // Parse and format rowDate using moment.js

    //         return (category === '' ||  rowCategory.includes(category))  &&

    //             (startDate === '' || rowDate >= startDate) &&

    //             (endDate === '' || rowDate <= endDate) &&

    //             (status === '' || rowStatus.trim() === status);

    //     }).show();

    // }
    // Rakesh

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

    function formatDate(inputDate) {
        var dateObj = new Date(inputDate);
        if (isNaN(dateObj)) {
            console.warn('Invalid date:', inputDate);
            return null; 
        }
        var day = String(dateObj.getDate()).padStart(2, '0'); 
        var month = String(dateObj.getMonth() + 1).padStart(2, '0');
        var year = dateObj.getFullYear();
        return `${day}-${month}-${year}`;
    }

    function applyFilters() {
        var category = $('#filter_invoice').val().toLowerCase();
        var filterStartDate = $('#filter_start_date').val();
        var filterEndDate = $('#filter_end_date').val();
        var status = $('#filter_status').val();

        var formattedStartDate = formatDate(filterStartDate);
        var formattedEndDate = formatDate(filterEndDate);
    
        $('#invoice_summary_register tbody tr').hide().filter(function () {
            var $row = $(this);
            var rowCategory = $row.find('td:eq(1)').text().trim().toLowerCase();
            var rowInvoiceDate = $row.find('td:eq(0)').text().trim();
            var rowStatus = $row.find('td:eq(5)').text().trim();
            // var invoiceDate = parseDate(rowInvoiceDate);

            var dateMatch = true;
            if (rowInvoiceDate) {
                if (formattedStartDate && rowInvoiceDate < formattedStartDate) dateMatch = false;
                if (formattedEndDate && rowInvoiceDate > formattedEndDate) dateMatch = false;
            }
    
            return (category === '' || rowCategory.includes(category)) &&
                   (status === '' || rowStatus === status) &&
                   dateMatch;
        }).show();
    }



    function exportCSV() {

        // Get column headers

        var headers = [];

        $('#invoice_summary_register thead th').each(function () {

            headers.push($(this).text().trim());

        });



        // Fetch filtered data

        var filteredData = [headers];

        $('#invoice_summary_register tbody tr:visible').each(function () {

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





