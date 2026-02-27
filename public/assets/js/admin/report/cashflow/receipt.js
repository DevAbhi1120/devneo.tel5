// Admin
$(document).ready(function() {
    $('#reciept_summary_report_list').DataTable({
        paging: false,
        //searching: false,
        // info:false,
    });
});


$(document).ready(function () {
    $('#filter_receipt_type, #filter_submitted_by,#filter_start_date,#filter_end_date, #filter_status, #filter_claimed_value').on('change', function () {
        applyFilters();
    });
    $('#filter_submitted_by,#filter_assigned_by').on('keyup', function () {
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
        var receiptType = $('#filter_receipt_type').val();
        var submittedBy = $('#filter_submitted_by').val().toLowerCase();
        var startDate = $('#filter_start_date').val();
        var endDate = $('#filter_end_date').val();
        var formattedStartDate = formatDate(startDate);
        var formattedEndDate = formatDate(endDate);
        var status = $('#filter_status').val();
        var assignedTo =$('#filter_assigned_by').val();
        var claimValue=$('#filter_claimed_value').val();
        var minClaimValue = 0;
        var maxClaimValue = Infinity;
        if (claimValue === '<200') {
            maxClaimValue = 200;
        } else if (claimValue === '200-500') {
            minClaimValue = 200;
            maxClaimValue = 500;
        } else if (claimValue === '500-1000') {
            minClaimValue = 500;
            maxClaimValue = 1000;
        } else if (claimValue === '1000>') {
            minClaimValue = 1000;
        }
        $('#reciept_summary_report_list tbody tr').hide().filter(function () {
            var rowReceiptType = $(this).find('td:eq(2)').text().trim();
            var rowSubmittedBy = $(this).find('td:eq(3)').text().toLowerCase().trim();
            var rowDate = new Date($(this).find('td:eq(1)').text().trim());
            var rowStatus = $(this).find('td:eq(5)').text().trim();
            var rowAssignedTo = $(this).find('td:eq(4)').text().toLowerCase().trim();
            var rowClaimValue = parseFloat($(this).find('td:eq(6)').text()) || 0;

            let startDate = formattedStartDate ? new Date(formattedStartDate) : null;
            let endDate = formattedEndDate ? new Date(formattedEndDate) : null;

            return (receiptType === '' || rowReceiptType === receiptType) &&
                (submittedBy === '' || rowSubmittedBy.includes(submittedBy)) &&
                (assignedTo === '' || rowAssignedTo.includes(assignedTo)) &&
                (!startDate || rowDate >= startDate) &&
                (!endDate || rowDate <= endDate) &&
                (status === '' || rowStatus.toUpperCase() === status.toUpperCase()) && // ✅ fix here
                (rowClaimValue >= minClaimValue && rowClaimValue <= maxClaimValue);
        }).show();

    }

    function exportCSV() {
        var headers = [];
        $('#reciept_summary_report_list thead th').each(function () {
            headers.push($(this).text().trim());
        });
        var filteredData = [headers];
        $('#reciept_summary_report_list tbody tr:visible').each(function () {
            var rowData = [];
            $(this).find('td').each(function (index) {
                rowData.push($(this).text().trim());
            });
            filteredData.push(rowData);
        });
        var csvContent = "data:text/csv;charset=utf-8," + filteredData.map(row => row.join(',')).join('\n');
        var encodedUri = encodeURI(csvContent);
        var link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "Receipt Report.csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

});
