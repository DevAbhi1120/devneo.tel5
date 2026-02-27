// Manager
$(document).ready(function() {
    $('#spend_money_register').DataTable({
        paging: false,
        searching: false,
    });
});


$(document).ready(function () {
    $('#filter_supplier_by,#filter_code,#filter_start_date,#filter_end_date').on('change', function () {
        applyFilters();
    });

    $("#filter_start_date").flatpickr({
        dateFormat: 'd-m-Y',
    });
    $("#filter_end_date").flatpickr({
        dateFormat: 'd-m-Y',
    });

    // Event listener for real-time search on "Submitted By"
    $('#filter_supplier_by,#filter_details').on('keyup', function () {
        applyFilters();
    });

    // Event listener for export button click
    $('#export_csv_button').on('click', function () {
        exportCSV();
    });

    function applyFilters() {
        var code = $('#filter_code').val();
        var supplierBy = $('#filter_supplier_by').val().toLowerCase();
        var startDate = $('#filter_start_date').val();
        var endDate = $('#filter_end_date').val();
        var details=$('#filter_details').val();
        // Add your logic to filter the table rows based on the selected values
        // You may need to modify this based on your specific implementation

        $('#spend_money_register tbody tr').hide().filter(function () {
            var rowDate = $(this).find('td:eq(0)').text();
            var rowCode = $(this).find('td:eq(6)').text();
            var rowSubmittedBy = $(this).find('td:eq(2)').text().toLowerCase();
            var rowDetails=$(this).find('td:eq(3)').text().toLowerCase();
            return (code === '' || rowCode === code) &&
                (startDate === '' || rowDate.trim() >= startDate) &&
                (endDate === '' || rowDate.trim() <= endDate) &&
                (supplierBy === '' || rowSubmittedBy.includes(supplierBy)) &&
                (details === '' || rowDetails.includes(details));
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

$(document).ready(function() {
    $('#spend_money_search_input').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#spend_money_register tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});