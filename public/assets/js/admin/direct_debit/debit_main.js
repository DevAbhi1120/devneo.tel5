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

export const debit = {
    DirectDebitDataTable:function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });
        let table       = "direct_debit_list";
        table           = "#"+table;
        let columns     = [{"mData": "supplier"},{"mData": "payment_date"},{"mData": "recurring_type"},{"mData": "end_date"},{"mData": "total_amount"},{"mData": "action"}];
        var count       = $(table).data('count');
        let action      =  $(table).data('action');
        $(table).DataTable({
            columnDefs: [
                {
                    targets: 5,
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
                api
                    .columns([0,1,2,3,4])
                    .eq(0)
                    .each(function (colIdx) {
                        var cell = $(table).find('.filters th').eq(
                            $(api.column(colIdx).header()).index()
                        );
                        var title   = $(cell).text();
                        $(cell).html('<input type="text" id="direct_debit_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');
                        $(table).find(
                            '#direct_debit_'+colIdx,
                             $('.filters th').eq($(api.column(colIdx).header()).index())
                            )
                            .off('keyup change')
                            .on('keyup change', function (e) {
                            e.stopPropagation();
                            $(this).attr('title', $(this).val());
                            var regexr = '{filter_search}';
                            var cursorPosition = this.selectionStart;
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
        var document_format            = ['png','jpeg','jpg','doc','docx','pdf'];
        $("form[name='"+form_name+"']").validate({
            ignore: "[contenteditable='true'].fr-element.fr-view",
            rules: {
                supplier:{
                    required: true,
                },
                payment_date:{
                    required: true,
                },
                detail:{
                    required: true,
                },
                recurring_type:{
                    required: true,
                },
                end_date:{
                    required: true,
                },
                value:{
                    required: true,
                },
                value_ex_gst:{
                    required: true,
                },
                support_document:{
                    required: false,
                    extension: document_format.join('|')
                }
            },
        });
        $("#payment_date").flatpickr({
            dateFormat: "d-m-Y",
            minDate: "today" // only today and future dates selectable
        });
        $("#end_date").flatpickr({dateFormat:'d-m-Y'});
        $('#support_document').dropify({
            messages: {
                'default': 'Drag and drop a support document here or click to browse and add from your local computer',
                'remove':  'Remove',
            },
        });
        $(document).delegate('.debit_category', "change", function() {
            var category_id = $(this).val();
            var route       = $(this).data('route');
            var obj         = $(this);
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
            $('#direct_debit_table_list').append('<tr id="debit_total_row"><td colspan="2" class="text-center text-uppercase">Total Value</td><td id="debit_total_val"></td></tr>');
            debit.DebitTotalCalculation();
        });

        $(document).delegate(".remove-debit-value", "click", function() {
            $(this).closest('tr').remove();
            debit.DebitTotalCalculation();
        });

        $("#direct_debit_table_list").delegate(".debit_value", "keyup", function() {
            var value = $(this).val();
            var row   = $(this).closest('tr');
            if((typeof value !== 'undefined' && $.trim(value) !== '')){
                debit.DebitTotalCalculation();
            }else{
                debit.DebitTotalCalculation();
            }
        });
        (function () {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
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
            //$("#debit_total_val").text(grand_total);
            $("#debit_total_val").text(`$${grand_total}`);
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
    $('#value').on('input', function() {
        let inputValue = parseFloat($(this).val());
        if (!isNaN(inputValue)) {
            let GstValue = (inputValue * 100) / (100 + 10);
            $('#value_ex_gst').val(GstValue.toFixed(2));
        } else {
            $('#value_ex_gst').val('');
        }
    });
});

$(document).ready(function() {
    if (!$('#payment_date').val()) {
        $('#recurring_type').prop('disabled', true); 
    }
    $('#payment_date').change(function() {
        if ($(this).val()) {
            $('#recurring_type').prop('disabled', false); 
            $('#recurring_type').val('');
            $('#end_date').val('');
        } else {
            $('#recurring_type').prop('disabled', true); 
        }
    });

if (!$('#recurring_type').val()) {
   $('#end_date').prop('disabled', true);
}

// On change
$('#recurring_type').change(function() {
    if ($(this).val()) {
        $('#end_date').prop('disabled', false);
    } else {
        $('#end_date').prop('disabled', true);
        $('#end_date').val(''); // optional: end_date ko clear karne ke liye
    }
});

    $('#recurring_type').change(function() {
        var recurringType = $(this).val(); 
        var paymentDate = $('#payment_date').val();
        var paymentDateObj = new Date(paymentDate.split('-').reverse().join('-'));  
        $('#end_date').flatpickr('clear'); 
        if (recurringType) {
            var newDate = new Date(paymentDateObj); 
            switch (recurringType) {
                case '1': // Weekly (7 days)
                    newDate.setDate(paymentDateObj.getDate() + 7);
                    break;
                case '2': // Fortnightly (14 days)
                    newDate.setDate(paymentDateObj.getDate() + 14);
                    break;
                case '3': // Monthly
                    newDate.setMonth(paymentDateObj.getMonth() + 1);
                    break;
                case '4': // Quarterly
                    newDate.setMonth(paymentDateObj.getMonth() + 3);
                    break;
                case '5': // Annually
                    newDate.setFullYear(paymentDateObj.getFullYear() + 1);
                    break;
                default:
                    break;
            }
            $('#end_date').flatpickr().setDate(newDate, true);
            $('#end_date').flatpickr({
                dateFormat: 'Y-m-d',  
                altInput: true,       
                altFormat: 'd-m-Y',    
                allowInput: true,     
                autoclose: true,       
                minDate: newDate,
                defaultDate: newDate
            });
            $('#end_date').val(newDate.toLocaleDateString('en-GB'));
        }
    });
});

$(document).ready(function() {
    $('form[name="add-debit"], form[name="edit-debit"]').on('submit', function(event) {
        var value = parseFloat($('#value').val()) || 0;
        //var debitTotalVal = parseFloat($('#debit_total_val').text()) || 0;
        var debitTotalVal = parseFloat($('#debit_total_val').text().replace(/[^0-9.-]+/g,"")) || 0;
        console.log('Value:', value);
        console.log('Debit Total Value:', debitTotalVal);
        if (value !== debitTotalVal) {
            event.preventDefault(); 
            $('#error-message').text('This value must match (VALUE INC. GST).').show();
        } else {
            $('#error-message').hide(); 
        }
    });
});


$('#clearFilterBtn').on('click', function() {
    // Reset all filter fields
    $('#filter_supplier_by').val('');
    $('#filter_start_date').val('');
    $('#filter_end_date').val('');
    $('#filter_recurring_type').val('');

    // If you are using DataTables:
    if ($.fn.DataTable.isDataTable('#direct_list')) {
        let table = $('#direct_list').DataTable();
        table.search('').columns().search('').draw();
    }

    // Optional: if you’re doing manual AJAX filter calls
    // reloadTable('{{ route("admin.direct.debit.datatable.list") }}');
});



