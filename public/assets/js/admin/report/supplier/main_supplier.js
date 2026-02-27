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
                 supplier_branch: {
                     required: true
                 },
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
                    minlength: "Phone number should have a minimum of 9 digits",
                    maxlength: "Phone number should have a maximum of 9 digits"
                },
                supplier_abn:{
                    minlength: "Phone number should have a minimum of 11 digits",
                    maxlength: "Phone number should have a maximum of 11 digits"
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
                 supplier_branch: {
                     required: true
                 },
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
                    minlength: "Phone number should have a minimum of 9 digits",
                    maxlength: "Phone number should have a maximum of 9 digits"
                },
                supplier_abn:{
                    minlength: "Phone number should have a minimum of 11 digits",
                    maxlength: "Phone number should have a maximum of 11 digits"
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
        let columns     = [{"mData": "supplier_category"},{"mData": "supplier_name"},{"mData": "supplier_email"},{"mData": "supplier_phone"},{"mData": "supplier_abn"},{"mData":"supplier_bsb_no"},{"mData":"created_at"},{"mData":"payment_terms"}];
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
        $('#category_filter').on('change', function() {
                var category_id = $(this).val();
                dataTable.column(0).search(category_id).draw();
            });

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
                    targets: '_all',
                    orderable: true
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
    },
    FilterApplied:function(){
        // Example for handling filtering based on user input
        $('#category').on('change', function () {
            applyFilters();
        });

        $('#paymant_term').on('keyup',function(){
            applyFilters();
        });
        // Event listeners for start and end date inputs
        $('#start_date, #end_date').on('change', function() {
            applyFilters();
        });
        $("#start_date").flatpickr({
            dateFormat: 'd-m-Y',
        });
        $("#end_date").flatpickr({
            dateFormat: 'd-m-Y',
        });

        $(document).ready(function() {
            const startDatePicker = flatpickr("#start_date", {
                onChange: function(selectedDates) {
                    if (selectedDates.length) {
                        var startDate = selectedDates[0];
                        endDatePicker.set('minDate', startDate);
                    }
                }
            });
        
            const endDatePicker = flatpickr("#end_date", {
                onChange: function(selectedDates) {
                    if (selectedDates.length) {
                        var endDate = selectedDates[0];
                        startDatePicker.set('maxDate', endDate);
                    }
                }
            });
        });
    
        function formatDate(inputDate) {
            var dateObj = new Date(inputDate);
            if (isNaN(dateObj)) {
                console.warn('Invalid date:', inputDate);
                return null; 
            }
            var day = String(dateObj.getDate()).padStart(2, '0'); 
            var month = String(dateObj.getMonth() + 1).padStart(2, '0');
            var year = dateObj.getFullYear();
            return `${day}-${month}-${year}`;
        }

        function applyFilters() {
            // Get selected values from filters
            var category = $('#category').val();
            var start_date=$('#start_date').val();
            var end_date=$('#end_date').val();
            var formattedStartDate = formatDate(start_date);
            var formattedEndDate = formatDate(end_date);
            var payment_term=$('#paymant_term').val();
            // You may need to modify this based on your specific implementation
            $('#supplier_register tbody tr').hide().filter(function () {
                var rowCategory = $(this).find('td:eq(0)').text();
                var rowDate = $(this).find('td:eq(6)').text();
                var rowTerm = $(this).find('td:eq(7)').text();
                // Parse and format rowDate using moment.js
                return (category === '' || rowCategory === category) &&
                (payment_term  === '' || rowTerm.includes(payment_term)) &&
                (formattedStartDate === '' || rowDate >= formattedStartDate) &&
                (formattedEndDate === '' || rowDate <= formattedEndDate);
            }).show();
        }

    }
}
