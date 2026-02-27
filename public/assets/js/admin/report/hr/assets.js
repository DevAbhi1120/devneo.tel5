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
    });

    $('#sort_by').on('change', function () {
        applySorting();
    });

    $('#data_search').on('keyup', function () {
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
    $('#assets_datatable').DataTable({
        'paging':false,
        "buttons": ["excel","pdf"]
    }).buttons().container().appendTo('#assets_datatable_wrapper .col-md-6:eq(0)');

    var ctx = document.getElementById('officeAssetsChart').getContext('2d');
    var leaveChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: assetLabel,
            datasets: [{
                label: 'Office Assets',
                data: assetData,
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
})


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

document.addEventListener('DOMContentLoaded', function() {
    const selectElement = document.getElementById('asset_type');
    const assistCodeInput = document.getElementById('assist_code');
    const assetIdInput = document.getElementById('asset_id');
    const assetIdContainer = assetIdInput.parentElement;

    function updateAssetFields() {
        const selectedValue = selectElement.value;
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const selectedAssistCode = selectedOption.dataset.assistCode;
        
        // assetIdInput.value = "";
        assistCodeInput.value = "";

        if (selectedAssistCode) {
            assistCodeInput.value = selectedAssistCode;
            assistCodeInput.classList.remove('d-none');
            assistCodeInput.readOnly = true;
        } else {
            assistCodeInput.classList.add('d-none');
            assistCodeInput.readOnly = true;
        }

        if (assistCodeInput.classList.contains('d-none')) {
            assetIdContainer.classList.remove('col-md-9');
            assetIdContainer.classList.add('col-md-12');
        } else {
            assetIdContainer.classList.remove('col-md-12');
            assetIdContainer.classList.add('col-md-9');
        }

        switch (selectedValue) {
            case "1":
                assetIdInput.placeholder = "XXXX XXXX XXXX XXXX XXX";
                assetIdInput.setAttribute('maxlength', '23');
                assetIdInput.removeEventListener('input', differentFormatFunction);
                assetIdInput.addEventListener('input', formatCardNumber);
                break;
            case "2":
                assetIdInput.placeholder = "XXX XXX XXX";
                assetIdInput.setAttribute('maxlength', '11');
                assetIdInput.removeEventListener('input', formatCardNumber);
                assetIdInput.addEventListener('input', differentFormatFunction);
                break;
            case "6":
                assetIdInput.placeholder = "NMPXXX";
                assetIdInput.removeEventListener('input', formatCardNumber);
                assetIdInput.removeEventListener('input', differentFormatFunction);
                assetIdInput.addEventListener('input', allowAlphabetsAndNumbers);
                break;
            default:
                assetIdInput.placeholder = "Enter Assist Id";
                assetIdInput.removeEventListener('input', formatCardNumber);
                assetIdInput.removeEventListener('input', differentFormatFunction);
                assetIdInput.addEventListener('input', allowAlphabetsAndNumbers);
        }
    }
    selectElement.addEventListener('change', updateAssetFields);
    updateAssetFields();
});

// function formatCardNumber(input) {
//     let value = input.value.replace(/[^a-zA-Z0-9]/g, ''); // Allow alphabets and numbers
//     if (value.length > 19) {
//         value = value.substring(0, 19);
//     }
//     let formattedValue = value.replace(/(\d{4})(?=\d)/g, '$1 '); 
//     input.value = formattedValue;
// }

// function differentFormatFunction(input) {
//     let value = input.value.replace(/[^a-zA-Z0-9]/g, ''); // Allow alphabets and numbers
//     if (value.length > 11) {
//         value = value.substring(0, 11);
//     }
//     let formattedValue = value.replace(/(\d{3})(?=\d)/g, '$1 ').trim();
//     input.value = formattedValue;
// }

// function allowAlphabetsAndNumbers(input) {
//     // Remove anything that's not a letter or number
//     let value = input.value.replace(/[^a-zA-Z0-9]/g, ''); // Allow alphabets and numbers only
    
//     input.value = value; // Set the cleaned value
// }

// document.addEventListener('DOMContentLoaded', function() {
//     const selectElement = document.getElementById('asset_type');
//     const assistCodeInput = document.getElementById('assist_code');
//     const assetIdInput = document.getElementById('asset_id');
//     const assetIdContainer = assetIdInput.parentElement;

//     function updateAssetFields() {
//         const selectedValue = selectElement.value;
//         const selectedOption = selectElement.options[selectElement.selectedIndex];
//         const selectedAssistCode = selectedOption.dataset.assistCode;

//         assetIdInput.value = "";
//         assistCodeInput.value = "";

//         if (selectedAssistCode) {
//             assistCodeInput.value = selectedAssistCode;
//             assistCodeInput.classList.remove('d-none');
//             assistCodeInput.readOnly = true;
//         } else {
//             assistCodeInput.classList.add('d-none');
//             assistCodeInput.readOnly = true;
//         }

//         if (assistCodeInput.classList.contains('d-none')) {
//             assetIdContainer.classList.remove('col-md-9');
//             assetIdContainer.classList.add('col-md-12');
//         } else {
//             assetIdContainer.classList.remove('col-md-12');
//             assetIdContainer.classList.add('col-md-9');
//         }

//         switch (selectedValue) {
//             case "1":
//                 assetIdInput.placeholder = "XXXX XXXX XXXX XXXX XXX";
//                 assetIdInput.setAttribute('maxlength', '23');
//                 assetIdInput.removeEventListener('input', differentFormatFunction);
//                 assetIdInput.addEventListener('input', formatCardNumber);
//                 break;
//             case "2":
//                 assetIdInput.placeholder = "XXX XXX XXX";
//                 assetIdInput.setAttribute('maxlength', '11');
//                 assetIdInput.removeEventListener('input', formatCardNumber);
//                 assetIdInput.addEventListener('input', differentFormatFunction);
//                 break;
//             case "6":
//                 assetIdInput.placeholder = "NMPXXX";
//                 assetIdInput.removeEventListener('input', formatCardNumber);
//                 assetIdInput.removeEventListener('input', differentFormatFunction);
//                 break;
//             default:
//                 assetIdInput.placeholder = "Enter Assist Id";
//                 assetIdInput.removeEventListener('input', formatCardNumber);
//                 assetIdInput.removeEventListener('input', differentFormatFunction);
//         }
//     }
//     selectElement.addEventListener('change', updateAssetFields);
//     updateAssetFields();
// });
