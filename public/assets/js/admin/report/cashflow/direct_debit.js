// Admin
$(document).ready(function() {
    $('#direct_report_list').DataTable({
        paging:false,
        searching:false
    });
});

$(document).ready(function () {
    if ($('.select2').length > 0) {
        $('.select2').select2();
    }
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
        var recurringType = $('#filter_recurring_type').val();
        var supplierBy = $('#filter_supplier_by').val()?.toLowerCase().trim() || '';
        var startDateInput = $('#filter_start_date').val();
        var endDateInput = $('#filter_end_date').val();

        var formattedStartDate = startDateInput ? new Date(startDateInput) : null;
        var formattedEndDate = endDateInput ? new Date(endDateInput) : null;

        $('#direct_report_list tbody tr').hide().filter(function () {
            var rowSupplier = $(this).find('td:eq(0)').text().toLowerCase().trim();
            var rowDateText = $(this).find('td:eq(1)').text().trim(); // dd-mm-yyyy
            var rowRecurringType = $(this).find('td:eq(2)').text().trim();

            // ✅ Date parse (dd-mm-yyyy → Date object)
            var rowDateParts = rowDateText.split('-');
            var rowDate = rowDateParts.length === 3
                ? new Date(rowDateParts[2], rowDateParts[1] - 1, rowDateParts[0])
                : new Date(rowDateText);

            return (
                (recurringType === '' || rowRecurringType === recurringType) &&
                (supplierBy === '' || rowSupplier.includes(supplierBy)) &&
                (!formattedStartDate || rowDate >= formattedStartDate) &&
                (!formattedEndDate || rowDate <= formattedEndDate)
            );
        }).show();
    }


    function exportCSV() {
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