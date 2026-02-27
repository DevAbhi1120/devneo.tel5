// Manager
$(document).ready(function() {
    $('#receive_money_register').DataTable({
        paging: false,
        searching: false,
    });
});

$(document).ready(function () {
    $('#filter_claim_no, #filter_amount').on('keyup', function () {
        applyFilters();
    });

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
        var headers = [];
        $('#receive_money_register thead th').each(function () {
            headers.push($(this).text().trim());
        });

        var filteredData = [headers];
        $('#receive_money_register tbody tr:visible').each(function () {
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
    $('#receive_money_search_input').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#receive_money_register tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});