    export const ReceiptUpload = {
        InitializeDatatable: function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                }
            });
            
            function formatDateToDMY(date) {
                const d = new Date(date);
                const day = String(d.getDate()).padStart(2, '0');
                const month = String(d.getMonth() + 1).padStart(2, '0');
                const year = d.getFullYear();
                return `${day}-${month}-${year}`;
            }

            $("#date_of_purchase").flatpickr({
                dateFormat: 'd-m-Y',
                defaultDate: formatDateToDMY(new Date()),
                maxDate: formatDateToDMY(new Date())
            });

            $("#date_of_purchase_edit").flatpickr({
                dateFormat: 'd-m-Y',
                maxDate: formatDateToDMY(new Date())
            });

            let table = "#expense_claim_list_table";
            let columns = [
                { data: "s_no", name: "id" },
                { data: "date_of_purchase", name: "date_of_purchase" },
                { data: "supplier", name: "supplier" },
                { data: "project", name: "project" },
                { data: "value_exc_gst", name: "value_exc_gst" },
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
                            ReceiptUpload.SupplierFilterHtml(cell, colIdx);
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
            $('.select2').select2();
            $.validator.addMethod("approvedFileRequired", function(value, element) {
                return element.files.length > 0 || $(element).data('existing-file') === 'true';
            }, "Please upload approved e-signature.");
            $.validator.addMethod("fileExtension", function(value, element, param) {
                if (element.files.length === 0) return true; 
                let ext = value.split('.').pop().toLowerCase();
                return param.includes(ext);
            }, "Invalid file type.");

            var allowedExtensions = ['png', 'jpeg', 'jpg', 'pdf', 'doc', 'docx'];
            $("form.expense_claim_approved").validate({
                rules: {
                    project_id: {
                        required: true,
                    },
                    asset_number: {
                        required: true,
                    },
                    approved_e_signature_upload: {
                        approvedFileRequired: true,
                        fileExtension: allowedExtensions
                    }
                },
                messages: {
                    project_id: {
                        required: "Please select a project number."
                    },
                    asset_number: {
                        required: "Please select an asset number."
                    },
                    approved_e_signature_upload: {
                        approvedFileRequired: "Please upload the approved e-signature file.",
                        fileExtension: "Only jpg, jpeg, png, pdf, doc, docx files are allowed."
                    }
                },
                errorElement: "span",
                errorClass: "text-danger",
                errorPlacement: function(error, element) {
                    if (element.hasClass("select2")) {
                        error.insertAfter(element.next('.select2-container')); // Place below the Select2 UI
                    } else if (element.closest('.dropify-wrapper').length) {
                        error.insertAfter(element.closest('.dropify-wrapper')); // For Dropify
                    } else {
                        error.insertAfter(element); // Default
                    }
                }
                // errorPlacement: function(error, element) {
                //     if (element.hasClass("select2")) {
                //         error.insertAfter(element.next("span.select2"));
                //     } else {
                //         error.insertAfter(element);
                //     }
                //     if (element.closest('.dropify-wrapper').length) {
                //         // place error after the Dropify wrapper
                //         error.insertAfter(element.closest('.dropify-wrapper'));
                //     } else {
                //         error.insertAfter(element);
                //     }
                // }
            });
        },

        SupplierFilterHtml: function(cell, colIdx){
            $.get('/project-manager/expense-claim/get-supplier-options', function(data){
                let options = '<option value="">SELECT</option>';
                data.forEach(supplier => {
                    options += `<option value="${supplier.supplier_name}">${supplier.supplier_name}</option>`;
                });
                $(cell).html(`<select id="receipt_${colIdx}" class="form-select">${options}</select>`);
                $('#receipt_' + colIdx)
                    .off('change') 
                    .on('change', function () {
                        let val = $.fn.dataTable.util.escapeRegex($(this).val());
                        $('#expense_claim_list_table').DataTable().column(colIdx).search(val).draw();
                    });
            });
        },

        StatusFilterHtml:function(cell,colIdx){
            $(cell).html('<select id="receipt_'+colIdx+'" class="form-select"><option value="">SELECT</option><option value="1">PENDING</option><option value="2">APPROVED</option><option value="3">TO BE REVIEWED</option><option value="4">PROCESSED</option></select>');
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
        requiredFields['description'] = { required: true };
        $("#receipt_create").validate({
            rules: requiredFields,
            errorElement: "span",
            errorClass: "text-danger",
            errorPlacement: function (error, element) {
                if (element.hasClass("select2")) {
                    error.insertAfter(element.next("span.select2"));
                } else if (element.attr("type") === "file") {
                    error.insertAfter(element.closest("div")); 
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

    $(document).ready(function () {
        let requiredFields = {};

        $("label:has(span.danger)").each(function () {
            let fieldId = $(this).attr("for");
            if (fieldId) {
                requiredFields[fieldId] = { required: true };
            }
        });

        // Custom file input validation
        $.validator.addMethod("fileRequired", function (value, element) {
            return element.files.length > 0;
        }, "This field is required.");

        requiredFields['upload_photo'] = { fileRequired: true };
        requiredFields['e_signature_upload'] = { fileRequired: true };
        requiredFields['value_inc_gst'] = { required: true, number: true };
        requiredFields['assigned_to'] = { required: true };
        requiredFields['supplier_id'] = { required: true };
        requiredFields['description'] = { required: true };

        $(".expense_claim_add").validate({
            rules: requiredFields,
            errorElement: "span",
            errorClass: "text-danger",
            errorPlacement: function (error, element) {
                if (element.hasClass("select2")) {
                    error.insertAfter(element.next("span.select2"));
                } else if (element.attr("type") === "file") {
                    error.insertAfter(element.closest("div")); 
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
      $('#value_inc_gst').on('input', function () {
         let incGst = $(this).val().replace(/[^0-9.]/g, ''); 
         $(this).val(incGst); 
         let incGstValue = parseFloat(incGst);

         if (!isNaN(incGstValue)) {
            let excGst = incGstValue / 1.1; 
            $('#value_exc_gst').val(excGst.toFixed(2));
         } else {
            $('#value_exc_gst').val('');
         }
      });
   });

   $(document).ready(function () {
      function updateProjectCode() {
         var projectCode = $('#project_id option:selected').data('code') || '';
         $('#project_code').val(projectCode);
      }
      $('#project_id').on('change', function () {
         updateProjectCode();
      });
      updateProjectCode();
   });