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
                    // Pre-select the item if it's in edit mode and item id is available
                    var selectedItemId = obj.parent().next('td').find('input[type="hidden"]').val();
                    if (selectedItemId) {
                        selectElement.val(selectedItemId);
                    }
                }
            }
        });
    }
    // Handle category change event
    $(document).delegate('.receive_category', "change", function() {
        populateItems($(this));
    });
    // Pre-populate items on page load for edit mode
    $('.receive_category').each(function() {
        if ($(this).val() !== '') {
            populateItems($(this));
        }
    });
});
export const debit = {
    // your configuration object here
    DirectDebitDataTable:function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });
        let table = "receive_money_list_datatable";
        table = "#"+table;
        let columns = [{"mData": "transaction_date"},{"mData": "from"},{"mData": "detail"},{"mData": "value"},{"mData": "code_to"},{"mData": "cost_code"},{"mData": "total_amount"},{"mData": "action"}];
        var count = $(table).data('count');
        /*if (count > 0) {
            if($(table).find('.filters').length == 0){
                $(table + ' thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo(table+' thead');
                $('.filters').find('th:eq(0),th:eq(5)').empty();
            }
        }*/
        let action = $(table).data('action');
        $(table).DataTable({
            columnDefs: [
                {
                    targets: 7,
                    orderable: false
                },
                {
                    targets: ':not(.filters) :input',
                    orderable: false
                }
            ],
            orderCellsTop: true,
            order: [[2, 'desc']],
            processing: true,
            pageLength: 20,
            'language': {
            'loadingRecords': '&nbsp;',
            'processing': '<div class="ajaxspinner"></div>'
            },
            serverSide: true,
            searching: true,
            bLengthChange : false,
            ajax: {
                url: action,
                type: "post",
                dataType: "json",
            },
            aoColumns: columns,
            fixedHeader: false,
            initComplete: function () {
               
            var api = this.api();
                // For each column
                api
                    .columns([0,1,2])
                    .eq(0)
                    .each(function (colIdx) {
                        // Set the header cell to contain the input element
                        var cell = $(table).find('.filters th').eq(
                            $(api.column(colIdx).header()).index()
                        );
                        var title = $(cell).text();
                        $(cell).html('<input type="text" id="receive_money_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');
                        // On every keypress in this input
                        $(table).find(
                            '#receive_money_'+colIdx,
                             $('.filters th').eq($(api.column(colIdx).header()).index())
                            )
                            .off('keyup change')
                            .on('keyup change', function (e) {
                            e.stopPropagation();
                            // Get the search value
                            $(this).attr('title', $(this).val());
                            //console.log('val',$(this).val());
                            var regexr = '{filter_search}';
                            var cursorPosition = this.selectionStart;
                            // Search the column for that value
                            api
                                .column(colIdx)
                                .search(
                                    this.value != '' ?
                                    this.value :
                                    '',
                                    this.value != '',
                                    this.value == ''
                                )
                                .draw();
                                console.log(regexr,'api==================');
                                if (this.value.length > 0) {
                                    $('.clear-code-category-filter').show();
                                }else{
                                    $('.clear-code-category-filter').hide();
                                }
                            });
                    });
                },
            });
           $(table).tooltip({
              selector: '[data-toggle=tooltip]'
           });
    },
    DebitValidation:function(form_name){
        var document_format = ['png','jpeg','jpg','doc','docx','pdf'];
        $("#payment_date").flatpickr({dateFormat:'d-m-Y'});
        $("#transaction_date").flatpickr({
            dateFormat:'d-m-Y',
            defaultDate: 'today'
        });
        $("#end_date").flatpickr({dateFormat:'d-m-Y'});
         $('#support_document').dropify({
             messages: {
                 'default': 'Drag and drop a support document here or click to browse and add from your local computer',
                 'remove': 'Remove',
             },
         });
        $(document).delegate('.receive_category', "change", function() {
            var category_id = $(this).val();
            var route = $(this).data('route');
            var obj = $(this);
            $.ajax({
                type: "POST",
                url: route,
                data:{'type':category_id},
                dataType: "json",
                success: function(response) {
                    if(response.status == 'success'){
                        obj.parent().next('td').find('select').prop('disabled',false);
                        var selectElement = obj.parent().next('td').find('select');
                        selectElement.find('option:not(:first)').remove();
                        selectElement.append(response.html);
                    }
                }
            });
        });
        /** Add More Invoice Category data */
        $(document).delegate(".add-more-receive-value", "click", function() {
            var row = $(this).closest('tr').clone();
            var row_count = $('#receive_money_table_list tr').length-1;
            var mode = $(this).data('mode');
            if(mode == 'edit'){
                row_count = parseInt(row_count) + 1;
            }
            row.find('select,input[type="text"]').val('').each(function() {
                var name = $(this).attr('name');
                if (name) {
                    name = name.replace(/\d+/, row_count);
                    $(this).attr('name', name);
                }
                var id = $(this).attr('id');
                if (id) {
                    id = id.replace(/\d+/, row_count);
                    $(this).attr('id', id);
                }
                if (mode == 'edit') {
                    if ($(this).hasClass('item')) {
                        $(this).prop('disabled', true);
                        $(this).find('option:not(:first)').remove();
                    }
                }
            });
            row.find('.add-more-receive-value').replaceWith('<a href="javascript:void(0)" class="btn btn-danger remove-receive-value"><i class="fa fa-trash"></i></a>');
            $('#receive_money_table_list').append(row);
            $('#receive_total_row').remove();
            $('#receive_money_table_list').append('<tr id="receive_total_row"><td colspan="2" class="text-center text-uppercase fw-bold">Total Value</td><td id="receive_total_val"></td><td colspan="4"><div id="error-message" style="display:none; color: #ff562f; font-size: 14px; margin-top: 10px;"></div></td></tr>');
            debit.DebitTotalCalculation();
        });
        $(document).delegate(".remove-receive-value", "click", function() {
            $(this).closest('tr').remove();
            debit.DebitTotalCalculation();
        });
        $("#receive_money_table_list").delegate(".receive_value", "keyup", function() {
            var value = $(this).val();
            var row = $(this).closest('tr');
            if((typeof value !== 'undefined' && $.trim(value) !== '')){
                debit.DebitTotalCalculation();
            }else{
                debit.DebitTotalCalculation();
            }
        });
        (function () {
            'use strict'
            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            var forms = document.querySelectorAll('.needs-validation')
            // Loop over them and prevent submission
            Array.prototype.slice.call(forms)
              .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                  if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                  }
                  form.classList.add('was-validated')
                }, false)
              })
          })()
    },
    DebitTotalCalculation:function(){
        var total = 0;
        var grand_total = 0;
        $("#receive_total_val").empty();
        $( "#receive_money_table_list tr" ).each(function() {
            total = $( this ).find('td:nth-child(3) input').val();
            if(typeof total !== 'undefined' && $.trim(total) !== ''){
                grand_total += parseFloat(total);
            }
        });
        if(grand_total > 0 && typeof grand_total !== 'undefined'){
            $("#receive_total_val").text(`$${grand_total.toFixed(2)}`);
            $("#total_receive_amount").val(grand_total.toFixed(2));
        }else{
            $("#total_receive_amount").val('');
            $("#receive_total_val").text('');
        }
        checkMatch();
    },
   tooltip:function(){
      $('.action-tooltip').tooltip();
   }
};
$(document).ready(function () {
    // GST Calculation
    $('#value').on('input', function() {
        let inputValue = parseFloat($(this).val());
        if (!isNaN(inputValue)) {
            // Calculate Exc. GST (10%)
            let valueExGst = (inputValue * 100) / 110;
            $('#value_ex_gst').val(valueExGst.toFixed(2));
        } else {
            $('#value_ex_gst').val('');
        }
        checkMatch();
    });
    // Total Calculation
    function calculateTotal() {
        let total = 0;
        $('#receive_money_table_list tr').each(function() {
            let val = parseFloat($(this).find('.receive_value').val());
            if (!isNaN(val)) total += val;
        });
        if (total > 0) {
            $('#receive_total_val').text('$' + total.toFixed(2));
            $('#total_receive_amount').val(total.toFixed(2));
        } else {
            $('#receive_total_val').text('');
            $('#total_receive_amount').val('');
        }
        checkMatch();
    }
    function checkMatch() {
        let total = parseFloat($('#total_receive_amount').val()) || 0;
        let incGst = parseFloat($('#value').val()) || 0;
        total = parseFloat(total.toFixed(2));
        incGst = parseFloat(incGst.toFixed(2));
        if (Math.abs(incGst - total) > 0.01) {
            $('#error-message').text('The total value must equal the Value (Inc. GST) and cannot be greater.').show();
        } else {
            $('#error-message').hide();
        }
    }
    // Trigger total calc on input
    $(document).on('input', '.receive_value', calculateTotal);
    // Form Submit Validation
    $(document).ready(function() {
        $('form[name="add-receive"], form[name="edit-receive"]').on('submit', function(event) {
            var value = parseFloat($('#value').val()) || 0;
            var debitTotalVal = parseFloat($('#receive_total_val').text().replace(/[^0-9.-]+/g,"")) || 0;
            if (Math.abs(value - debitTotalVal) > 0.01) {
                event.preventDefault();
                $('#error-message').text('The total value must equal the Value (Inc. GST) and cannot be greater.').show();
            } else {
                $('#error-message').hide();
            }
        });
    });
    // Dynamic Category → Item load
    $(document).on('change', '.receive_category', function () {
        let category_id = $(this).val();
        let route = $(this).data('route');
        let obj = $(this);
        if (!category_id || !route) return;
        $.ajax({
            type: "POST",
            url: route,
            data: { type: category_id },
            dataType: "json",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                if (response.status === 'success') {
                    let selectElement = obj.closest('tr').find('.item');
                    selectElement.prop('disabled', false);
                    selectElement.find('option:not(:first)').remove();
                    selectElement.append(response.html);
                }
            }
        });
    });
});