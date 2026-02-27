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

    $('#labour_sort').on('change', function() {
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
        .draw();
        $("#labour_loader").hide();
        $("#labour-filter-modal").modal('hide');
    });

    $('#downlaod_labour_report').on('click', function () {
        DownloadReport();
    });

    $('.clear-labour-filter').on('click', function() {

        var labourName               = $('#labour_name').val('');
        var employment_type          = $('#employment_type').val('');
        var labour_type              = $('#labour_type').val('');
        var project    = $('#project').val('');
        dataTable
            .search('')
            .columns().search('')
            .draw();
       $("#labour-filter-modal").modal('hide');
    });


    function DownloadReport() {
        var headers = [];
        $('#labour_list_table thead th').each(function() {
            headers.push($(this).text().trim());
        });

        var data = [];
        $('#labour_list_table tbody tr:visible').each(function() {
            var row = [];
            $(this).find('td').each(function() {
                row.push($(this).text().trim());
            });
            data.push(row);
        });

        var csvContent = "data:text/csv;charset=utf-8,";

        // Add headers
        csvContent += headers.join(',') + '\n';

        // Add data rows
        data.forEach(function(row) {
            csvContent += row.join(',') + '\n';
        });

        // Create download link
        var encodedUri = encodeURI(csvContent);
        var link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "LabourReport.csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

});
