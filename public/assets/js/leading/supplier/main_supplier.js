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
                //  supplier_branch: {
                //      required: true
                //  },
                 supplier_account_name: {
                     required: true
                 },
                 supplier_bank_email: {
                     email: true
                 },
                 payment_terms:{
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
                         }else if (response.success == false) {
                             $("#submit").prop('disabled',false);
                             supplier.ErrorMessage(response.message);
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
                //  supplier_branch: {
                //      required: true
                //  },
                 supplier_account_name: {
                     required: true
                 },
                 supplier_bank_email: {
                     email: true
                 },
                 payment_terms:{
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
                         }else if (response.success == false) {
                             $("#submit").prop('disabled',false);
                             supplier.ErrorMessage(response.message);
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

        let table       = "supplier_register";
        table           = "#"+table;
        // let columns     = [{"mData": "supplier_category"},{"mData": "supplier_name"},{"mData": "supplier_email"},{"mData": "supplier_phone"},{"mData": "supplier_abn"},{"mData":"supplier_bsb_no"},{"mData":"created_at"},{"mData":"payment_terms"},{"mData": "action"}];
        let columns     = [{"mData": "supplier_category"},{"mData": "supplier_name"},{"mData": "supplier_email"},{"mData": "supplier_phone"},{"mData": "supplier_abn"},{"mData": "supplier_bank_email"},{"mData":"supplier_notes"},{"mData": "supplier_rank", "render": function(data, type, row) {
        // Define rank options
        let ranks = {
            '1': 'Do not use',
            '2': 'Use with caution',
            '3': 'Satisfactory'
        };

        let dropdown = `<select class="supplier-rank form-control" data-id="${row.supplier_id}">
        // Loop through ranks and generate dropdown options
            <option value="">Please select</option>`;
        $.each(ranks, function(value, text) {
            dropdown += `<option value="${value}" ${data == value ? 'selected' : ''}>${text}</option>`;
        });
        dropdown += `</select>`;
        return dropdown;
    }},{"mData": "action"}];
        var count       = $(table).data('count');


        /*if (count > 0) {
            if($(table).find('.filters').length == 0){
                $(table + ' thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo(table+' thead');
                $('.filters').find('th:eq(0),th:eq(5)').empty();
            }
        }*/
       
            $('#sort_by').on('change', function() {
                var selectedOption = $(this).val();
                var columnIdx, order;

                // Determine the column index and sorting order based on the selected option
                switch (selectedOption) {
                    case 'name_asc':
                        columnIdx = 1; // Assuming the name column is at index 1
                        order = 'asc';
                        break;
                    case 'name_desc':
                        columnIdx = 1; // Assuming the name column is at index 1
                        order = 'desc';
                        break;
                    case 'category_asc':
                        columnIdx = 0; // Assuming the category column is at index 0
                        order = 'asc';
                        break;
                    case 'transaction_date_asc':
                        columnIdx = 6; // Assuming the transaction Date column is at index 0
                        order = 'Desc';
                        break;
                    case 'term_less_more':
                        columnIdx = 7; // Assuming the transaction Date column is at index 0
                        order = 'Desc';
                        break;
                    case 'term_more_less':
                        columnIdx = 7; // Assuming the transaction Date column is at index 0
                        order = 'Asc';
                        break;

                    // Add more cases for other sorting criteria if needed
                    default:
                        columnIdx = null;
                        order = null;
                        break;
                }

                // Apply sorting if valid column index and order are determined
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
                // For each column
                api
                    .columns([1,2,3,4])
                    .eq(0)
                    .each(function (colIdx) {
                        // Set the header cell to contain the input element
                        var cell = $(table).find('.filters th').eq(
                            $(api.column(colIdx).header()).index()
                        );

                        var title       = $(cell).text();
                        $(cell).html('<input type="text" id="receipt_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');



                        // On every keypress in this input
                        $(table).find(
                            '#receipt_'+colIdx,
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
                        //window.location.reload();
                        console.log(xhr.responseText);
                    }
                });
            });
    },
    FilterApplied:function(){
        // Example for handling filtering based on user input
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
                dateFormat: "d-m-Y", // Set date format to dd-mm-yyyy
                onChange: function(selectedDates) {
                    if (selectedDates.length) {
                        var startDate = selectedDates[0];
                        endDatePicker.set('minDate', startDate);
                    }
                }
            });

            const endDatePicker = flatpickr("#end_date", {
                dateFormat: "d-m-Y", // Set date format to dd-mm-yyyy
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
            // Convert dd-mm-yyyy to yyyy-mm-dd for comparison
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

                // Format row date for comparison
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

$(document).ready(function() {
    $('#supplier_account_name').on('keyup', function() 
    {
        $(this).val($(this).val().replace(/[^a-zA-Z\s]/g, ''));
    });
});

