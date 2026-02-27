$(document).ready(function() {

    var table = $('#report_claim_payment_summary').DataTable({
        paging: false,
        searching: true
    });

    
     $('#claim_no_sort').on('change', function() {
        var order = [];
        if (this.value === 'id_asc') {
            order = [[1, 'asc']];
        } else if (this.value === 'id_desc') {
            order = [[1, 'desc']];
        } else {
            order = [[1, 'asc']];
        }
        table.order(order).draw();
    });

    $('#claim_status').on('change', function() {
        table.columns(6).search(this.value).draw();
    });


    $('#downlaod_claim_payment_summary_report_button').on('click', function () {
        DownloadReport();
    });
});


function DownloadReport(){
    // Get column headers excluding the last one
    var headers = [];
    $('#report_claim_payment_summary thead th:not(:last-child)').each(function () {
        headers.push($(this).text().trim());
    });

    // Fetch filtered data
    var filteredData = [headers];
    $('#report_claim_payment_summary tbody tr:visible').each(function () {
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

