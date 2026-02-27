// Manager
$(document).ready(function() {
    $('#cashflow_report_invoice_register').DataTable({
        paging: false,
        searching: false,
    });

    $('#sort_by').on('change', function() {
        var selectedOption = $(this).val();
        var columnIdx, order;

        // Determine the column index and sorting order based on the selected option
        switch (selectedOption) {
            case 'category_asc':
                columnIdx = 0; // Assuming the name column is at index 1
                order = 'asc';
                break;
            case 'name_desc':
                columnIdx = 1; // Assuming the name column is at index 1
                order = 'desc';
                break;

            // Add more cases for other sorting criteria if needed
            default:
                columnIdx = null;
                order = null;
                break;
        }

        // Apply sorting if valid column index and order are determined
        if (columnIdx !== null && order !== null) {
            $('#cashflow_report_invoice_register').DataTable().order([columnIdx, order]).draw();
        }
    });
});


$(document).ready(function () {
    // Add your logic here to initialize datepicker, populate dropdowns, and handle filtering

    // Example for initializing datepicker (assuming you have a datepicker library included)


    // Example for handling filtering based on user input
    $('#filter_category, #filter_status,#filter_start_date,#filter_end_date').on('change', function () {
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




    function applyFilters() {
        // Get selected values from filters
        var category = $('#filter_category').val();
        var startDate = $('#filter_start_date').val();
        var endDate = $('#filter_end_date').val();
        var status = $('#filter_status').val();

        // You may need to modify this based on your specific implementation
        $('#cashflow_report_invoice_register tbody tr').hide().filter(function () {
            var rowCategory = $(this).find('td:eq(0)').text();
            var rowDate = $(this).find('td:eq(2)').text();
            var rowStatus = $(this).find('td:eq(5)').text();

            return (category === '' || rowCategory === category) &&
                (startDate === '' || rowDate.trim() >= startDate) &&
                (endDate === '' || rowDate.trim() <= endDate) &&
                (status === '' || rowStatus.trim() === status);
        }).show();
    }

    function exportCSV() {
        // Get column headers
        var headers = [];
        $('#cashflow_report_invoice_register thead th').each(function () {
            headers.push($(this).text().trim());
        });

        // Fetch filtered data
        var filteredData = [headers];
        $('#cashflow_report_invoice_register tbody tr:visible').each(function () {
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
        link.setAttribute("download", "Invoice Report.csv");
        document.body.appendChild(link); // Required for Firefox
        link.click();
        document.body.removeChild(link);
    }
});

$(document).ready(function() {
    $('#cashflow_report_invoice_search_input').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#cashflow_report_invoice_register tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});