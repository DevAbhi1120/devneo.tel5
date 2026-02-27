$(document).ready(function() {
    var dataTable = $('#field_document_list_table').DataTable();

    $(document).delegate( ".document-filter", "click", function() {
        //ProjectEot.ClearEotFilter(dataTable);
        $("#document-filter-modal").modal('show');
        $("#document_loader").hide();
        $("#document_date_notified").flatpickr({
            dateFormat: 'd-m-Y',
            onChange: function(selectedDates, dateStr, instance) {
              $("#document_date_notified_range").val('');
            }

        });
        $("#document_date_notified_range").flatpickr({
            mode: "range",
            dateFormat: 'd-m-Y',
            onChange: function(selectedDates, dateStr, instance) {
                $("#document_date_notified").val('');
            }
        });

    });

    $('#document_sort').on('change', function() {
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


    $('#field-doc-filter').on('click', function() {

        // Get the filter values from the input fields and select boxes
        $("#document_loader").show();
        var documentType               = $('#document_type').val();
        var project_name          = $('#project_name').val();
        var job_code         = $('#job_code').val();
        var eotDateNotifiedRange    = $('#eot_date_notified_range').val();
        var eotDayRequested         = $('#eot_day_requested').val();
        var eotApprovedDay          = $('#eot_approved_day').val();
        var eotStatus               = $('#eot_status').val();
        var eotVariationNo          = $('#eot_variation_no').val();
        dataTable
        .column(1).search(documentType)
        .column(2).search(project_name)
        .column(5).search(job_code)
        .draw();
        $("#document_loader").hide();
        $("#document-filter-modal").modal('hide');
    });

    $('#downlaod_document_report_button').on('click', function () {
        DownloadReport();
    });

    $('.clear-field-doc').on('click', function() {

        var documentType  = $('#document_type').val('');
        var project_name  = $('#project_name').val('');
        var job_code      = $('#job_code').val('');
        var eotDateNotifiedRange    = $('#eot_date_notified_range').val('');
        var eotDayRequested         = $('#eot_day_requested').val('');
        var eotApprovedDay          = $('#eot_approved_day').val('');
        var eotStatus               = $('#eot_status').val('');
        var eotVariationNo          = $('#eot_variation_no').val('');
        dataTable
            .search('')
            .columns().search('')
            .draw();
       $("#document-filter-modal").modal('hide');
    });

});


function DownloadReport(){
    // Get column headers excluding the last one
    var headers = [];
    $('#field_document_list_table thead th').each(function () {
        headers.push($(this).text().trim());
    });

    // Fetch filtered data
    var filteredData = [headers];
    $('#field_document_list_table tbody tr:visible').each(function () {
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
