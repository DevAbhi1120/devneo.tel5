//Project Manager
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
            let gst_rate   		= $("#gst option:selected" ).text()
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
                amount_paid: {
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
        let columns     = [{"mData": "date"},{"mData": "claim_no"},{"mData": "claim_period"},{"mData": "value_inc_gst"},{"mData": "value_exc_gst"},{"mData": "gst"},{"mData": "status"},{"mData": "invoice_no"},{"mData": "due_date"},{"mData": "amount_paid"}];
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

    CalculatorGst:function(price,gst_rate){
        var price         = parseFloat(price) || 0;
        var gstRate       = parseFloat(gst_rate) || 0;
        console.log('price', price, 'gstRate', gstRate);
        if (price !== 0 && gstRate !== 0) {
            var priceWithGst = price * (1 + gstRate / 100);
            $('#value_inc_gst').val(priceWithGst.toFixed(2));
        } else {
            $('#value_inc_gst').val('');
        }
    }
}

$(document).ready(function() {
    // Initialize DataTable if it's not already initialized
    //var dataTable = $('#claim_payment_summary').DataTable({
      //  paging: true,
        //searching: true
    //});

    // Export Report Button Click Handler
    $(document).on('click', '#downlaod_claim_payment_summary_report_button', function () {
        DownlaodClaimPaymentReport();
    });

    function DownlaodClaimPaymentReport() {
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
        link.setAttribute("download", "Claim_Payment_Summary_Report.csv");
        document.body.appendChild(link); // Required for Firefox
        link.click();
        document.body.removeChild(link);
    }

    // Filter Report Handler
    $(document).on('click', '.claim-payment-summary-filter', function() {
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
            }
        });
    });

    $('#filter-claim-payment-summary').on('click', function() {
        $("#variation_loader").show();
        var claimNumber = $('#claim_number').val();
        var startDate = $('#filter_start_date').val();
        var endDate = $('#filter_end_date').val();
        var claimStatus = $('#claim_status').val();

        // Apply filters
        dataTable.rows().nodes().to$().hide().filter(function() {
            var rowClaimNumber = $(this).find('td:eq(1)').text();
            var rowDate = $(this).find('td:eq(0)').text();
            var rowStatus = $(this).find('td:eq(6)').text();

            return (claimNumber === '' || rowClaimNumber === claimNumber) &&
                   (startDate === '' || new Date(rowDate) >= new Date(startDate)) &&
                   (endDate === '' || new Date(rowDate) <= new Date(endDate)) &&
                   (claimStatus === '' || rowStatus.trim() === claimStatus);
        }).show();

        $("#variation_loader").hide();
        $("#claim-payment-summary-filter-modal").modal('hide');
    });

    // Sorting
    $(document).on("change", '#invoice_sort', function() {
        var sort = $(this).val();
        ClaimPaymentSummary.SortVariationDatatable(dataTable, sort);
    });

    // Function to handle sorting
    function SortVariationDatatable(table, sort) {
        table.order([sort, 'asc']).draw();
    }
});
