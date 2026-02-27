$(document).ready(function() {
    var dataTable = $('#labour_list_table').DataTable();

    $(document).delegate( ".labour-filter", "click", function() {
        //ProjectEot.ClearEotFilter(dataTable);
        $("#labour-filter-modal").modal('show');
        $("#labour_loader").hide();
        $("#labour_date_notified").flatpickr({
            dateFormat: 'd-m-Y',
            onChange: function(selectedDates, dateStr, instance) {
              $("#labour_date_notified_range").val('');
            }

        });
        $("#labour_date_notified_range").flatpickr({
            mode: "range",
            dateFormat: 'd-m-Y',
            onChange: function(selectedDates, dateStr, instance) {
                $("#labour_date_notified").val('');
            }
        });

     });



    $('#filter-labour').on('click', function() {

        // Get the filter values from the input fields and select boxes
        $("#labour_loader").show();
        var labourName               = $('#labour_name').val();
        var employment_type          = $('#employment_type').val();
        var labour_type              = $('#labour_type').val();
        var project    = $('#project').val();
        // var eotDayRequested         = $('#eot_day_requested').val();
        // var eotApprovedDay          = $('#eot_approved_day').val();
        // var eotStatus               = $('#eot_status').val();
        // var eotVariationNo          = $('#eot_variation_no').val();
        dataTable
        .column(1).search(labourName)
        .column(2).search(employment_type)
        .column(5).search(labour_type)
        .column(3).search(project)
        // .column(5).search(eotDayRequested)
        // .column(7).search(eotApprovedDay)
        // .column(6).search(eotStatus)
        // .column(8).search(eotVariationNo)
        .draw();
        $("#labour_loader").hide();
        $("#labour-filter-modal").modal('hide');
    });

    $('#downlaod_eot_report_button').on('click', function () {
        DownlaodReport();
    });

});
