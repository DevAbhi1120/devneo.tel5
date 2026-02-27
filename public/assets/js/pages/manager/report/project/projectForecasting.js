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
});
