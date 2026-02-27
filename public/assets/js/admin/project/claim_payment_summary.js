// Admin
export const ClaimPaymentSummary = {
    ClaimPaymentSummaryValidation:function(){
        $("#date").flatpickr({
            minDate: "today",
            dateFormat: 'd-m-Y',
            onChange: function(selectedDates, dateStr, instance) {
                var dueDate = new Date(selectedDates[0]);
                $("#due_date").prop('disabled',false);
                dueDate.setMonth(dueDate.getMonth() + 1);
                $("#due_date").flatpickr({
                    minDate:dueDate,
                    dateFormat: 'd-m-Y'
                }); 
            }
        });
        $('#value_exc_gst').on('input',function(e){
            let value_exc_gst   = $(this).val();
            let gst_rate        = $("#gst option:selected" ).text()
            ClaimPaymentSummary.CalculatorGst(value_exc_gst,gst_rate);
        });
        $( document ).delegate( "#gst", "change", function() {
            let price      = $('#value_exc_gst').val();
            let gst_rate   = $( "#gst option:selected" ).text();
            ClaimPaymentSummary.CalculatorGst(price,gst_rate);
        });

        new AirDatepicker('#claim_period', {
            view: 'months',
            minView: 'months',
            dateFormat: 'MMMM yyyy',
        });

        $("#claim-payment-summary").validate({
            ignore: "[contenteditable='true'].fr-element.fr-view",
            rules: {
                date: {
                    required: true
                },
                claim_no: {
                    required: true,
                },
                claim_period: {
                    required: true,
                },
                value_inc_gst: {
                    required: true,
                },
                value_exc_gst: {
                    required: true,
                },
                gst: {
                    required: true,
                },
                due_date: {
                    required: true,
                },
            }
        });
    },
    InitializeDataTable:function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });
        let table       = "claim_payment_summary";
        table           = "#"+table;
        let columns     = [{"mData": "date"},{"mData": "claim_no"},{"mData": "claim_period"},{"mData": "value_inc_gst"},{"mData": "value_exc_gst"},{"mData": "gst"},{"mData": "status"},{"mData": "invoice_no"},{"mData": "due_date"},{"mData": "amount_paid"},{"mData": "overdue"}];
        var count       = $(table).data('count');
        let action      =  $(table).data('action');
        let getUser = $(table).data('login-user');
        $(table).DataTable({
            columnDefs: [
                {
                    targets: '_all',
                    orderable: true
                },
                {
                    targets: ':not(.filters) :input',
                    orderable: false
                },
                {
                    targets: [3, 4], 
                    render: function(data, type, row, meta) {
                        if (type === 'display') {
                            return '$' + data;
                        }
                        return data; 
                    }
                },
                {
                    targets: 9, 
                    render: function (data, type, row, meta) {
                        if (type === 'display') {
                            return `$<span contenteditable="true" class="editable-cell" data-id="${row.id}" data-column="amount">${data}</span>`;
                        }
                        return data; 
                    }
                },
                {
                    targets: 5, 
                    render: function(data, type, row, meta) {
                        if (type === 'display') {
                            let column4Value = parseFloat(row.value_exc_gst); 
                            let percentage = column4Value * 0.10;
                            return '$' + percentage.toFixed(2); 
                        }
                        return data;
                    }
                },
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
            footerCallback: function (row, data, start, end, display) {
                var api = this.api();
                var intVal = function (i) {
                    return typeof i === 'string' ?
                        i.replace(/[\$,]/g, '') * 1 :
                        typeof i === 'number' ?
                            i : 0;
                };
                var totalColumn3 = api
                    .column(3, { page: 'current' })
                    .data()
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                var totalColumn4 = api
                    .column(4, { page: 'current' })
                    .data()
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                var totalColumn5 = api
                    .column(5, { page: 'current' })
                    .data()
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                var totalColumn9 = api
                    .column(9, { page: 'current' })
                    .data()
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                $(api.column(3).footer()).html('$' + totalColumn3.toFixed(2));
                $(api.column(4).footer()).html('$' + totalColumn4.toFixed(2));
                $(api.column(5).footer()).html('$' + totalColumn5.toFixed(2));
                $(api.column(9).footer()).html('$' + totalColumn9.toFixed(2));
            },

            footerCallback: function (row, data, start, end, display) {
                var api = this.api();
                var intVal = function (i) {
                    return typeof i === 'string' ?
                        i.replace(/[\$,]/g, '') * 1 :
                        typeof i === 'number' ?
                            i : 0;
                };
                var totalColumn3 = api
                    .column(3, { page: 'current' })
                    .data()
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                var totalColumn4 = api
                    .column(4, { page: 'current' })
                    .data()
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                var totalColumn5 = api
                    .column(4, { page: 'current' }) 
                    .data()
                    .reduce(function (a, b) {
                        let column4Value = intVal(b);
                        return a + (column4Value * 0.10); 
                    }, 0);
                var totalColumn9 = api
                    .column(9, { page: 'current' })
                    .data()
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                $(api.column(3).footer()).html('$' + totalColumn3.toFixed(2));
                $(api.column(4).footer()).html('$' + totalColumn4.toFixed(2));
                $(api.column(5).footer()).html('$' + totalColumn5.toFixed(2));
                $(api.column(9).footer()).html('$' + totalColumn9.toFixed(2));
            },
            initComplete: function () {
            var api = this.api();
                api.columns([1,2,3,4]).eq(0).each(function (colIdx) {
                    var cell = $(table).find('.filters th').eq(
                        $(api.column(colIdx).header()).index()
                    );
                    var title       = $(cell).text();
                    $(cell).html('<input type="text" id="receipt_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');
                    $(table).find('#receipt_'+colIdx,
                        $('.filters th').eq($(api.column(colIdx).header()).index()))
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
                                this.value : '',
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
        $(table).on('focus', '.editable-cell', function () {
            $(this).data('previous', $(this).text().trim()); 
        });
        $(table).on('blur', '.editable-cell', function () {
            let amount = $(this).text().trim(); 
            let id = $(this).data('id');
            let previousValue = $(this).data('previous');
            $(this).next('.error-message').remove();
            if (!/^\d+(\.\d{1,2})?$/.test(amount)) {
                $(this).after('<div class="error-message" style="color: red; font-size: 12px; margin-top: 2px;">Only numeric values allowed</div>');
                return;
            }
            if (amount === previousValue) {
                return;
            }
            $.ajax({
                url: claimAmountPaidUpdate,
                method: 'POST',
                data: {
                    id: id,
                    amount: amount,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    window.location.reload();
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Error updating the status');
                }
            });
        });
    },

    CalculatorGst:function(price,gst_rate){
        var price         = parseFloat(price) || 0;
        var gstRate       = parseFloat(gst_rate) || 0;
        if (price !== 0 && gstRate !== 0) {
            var priceWithGst = price * (1 + gstRate / 100);
            $('#value_inc_gst').val(priceWithGst.toFixed(2));
        } else {
            $('#value_inc_gst').val('');
        }
    }, 
    PaymentFilter:function(){
        var dataTable = $('#claim_payment_summary').DataTable();
        $(document).delegate(".claim-payment-summary-filter", "click", function() {
            $("#claim-payment-summary-filter-modal").modal('show');
            $("#invoice_loader").hide();
            $("#filter_start_date").flatpickr({
                dateFormat: 'd-m-Y',
                onChange: function(selectedDates, dateStr, instance) {
                    $("#filter_end_date").val('');
                }
            });
            $("#filter_end_date").flatpickr({
                dateFormat: 'd-m-Y',
                onChange: function(selectedDates, dateStr, instance) {
                    $("#filter_start_date").val('');
                    const startDate = $("#filter_start_date").flatpickr().selectedDates[0];
                    const endDate = selectedDates[0];
                    if (startDate && endDate && endDate < startDate) {
                        alert("End date cannot be less than start date.");
                        instance.clear(); 
                    }
                }
            });
        });
        $('.clear-eot-filter').on('click', function() {
            ClaimPaymentSummary.ClearVariationFilter(dataTable);
        });
        $('#filter-claim-payment-summary').on('click', function() {
            $("#variation_loader").show();
            var claim_number = $('#claim_number').val();
            var startDate = $('#filter_start_date').val();
            var endDate = $('#filter_end_date').val();
            if (startDate && endDate) {
                if (startDate > endDate) {
                    alert("Start date cannot be greater than end date.");
                    return; 
                }
            }
            var claim_status = $('#claim_status').val();
            $('#claim_payment_summary tbody tr').hide().filter(function () {
                var rowClaimNumber = $(this).find('td:eq(1)').text();
                var rowDate = $(this).find('td:eq(0)').text();
                var rowStatus = $(this).find('td:eq(6)').text();
                return (claim_number === '' || rowClaimNumber === claim_number) &&
                    (startDate === '' || rowDate >= startDate) &&
                    (endDate === '' || rowDate <= endDate) &&
                    (claim_status === '' || rowStatus.trim() === claim_status);
            }).show();
             $("#variation_loader").hide();
             $("#claim-payment-summary-filter-modal").modal('hide');
        });
        $('#downlaod_claim_payment_summary_report_button').on('click', function () {
            ClaimPaymentSummary.DownlaodReport();
        });

        $(document).on( "change", '#invoice_sort', function() {
            var sort = $(this).val();
            ClaimPaymentSummary.SortVariationDatatable(dataTable,sort);
        });
    },DownlaodReport:function(){
        var headers = [];
        $('#claim_payment_summary thead th:not(:last-child)').each(function () {
            headers.push($(this).text().trim());
        });

        var filteredData = [headers];
        $('#claim_payment_summary tbody tr:visible').each(function () {
            var rowData = [];
            $(this).find('td:not(:last-child)').each(function () {
                rowData.push($(this).text().trim());
            });
            filteredData.push(rowData);
        });

        var csvContent = "data:text/csv;charset=utf-8," + filteredData.map(row => row.join(',')).join('\n');
        var encodedUri = encodeURI(csvContent);
        var link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "Eot Report.csv");
        document.body.appendChild(link); 
        link.click();
        document.body.removeChild(link);
    },
    ClearVariationFilter:function(dataTable){
        $('#claim_number').val('');
        $('#claim_status').val('');
        $('#filter_start_date').val('');
        $('#filter_end_date').val('');
        dataTable
            .search('')
            .columns().search('')
            .draw();
    },
}