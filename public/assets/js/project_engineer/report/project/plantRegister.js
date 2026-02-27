$(document).ready(function() {
    var dataTable = $('#plant_list_table').DataTable();

    $('#downlaod_plant_report_button').on('click', function () {
        DownloadReport();
    });

    $(document).delegate( ".plant-filter", "click", function() {
        //ProjectEot.ClearEotFilter(dataTable);
        $("#plant-filter-modal").modal('show');
    });

    $('#plant_sort').on('change', function() {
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

    $('#filter-plant').on('click', function() {
        $("#eot_loader").show();
        var plantName               = $('#plant_name').val();
        var plant_make          = $('#plant_make').val();
        var plant_model         = $('#plant_model').val();
        var supplier        =$('#supplier_name').val();

        dataTable
        .column(2).search(plantName)
        .column(3).search(supplier)
        .column(6).search(plant_make)
        .column(7).search(plant_model)
        .draw();
        $("#eot_loader").hide();
        $("#plant-filter-modal").modal('hide');
    });

    $('.clear-plant-filter').on('click', function() {

        var plantName  = $('#plant_name').val('');
        var plant_make = $('#plant_make').val('');
        var plant_model = $('#plant_model').val('');
        var supplier =$('#supplier_name').val('');
        dataTable
            .search('')
            .columns().search('')
            .draw();
      $("#plant-filter-modal").modal('hide');
    });
});

function DownloadReport() {
    // Get column headers
    var headers = [];
    $('#plant_list_table thead th').each(function () {
        headers.push($(this).text().trim());
    });

    // Fetch data
    var data = [headers];
    $('#plant_list_table tbody tr:visible').each(function () {
        var rowData = [];
        $(this).find('td').each(function () {
            rowData.push($(this).text().trim());
        });
        data.push(rowData);
    });

    // Convert data to CSV format
    var csvContent = "data:text/csv;charset=utf-8," + data.map(row => row.join(',')).join('\n');

    // Create a download link and trigger the download
    var encodedUri = encodeURI(csvContent);
    var link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "Plant_Report.csv");
    document.body.appendChild(link); // Required for Firefox
    link.click();
    document.body.removeChild(link);
}
