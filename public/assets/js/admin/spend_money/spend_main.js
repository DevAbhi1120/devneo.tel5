$(document).ready(function() {
    // Initialize Flatpickr for dates
    $("#transaction_date").flatpickr({
        dateFormat: 'd-m-Y',
        defaultDate: 'today'  // Transaction date defaults to today
    });
    $("#payment_date").flatpickr({
        dateFormat: 'd-m-Y'
    });

    // Auto-calculate Value (EXC. GST) from Value (INC. GST) - readonly field
    $('#value').on('input', function() {
        let inputValue = parseFloat($(this).val().replace(/,/g, '')) || 0;
        if (inputValue > 0) {
            let valueExGst = (inputValue / 1.1).toFixed(2);  // 10% GST
            $('#value_ex_gst').val(valueExGst);
        } else {
            $('#value_ex_gst').val('');
        }
        calculateTotal();
        // Re-apply cap to all allocation fields if Inc GST changed
        $('.spend_value').trigger('blur');
    });

    // Load Items via AJAX when Category changes
    function populateItems(categorySelect) {
        let category_id = categorySelect.val();
        let route = categorySelect.data('route');
        if (!category_id) {
            categorySelect.closest('td').next('td').find('select.item')
                .prop('disabled', true)
                .empty()
                .append('<option value="">SELECT ITEM</option>');
            return;
        }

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
                    let itemSelect = categorySelect.closest('td').next('td').find('select.item');
                    itemSelect.prop('disabled', false)
                        .find('option:not(:first)')
                        .remove()
                        .end()
                        .append(response.html);
                }
            },
            error: function() {
                console.log('AJAX error: Could not load items.');
            }
        });
    }

    // Category change (works on dynamic rows)
    $(document).on('change', '.spend_category', function() {
        populateItems($(this));
    });

    // Pre-load items if category already selected (old input / edit mode)
    $('.spend_category').each(function() {
        if ($(this).val()) {
            populateItems($(this));
        }
    });

    // Auto-cap allocation value on blur (prevents sum > Inc GST)
    $(document).on('blur', '.spend_value', function() {
        let incGst = parseFloat($('#value').val().replace(/,/g, '')) || 0;
        if (incGst <= 0) {
            $(this).val('');
            calculateTotal();
            return;
        }

        let thisInput = $(this);
        let thisVal = parseFloat(thisInput.val().replace(/,/g, '')) || 0;

        // Sum of all other allocations
        let otherSum = 0;
        $('.spend_value').not(thisInput).each(function() {
            let val = parseFloat($(this).val().replace(/,/g, '')) || 0;
            otherSum += val;
        });

        let remaining = incGst - otherSum;

        // Auto-adjust if entered value exceeds remaining
        if (thisVal > remaining) {
            thisInput.val(remaining.toFixed(2));
        }

        calculateTotal();
    });

    // Real-time total display (no real-time mismatch error)
    function calculateTotal() {
        let total = 0;
        $('.spend_value').each(function() {
            let val = parseFloat($(this).val().replace(/,/g, '')) || 0;
            total += val;
        });
        $('#spend_total_val').text(total > 0 ? '$' + total.toFixed(2) : '');
        $('#total_spend_amount').val(total > 0 ? total.toFixed(2) : '');
    }

    // Trigger total on allocation input
    $(document).on('input', '.spend_value', calculateTotal);

    // Add more rows
    $(document).on('click', '.add-more-spend-value', function() {
        let rowCount = $('#spend_money_table_list > tr:not(#spend_total_row)').length - 1; // Exclude header & total
        let newRow = $(this).closest('tr').clone();

        newRow.find('select, input[type="text"]').val('');
        newRow.find('[name], [id]').each(function() {
            let name = $(this).attr('name');
            let id = $(this).attr('id');
            if (name) $(this).attr('name', name.replace(/\[\d+\]/, '[' + rowCount + ']'));
            if (id) $(this).attr('id', id.replace(/_(\d+)$/, '_' + rowCount));
        });

        newRow.find('select.item')
            .prop('disabled', true)
            .empty()
            .append('<option value="">SELECT ITEM</option>');

        newRow.find('.add-more-spend-value')
            .replaceWith('<a href="javascript:void(0)" class="btn btn-danger remove-spend-value"><i class="fa fa-trash"></i></a>');

        $('#spend_total_row').before(newRow);
        calculateTotal();
    });

    // Remove row
    $(document).on('click', '.remove-spend-value', function() {
        $(this).closest('tr').remove();
        calculateTotal();
    });

    // Form submission: Bootstrap validation + exact match check ONLY on submit
    $('form.needs-validation').on('submit', function(e) {
        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        } else {
            let incGst = parseFloat($('#value').val().replace(/,/g, '')) || 0;
            let itemsTotal = parseFloat($('#total_spend_amount').val()) || 0;

            if (Math.abs(incGst - itemsTotal) > 0.01) {
                e.preventDefault();
                $('#error-message')
                    .text(`The total of allocated values ($ ${itemsTotal.toFixed(2)}) must exactly equal Value (Inc. GST) ($ ${incGst.toFixed(2)}).`)
                    .show();
            } else {
                $('#error-message').hide();
            }
        }
        $(this).addClass('was-validated');
    });

    // Clear previous mismatch error when user starts typing anywhere
    $(document).on('input', 'input, select, textarea', function() {
        $('#error-message').hide();
    });

    // Initial calculation
    calculateTotal();
});

// Keep your existing debit object for DataTable on listing page
export const debit = {
    DirectDebitDataTable: function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        let table = "#spend_money_list";
        let columns = [{"mData": "supplier"},{"mData": "payment_date"},{"mData": "total_amount"},{"mData": "action"}];
        let action = $(table).data('action');

        $(table).DataTable({
            columnDefs: [
                { targets: 3, orderable: false },
                { targets: ':not(.filters) :input', orderable: false }
            ],
            order: [[2, 'desc']],
            processing: true,
            pageLength: 20,
            language: {
                loadingRecords: '&nbsp;',
                processing: '<div class="ajaxspinner"></div>'
            },
            serverSide: true,
            searching: true,
            bLengthChange: false,
            ajax: {
                url: action,
                type: "post",
                dataType: "json",
            },
            aoColumns: columns,
            fixedHeader: false,
            initComplete: function() {
                var api = this.api();
                api.columns([0,1,2]).eq(0).each(function(colIdx) {
                    var cell = $(table).find('.filters th').eq($(api.column(colIdx).header()).index());
                    var title = $(cell).text();
                    $(cell).html('<input type="text" id="spend_money_'+colIdx+'" class="form-control filter-input" placeholder="Search ' + title + '" />');
                    $(table).find('#spend_money_'+colIdx).on('keyup change', function() {
                        api.column(colIdx).search(this.value).draw();
                    });
                });
            }
        });
        $(table).tooltip({ selector: '[data-toggle=tooltip]' });
    },
    tooltip: function() {
        $('.action-tooltip').tooltip();
    }
};