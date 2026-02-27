export const supplier = {
    AddSupplierValidation:function(){
        $('#payment_terms').wysihtml5();
        $("form[name='supplier']").validate({
            ignore: "[contenteditable='true'].fr-element.fr-view",
            rules: {
                supplier_category: {
                    required: true
                },
                supplier_name: {
                    required: true,
                },
                supplier_email: {
                    required: true,
                    email:true
                },
                supplier_phone: {
                    required: true,
                    minlength:9,
                    maxlength:9
                },
                supplier_address:{
                    required:true
                },
                supplier_abn: {
                    required: true,
                    minlength:11,
                    maxlength:11
                },
                supplier_bank_name: {
                    required: true,
                },
                supplier_bsb_no: {
                    required: true
                },
                supplier_account_number: {
                    required: true
                },
                supplier_account_name: {
                    required: true
                },
                supplier_bank_email: {
                    email: true
                },
                payment_term:{
                    required:true
                }
            },
            messages: {
                supplier_phone: {
                    minlength: "Phone number consists of 9 digits",
                    maxlength: "Phone number consists of 9 digits"
                },
                supplier_abn:{
                    minlength: "ABN number consists of 11 digits",
                    maxlength: "ABN number consists of 11 digits"
                }
            },
            errorPlacement: function (error, element) {
                if (element.hasClass('select2-hidden-accessible')) {
                    error.insertAfter(element.next('.select2'));
                } else {
                    error.insertAfter(element);
                }
            },
            submitHandler: function(form) {
                var action = $("#supplier_frm").attr('action');
                $("#submit").prop('disabled',true);
                $.ajax({
                    type: "POST",
                    url: action,
                    data: new FormData(form),
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.success == true) {
                            supplier.SuccessMessage(response.message,response.url);
                        } else if (response.success == false) {
                            $("#submit").prop('disabled',false);
                            supplier.ErrorMessage(response.message);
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
        $("form[name='edit_supplier']").validate({
            ignore: "[contenteditable='true'].fr-element.fr-view",
            rules: {
                supplier_category: {
                    required: true
                },
                supplier_name: {
                    required: true,
                },
                supplier_email: {
                    required: true,
                    email:true
                },
                supplier_phone: {
                    required: true,
                    minlength:9,
                    maxlength:9
                },
                supplier_address:{
                    required:true
                },
                supplier_abn: {
                    required: true,
                    minlength:11,
                    maxlength:11
                },
                supplier_bank_name: {
                    required: true,
                },
                supplier_bsb_no: {
                    required: true
                },
                supplier_account_number: {
                    required: true
                },
                supplier_account_name: {
                    required: true
                },
                supplier_bank_email: {
                    email: true
                },
                payment_term:{
                    required:true
                }
            },
            messages: {
                supplier_phone: {
                    minlength: "Phone number consists of 9 digits",
                    maxlength: "Phone number consists of 9 digits"
                },
                supplier_abn:{
                    minlength: "ABN number consists of 11 digits",
                    maxlength: "ABN number consists of 11 digits"
                }
            },
            errorPlacement: function (error, element) {
                if (element.hasClass('select2-hidden-accessible')) {
                    error.insertAfter(element.next('.select2'));
                } else {
                    error.insertAfter(element);
                }
            },
            submitHandler: function(form) {
                var action = $("#edit_supplier_frm").attr('action');
                $("#submit").prop('disabled',true);
                $.ajax({
                    type: "POST",
                    url: action,
                    data: new FormData(form),
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.success == true) {
                            supplier.SuccessMessage(response.message,response.url);
                        } else if (response.success == false) {
                            $("#submit").prop('disabled',false);
                            supplier.ErrorMessage(response.message);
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
        let table       = "supplier_register";
        table           = "#"+table;
        // let columns     = [
        //     {"mData": "supplier_category"},{"mData": "supplier_name"},{"mData": "supplier_email"},{"mData": "supplier_phone"},{"mData": "supplier_abn"},{"mData": "supplier_bank_email"},{"mData": "payment_term"},{"mData":"supplier_address"},{"mData":"supplier_notes"},{"mData": "supplier_rank", "render": function(data, type, row) {
        // let ranks = {
        //     '1': 'Do not use',
        //     '2': 'Use with caution',
        //     '3': 'Satisfactory'
        // };

        // let dropdown = `<select class="supplier-rank form-control" style="width: auto !important" data-id="${row.supplier_id}">
        //     <option value="">Please select</option>`;
        // $.each(ranks, function(value, text) {
        //     dropdown += `<option value="${value}" ${data == value ? 'selected' : ''}>${text}</option>`;
        // });
        // dropdown += `</select>`;
        // return dropdown;
        // }},{"mData": "action"}];


        let columns = [
    { mData: "supplier_category" },
    { mData: "supplier_name" },
    { mData: "supplier_email" },
    { mData: "supplier_phone" },
    { mData: "supplier_abn" },
    { mData: "supplier_bank_email" },
    { mData: "payment_term" },
    { mData: "supplier_address" },

    // Notes → NO SORT
    { mData: "supplier_notes", orderable: false },

    // Rank → NO SORT
    {
        mData: "supplier_rank",
        orderable: false,
        render: function(data, type, row) {
            let ranks = {
                '1': 'Do not use',
                '2': 'Use with caution',
                '3': 'Satisfactory'
            };

            let dropdown = `<select class="supplier-rank form-control" style="width:auto" data-id="${row.supplier_id}">
                <option value="">Please select</option>`;
            $.each(ranks, function(value, text) {
                dropdown += `<option value="${value}" ${data == value ? 'selected' : ''}>${text}</option>`;
            });
            dropdown += `</select>`;
            return dropdown;
        }
    },

    // Action → NO SORT
    { mData: "action", orderable: false }
];


            var count       = $(table).data('count');  
           $('#sort_by').on('change', function () {
                var selected = $(this).val();
                var table = $('#supplier_register').DataTable();
                var col, dir;

                switch (selected) {
                    case 'name_asc':
                        col = getColumnIndex('business name');
                        dir = 'asc';
                        break;
                    case 'name_desc':
                        col = getColumnIndex('business name');
                        dir = 'desc';
                        break;
                    case 'category_asc':
                        col = getColumnIndex('category');
                        dir = 'asc';
                        break;
                    case 'term_less_more':
                        col = getColumnIndex('payment term');
                        dir = 'desc';
                        break;
                    case 'term_more_less':
                        col = getColumnIndex('payment term');
                        dir = 'asc';
                        break;
                    default:
                        return;
                }

                if (col !== -1) {
                    table.order([col, dir]).draw();
                }
            });
        let action      =  $(table).data('action');
        $(table).DataTable({
           columnDefs: [
                    {
                        targets: [8, 9, 10], 
                        orderable: false
                    },
                    { targets: 'no-sort', orderable: false },
                    {
                        targets: ':not(.filters) :input',
                        orderable: false
                    }
                ],
            orderCellsTop: true,
            order: [[10, 'desc']],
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
            $(table).on('change', '.supplier-rank', function () {
                var supplier_rank_id = $(this).val();
                var supplier_id = $(this).data('id');
                $.ajax({
                    url: supplierRankUpdate,
                    method: 'POST',
                    data: {
                        supplier_id: supplier_id,
                        supplier_rank_id: supplier_rank_id,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if(response.status) {
                            window.location.reload();
                        }
                    },
                    error: function (xhr) {
                        console.log(xhr.responseText);
                    }
                });
            });
    },
    FilterApplied:function(){
        $('#category, #payment_term').on('change', function () {
           applyFilters();
        });
       
        function parseDate(dateString) {
            var parts = dateString.split('-');
            return new Date(parts[2], parts[1] - 1, parts[0]); 
        }
        $(document).ready(function() {
            const startDatePicker = flatpickr("#start_date", {
                dateFormat: "d-m-Y",
                onChange: function(selectedDates) {
                    if (selectedDates.length) {
                        var startDate = selectedDates[0];
                        endDatePicker.set('minDate', startDate);
                    }
                }
            });
            const endDatePicker = flatpickr("#end_date", {
                dateFormat: "d-m-Y", 
                onChange: function(selectedDates) {
                    if (selectedDates.length) {
                        var endDate = selectedDates[0];
                        startDatePicker.set('maxDate', endDate);
                    }
                }
            });
        });

            // normalize term in JS: trim, remove leading zeros for pure numeric, append " days" only if no alphabet, collapse spaces, lowercase
        function normalizeTermJs(text) {
            if (!text) return '';
            text = text.toString().trim();
            // collapse spaces
            text = text.replace(/\s+/g, ' ');
            // if it contains any letter -> just lowercase it
            if (/[a-zA-Z]/.test(text)) {
                return text.toLowerCase();
            }
            // pure numeric-ish: remove leading zeros, keep single 0 if needed
            var numeric = text.replace(/^0+/, '');
            if (numeric === '') numeric = '0';
            return (numeric + ' days').toLowerCase();
        }

        // find index of "Payment Term" header (case-insensitive)
        function getColumnIndexByHeader(headerText) {
            var idx = -1;
            $('#supplier_register thead th').each(function(i) {
                if ($(this).text().trim().toLowerCase() === headerText.toLowerCase()) {
                    idx = i;
                    return false; // break
                }
            });
            return idx;
        }

        function formatDate(dateStr) {
            if (!dateStr) return null;
            var parts = dateStr.split("-");
            return parts[2] + "-" + parts[1] + "-" + parts[0];
        }

          function getColumnIndex(name) {
    var idx = -1;
    $('#supplier_register thead th').each(function(i){
        if ($(this).text().trim().toLowerCase() === name.toLowerCase()) {
            idx = i;
        }
    });
    return idx;
}

       function applyFilters() {
            var category = $('#category').val() ? $('#category').val().trim().toLowerCase() : '';
            var payment_term_selected = $('#payment_term').val() ? $('#payment_term').val().trim().toLowerCase() : '';

            var dataTable = $('#supplier_register').DataTable();

            // 🔥 Detect columns dynamically
            var categoryCol     = getColumnIndexByHeader('category');
            var paymentTermCol  = getColumnIndexByHeader('payment term');

            // If required columns not found → do nothing
            if (categoryCol === -1 || paymentTermCol === -1) {
                console.warn('Filter columns not found');
                return;
            }

            // Normalize selected value (same logic as cell text)
            var normalizedSelected = payment_term_selected ? normalizeTermJs(payment_term_selected) : '';

            dataTable.rows().every(function () {

                var row = $(this.node());

                var rowCategory = row.find('td:eq(' + categoryCol + ')').text().trim().toLowerCase();
                var rowPaymentTermText = row.find('td:eq(' + paymentTermCol + ')').text().trim();
                var rowPaymentTerm = normalizeTermJs(rowPaymentTermText);

                var matchCategory = (category === '' || rowCategory === category);
                var matchPaymentTerm = (normalizedSelected === '' || (rowPaymentTerm && rowPaymentTerm.indexOf(normalizedSelected) !== -1));

                var showRow = matchCategory && matchPaymentTerm;

                row.toggle(showRow);
            });
        }

        // $('#category, #start_date, #end_date').on('change keyup', function () {
        //     applyFilters();
        // });

        $('#category').on('change', function () {
            applyFilters();
        });

    }
}

$(document).ready(function () {
    $('#supplier_process_excel').on('click', function () {
        var excludedFields = [7,8];
        exportTableToCSV('supplier_list.csv', 'supplier_register', excludedFields);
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
    var csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
    var downloadLink = document.createElement("a");
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = "none";
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}

document.addEventListener('DOMContentLoaded', function () {

    const topScroll    = document.getElementById('top-scroll');
    const topScrollInner = document.getElementById('top-scroll-inner');
    const bottomScroll = document.getElementById('bottom-scroll');

    // If elements do not exist, safely exit
    if (!topScroll || !topScrollInner || !bottomScroll) {
        return;
    }

    const table = bottomScroll.querySelector('table');
    if (!table) {
        return;
    }

    function adjustTopScrollbarWidth() {
        topScrollInner.style.width = table.scrollWidth + 'px';
    }

    topScroll.addEventListener('scroll', function () {
        bottomScroll.scrollLeft = topScroll.scrollLeft;
    });

    bottomScroll.addEventListener('scroll', function () {
        topScroll.scrollLeft = bottomScroll.scrollLeft;
    });

    // Delay for DataTables rendering
    setTimeout(adjustTopScrollbarWidth, 500);

    window.addEventListener('resize', function () {
        setTimeout(adjustTopScrollbarWidth, 150);
    });

});
