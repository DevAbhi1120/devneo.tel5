// hseq
export const ClaimPaymentSummary = {

    

    ClaimPaymentSummaryValidation:function(){



        $("#date").flatpickr({

            minDate: "today",

            dateFormat: 'd-m-Y',

            onChange: function(selectedDates, dateStr, instance) {

            var dueDate = new Date(selectedDates[0]);



            $("#due_date").prop('disabled',false);

            //dueDate.setDate(dueDate.getDate() + 1);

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



        })



    

          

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

                // amount_paid: {

                //     required: true,

                // },

            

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

        /*if (count > 0) {

            if($(table).find('.filters').length == 0){

                $(table + ' thead tr')

                .clone(true)

                .addClass('filters')

                .appendTo(table+' thead');

                $('.filters').find('th:eq(0),th:eq(5)').empty();

            }

        }*/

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
                    targets: [3, 4], // Assuming this is the column where you want to add the $ sign
                    render: function(data, type, row, meta) {
                        if (type === 'display') {
                            // Add the $ sign in front of the original value
                            return '$' + data;
                        }
                        return data; // For other types (like 'sort', 'type', etc.), just return the data as is
                    }
                },

                {
                    targets: 9, // Targeting the 9th column
                    render: function (data, type, row, meta) {
                        if (type === 'display') {
                            return `$<span contenteditable="true" class="editable-cell" data-id="${row.id}" data-column="amount">${data}</span>`;
                        }
                        return data; // Return raw data for sorting, filtering, etc.
                    }
                },

                {
                    targets: 5, // Show 10% of the value in column 4 in column 5
                    render: function(data, type, row, meta) {
                        if (type === 'display') {
                            let column4Value = parseFloat(row.value_exc_gst); // Assuming the column 4 value is stored as 'value_inc_gst'
                            let percentage = column4Value * 0.10; // Calculate 10%
                            return '$' + percentage.toFixed(2); // Format with 2 decimal places and add $ sign
                        }
                        return data;
                    }
                },
            //     {
            //     targets: 6, // Assuming the 'status' column is the 7th column (index 6)
            //     render: function(data, type, row, meta) 
            //     {
                       
            //             if (row.status) {
            //             if (type === 'display') {
            //                 let statusMap = {
            //                     1: 'Pending',
            //                     2: 'Paid',
            //                     3: 'Part-Pai'
            //                 };
            //                 let statusOptions = [
            //                     { value: 1, text: 'Pending' },
            //                     { value: 2, text: 'Paid' },
            //                     { value: 3, text: 'Part-Paid' }
            //                 ];
            //                 let options = statusOptions.map(option => {
            //                     let selected = data == option.text ? 'selected' : '';
            //                     return `<option value="${option.value}" ${selected}>${option.text}</option>`;
            //                 }).join('');
            //                 return `
            //                     <select class="form-control status-dropdown" data-id="${row.id}">
            //                         <option value="0">Select status</option>
            //                         ${options}
            //                     </select>
            //                 `;
            //             }
            //         } else {
            //             //return '<span class="pending">Pending</span>';
            //              let statusMap = {
            //                     1: 'Pending',
            //                     2: 'Paid',
            //                     3: 'Part-Pai'
            //                 };
            //                 let statusOptions = [
            //                     { value: 1, text: 'Pending' },
            //                     { value: 2, text: 'Paid' },
            //                     { value: 3, text: 'Part-Paid' }
            //                 ];
            //                 let options = statusOptions.map(option => {
            //                     let selected = data == option.text ? 'selected' : '';
            //                     return `<option value="${option.value}" ${selected}>${option.text}</option>`;
            //                 }).join('');
            //                 return `
            //                     <select class="form-control status-dropdown" data-id="${row.id}">
            //                         <option value="0">Select status</option>
            //                         ${options}
            //                     </select>
            //                 `;
            //         }
            //         return data;
            //     }
            // }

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

                // Remove formatting to get integer data for summation
                var intVal = function (i) {
                    return typeof i === 'string' ?
                        i.replace(/[\$,]/g, '') * 1 :
                        typeof i === 'number' ?
                            i : 0;
                };

                // Total over all pages for column 3 (Submitted Value)
                var totalColumn3 = api
                    .column(3, { page: 'current' })
                    .data()
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                // Total over all pages for column 4
                var totalColumn4 = api
                    .column(4, { page: 'current' })
                    .data()
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                // Total over all pages for column 5 (Approved Value)
                var totalColumn5 = api
                    .column(5, { page: 'current' })
                    .data()
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                // Total over all pages for column 9
                var totalColumn9 = api
                    .column(9, { page: 'current' })
                    .data()
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                // Update footer for each column
                $(api.column(3).footer()).html('$' + totalColumn3.toFixed(2));
                $(api.column(4).footer()).html('$' + totalColumn4.toFixed(2));
                $(api.column(5).footer()).html('$' + totalColumn5.toFixed(2));
                $(api.column(9).footer()).html('$' + totalColumn9.toFixed(2));
            },

            footerCallback: function (row, data, start, end, display) {
                var api = this.api();

                // Remove formatting to get integer data for summation
                var intVal = function (i) {
                    return typeof i === 'string' ?
                        i.replace(/[\$,]/g, '') * 1 :
                        typeof i === 'number' ?
                            i : 0;
                };

                // Total over all pages for column 3 (Submitted Value)
                var totalColumn3 = api
                    .column(3, { page: 'current' })
                    .data()
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                // Total over all pages for column 4
                var totalColumn4 = api
                    .column(4, { page: 'current' })
                    .data()
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                // Total over all pages for column 5 (10% of column 4)
                var totalColumn5 = api
                    .column(4, { page: 'current' }) // Get column 4 data to calculate 10%
                    .data()
                    .reduce(function (a, b) {
                        let column4Value = intVal(b);
                        return a + (column4Value * 0.10); // Calculate 10% of column 4 value and add to the total
                    }, 0);

                // Total over all pages for column 9
                var totalColumn9 = api
                    .column(9, { page: 'current' })
                    .data()
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                // Update footer for each column
                $(api.column(3).footer()).html('$' + totalColumn3.toFixed(2));
                $(api.column(4).footer()).html('$' + totalColumn4.toFixed(2));
                $(api.column(5).footer()).html('$' + totalColumn5.toFixed(2)); // Display 10% total in column 5 footer
                $(api.column(9).footer()).html('$' + totalColumn9.toFixed(2));
            },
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

        $(table).on('focus', '.editable-cell', function () {
            $(this).data('previous', $(this).text().trim()); // Store the original value
        });

        $(table).on('blur', '.editable-cell', function () {
            let amount = $(this).text().trim(); // Get text from contenteditable
            let id = $(this).data('id');
            let previousValue = $(this).data('previous'); // Retrieve the stored value

            // Remove any existing error message
            $(this).next('.error-message').remove();

            console.log('===amount', amount);
            console.log('===id', id);
            console.log('===previousValue', previousValue);

            // Ensure only numeric values
            if (!/^\d+(\.\d{1,2})?$/.test(amount)) {
                $(this).after('<div class="error-message" style="color: red; font-size: 12px; margin-top: 2px;">Only numeric values allowed</div>');
                return;
            }

            // If the value hasn't changed, do nothing
            if (amount === previousValue) {
                return;
            }

            // Send AJAX request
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

        // $(document).delegate( ".claim-payment-summary-filter", "click", function() {
        //     //ProjectEot.ClearEotFilter(dataTable);
        //     $("#claim-payment-summary-filter-modal").modal('show');
        //     $("#invoice_loader").hide();
        //     $("#filter_start_date").flatpickr({
        //         dateFormat: 'd-m-Y',
        //         onChange: function(selectedDates, dateStr, instance) {
        //           $("#filter_end_date").val('');
        //         }
        //      });
        //     $("#filter_end_date").flatpickr({
        //         dateFormat: 'd-m-Y',
        //         onChange: function(selectedDates, dateStr, instance) {
        //             $("#filter_start_date").val('');
        //         }
        //     });

        // });

        $(document).delegate(".claim-payment-summary-filter", "click", function() {
            //ProjectEot.ClearEotFilter(dataTable);
            $("#claim-payment-summary-filter-modal").modal('show');
            $("#invoice_loader").hide();
            
            // Initialize the start date picker
            $("#filter_start_date").flatpickr({
                dateFormat: 'd-m-Y',
                onChange: function(selectedDates, dateStr, instance) {
                    // Clear end date if start date is changed
                    $("#filter_end_date").val('');
                }
            });
            
            // Initialize the end date picker
            $("#filter_end_date").flatpickr({
                dateFormat: 'd-m-Y',
                onChange: function(selectedDates, dateStr, instance) {
                    // Clear start date if end date is changed
                    $("#filter_start_date").val('');
        
                    // Perform validation
                    const startDate = $("#filter_start_date").flatpickr().selectedDates[0];
                    const endDate = selectedDates[0];
        
                    // Check if end date is less than start date
                    if (startDate && endDate && endDate < startDate) {
                        alert("End date cannot be less than start date.");
                        instance.clear(); // Clear the end date picker
                    }
                }
            });


            
        });
        
        
        $('.clear-eot-filter').on('click', function() {
            ClaimPaymentSummary.ClearVariationFilter(dataTable);
        });


        /** Filter datatable processed */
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

        // Event listener for export button click
        $('#downlaod_claim_payment_summary_report_button').on('click', function () {
            ClaimPaymentSummary.DownlaodReport();
        });


        $(document).on( "change", '#invoice_sort', function() {
            var sort = $(this).val();
            ClaimPaymentSummary.SortVariationDatatable(dataTable,sort);

        });
    },DownlaodReport:function(){
        // Get column headers excluding the last one
        var headers = [];
        $('#claim_payment_summary thead th:not(:last-child)').each(function () {
            headers.push($(this).text().trim());
        });
        

        // Fetch filtered data
        var filteredData = [headers];
        $('#claim_payment_summary tbody tr:visible').each(function () {
            var rowData = [];
            // Exclude the last column
            $(this).find('td:not(:last-child)').each(function () {
                rowData.push($(this).text().trim());
            });
            filteredData.push(rowData);
        });

        // Convert data to CSV format
        var csvContent = "data:text/csv;charset=utf-8," + filteredData.map(row => row.join(',')).join('\n');

        // Create a download link and trigger the download
        var encodedUri = encodeURI(csvContent);
        var link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "Eot Report.csv");
        document.body.appendChild(link); // Required for Firefox
        link.click();
        document.body.removeChild(link);
    },
    ClearVariationFilter:function(dataTable){
        // Clear the values of all input fields and select boxes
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