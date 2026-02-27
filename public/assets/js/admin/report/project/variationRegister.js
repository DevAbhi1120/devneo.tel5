$(document).ready(function() {  

    var dataTable = $('#variation_register').DataTable({
        paging: false,
        searching: true
    });

    $('#downlaod_variation_report_button').on('click', function () {
        DownloadReport();
    });

    $(document).delegate( ".variation-filter", "click", function() {
        $("#variation-register-filter-modal").modal('show');
    });

    $('#variations_sort').on('change', function() {
        var order = [];
        if (this.value === 'id_asc') {
            order = [[0, 'asc']];
        } else if (this.value === 'id_desc') {
            order = [[0, 'desc']];
        } else {
            order = [[0, 'asc']];
        }
        dataTable.order(order).draw();
    });


   $('#filter-variation-register').on('click', function() {
        // Show loader
        $("#eot_loader").show();

        // Get the filter values from the input fields
        var code = $('#code').val();
        var description = $('#description').val();

        // Apply filters to the DataTable columns
        dataTable
            .column(0).search(code)
            .column(1).search(description)
            .draw();

        // Hide loader and modal
        $("#eot_loader").hide();
        $("#variation-register-filter-modal").modal('hide');
    });

    $('.clear-variation-filter').on('click', function() {

        $('#code').val('');
        $('#description').val('');
        dataTable
            .search('')
            .columns().search('')
            .draw();
      $("#variation-register-filter-modal").modal('hide');
    });
});

function DownloadReport(){
    // Get column headers excluding the last one
    var headers = [];
    $('#variation_register thead th:not(:last-child)').each(function () {
        headers.push($(this).text().trim());
    });

    // Fetch filtered data
    var filteredData = [headers];
    $('#variation_register tbody tr:visible').each(function () {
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
    link.setAttribute("download", "Document Report.csv");
    document.body.appendChild(link); // Required for Firefox
    link.click();
    document.body.removeChild(link);
}