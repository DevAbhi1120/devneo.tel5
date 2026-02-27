$(document).ready(function() {
    $('#invoice_summary_register').DataTable({
        paging: false,
        searching: false,
    });
});


$(document).ready(function () {
    // Add your logic here to initialize datepicker, populate dropdowns, and handle filtering

    // Example for initializing datepicker (assuming you have a datepicker library included)


    // Example for handling filtering based on user input
    $('#filter_category, #filter_status,#filter_start_date,#filter_end_date').on('change', function () {
        applyFilters();
    });


    // Event listener for export button click
    $('#export_csv_button').on('click', function () {
        exportCSV();
    });

    function applyFilters() {
        // Get selected values from filters
        var category = $('#filter_category').val();
        var startDate = $('#filter_start_date').val();
        var endDate = $('#filter_end_date').val();
        var status = $('#filter_status').val();

         // Format dates using moment.js
        startDate = moment(startDate, 'YYYY-MM-DD').format('DD-MM-YYYY');
        endDate = moment(endDate, 'YYYY-MM-DD').format('DD-MM-YYYY');

        // Add your logic to filter the table rows based on the selected values
        // You may need to modify this based on your specific implementation
        $('#invoice_summary_register tbody tr').hide().filter(function () {
            var rowCategory = $(this).find('td:eq(0)').text();
            var rowDate = $(this).find('td:eq(0)').text();
            var rowStatus = $(this).find('td:eq(4)').text();

            // Parse and format rowDate using moment.js
            rowDate = moment(rowDate, 'DD-MM-YYYY').format('DD-MM-YYYY');

            return (category === '' || rowCategory === category) &&
                (startDate === '' || rowDate >= startDate) &&
                (endDate === '' || rowDate <= endDate) &&
                (status === '' || rowStatus.includes(status));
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