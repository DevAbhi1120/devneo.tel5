export const ReceiptUpload = {
    InitializeDatatable: function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });
        
        // $("#receipt_date").flatpickr({
        //     dateFormat: 'd-m-Y',
        //     defaultDate: new Date(),
        //     minDate: "today"
        // });
        $("#receipt_date").flatpickr({
            dateFormat: 'd-m-Y',
            defaultDate: (function () {
                const today = new Date();
                const day = String(today.getDate()).padStart(2, '0');
                const month = String(today.getMonth() + 1).padStart(2, '0');
                const year = today.getFullYear();
                return `${day}-${month}-${year}`;
            })(),
            maxDate: "today"
        });

        let table = "#receipt_list_table";
        let columns = [
            { data: "s_no", name: "id" },
            { data: "receipt_date", name: "receipt_date" },
            { data: "recept_type", name: "recept_type" },
            { data: "card_detail", name: "card_detail" },
            { data: "claimed_value", name: "claimed_value" },
            { data: "value_ex_gst", name: "value_ex_gst" },
            { data: "submitted_by", name: "submitted_by" },
            { data: "notes", name: "notes" },
            { data: "status", name: "status" },
            { data: "action", name: "action", orderable: false, searchable: false },
            
        ];
        var count = $(table).data('count');
        if (count > 0) {
            if ($(table).find('.filters').length == 0) {
                $(table + ' thead tr')
                    .clone(true)
                    .addClass('filters')
                    .appendTo(table + ' thead');
                $('.filters').find('th:eq(0),th:eq(5)').empty();
            }
        }
        let action = $(table).data('action');
        $(table).DataTable({
            columnDefs: [
                {
                    targets: [0],
                    orderable: false
                }
            ],
            orderCellsTop: true,
            order: [[0, 'desc']],
            processing: true,
            pageLength: 20,
            serverSide: true,
            searching: true,
            bLengthChange: false,
            language: {
                loadingRecords: '&nbsp;',
                processing: '<div class="ajaxspinner"></div>'
            },
            ajax: {
                url: action,
                type: "post",
                dataType: "json",
            },
            columns: columns,
            fixedHeader: false,
            initComplete: function () {
                var api = this.api();
                api.columns([1,2,3,4,5,6,7,8,9]).every(function (colIdx) {
                    var cell = $(table).find('.filters th').eq(
                        $(api.column(colIdx).header()).index()
                    );
                    var title = $(cell).text();
                    if (colIdx === 1 || colIdx === 6) {
                        $(cell).html('<input type="text" id="receipt_' + colIdx + '" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');
                    }
                    if (colIdx === 2) {
                        ReceiptUpload.ReceptTypeFilterHtml(cell, colIdx);
                    }
                    if (colIdx === 8) {
                        ReceiptUpload.StatusFilterHtml(cell, colIdx);
                    }
                    if (colIdx === 4 || colIdx === 5 || colIdx === 7 ||  colIdx === 9 || colIdx === 3) {
                         $(cell).html('')
                    }
                    $('#receipt_' + colIdx, $('.filters th').eq($(api.column(colIdx).header()).index()))
                        .off('keyup change')
                        .on('keyup change', function (e) {
                            e.stopPropagation();
                            $(this).attr('title', $(this).val());
                            api.column(colIdx)
                                .search(this.value || '', this.value !== '', this.value === '')
                                .draw();
                        });
                });
                $("#receipt_1").flatpickr({ dateFormat: 'd-m-Y' });
            }
        });
        $(table).tooltip({
            selector: '[data-toggle=tooltip]'
        });
    },

    AddReceiptFormValidation:function(){
        $("#approval_date").flatpickr({minDate: "today",dateFormat:'d-m-Y'});
        $('#user_signature').dropify({
            messages: {
                'default': 'Upload Signature',
                'remove':  'Remove',
            },
        });
        $('.textarea').wysihtml5();	
        var signature_format            = ['png','jpeg','jpg'];
        $("form[name='action-receipt']").validate({
            ignore: "[contenteditable='true'].fr-element.fr-view",
            rules: {
                approval_date: {
                    required: true,
                },
                user_signature:{
                    required: true,
                    extension: signature_format.join('|')
                },
            },
            messages: {
                user_signature:{
                    required:"Please upload signature",
                    extension:"Only png,jpg format is allowed."
                }
            }
        });
    },

    ReceptTypeFilterHtml:function(cell,colIdx){
        $(cell).html('<select id="receipt_'+colIdx+'" class="form-select"><option value="">SELECT</option><option value="1">Credit Card</option><option value="2">Fuel Card</option><option value="3">Expense Claim</option><option value="4">Bunnings</option></select>');
    },

    StatusFilterHtml:function(cell,colIdx){
        $(cell).html('<select id="receipt_'+colIdx+'" class="form-select"><option value="">SELECT</option><option value="1">TO BE APPROVED</option><option value="2">UNPROCESSED</option><option value="3">PROCESSED</option></select>');
    },

    DebitTotalCalculation:function(){
        var total       =  0;
        var grand_total =  0;
        $("#debit_total_val").empty();
        $( "#direct_debit_table_list tr" ).each(function() {
            total           = $( this ).find('td:nth-child(3) input').val();
            if(typeof total !== 'undefined' && $.trim(total) !== ''){
                grand_total   +=  parseFloat(total);
            }
        });
        if(grand_total > 0 && typeof grand_total !== 'undefined'){
            $("#debit_total_val").text(grand_total);
            $("#total_debit_amount").val(grand_total);
        }else{
            $("#total_debit_amount").val('');
        }
    },
   tooltip:function(){
      $('.action-tooltip').tooltip();
   }
};

$(document).ready(function() {
    $('#recept_type').on('change', function() {
        alert('hello');
        let typeId = $(this).val();
        if(typeId) {
            $('#card_detail_wrapper').show(); // show the card dropdown
            let url = getReceiptTypeCardsURL.replace('__ID__', typeId);
            $.ajax({
                url: url,
                type: 'GET',
                success: function(data) {
                    $('#card_detail').empty().append('<option value="">SELECT</option>');
                    $.each(data, function(index, card) {
                        $('#card_detail').append('<option value="' + card.id + '">' + card.card_name + '</option>');
                    });
                }
            });
        } else {
            $('#card_detail_wrapper').hide();
            $('#card_detail').empty().append('<option value="">SELECT</option>');
        }
    });
});

$(document).ready(function () {
    $('#item_value').on('input', function () {
        let inputValue = parseFloat($(this).val());

        if (!isNaN(inputValue)) {
            $('#claimed_value').val(inputValue.toFixed(2));

            let valueExcludingGst = (inputValue * 100) / 110; // 10% GST included
            $('#value_ex_gst').val(valueExcludingGst.toFixed(2));
        } else {
            $('#claimed_value').val('');
            $('#value_ex_gst').val('');
        }
    });
});

// $(document).ready(function() {
//     $('#claimed_value').on('input', function() {
//         let inputValue = parseFloat($(this).val());
//         if (!isNaN(inputValue)) {
//             let GstValue = (inputValue * 100) / (100 + 10);
//             // $('#value_ex_gst').val(Math.round(GstValue));
//             $('#value_ex_gst').val(GstValue.toFixed(2));
//         } else {
//             $('#value_ex_gst').val('');
//         }
//     });
// });

// $(document).ready(function () {
//     let requiredFields = {};

//     // Loop through all labels with asterisk to find the associated input/select
//     $("label:has(span.danger)").each(function () {
//         let fieldId = $(this).attr("for");
//         if (fieldId) {
//             requiredFields[fieldId] = { required: true };
//         }
//     });

//     // Initialize jQuery Validation
//     $("#receipt_create").validate({
//         rules: requiredFields,
//         errorElement: "span",
//         errorClass: "text-danger",
//         errorPlacement: function (error, element) {
//             if (element.hasClass("select2")) {
//                 error.insertAfter(element.next("span.select2"));
//             } else {
//                 error.insertAfter(element);
//             }
//         }
//     });

//     // Optional: Manually validate select2 elements
//     $(".select2").on("change", function () {
//         $(this).valid();
//     });
// });

$(document).ready(function () {
    let requiredFields = {};
    $("label:has(span.danger)").each(function () {
        let fieldId = $(this).attr("for");
        if (fieldId) {
            requiredFields[fieldId] = { required: true };
        }
    });
    requiredFields['project_code'] = { required: true };
    requiredFields['item_value'] = { required: true, number: true };
    requiredFields['job_item'] = { required: true };
    requiredFields['job_code'] = { required: true };
    requiredFields['card_photo'] = { required: true, extension: "jpg|jpeg|png|gif|webp" };
    $("#receipt_create").validate({
        rules: requiredFields,
        errorElement: "span",
        errorClass: "text-danger",
        errorPlacement: function (error, element) {
            if (element.hasClass("select2")) {
                error.insertAfter(element.next("span.select2"));
            } else if (element.hasClass("dropify")) {
                error.insertAfter(element.closest(".dropify-wrapper"));
            } else {
                error.insertAfter(element);
            }
        }
    });
    $(".select2").on("change", function () {
        $(this).valid();
    });
});

$(document).ready(function() {
    $('#item_value').on('blur', function() {
        var value = parseFloat($(this).val());
        if (!isNaN(value)) {
            $(this).val(value.toFixed(2)); 
        }
    });
});

$(document).ready(function() {
    $('#item_value, #claimed_value').on('blur', function() {
        var value = parseFloat($(this).val());
        if (!isNaN(value)) {
        $(this).val(value.toFixed(2)); // Add .00 or .## formatting
        }
    });
});
$(document).delegate(".add-more-debit-value", "click", function() {
    var row         = $(this).closest('tr').clone();
    var row_count   = $('#direct_debit_table_list tr').length-1;
    var mode        = $(this).data('mode');
    if(mode == 'edit'){
        row_count = parseInt(row_count) + 1;
    }
    row.find('select,input[type="text"]').val('').each(function() {
        var name  = $(this).attr('name');
        name      = name.replace(/\d+/, row_count);
        $(this).attr('name', name);
        var id    = $(this).attr('id');
        id        = id.replace(/\d+/, row_count);
        $(this).attr('id', id);
        if(mode == 'edit'){
            if ($(this).hasClass('item')) {
                $(this).prop('disabled', true);
                $(this).find('option:not(:first)').remove();
            }
        }
    });
    row.find('.add-more-debit-value').replaceWith('<a href="javascript:void(0)" class="btn btn-danger remove-debit-value"><i class="fa fa-trash"></i></a>');
    $('#direct_debit_table_list').append(row);
    $('#debit_total_row').remove();
    $('#direct_debit_table_list').append('<tr id="debit_total_row"><td colspan="2" class="text-center text-uppercase">Total Debit Value</td><td id="debit_total_val"></td></tr>');
    ReceiptUpload.DebitTotalCalculation();
});

$(document).delegate(".remove-debit-value", "click", function() {
    $(this).closest('tr').remove();
    ReceiptUpload.DebitTotalCalculation();
});
$("#direct_debit_table_list").delegate(".debit_value", "keyup", function() {
    var value = $(this).val();
    var row   = $(this).closest('tr');
    if((typeof value !== 'undefined' && $.trim(value) !== '')){
        ReceiptUpload.DebitTotalCalculation();
    }else{
        ReceiptUpload.DebitTotalCalculation();
    }
});

$(document).ready(function() {
    function populateItems(categorySelect) {
        var category_id = categorySelect.val();
        var route = categorySelect.data('route');
        var obj = categorySelect;
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "POST",
            url: route,
            data: {'type': category_id},
            dataType: "json",
            success: function(response) {
                if (response.status == 'success') {
                    var selectElement = obj.parent().next('td').find('select');
                    selectElement.prop('disabled', false);
                    selectElement.find('option:not(:first)').remove();
                    selectElement.append(response.html);
                    var selectedItemId = obj.parent().next('td').find('input[type="hidden"]').val();
                    if (selectedItemId) {
                        selectElement.val(selectedItemId);
                    }
                }
            }
        });
    }

    $(document).delegate('.debit_category', "change", function() {
        populateItems($(this));
    });

    $('.debit_category').each(function() {
        if ($(this).val() !== '') {
            populateItems($(this));
        }
    });
});


$(document).ready(function () {
    $('#receipt_process_csv').on('click', function () {
        var excludedFields = [7];
        exportTableToCSV('receipt_listing.csv', 'receipt_list_table', excludedFields);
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

    // Trigger download

    var csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
    var downloadLink = document.createElement("a");
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = "none";
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}