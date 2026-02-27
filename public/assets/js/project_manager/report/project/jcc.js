$(document).ready(function() {
    var claimScheduleUrl="/project-manager/report/project/job-cost-control";

    $('#project_list_all').change(function(){

        var id=$(this).val();
        var redirectUrl = claimScheduleUrl + '/' + id;
        window.location.href = redirectUrl;
    });
    $('#downlaod_jcc_report_button').on('click', function () {
        DownloadReport();
    });

    $(document).delegate( ".job-cost-control-filter", "click", function() {
        $("#job-cost-control-filter-modal").modal('show');
    });

    $('#filter-job-cost-control').on('click', function() {
        var dataTable = $('#jccs_list_table').DataTable();
        // Get the filter values from the input fields and select boxes
        $("#eot_loader").show();
        var code               = $('#code').val();
        var description          = $('#description').val();
        // var unit         = $('#unit').val();
        // var item_number    = $('#item_number').val();
        dataTable
        .column(0).search(code)
        .column(1).search(description)
        // .column(4).search(unit)
        // .column(4).search(eotDateNotifiedRange)
        // .column(5).search(eotDayRequested)
        // .column(7).search(eotApprovedDay)
        // .column(6).search(eotStatus)
        // .column(8).search(eotVariationNo)
        .draw();
        $("#eot_loader").hide();
        $("#job-cost-control-filter-modal").modal('hide');
    });


     $('.clear-jcc-filter').on('click', function() {

        var dataTable = $('#jccs_list_table').DataTable();

        $('#code').val('');
        $('#description').val('');
        dataTable
            .search('')
            .columns().search('')
            .draw();
        $("#job-cost-control-filter-modal").modal('hide');
    });

});

function DownloadReport(){
    // Get column headers excluding the last one
    var headers = [];
    $('#jccs_list_table thead th').each(function () {
        headers.push($(this).text().trim());
    });

    // Fetch filtered data
    var filteredData = [headers];
    $('#jccs_list_table tbody tr:visible').each(function () {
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
    link.setAttribute("download", "Jcc Report.csv");
    document.body.appendChild(link); // Required for Firefox
    link.click();
    document.body.removeChild(link);
}


