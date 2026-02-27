export const PaymentRule = {
    AddPaymentRuleValidation:function(){
        var endDatePicker = flatpickr("#end_date", {
            dateFormat: "d-m-Y",
            minDate: "today",
        });
        $('.select2').select2();
        $("#payment_date").flatpickr({
            dateFormat: 'd-m-Y',
            defaultDate: "today",
            minDate: "today", 
            // onChange: function(selectedDates, dateStr, instance) {
            //     const paymentDate = new Date(selectedDates[0]);
            //     const frequency   = $("#frequency_payment").val();
            //     if (frequency !== "" && typeof frequency !== "undefined") {
            //         PaymentRule.EndDateCalculation(endDatePicker, frequency, paymentDate);
            //     }
            // }
        });

        // $("#frequency_payment").on("change", function() {
        //     var frequency   = $(this).val();
        //     var paymentDate = $("#payment_date").val();
        //     if (paymentDate !== "" && typeof paymentDate !== "undefined") {
        //         PaymentRule.EndDateCalculation(endDatePicker,frequency,paymentDate);
        //     }
        // });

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
                project_code: {
                    required: true,
                },
                payment_description: {
                    required: true,
                },
                "supporting_document[]": {
                    required: function(element) {
                        return $(element).get(0).files.length === 0;
                    },
                    extension: extension_format.join('|')
                },
            },
            messages: {
                "supporting_document[]": {
                    required: "Please upload a supporting document.",
                    extension: "Only png, jpg, pdf, doc, docx formats are allowed."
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
            errorPlacement: function (error, element) {
                if (element.hasClass('select2-hidden-accessible')) {
                    error.insertAfter(element.next('.select2'));
                } else if (element.closest('.dropify-wrapper').length) {
                    error.insertAfter(element.closest('.dropify-wrapper'));
                } else {
                    error.insertAfter(element);
                }
            }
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
                project_code: {
                    required: true,
                },
                payment_description: {
                    required: true,
                },
                "supporting_document[]": {
                    required: function(element) {
                        const hasNewFiles = $(element).get(0).files.length > 0;
                        const hasExistingFiles = $("ul[id^='document_']").length > 0;
                        return !hasNewFiles && !hasExistingFiles;
                    },
                    extension: extension_format.join('|')
                },
            },
            messages: {
                "supporting_document[]": {
                    required: "Please upload a supporting document.",
                    extension: "Only png, jpg, pdf, doc, docx formats are allowed."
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
            errorPlacement: function (error, element) {
                if (element.hasClass('select2-hidden-accessible')) {
                    error.insertAfter(element.next('.select2'));
                } else if (element.closest('.dropify-wrapper').length) {
                    error.insertAfter(element.closest('.dropify-wrapper'));
                } else {
                    error.insertAfter(element);
                }
            }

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
    InitializeDatatable: function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });
        let tableId = "payment_rule_register";
        let tableSelector = "#" + tableId;
        let columns = [
            { "data": "supplier_name" },
            { "data": "project_number" },
            { "data": "payment_date" },
            { "data": "end_date" },
            { "data": "frequency_payment" },
            { "data": "status" },
            { "data": "action" }
        ];
        let actionUrl = $(tableSelector).data('action');
        $(tableSelector).DataTable({
            processing: true,
            serverSide: true,
            searching: true,
            bLengthChange: false,
            pageLength: 20,
            orderCellsTop: true,
            order: [[2, 'desc']],  
            language: {
                loadingRecords: '&nbsp;',
                processing: '<div class="ajaxspinner"></div>'
            },
            ajax: {
                url: actionUrl,
                type: "POST",
                dataType: "json"
            },
            columns: columns,
            columnDefs: [
                { targets: [6], orderable: false }, 
                { targets: ':not(.filters) :input', orderable: false }
            ],
            initComplete: function() {
                let api = this.api();
                api.columns([1, 2, 3, 4, 5, 6]).eq(0).each(function(colIdx) {
                    let column = api.column(colIdx);
                    let headerIndex = $(column.header()).index();

                    let filterCell = $(tableSelector).find('.filters th').eq(headerIndex);
                    if (!filterCell.length) {
                        return;
                    }
                    let title = filterCell.text().trim() || `Search ${colIdx}`;
                    filterCell.html(`<input type="text" id="filter_${colIdx}" class="form-control filter-input search-flatpickr" placeholder="Search ${title}" />`);
                    filterCell.find('input').off('keyup change').on('keyup change', function(e) {
                        e.stopPropagation();
                        let val = this.value;
                        column.search(val ? val : '', val !== '', val === '').draw();

                        if (val.length > 0) {
                            $('.clear-code-category-filter').show();
                        } else {
                            $('.clear-code-category-filter').hide();
                        }
                    });
                });
            }
        });
        $(tableSelector).tooltip({
            selector: '[data-toggle=tooltip]'
        });
    },
    // InitializeDatatable:function(){
    //     $.ajaxSetup({
    //         headers: {
    //             'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
    //         }
    //     });
    //     let table       = "payment_rule_register";
    //     table           = "#"+table;
    //     let columns     = [{"mData": "supplier_name"},{"mData": "project_number"},{"mData": "payment_date"},{"mData": "end_date"},{"mData": "frequency_payment"},{"mData": "status"},{"mData": "action"}];
    //     var count       = $(table).data('count');
    //     let action      =  $(table).data('action');
    //     $(table).DataTable({
    //         columnDefs: [
    //             {
    //                 targets: [6],
    //                 orderable: false
    //             },
    //             {
    //                 targets: ':not(.filters) :input',
    //                 orderable: false
    //             }
    //         ],
    //         orderCellsTop: true,
    //         order: [[2, 'desc']],
    //         processing: true,
    //         pageLength: 20,
    //         'language': {
    //             'loadingRecords': '&nbsp;',
    //             'processing': '<div class="ajaxspinner"></div>'
    //         }, 
    //         serverSide: true,
    //         searching: true,
    //         bLengthChange : false, 
    //         ajax: {
    //             url: action,
    //             type: "post",
    //             dataType: "json",
    //         },
    //         aoColumns: columns,
    //         fixedHeader: false,
    //         initComplete: function () {
    //         var api = this.api();
    //             api
    //                 .columns([1,2,3,4,5,6])
    //                 .eq(0)
    //                 .each(function (colIdx) {
    //                     var cell = $(table).find('.filters th').eq(
    //                         $(api.column(colIdx).header()).index()
    //                     );
    //                     var title       = $(cell).text();
    //                     $(cell).html('<input type="text" id="receipt_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');
    //                     $(table).find(
    //                         '#receipt_'+colIdx,
    //                         $('.filters th').eq($(api.column(colIdx).header()).index()))
    //                         .off('keyup change')
    //                         .on('keyup change', function (e) {
    //                         e.stopPropagation();
    //                         $(this).attr('title', $(this).val());
    //                         var regexr = '{filter_search}';
    //                         var cursorPosition = this.selectionStart;
    //                         api
    //                             .column(colIdx)
    //                             .search(
    //                                 this.value != '' ?
    //                                 this.value : '',
    //                                 this.value != '',
    //                                 this.value == ''
    //                             )
    //                             .draw();
    //                             if (this.value.length > 0) {
    //                                 $('.clear-code-category-filter').show(); 
    //                             }else{
    //                                 $('.clear-code-category-filter').hide(); 
    //                             } 
    //                         });
    //                     });
    //             },
    //         });
    //     $(table).tooltip({
    //         selector: '[data-toggle=tooltip]'
    //     });
    // },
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

// $(document).ready(function () {
//     function updateProjectCode() {
//         var projectCode = $('#project_number option:selected').data('code') || '';
//         $('#project_code').val(projectCode);
//     }
//     $('#project_number').on('change', function () {
//         updateProjectCode();
//     });
//     updateProjectCode();
// });

$(document).ready(function () {
    function updateProjectCode() {
        var selectedOption = $('#project_number option:selected');
        var projectCode = selectedOption.data('code');
        if (projectCode !== undefined && projectCode !== '') {
            $('#project_code').val(projectCode);
        }
    }
    $('#project_number').on('change', function () {
        updateProjectCode();
    });
    updateProjectCode(); 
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
// $(document).on('click', '.delete-payment-rule', function () {
//     var url = $(this).data('url');
//     var id = $(this).data('id');

//     if (confirm("Are you sure you want to delete this payment rule?")) {
//         $.ajax({
//             url: url,
//             type: 'DELETE',
//             data: {
//                 _token: '{{ csrf_token() }}'
//             },
//             success: function (res) {
//                 if (res.success) {
//                     alert(res.message);
//                     $('#payment_rule_table').DataTable().ajax.reload();
//                 } else {
//                     alert('Error: ' + res.message);
//                 }
//             },
//             error: function () {
//                 alert('Something went wrong.');
//             }
//         });
//     }
// });