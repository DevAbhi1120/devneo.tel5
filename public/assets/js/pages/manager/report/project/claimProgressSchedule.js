$(document).ready(function() {
    var claimScheduleUrl="/admin/report/project/claim-progress-schedule";
    var dataTable = $('#progress_schedule_list_table').DataTable();
    $('#project_list_all').change(function(){
        var id=$(this).val();
        var redirectUrl = claimScheduleUrl + '/' + id;
        console.log(redirectUrl)
        window.location.href = redirectUrl;
    });

    $('#downlaod_claim_report_button').on('click', function () {
        DownlaodReport();
    });
});


function DownlaodReport(){
    // Get column headers excluding the last one
    var headers = [];
    $('#progress_schedule_list_table thead th:not(:last-child)').each(function () {
        headers.push($(this).text().trim());
    });

    // Fetch filtered data
    var filteredData = [headers];
    $('#progress_schedule_list_table tbody tr:visible').each(function () {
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
