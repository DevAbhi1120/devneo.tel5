// Manager
$(document).ready(function() {
    $('#direct_report_list').DataTable({
        paging:false,
        searching:false
    });
});

$(document).ready(function () {
    $('#filter_supplier_by,#filter_recurring_type,#filter_start_date,#filter_end_date').on('change', function () {
        applyFilters();
    });
    $('#filter_supplier_by').on('keyup', function () {
        applyFilters();
    });
    $('#export_csv_button').on('click', function () {
        exportCSV();
    });

    $("#filter_start_date").flatpickr({
        dateFormat: 'd-m-Y',
    });
    $("#filter_end_date").flatpickr({
        dateFormat: 'd-m-Y',
    });

    function applyFilters() {
        var recurringType = $('#filter_recurring_type').val();
        var supplierBy = $('#filter_supplier_by').val().toLowerCase();
        var startDate = $('#filter_start_date').val();
        var endDate = $('#filter_end_date').val();

        $('#direct_report_list tbody tr').hide().filter(function () {
            var rowDate = $(this).find('td:eq(1)').text();
            var rowRecurringType = $(this).find('td:eq(2)').text();
            var rowSubmittedBy = $(this).find('td:eq(0)').text().toLowerCase();
            return (recurringType === '' || rowRecurringType === recurringType) &&
                (startDate === '' || rowDate.trim() >= startDate) &&
                (endDate === '' || rowDate.trim() <= endDate) &&
                (supplierBy === '' || rowSubmittedBy.includes(supplierBy));
        }).show();

    }

    function exportCSV() {
        // Get column headers
        var headers = [];
        $('#direct_report_list thead th').each(function () {
            headers.push($(this).text().trim());
        });
        var filteredData = [headers];
        $('#direct_report_list tbody tr:visible').each(function () {
            var rowData = [];
            $(this).find('td').each(function () {
                rowData.push($(this).text().trim());
            });
            filteredData.push(rowData);
        });
        var csvContent = "data:text/csv;charset=utf-8," + filteredData.map(row => row.join(',')).join('\n');
        var encodedUri = encodeURI(csvContent);
        var link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "Direct Debit Report.csv");
        document.body.appendChild(link); 
        link.click();
        document.body.removeChild(link);
    }
});

$(document).ready(function() {
    $('#direct_report_search_input').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#direct_report_list tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});