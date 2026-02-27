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
        $("#eot_loader").show();
        var code = $('#code').val();
        var description = $('#description').val();
        dataTable
            .column(0).search(code)
            .column(1).search(description)
            .draw();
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
    var headers = [];
    $('#variation_register thead th:not(:last-child)').each(function () {
        headers.push($(this).text().trim());
    });

    var filteredData = [headers];
    $('#variation_register tbody tr:visible').each(function () {
        var rowData = [];
        $(this).find('td:not(:last-child)').each(function () {
            rowData.push($(this).text().trim());
        });
        filteredData.push(rowData);
    });

    var csvContent = "data:text/csv;charset=utf-8," + filteredData.map(row => row.join(',')).join('\n');
    var encodedUri = encodeURI(csvContent);
    var link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "Document Report.csv");
    document.body.appendChild(link); 
    link.click();
    document.body.removeChild(link);
}