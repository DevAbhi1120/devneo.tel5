
$(document).ready(function () {
    $('#office_asset_register').DataTable({
        paging: false,
        searching: false,
    });

    $('#filter_status,#filter_date_received,#filter_returned_date').on('change', function () {
        applyFilters();
    });

    $("#filter_date_received").flatpickr({
        dateFormat: 'd-m-Y',
    });
    $("#filter_returned_date").flatpickr({
        dateFormat: 'd-m-Y',
    });

    $('#export_csv_button').on('click', function () {
        exportCSV();
        console.log('export_csv_button');

    });

    $('#sort_by').on('change', function () {
        // console.log('sort_by');
        applySorting();
    });

    $('#data_search').on('keyup', function () {
        // console.log('data_search');

        applySearch($(this).val());

    });

    function applyFilters() {
        var startDate = $('#filter_date_received').val();
        var endDate = $('#filter_returned_date').val();
        var status = $('#filter_status').val();

        $('#office_asset_register tbody tr').hide().filter(function () {
            var rowDate = $(this).find('td:eq(2)').text();
            var rowStatus = $(this).find('td:eq(7)').text();
            return (startDate === '' || rowDate.trim() >= startDate) &&
                (endDate === '' || rowDate.trim() <= endDate) &&
                (status === '' || rowStatus.trim() === status);
        }).show();
    }

    function applySorting() {
        var sortBy = $('#sort_by').val();
        var rows = $('#office_asset_register tbody tr').get();
    
        rows.sort(function (a, b) {
            var textA, textB;
            var columnIndex;
            var order = 1; 
            
            if (sortBy.includes('asc')) {
                order = -1;
            }
    
            switch (sortBy) {
                case 'asset_type_asc':
                case 'asset_type_desc':
                    columnIndex = 0; 
                    break;
                case 'asset_id_asc':
                case 'asset_id_desc':
                    columnIndex = 1; 
                    break;
                case 'assigned_to_asc':
                case 'assigned_to_desc':
                    columnIndex = 2; 
                    break;
                case 'date_to_employee_asc':
                case 'date_to_employee_desc':
                    columnIndex = 4;
                    break;
                case 'returned_date_asc':
                case 'returned_date_desc':
                    columnIndex = 5; 
                    break;
                case 'notes_asc':
                case 'notes_desc':
                    columnIndex = 6; 
                    break;
                case 'attachment_asc':
                case 'attachment_desc':
                    columnIndex = 7; 
                    break;
                default:
                    columnIndex = 0; 
            }
            textA = $(a).find('td').eq(columnIndex).text().toUpperCase();
            textB = $(b).find('td').eq(columnIndex).text().toUpperCase();
    
            return (textA < textB ? -1 : textA > textB ? 1 : 0) * order;
        });
    
        $.each(rows, function (index, row) {
            $('#office_asset_register tbody').append(row);
        });
    }
    
    function exportCSV() {
        console.log('exportcsv');
        var headers = [];
        $('#office_asset_register thead th').each(function () {
            headers.push($(this).text().trim());
        });
        var filteredData = [headers];
        $('#office_asset_register tbody tr:visible').each(function () {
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

    function applySearch(keyword) {
        $('#office_asset_register tbody tr').each(function () {
            var rowText = $(this).text().toUpperCase();
            if (rowText.indexOf(keyword.toUpperCase()) === -1) {
                $(this).hide();
            } else {
                $(this).show();
            }
        });
    }
});


$(document).ready(function(){
    var assetsTable = $('#assets_datatable');
    
    if (assetsTable.length) {
        assetsTable.DataTable({
            'paging': false,
            "buttons": ["excel", "pdf"]
        }).buttons().container().appendTo('#assets_datatable_wrapper .col-md-6:eq(0)');
    }

    var chartCanvas = document.getElementById('officeAssetsChart');
    
    if (!chartCanvas) return; // Agar chart element nahi hai, toh yahin stop ho jayega (No errors)

    var ctx = chartCanvas.getContext('2d');
    
    var leaveChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: assetLabel || [],
            datasets: [{
                label: 'Office Assets',
                data: assetData || [],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});



$("#date_to_employee").flatpickr({
    dateFormat: 'd-m-Y',
    minDate: "today",
    defaultDate: "{{ old('date_to_employee', isset($dateToEmployee) ? $dateToEmployee : new Date()) }}",
    onChange: function(selectedDates, dateStr, instance) {
        const selectedDate = new Date(selectedDates[0]);
        const nextDay = new Date(selectedDate);
        nextDay.setDate(selectedDate.getDate() + 1); 

        const returnedDatePicker = $("#returned_date").flatpickr();
        returnedDatePicker.set('minDate', nextDay); 
    }
});

$("#returned_date").flatpickr({
    dateFormat: 'd-m-Y',
    minDate: "today",
    defaultDate: "{{ old('returned_date', isset($returnedDate) ? $returnedDate : new Date()) }}"
});


$('#supporting_attachment').dropify({
    messages: {
        'default': 'Upload Attachment',
        'remove': 'Remove',
    },
});

var extension_format = ['png', 'jpeg', 'jpg', 'pdf', 'doc', 'docx'];

$("form[name='office-asset']").validate({
    ignore: "[contenteditable='true'].fr-element.fr-view",
    rules: {
        asset_type: {
            required: true,
        },
        asset_id: {
            required: true,
        },
        status: {
            required: true,
        },
        assigned_to: {
            required: true,
        },
        date_to_employee: {
            required: true,
        },
        returned_date: {
            required: true,
        },
        "supporting_attachment[]": {
            extension: extension_format.join('|'),
        },
    },
    messages: {
        asset_type: {
            required: "Please select asset type"
        },
        asset_id: {
            required: "Please enter your asset id"
        },
        status: {
            required: "Please select assigned user"
        },
        assigned_to: {
            required: "Please select docket date"
        },
        date_to_employee: {
            required: "Please select date received"
        },
        returned_date: {
            required: "Please select returned date"
        },
        "supporting_attachment[]": {
            extension: "Only png, jpg, pdf, doc, and docx formats are allowed.",
        },
    },
});

function formatCardNumber(input) {
    let value = input.value.replace(/[^a-zA-Z0-9]/g, '');
    if (value.length > 19) {
        value = value.substring(0, 19); 
    }
    let formattedValue = value.replace(/(\d{4})(?=\d)/g, '$1 '); 
    input.value = formattedValue;
}

function differentFormatFunction(input) {
    let value = input.value.replace(/\D/g, ''); 
    if (value.length > 11) {
        value = value.substring(0, 11); 
    }
    let formattedValue = value.replace(/(\d{3})(?=\d)/g, '$1 ').trim();
    input.value = formattedValue;
}

function allowAlphabetsAndNumbers(input) {
    let value = input.value.replace(/[^a-zA-Z0-9]/g, '');
    input.value = value; 
}

document.addEventListener('DOMContentLoaded', function () {
    const selectElement = document.getElementById('asset_type');
    const assistCodeInput = document.getElementById('assist_code');
    const assetIdInput = document.getElementById('asset_id');

    // Stop execution silently if any required element is missing
    if (!selectElement || !assistCodeInput || !assetIdInput) return;

    const assetIdContainer = assetIdInput.parentElement;
    if (!assetIdContainer) return;

    function updateAssetFields() {
        const selectedValue = selectElement.value || "";
        const selectedOption = selectElement.options[selectElement.selectedIndex] || null;
        const selectedAssistCode = selectedOption?.dataset?.assistCode || "";

        assistCodeInput.value = selectedAssistCode;
        assistCodeInput.readOnly = true;
        assistCodeInput.classList.toggle('d-none', !selectedAssistCode);

        assetIdContainer.classList.toggle('col-md-9', !!selectedAssistCode);
        assetIdContainer.classList.toggle('col-md-12', !selectedAssistCode);

        switch (selectedValue) {
            case "1":
                updateAssetInput("XXXX XXXX XXXX XXXX XXX", 23, formatCardNumber);
                break;
            case "2":
                updateAssetInput("XXX XXX XXX", 11, differentFormatFunction);
                break;
            case "6":
                updateAssetInput("NMPXXX", null, allowAlphabetsAndNumbers);
                break;
            default:
                updateAssetInput("Enter Assist Id", null, allowAlphabetsAndNumbers);
        }
    }

    function updateAssetInput(placeholder, maxLength, eventFunction) {
        assetIdInput.placeholder = placeholder;
        if (maxLength) {
            assetIdInput.setAttribute('maxlength', maxLength);
        } else {
            assetIdInput.removeAttribute('maxlength');
        }
        assetIdInput.removeEventListener('input', formatCardNumber);
        assetIdInput.removeEventListener('input', differentFormatFunction);
        assetIdInput.removeEventListener('input', allowAlphabetsAndNumbers);
        if (eventFunction) assetIdInput.addEventListener('input', eventFunction);
    }

    function formatCardNumber(event) {
        let input = event.target;
        input.value = input.value.replace(/\D/g, '').replace(/(\d{4})/g, '$1 ').trim();
    }

    function differentFormatFunction(event) {
        let input = event.target;
        input.value = input.value.replace(/\D/g, '').replace(/(\d{3})/g, '$1 ').trim();
    }

    function allowAlphabetsAndNumbers(event) {
        let input = event.target;
        input.value = input.value.replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
    }

    selectElement.addEventListener('change', updateAssetFields);
    updateAssetFields();
});

