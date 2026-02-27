$(document).ready(function() {  

    // var dataTable = $('#progress_schedule_list_table').DataTable({
    //     paging: false,
    //     searching: true
    // });

    $('#downlaod_claim_progress_report').on('click', function () {
        DownloadReport();
    });

     $(document).delegate( ".claim-filter", "click", function() {
        $("#claim-filter-modal").modal('show');
    });

    $(document).delegate( ".variation-filter", "click", function() {
        $("#claim-filter-modal").modal('show');
    });

    

    $('#filter-claim').on('click', function() {
        var dataTable = $('#progress_schedule_list_table').DataTable();
        // Show loader
        $("#eot_loader").show();

        // Get the filter values from the input fields
        var description = $('#claim_description').val();
        var claim_unit = $('#claim_unit').val();
        var claim_code = $('#claim_code').val();
        var claim_date = $('#claim_date').val();

        // Apply filters to the DataTable columns
        dataTable
            .column(1).search(description)
            .column(3).search(claim_unit)
            .column(6).search(claim_code)
            .column(6).search(claim_code)
            .column(8).search(claim_date)
            .draw();

        // Hide loader and modal
        $("#eot_loader").hide();
        $("#claim-filter-modal").modal('hide');
    });

    $('.clear-claim-filter').on('click', function() {

        var dataTable = $('#progress_schedule_list_table').DataTable();
        var description = $('#claim_description').val('');
        var claim_unit = $('#claim_unit').val('');
        var claim_code = $('#claim_code').val('');
        var claim_date = $('#claim_date').val('');
        dataTable
            .search('')
            .columns().search('')
            .draw();
      $("#claim-filter-modal").modal('hide');
    });
});


function DownloadReport() {
    // Indices of columns to include (0-based)
    var includeIndices = [0, 1, 2, 3, 4, 5, 6, 8, 9, 10];

    // Get column headers excluding the ones not in includeIndices
    var headers = [];
    $('#progress_schedule_list_table thead th').each(function(index) {
        if (includeIndices.includes(index)) {
            headers.push($(this).text().trim());
        }
    });

    // Fetch filtered data
    var filteredData = [headers];
    $('#progress_schedule_list_table tbody tr:visible').each(function() {
        var rowData = [];
        $(this).find('td').each(function(index) {
            
            if (includeIndices.includes(index)) {

                // Extract text content from the cell, including nested elements
                var cellText = $(this).clone().children().remove().end().text().trim();
                rowData.push(cellText);
            }
        });
        filteredData.push(rowData);
    });

    // Convert data to CSV format
    var csvContent = "data:text/csv;charset=utf-8," + filteredData.map(row => row.join(',')).join('\n');

    // Create a download link and trigger the download
    var encodedUri = encodeURI(csvContent);
    var link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "Document_Report.csv");
    document.body.appendChild(link); // Required for Firefox
    link.click();
    document.body.removeChild(link);
}