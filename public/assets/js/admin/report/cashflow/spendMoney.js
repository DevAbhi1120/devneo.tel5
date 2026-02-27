// Admin
$(document).ready(function() {
    $('#spend_money_register').DataTable({
        paging: false,
        searching: false,
    });
});
$(document).ready(function () {
    $('#filter_supplier_by,#filter_code,#filter_start_date,#filter_end_date').on('change', function () {
        applyFilters();
    });
    $("#filter_start_date").flatpickr({
        dateFormat: 'd-m-Y',
    });
    $("#filter_end_date").flatpickr({
        dateFormat: 'd-m-Y',
    });
    $('#filter_supplier_by,#filter_details').on('keyup', function () {
        applyFilters();
    });
    $('#export_csv_button').on('click', function () {
        exportCSV();
    });
    $(document).ready(function() {
        const startDatePicker = flatpickr("#filter_start_date", {
            onChange: function(selectedDates) {
                if (selectedDates.length) {
                    var startDate = selectedDates[0];
                    endDatePicker.set('minDate', startDate);
                }
            }
        });
        const endDatePicker = flatpickr("#filter_end_date", {
            onChange: function(selectedDates) {
                if (selectedDates.length) {
                    var endDate = selectedDates[0];
                    startDatePicker.set('maxDate', endDate);
                }
            }
        });
    });

    function formatDate(inputDate) {
        var dateObj = new Date(inputDate);
        if (isNaN(dateObj)) {
            console.warn('Invalid date:', inputDate);
            return null; 
        }
        var day = String(dateObj.getDate()).padStart(2, '0'); 
        var month = String(dateObj.getMonth() + 1).padStart(2, '0');
        var year = dateObj.getFullYear();
        return `${day}-${month}-${year}`;
    }
    
    function applyFilters() {
        var code = $('#filter_code').val();
        var supplierBy = $('#filter_supplier_by').val().toLowerCase();
        var startDate = $('#filter_start_date').val();
        var endDate = $('#filter_end_date').val();
        var formattedStartDate = formatDate(startDate);
        var formattedEndDate = formatDate(endDate);
        var details=$('#filter_details').val();
        $('#spend_money_register tbody tr').hide().filter(function () {
            var rowDate = $(this).find('td:eq(0)').text().trim(); 
            var rowCode = $(this).find('td:eq(6)').text().trim();
            var rowSubmittedBy = $(this).find('td:eq(2)').text().toLowerCase().trim();
            var rowDetails = $(this).find('td:eq(3)').text().toLowerCase().trim();
            var rowDateObj = rowDate ? new Date(rowDate) : null;
            var startDateObj = formattedStartDate ? new Date(formattedStartDate) : null;
            var endDateObj = formattedEndDate ? new Date(formattedEndDate) : null;
            return (code === '' || rowCode === code) && 
                   (!startDateObj || (rowDateObj && rowDateObj >= startDateObj)) && 
                   (!endDateObj || (rowDateObj && rowDateObj <= endDateObj)) && 
                   (supplierBy === '' || rowSubmittedBy.includes(supplierBy)) && 
                   (details === '' || rowDetails.includes(details)); 
        }).show();
    }

    function exportCSV() {
        var headers = [];
        $('#spend_money_register thead th').each(function () {
            headers.push($(this).text().trim());
        });
        var filteredData = [headers];
        $('#spend_money_register tbody tr:visible').each(function () {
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
        link.setAttribute("download", "exported_data.csv");
        document.body.appendChild(link); 
        link.click();
        document.body.removeChild(link);
    }
});

$(document).ready(function() {
    $('#spend_money_search_input').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#spend_money_register tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});