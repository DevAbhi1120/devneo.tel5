import { docket } from './docket_main.js';

$(document).ready(function () {
    const formName = $('form[name]').attr('name');
    $.ajaxSetup({
       headers: {
          'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
       }
    });
    if (formName) {
        docket.DocketValidation(formName); // pass it dynamically
    }
    docket.IsInvoiceValidation();
    docket.tooltip();
    $('#docket_list_table').DataTable({
        "columnDefs": [
            // { "orderable": false, "targets": [6, 7, 8] }
            { "orderable": false, "targets": [7] }
        ]
    });
});

$(document).ready(function () {
    $('#docket_process_csv').on('click', function () {
        var excludedFields = [7];
        exportTableToCSV('docket_list.csv', 'docket_list_table', excludedFields);
    });
});
 
function exportTableToCSV(filename, tableId, excludeIndices) {
    var csv = [];
    var rows = document.querySelectorAll('#' + tableId + ' tr');
    rows.forEach(function (row) {
        var rowData = [];
        row.querySelectorAll("th, td").forEach(function (cell, index) {
            if (!excludeIndices.includes(index)) {
                let text = cell.innerText.replace(/(\r\n|\n|\r)/gm, '').trim();
                rowData.push('"' + text + '"');
            }
        });
        csv.push(rowData.join(","));
    });
    var csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
    var downloadLink = document.createElement("a");
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = "none";
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}

