// Manager
$(document).ready(function() {
    $('#receive_money_register').DataTable({
        paging: false,
        searching: false,
    });
});


$(document).ready(function () {
 
    // Event listener for real-time search on "Submitted By"
    $('#filter_claim_no, #filter_amount').on('keyup', function () {
        applyFilters();
    });

    // Event listener for export button click
    $('#export_csv_button').on('click', function () {
        exportCSV();
    });

    function applyFilters() {
        var claimNo = $('#filter_claim_no').val().toLowerCase();
        var amount = $('#filter_amount').val().toLowerCase();

        $('#receive_money_register tbody tr').each(function() {
            var claimNumber = $(this).find('td:nth-child(2)').text().toLowerCase();
            var rowAmount = $(this).find('td:nth-child(4)').text().toLowerCase();

            var claimNoMatch = claimNumber.includes(claimNo);
            var amountMatch = rowAmount.includes(amount);

            if (claimNoMatch && amountMatch) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    }

    function exportCSV() {
        // Get column headers
        var headers = [];
        $('#receive_money_register thead th').each(function () {
            headers.push($(this).text().trim());
        });

        // Fetch filtered data
        var filteredData = [headers];
        $('#receive_money_register tbody tr:visible').each(function () {
            var rowData = [];
            $(this).find('td').each(function () {
                rowData.push($(this).text().trim());
            });
            filteredData.push(rowData);
        });

        // Convert data to CSV format
        var csvContent = "data:text/csv;charset=utf-8," + filteredData.map(row => row.join(',')).join('\n');

        // Create a download link and trigger the download
        var encodedUri = encodeURI(csvContent);
        var link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "exported_data.csv");
        document.body.appendChild(link); // Required for Firefox
        link.click();
        document.body.removeChild(link);
    }
});
