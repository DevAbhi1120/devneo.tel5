$(document).ready(function() {
    var dataTable = $('#eot_list_table').DataTable();

    $(document).delegate( ".eot-filter", "click", function() {
        //ProjectEot.ClearEotFilter(dataTable);
        $("#eot-filter-modal").modal('show');
        $("#eot_loader").hide();
        $("#eot_date_notified").flatpickr({
            dateFormat: 'd-m-Y',
            onChange: function(selectedDates, dateStr, instance) {
              $("#eot_date_notified_range").val('');
            }

        });
        $("#eot_date_notified_range").flatpickr({
            mode: "range",
            dateFormat: 'd-m-Y',
            onChange: function(selectedDates, dateStr, instance) {
                $("#eot_date_notified").val('');
            }
        });

    });

    /** Filter datatable processed */

    $('#filter-eot').on('click', function() {

        // Get the filter values from the input fields and select boxes
        $("#eot_loader").show();
        var eotNumber               = $('#eot_number').val();
        var eotDescription          = $('#eot_description').val();
        var eotDateNotified         = $('#eot_date_notified').val();
        var eotDateNotifiedRange    = $('#eot_date_notified_range').val();
        var eotDayRequested         = $('#eot_day_requested').val();
        var eotApprovedDay          = $('#eot_approved_day').val();
        var eotStatus               = $('#eot_status').val();
        var eotVariationNo          = $('#eot_variation_no').val();
        dataTable
        .column(1).search(eotNumber)
        .column(3).search(eotDescription)
        .column(4).search(eotDateNotified)
        .column(4).search(eotDateNotifiedRange)
        .column(5).search(eotDayRequested)
        .column(7).search(eotApprovedDay)





        .column(6).search(eotStatus)
        .column(8).search(eotVariationNo)
        .draw();
        $("#eot_loader").hide();
        $("#eot-filter-modal").modal('hide');
    });

    $('#downlaod_eot_report_button').on('click', function () {
        DownloadReport();
    });

    $('.clear-eot-filter').on('click', function() {
        var eotNumber               = $('#eot_number').val('');
        var eotDescription          = $('#eot_description').val('');
        var eotDateNotified         = $('#eot_date_notified').val('');
        var eotDateNotifiedRange    = $('#eot_date_notified_range').val('');
        var eotDayRequested         = $('#eot_day_requested').val('');
        var eotApprovedDay          = $('#eot_approved_day').val('');
        var eotStatus               = $('#eot_status').val('');
        var eotVariationNo          = $('#eot_variation_no').val('');
        dataTable
            .search('')
            .columns().search('')
            .draw();
      $("#eot-filter-modal").modal('hide');
    });
});

function DownloadReport(){
    // Get column headers excluding the last one
    var headers = [];
    $('#eot_list_table thead th:not(:last-child)').each(function () {
        headers.push($(this).text().trim());
    });

    // Fetch filtered data
    var filteredData = [headers];
    $('#eot_list_table tbody tr:visible').each(function () {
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
    link.setAttribute("download", "Eot Report.csv");
    document.body.appendChild(link); // Required for Firefox
    link.click();
    document.body.removeChild(link);
}
