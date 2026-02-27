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
        let columns     = [{"mData": "supplier_category"},{"mData": "supplier_name"},{"mData": "supplier_email"},{"mData": "supplier_phone"},{"mData": "supplier_abn"},{"mData": "supplier_bank_email"},{"mData":"supplier_notes"},{"mData": "supplier_rank", "render": function(data, type, row) {
        let ranks = {
            '1': 'Do not use',
            '2': 'Use with caution',
            '3': 'Satisfactory'
        };

        let dropdown = `<select class="supplier-rank form-control" style="width: auto !important" data-id="${row.supplier_id}">
            <option value="">Please select</option>`;
        $.each(ranks, function(value, text) {
            dropdown += `<option value="${value}" ${data == value ? 'selected' : ''}>${text}</option>`;
        });
        dropdown += `</select>`;
        return dropdown;
        }},{"mData": "action"}];
            var count       = $(table).data('count');  
            $('#sort_by').on('change', function() {
                var selectedOption = $(this).val();
                var columnIdx, order;
                switch (selectedOption) {
                    case 'name_asc':
                        columnIdx = 1;
                        order = 'asc';
                        break;
                    case 'name_desc':
                        columnIdx = 1;
                        order = 'desc';
                        break;
                    case 'category_asc':
                        columnIdx = 0;
                        order = 'asc';
                        break;
                    case 'transaction_date_asc':
                        columnIdx = 6;
                        order = 'Desc';
                        break;
                    case 'term_less_more':
                        columnIdx = 7;
                        order = 'Desc';
                        break;
                    case 'term_more_less':
                        columnIdx = 7;
                        order = 'Asc';
                        break;
                    default:
                        columnIdx = null;
                        order = null;
                        break;
                }
                if (columnIdx !== null && order !== null) {
                    $('#supplier_register').DataTable().order([columnIdx, order]).draw();
                }
            });
        let action      =  $(table).data('action');
        $(table).DataTable({
            columnDefs: [
                {
                    targets: 7,
                    orderable: false
                },
                {
                    targets: 8,
                    orderable: false
                },
                {
                    targets: ':not(.filters) :input',
                    orderable: false
                }
            ],
            orderCellsTop: true,
            order: [[1, 'desc']],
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
        $('#category').on('change', function () {
           applyFilters();
        });
        $('#payment_term').on('keyup',function(){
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

        function formatDate(dateStr) {
            if (!dateStr) return null;
            var parts = dateStr.split("-");
            return parts[2] + "-" + parts[1] + "-" + parts[0];
        }

        function applyFilters() {
            var category = $('#category').val().trim();
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            var payment_term = $('#payment_term').val().trim(); // Fixed ID
            var formattedStartDate = start_date ? formatDate(start_date) : null;
            var formattedEndDate = end_date ? formatDate(end_date) : null;
            var dataTable = $('#supplier_register').DataTable();
            dataTable.rows().every(function () {
                var row = $(this.node());
                var rowCategory = row.find('td:eq(0)').text().trim().toLowerCase();
                var rowDateText = row.find('td:eq(6)').text().trim(); // Date from the row
                var rowTerm1 = row.find('td:eq(1)').text().trim().toLowerCase();
                var rowTerm2 = row.find('td:eq(2)').text().trim().toLowerCase();
                var rowTerm3 = row.find('td:eq(3)').text().trim().toLowerCase();
                var rowTerm4 = row.find('td:eq(4)').text().trim().toLowerCase();
                var rowTerm5 = row.find('td:eq(5)').text().trim().toLowerCase();
                var rowTerm = row.find('td:eq(6)').text().trim().toLowerCase();
                var formattedRowDate = rowDateText ? formatDate(rowDateText) : null;
                var showRow = 
                    (category === '' || rowCategory === category.toLowerCase()) &&
                    (payment_term === '' || rowTerm.includes(payment_term.toLowerCase()) || rowTerm1.includes(payment_term.toLowerCase()) || rowTerm2.includes(payment_term.toLowerCase()) || rowTerm3.includes(payment_term.toLowerCase()) || rowTerm4.includes(payment_term.toLowerCase()) || rowTerm5.includes(payment_term.toLowerCase())) &&
                    (!formattedStartDate || (formattedRowDate && formattedRowDate >= formattedStartDate)) &&
                    (!formattedEndDate || (formattedRowDate && formattedRowDate <= formattedEndDate));
                if (showRow) {
                    row.show();
                } else {
                    row.hide();
                }
            });
        }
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
    const topScroll = document.getElementById('top-scroll');
    const topScrollInner = document.getElementById('top-scroll-inner');
    const bottomScroll = document.getElementById('bottom-scroll');
    const table = bottomScroll.querySelector('table');

    function adjustTopScrollbarWidth() {
        if (table) {
            topScrollInner.style.width = table.scrollWidth + 'px';
        }
    }

    if (topScroll && bottomScroll) {
        topScroll.addEventListener('scroll', function () {
            bottomScroll.scrollLeft = topScroll.scrollLeft;
        });
        bottomScroll.addEventListener('scroll', function () {
            topScroll.scrollLeft = bottomScroll.scrollLeft;
        });

        // ✅ Delay adjustment to allow DataTables/rendering to complete
        setTimeout(adjustTopScrollbarWidth, 300);

        window.addEventListener('resize', function() {
            setTimeout(adjustTopScrollbarWidth, 100);
        });
    }
});