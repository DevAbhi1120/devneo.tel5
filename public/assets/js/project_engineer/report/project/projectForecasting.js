$(document).ready(function() {
    var dataTable = $('#forecast_list_table').DataTable();

    $(document).delegate( ".forecast-filter", "click", function() {
        $("#forecast-filter-modal").modal('show');
    });

    $('#filter-forecast').on('click', function() {
        var dataTable = $('#forecast_list_table').DataTable();
        // Get the filter values from the input fields and select boxes
        $("#eot_loader").show();
        var description               = $('#description').val();
        dataTable
        .column(0).search(description)
        .draw();
        $("#eot_loader").hide();
        $("#forecast-filter-modal").modal('hide');
    });


     $('#downlaod_forecast_report_button').on('click', function () {
        DownloadReport();
    });

    $('#forecast_sort').on('change', function() {
        var order = [];
        if (this.value === 'id_asc') {
            order = [[1, 'asc']];
        } else if (this.value === 'id_desc') {
            order = [[1, 'desc']];
        } else {
            order = [[1, 'asc']];
        }
        dataTable.order(order).draw();
    });


     $('.clear-forecast-filter').on('click', function() {

        $('#description').val('');
        dataTable
            .search('')
            .columns().search('')
            .draw();
       $("#forecast-filter-modal").modal('hide');
    });
});


function DownloadReport(){
    // Get column headers excluding the last one
    var headers = [];
    $('#forecast_list_table thead th').each(function () {
        headers.push($(this).text().trim());
    });

    // Fetch filtered data
    var filteredData = [headers];
    $('#forecast_list_table tbody tr:visible').each(function () {
        var rowData = [];
        // Exclude the last column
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
    link.setAttribute("download", "Document Report.csv");
    document.body.appendChild(link); // Required for Firefox
    link.click();
    document.body.removeChild(link);
}
