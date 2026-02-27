export const PaymentRule = {
    AddPaymentRuleValidation:function(){
        var endDatePicker = flatpickr("#end_date", {
            dateFormat: "d-m-Y"
        });

        $("#payment_date").flatpickr({
            dateFormat: 'd-m-Y',
            onChange: function(selectedDates, dateStr, instance) {
                const paymentDate = new Date(selectedDates[0]);
                const frequency   = $("#frequency_payment").val();
                if (frequency !== "" && typeof frequency !== "undefined") {
                    PaymentRule.EndDateCalculation(endDatePicker,frequency,paymentDate)
                }
            }
        });

        $("#frequency_payment").on("change", function() {
            var frequency   = $(this).val();
            var paymentDate = $("#payment_date").val();
            if (paymentDate !== "" && typeof paymentDate !== "undefined") {
                PaymentRule.EndDateCalculation(endDatePicker,frequency,paymentDate);
            }
        });

        $('#supporting_document').dropify({
            messages: {
                'default': 'Upload Supporting Documents',
                'remove':  'Remove',
            },
        });

        var extension_format = ['png','jpeg','jpg','pdf','doc','docx'];
        $("form[name='payment_rule']").validate({
            ignore: "[contenteditable='true'].fr-element.fr-view",
            rules: {
                supplier_name: {
                    required: true
                },
                payment_date: {
                    required: true,
                },
                frequency_payment: {
                    required: true,
                },
                end_date: {
                    required: true,
                },
                value_inc_gst:{
                    required:true
                },
                project_number: {
                    required: true,
                },
                "supporting_document[]": {
                    extension: extension_format.join('|')
                },
            },
            messages: {
                "supporting_document[]": {
                    extension:"Only png,jpg,pdf,doc,docx format is allowed."
                },
            },

            submitHandler: function(form) {
                 var action = $("#payment_rule_frm").attr('action');
                 $("#submit").prop('disabled',true);
                 $.ajax({
                     type: "POST",
                     url: action,
                     data: new FormData(form),
                     contentType: false, 
                     processData: false,
                     success: function(response) {
                        if (response.success == true) {
                            PaymentRule.SuccessMessage(response.message,response.url);
                        }else if (response.success == false) {
                            $("#submit").prop('disabled',false);
                            PaymentRule.ErrorMessage(response.message);
                        }
                    },error: function (err) {
                        $("#submit").prop('disabled',false);
                        if (err.status == 422) { 
                            $.each(err.responseJSON.errors, function (i, error) {
                                var el = $(document).find('[name="'+i+'"]');
                                el.next('span').remove();
                                el.after($('<span class="text-danger error">'+error[0]+'</span>'));
                            });
                        }
                    }
                });
                return false;
            },
        });

        $("form[name='edit_payment_rule']").validate({
            ignore: "[contenteditable='true'].fr-element.fr-view",
            rules: {
                supplier_name: {
                    required: true
                },
                payment_date: {
                    required: true,
                },
                frequency_payment: {
                    required: true,
                },
                end_date: {
                    required: true,
                },
                value_inc_gst:{
                    required:true
                },
                project_number: {
                    required: true,
                },
                "supporting_document[]": {
                    extension: extension_format.join('|')
                },
            },
            messages: {
                "supporting_document[]": {
                    extension:"Only png,jpg,pdf,doc,docx format is allowed."
                },
            },
            submitHandler: function(form) {
                var action = $("#edit_payment_rule_frm").attr('action');
                $("#submit").prop('disabled',true);
                $.ajax({
                    type: "POST",
                    url: action,
                    data: new FormData(form),
                    contentType: false, 
                    processData: false,
                    success: function(response) {
                        if (response.success == true) {
                            PaymentRule.SuccessMessage(response.message,response.url);
                        }else if (response.success == false) {
                            $("#submit").prop('disabled',false);
                            PaymentRule.ErrorMessage(response.message);
                        }
                    },error: function (err) {
                        $("#submit").prop('disabled',false);
                        if (err.status == 422) { // when status code is 422, it's a validation issue
                            $.each(err.responseJSON.errors, function (i, error) {
                                var el = $(document).find('[name="'+i+'"]');
                                el.next('span').remove();
                                el.after($('<span class="text-danger error">'+error[0]+'</span>'));
                            });
                        }
                    }
                });

                return false;

            },

        });
    },
    SuccessMessage:function(message,url){
        $.toast({
            heading: '',
            text: message,
            position: 'top-right',
            loaderBg: "#ff6849",
            icon: "success",
            hideAfter: 3500,
            stack: 6,
            afterHidden: function() {
                window.location.href = url;
            }
        });
    },
    ErrorMessage:function(message){
        $.toast({
           heading: '',
           text: message,
           position: 'top-right',
           loaderBg: "#bb2d3b",
           icon: "error",
           hideAfter: 3500,
           stack: 6,
        });
    },
    InitializeDatatable:function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });
        let table       = "payment_rule_register";
        table           = "#"+table;
        let columns     = [{"mData": "supplier_name"},{"mData": "project_number"},{"mData": "payment_date"},{"mData": "end_date"},{"mData": "frequency_payment"},{"mData": "status"},{"mData": "action"}];
        var count       = $(table).data('count');
        let action      =  $(table).data('action');
        $(table).DataTable({
            columnDefs: [
                {
                    targets: [6],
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
                    .columns([1,2,3,4])
                    .eq(0)
                    .each(function (colIdx) {
                        var cell = $(table).find('.filters th').eq(
                            $(api.column(colIdx).header()).index()
                        );
                        var title       = $(cell).text();
                        $(cell).html('<input type="text" id="receipt_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');
                        $(table).find(
                            '#receipt_'+colIdx,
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
    },
    DeletePaymentRuleAttachment:function(){
        $( "body" ).delegate( ".delete-asset-document", "click", function() {
            var document_id,action;
            document_id     = $(this).data('documentid');
            action          = $(this).data('route');
            swal({
                title: "Are you sure delete this document?",
                text: "If yes this document will be removed and not recover.",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                cancelButtonText: "No",
              },
              function(isConfirm){
                if (isConfirm) {
                    $.ajax({
                            url: action,
                            type: "POST",
                            data: {
                                document_id: document_id,
                            },
                            dataType: "json",
                            success: function (response) {
                                if(response.success == true){
                                    swal("Done!", "Document succesfully deleted!", "success");
                                    $("#document_"+document_id).remove();
                                }else{
                                    swal("Error deleting!", "Please try again", "error");
                                }
                            },
                            error: function (xhr, ajaxOptions, thrownError) {
                                swal("Error deleting!",thrownError, "error");
                            }
                        });
                    } 
                });
            });

        },
    EndDateCalculation:function(endDatePicker,frequency,paymentDate){
        if (frequency && paymentDate) {
            var endDate;
            switch (frequency) {
                case "1": // Weekly
                    endDate = moment(paymentDate, "DD-MM-YYYY").add(7, 'days');
                    break;
                case "2": // Monthly
                    endDate = moment(paymentDate, "DD-MM-YYYY").add(1, 'months').subtract(1, 'days');
                    break;
                case "3": // Quarterly
                    endDate = moment(paymentDate, "DD-MM-YYYY").add(3, 'months').subtract(1, 'days');
                    break;
                case "4": // Yearly
                    endDate = moment(paymentDate, "DD-MM-YYYY").add(1, 'years').subtract(1, 'days');
                    break;
                case "5": // Fortnightly
                    endDate = moment(paymentDate, "DD-MM-YYYY").add(15, 'days');
                    break;
                default:
                    endDate = null;
            }
            if (endDate) {
                // endDatePicker.setDate(endDate.format("DD-MM-YYYY"));
                const formattedDate = endDate.format("DD-MM-YYYY");
                $('#end_date').val(formattedDate);
                $('#end_date_hidden').val(formattedDate);
            }
        }
    }
}

$(document).on('change', '.payment-toggle', function () {
    if ($(this).is(':disabled')) return; // Prevent if disabled
    var $checkbox = $(this);
    var timesheetId = $checkbox.data('id');
    var status = $checkbox.is(':checked') ? 1 : 0;
    var label = $checkbox.closest('.switch').find('.slider');
    label.text(status ? 'Paid' : 'Unpaid');
    $.ajax({
        url: getPaymentRuleStatusUpdateRoute,
        method: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            id: timesheetId,
            status: status
        },
        success: function () {
            toastr.success('Payment status updated');
            if (status === 1) {
                $checkbox.prop('disabled', true);
                $checkbox.closest('.switch').find('.slider').text('Paid');
            }
        },
        error: function () {
            toastr.error('Failed to update payment status');
        }
    });
});

$(document).ready(function () {
    $('#payment_rule_register_csv').on('click', function () {
        var excludedFields = [8];
        exportTableToCSV('payment_rule.csv', 'payment_rule_register', excludedFields);
    });
});

function exportTableToCSV(filename, tableId, excludeIndices) {
    var csv = [];
    var rows = document.querySelectorAll('#' + tableId + ' tr');
    // Indices of columns to exclude (0-based)
    rows.forEach(function (row) {
        var rowData = [];
        row.querySelectorAll("th, td").forEach(function (cell, index) {
            // Skip columns by index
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