// Manager
$(document).ready(function() {
    var table = $('#cashflow_report_invoice_register').DataTable({
        paging: false,
        searching: false,
        ordering: true,  
    });

    $('#sort_by').on('change', function() {
        var selectedOption = $(this).val();
        var columnIdx, order;

        switch (selectedOption) {
            case 'category_asc':
                console.log('Sorting by Category Name (A-Z)');
                columnIdx = 0;  
                order = 'asc';   
                break;
            case 'category_desc':
                console.log('Sorting by Category Name (Z-A)');
                columnIdx = 0; 
                order = 'desc'; 
                break;
            case 'name_asc':
                console.log('Sorting by Supplier Name (A-Z)');
                columnIdx = 1; 
                order = 'asc';  
                break;
            case 'name_desc':
                console.log('Sorting by Supplier Name (Z-A)');
                columnIdx = 1;  
                order = 'desc'; 
                break;
            default:
                console.log('No sorting');
                columnIdx = null;
                order = null;
                break;
        }

        if (columnIdx !== null && order !== null) {
            table.order([columnIdx, order]).draw();
        }
    });
});



$(document).ready(function () {
    $('#filter_category, #filter_status,#filter_start_date,#filter_end_date').on('change', function () {
        applyFilters();
    });

    $("#filter_start_date").flatpickr({
        dateFormat: 'd-m-Y',
    });

    $("#filter_end_date").flatpickr({
        dateFormat: 'd-m-Y',
    });
    
    $('#export_csv_button').on('click', function () {
        exportCSV();
    });

    function applyFilters() {
        var category = $('#filter_category').val();
        var startDate = $('#filter_start_date').val();
        var endDate = $('#filter_end_date').val();
        var status = $('#filter_status').val();
        function parseDate(str) {
            if (!str) return null;
            var parts = str.split('-'); // assuming dd-mm-yyyy format
            return new Date(parts[2], parts[1] - 1, parts[0]);
        }

        var start = parseDate(startDate);
        var end = parseDate(endDate);

        $('#cashflow_report_invoice_register tbody tr').hide().filter(function () {
            var rowCategory = $(this).find('td:eq(0)').text().trim();
            var rowDateStr = $(this).find('td:eq(2)').text().trim();
            var rowStatus = $(this).find('td:eq(5)').text().trim();
            var rowDate = parseDate(rowDateStr);
            var dateMatch = true;
            if (start && end && rowDate) {
                dateMatch = (rowDate >= start && rowDate <= end);
            } else if (start && rowDate) {
                dateMatch = (rowDate >= start);
            } else if (end && rowDate) {
                dateMatch = (rowDate <= end);
            }

            return (category === '' || rowCategory === category) &&
                dateMatch &&
                (status === '' || rowStatus === status);
        }).show();
    }

    function exportCSV() {
        var headers = [];
        $('#cashflow_report_invoice_register thead th').each(function () {
            headers.push($(this).text().trim());
        });
        var filteredData = [headers];
        $('#cashflow_report_invoice_register tbody tr:visible').each(function () {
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
        link.setAttribute("download", "Invoice Report.csv");
        document.body.appendChild(link); 
        link.click();
        document.body.removeChild(link);
    }
});

$(document).ready(function() {
    $('#cashflow_report_invoice_search_input').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#cashflow_report_invoice_register tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});