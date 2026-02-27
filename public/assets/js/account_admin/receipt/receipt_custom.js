export const ReceiptUpload = {
    InitializeDatatable: function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });
        $("#receipt_date").flatpickr({
            dateFormat: 'd-m-Y',
            defaultDate: new Date(),
        });
        let table = "#receipt_list_table";
        let columns = [
            { data: "s_no", name: "id" },
            { data: "receipt_date", name: "receipt_date" },
            { data: "recept_type", name: "recept_type" },
            { data: "claimed_value", name: "claimed_value" },
            { data: "value_ex_gst", name: "value_ex_gst" },
            { data: "submitted_by", name: "submitted_by" },
            { data: "status", name: "status" },
            { data: "action", name: "action", orderable: false, searchable: false }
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
                    targets: [0, 5],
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
                api.columns([1,2,3,4,5,6,7]).every(function (colIdx) {
                    var cell = $(table).find('.filters th').eq(
                        $(api.column(colIdx).header()).index()
                    );
                    var title = $(cell).text();
                    if (colIdx === 1 || colIdx === 5) {
                        $(cell).html('<input type="text" id="receipt_' + colIdx + '" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');
                    }
                    if (colIdx === 2) {
                        ReceiptUpload.ReceptTypeFilterHtml(cell, colIdx);
                    }
                    if (colIdx === 6) {
                        ReceiptUpload.StatusFilterHtml(cell, colIdx);
                    }
                    if (colIdx === 3 || colIdx === 4 || colIdx === 7) {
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
                'remove': 'Remove',
            },
        });
        $('.textarea').wysihtml5();
        var signature_format = ['png','jpeg','jpg'];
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
        $(cell).html('<select id="receipt_'+colIdx+'" class="form-select"><option value="">SELECT</option><option value="2">UNPROCESSED</option><option value="3">PROCESSED</option></select>');
    },
    tooltip:function(){
      $('.action-tooltip').tooltip();
   },
    ReceiptTotalCalculation: function() {
        let grand_total = 0;
        $("#receipt_table_body tr").each(function() {
            let value = $(this).find('td:nth-child(3) input.debit_value').val();
            if (value && $.trim(value) !== '') {
                grand_total += parseFloat(value);
            }
        });
        grand_total = parseFloat(grand_total.toFixed(2));
        $("#receipt_total_val").text(`$${grand_total}`);
        $("#total_receipt_amount").val(grand_total);
        let claimedValue = parseFloat($('#claimed_value').val()) || 0;
        if (grand_total > claimedValue) {
            $('#error-message')
                .text('Sum of items exceeds Total Receipt Value (Inc. GST)!')
                .show();
        } else if (grand_total < claimedValue && grand_total > 0) {
            $('#error-message')
                .text('Sum of items must exactly equal Total Receipt Value (Inc. GST).')
                .show();
        } else {
            $('#error-message').hide();
        }
        return grand_total;
    }
};
$(document).ready(function() {
    // Initialize plugins
    $('.select2').select2();
    $('#card_photo').dropify();
    $("#receipt_date").flatpickr({
        dateFormat: 'd-m-Y',
        defaultDate: 'today'
    });
    // GST calculation: Total (Inc. GST) → Exc. GST
    $('#claimed_value').on('input', function() {
        let inputValue = parseFloat($(this).val());
        if (!isNaN(inputValue) && inputValue >= 0) {
            let valueExGst = (inputValue * 100) / 110; // 10% GST
            $('#value_ex_gst').val(valueExGst.toFixed(2));
        } else {
            $('#value_ex_gst').val('');
        }
        ReceiptUpload.ReceiptTotalCalculation(); // Re-check totals
    });
    
    
// Receipt Type → Show/Hide & Load Card Details
$(document).ready(function() {
    $('#recept_type').on('change', function() {
        let typeId = $(this).val();
        if(typeId) {
            $('#card_detail_wrapper').show();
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
    
    
    // Category → Item AJAX population
    function populateItems(categorySelect) {
        let category_id = categorySelect.val();
        let route = categorySelect.data('route');
        if (category_id) {
            $.ajax({
                type: "POST",
                url: route,
                data: { type: category_id },
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.status === 'success') {
                        let itemSelect = categorySelect.parent().next('td').find('select.item');
                        itemSelect.prop('disabled', false);
                        itemSelect.find('option:not(:first)').remove();
                        itemSelect.append(response.html);
                    }
                }
            });
        } else {
            let itemSelect = categorySelect.parent().next('td').find('select.item');
            itemSelect.prop('disabled', true).find('option:not(:first)').remove();
        }
    }
    $(document).delegate('.debit_category', 'change', function() {
        populateItems($(this));
    });
    // Populate on page load if old value exists
    $('.debit_category').each(function() {
        if ($(this).val()) {
            populateItems($(this));
        }
    });
    // Add more rows
    $(document).delegate('.add-more-receipt-item', 'click', function() {
        let row = $(this).closest('tr').clone();
        let row_count = $('#receipt_table_body tr').length;
        row.find('select, input[type="number"], input[type="checkbox"]').each(function() {
            $(this).val('').prop('checked', false);
            let name = $(this).attr('name');
            if (name) {
                name = name.replace(/\[\d+\]/, '[' + row_count + ']');
                $(this).attr('name', name);
            }
            let id = $(this).attr('id');
            if (id) {
                id = id.replace(/_(\d+)$/, '_' + row_count);
                $(this).attr('id', id);
            }
        });
        // Fix labels 'for' attribute
        row.find('label').each(function() {
            let forAttr = $(this).attr('for');
            if (forAttr) {
                forAttr = forAttr.replace(/_(\d+)$/, '_' + row_count);
                $(this).attr('for', forAttr);
            }
        });
        // Disable item select until category chosen
        row.find('select.item').prop('disabled', true).find('option:not(:first)').remove();
        // Replace add button with remove
        row.find('.add-more-receipt-item').replaceWith('<a href="javascript:void(0)" class="btn btn-danger remove-receipt-item"><i class="fa fa-trash"></i></a>');
        $('#receipt_table_body').append(row);
        ReceiptUpload.ReceiptTotalCalculation();
    });
    // Remove row
    $(document).delegate('.remove-receipt-item', 'click', function() {
        if ($('#receipt_table_body tr').length > 1) {
            $(this).closest('tr').remove();
            ReceiptUpload.ReceiptTotalCalculation();
        } else {
            alert('At least one item row is required.');
        }
    });
    // Update total on value change
    $('#receipt_table_body').delegate('.debit_value', 'input keyup', function() {
        let value = parseFloat($(this).val()) || 0;
        if (value < 0) $(this).val(0);
        ReceiptUpload.ReceiptTotalCalculation();
    });
    // Strict form submission validation
    $('#receipt_create').on('submit', function(e) {
        let claimedValue = parseFloat($('#claimed_value').val()) || 0;
        let totalItems = parseFloat($('#total_receipt_amount').val()) || 0;
        if (totalItems !== claimedValue) {
            e.preventDefault();
            if (totalItems > claimedValue) {
                $('#error-message').text('Sum of item values cannot exceed Total Receipt Value (Inc. GST).').show();
            } else {
                $('#error-message').text('Sum of item values must exactly equal Total Receipt Value (Inc. GST).').show();
            }
            $('html, body').animate({ scrollTop: $('#receipt_total_row').offset().top }, 500);
        }
    });
    // Initial total calculation
    ReceiptUpload.ReceiptTotalCalculation();
});