//Project Manager
export const ProjectInvoice = {
    AddMoreInvoiceQty:function(){
        $(document).delegate(".add-more-invoice-value", "click", function() {
            var row         = $(this).closest('tr').clone();
            var row_count   = $('#invoice_table_list tr').length;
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
            });
            row.find('.add-more-invoice-value').replaceWith('<a href="javascript:void(0)" class="btn btn-danger remove-invoice-value"><i class="fa fa-trash"></i></a>');
            $('#invoice_table_list').append(row);
            // Remove the existing rows before adding new ones
            $('#total_invoice_row, #invoice_gst_row,#invoice_total_row').remove();

            // Append three new rows at the end
            $('#invoice_table_list').append('<tr id="total_invoice_row"><td></td><td colspan="3" class="text-center sub_total">Sub Total</td><td id="invoice_subtotal_val"></td><td></td></tr><tr id="invoice_gst_row"><td></td><td colspan="3" class="text-center gst">Gst</td><td id="invoice_gst_val"><td></td></tr><tr id="invoice_total_row"><td></td><td colspan="3" class="text-center">Total</td><td id="invoice_total_val"></td><td></td></tr>');
            ProjectInvoice.InvoiceTotalCalculation();
          });

          $(document).delegate(".remove-invoice-value", "click", function() {
            $(this).closest('tr').remove();
            ProjectInvoice.InvoiceTotalCalculation();
          });
    },
    InvoiceCalculation:function(){
        $("#invoice_table_list").delegate(".invoice_qty", "keyup", function() {
            var qty  = $(this).val();
            var row  = $(this).closest('tr');
            var rate = row.find('td:nth-child(4) input').val();
            if(typeof rate !== 'undefined' && $.trim(rate) !== ''){
                var total =   parseFloat(qty) * parseFloat(rate);
                row.find('td:nth-child(5) input').val(total);
                ProjectInvoice.InvoiceTotalCalculation();
            }else{
                var total = '';
                row.find('td:nth-child(5) input').val(total);
            }
        });

        $("#invoice_table_list").delegate(".invoice_rate", "keyup", function() {
            var rate = $(this).val();
            var row  = $(this).closest('tr');
            var qty  = row.find('td:nth-child(1) input').val();
            if((typeof qty !== 'undefined' && $.trim(qty) !== '') && (typeof rate !== 'undefined' && $.trim(rate) !== '')){
                var total =   parseFloat(qty) * parseFloat(rate);
                row.find('td:nth-child(5) input').val(total);
                ProjectInvoice.InvoiceTotalCalculation();
            }else{
                var total = '';
                row.find('td:nth-child(5) input').val(total);
            }
        });
    },
    InvoiceTotalCalculation:function(){
        var total       =  0;
        var grand_total =  0;

        var gst         =  $("#invoice_table_list").data('gstrate');
        $("#invoice_gst_row").find('td:nth-child(3)').empty();
        $("#invoice_gst_row").find('td:nth-child(3)').text(gst+' %');
        $( "#invoice_table_list tr" ).each(function() {
            total           = $( this ).find('td:nth-child(5) input').val();
            if(typeof total !== 'undefined' && $.trim(total) !== ''){
                grand_total   +=  parseFloat(total);
            }
        });

        if(grand_total > 0 && typeof grand_total !== 'undefined'){
            var gstAmount      = (grand_total * gst) / 100;
            var totalWithGST   = grand_total + gstAmount;
            $("#total_invoice_row").find('td:nth-child(3)').text(grand_total);
            $("#invoice_total_row").find('td:nth-child(3)').text(totalWithGST);
            $("#sub_total").val(grand_total);
            $("#grand_total").val(totalWithGST);
        }
    },
    InvoiceDate:function(){
        $("#invoice_date").flatpickr({
            dateFormat: 'd-m-Y',
        });
    },

    InvoiceMultiAddEditFormValidation:function(){

        $("form[name='invoice_frm']").validate({
            ignore: "[contenteditable='true'].fr-element.fr-view",
            rules: {
                invoice_date:{
                    required: true,
                },
                work_purchase_no:{
                    required: true,
                },
            }

          });
        (function () {
            'use strict'

            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            var forms = document.querySelectorAll('.needs-validation')

            // Loop over them and prevent submission
            Array.prototype.slice.call(forms)
              .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                  if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                  }

                  form.classList.add('was-validated')
                }, false)
              })
          })()
    },

    ResponseMessage:function(message,type){
        $.toast({
           heading: '',
           text: message,
           position: 'top-right',
           loaderBg: (type == true) ? "#ff6849" : "#bb2d3b",
           icon: (type == true) ? "success" : "error",
           hideAfter: 3500,
           stack: 6,
        });
    },
    InitializeDataTable:function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });

        let table       = "invoice_summary_register";
        table           = "#"+table;
        let columns     = [{"mData": "invoice_date"},{"mData": "work_purchase_no"},{"mData": "invoice_number"},{"mData": "costed_invoice_to_value"},{"mData": "invoice_status"},{"mData": "action"}];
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
                // {
                //     targets: '_all',
                //     orderable: true
                // },
                {
                    targets: 5,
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
                // For each column
                api
                    .columns([0,1,2,3,4])
                    .eq(0)
                    .each(function (colIdx) {
                        // Set the header cell to contain the input element
                        var cell = $(table).find('.filters th').eq(
                            $(api.column(colIdx).header()).index()
                        );

                        var title       = $(cell).text();
                        cell.html('<input type="text" id="invoice_summary_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');



                        // On every keypress in this input
                        $(table).find(
                            '#invoice_summary_'+colIdx,
                            $('.filters th').eq($(api.column(colIdx).header()).index())
                            )
                            .off('keyup change')
                            .on('keyup change', function (e) {
                            e.stopPropagation();
                            // Get the search value
                            $(this).attr('title', $(this).val());
                            var regexr          = '{filter_search}';
                            var cursorPosition  = this.selectionStart;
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
    PaymentTermOnchange:function(){
        $(document).on('change', '.payment_term_invoice', function() {
            var selectedOption  = $(this).find('option:selected');
            var optionText      = selectedOption.text();
            if(optionText == 'Other' || optionText == 'other'){
                $(this).parent().parent().next('.payment_other_term').removeClass('d-none').addClass('d-block');
                $(this).parent().parent().next('.payment_other_term').find('input').addClass('required');
            }else{
                $(this).parent().parent().next('.payment_other_term').removeClass('d-block').addClass('d-none');
                $(this).parent().parent().next('.payment_other_term').find('input').removeClass('required');
            }
        });
    },

    AddMoreJobDetail:function(){
        $(document).delegate(".add-new-job-detail", "click", function() {
                var jobCount        = $(this).data('jobcount');
                var row             = $(this).parent().parent().closest('.row').clone();
                var row_count       = $('#job-detail .row').length;


                if (row_count == jobCount) {
                    alert("You can only add a maximum of "+jobCount+" job details.");
                    return;
                }

                row.find('select,input[type="text"]').val('').each(function() {
                    var name  = $(this).attr('name');
                    name      = name.replace(/\d+/, row_count);
                    $(this).attr('name', name);
                    var id    = $(this).attr('id');
                    id        = id.replace(/\d+/, row_count);
                    $(this).attr('id', id);
                  });
                  row.find('.add-new-job-detail').replaceWith('<a href="javascript:void(0)" class="btn btn-danger remove-job-detail-value"><i class="fa fa-trash"></i></a>');
                  $('#job-detail').append(row);
        });

        $(document).delegate(".remove-job-detail-value", "click", function() {
            $(this).parent().parent().closest('.row').remove();
        });

    },
    JobCostFilter:function(){
        $(document).delegate( ".job-cost-control-filter", "click", function() {
            $("#job-cost-control-filter-modal").modal('show');
        });


        $('#filter-job-cost-control').on('click', function() {
            $("#variation_loader").show();
            var code = $('#code').val();
            var description = $('#description').val();
            // var startDate = $('#filter_start_date').val();

            // var endDate = $('#filter_end_date').val();
            // var invoiceStatus = $('#invoice_status').val();
             $('#jcc_detail tbody tr').hide().filter(function () {
                var rowCode = $(this).find('td:eq(0)').text();
                var rowDescription = $(this).find('td:eq(1)').text();
                // var rowStatus = $(this).find('td:eq(4)').text();
                // Parse and format rowDate using moment.js


                return (code === '' || rowCode === code) &&
                    (description === '' || rowDescription.includes(description));
                    // (startDate === '' || rowDate >= startDate) &&
                    // (endDate === '' || rowDate <= endDate) &&
                    // (invoiceStatus === '' || rowStatus.trim() === invoiceStatus);
            }).show();
             $("#variation_loader").hide();
             $("#job-cost-control-filter-modal").modal('hide');
        });

        // Event listener for export button click
        $('#downlaod_jcc_report_button').on('click', function () {
            ProjectInvoice.DownlaodJCCReport();
        });


    },
    DownlaodJCCReport:function(){
         // Get column headers excluding the last one
         var headers = [];
         $('#jcc_detail thead th:not(:last-child)').each(function () {
             headers.push($(this).text().trim());
         });

         // Fetch filtered data
         var filteredData = [headers];
         $('#jcc_detail tbody tr:visible').each(function () {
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
         link.setAttribute("download", "Jcc Report.csv");
         document.body.appendChild(link); // Required for Firefox
         link.click();
         document.body.removeChild(link);
    },
    InvoiceFilter:function(){

        var dataTable = $('#invoice_summary_register').DataTable();

        $(document).delegate( ".invoice-filter", "click", function() {

            
            $("#invoice-filter-modal").modal('show');
            $("#invoice_loader").hide();
            $("#filter_start_date").flatpickr({
                dateFormat: 'd-m-Y',                
             });
            $("#filter_end_date").flatpickr({
                dateFormat: 'd-m-Y',                
            });

        });

        /** Filter datatable processed */

         $('#filter-invoice').on('click', function() {
            $("#variation_loader").show();
            var invoiceNumber = $('#invoice_number').val();
            var startDate = $('#filter_start_date').val();

            var endDate = $('#filter_end_date').val();
            var invoiceStatus = $('#invoice_status').val();
             $('#invoice_summary_register tbody tr').hide().filter(function () {
                var rowInvoiceNumber = $(this).find('td:eq(2)').text();
                var rowDate = $(this).find('td:eq(0)').text();
                var rowStatus = $(this).find('td:eq(4)').text();
                // Parse and format rowDate using moment.js
                return (invoiceNumber === '' || rowInvoiceNumber === invoiceNumber) &&
                    (startDate === '' || rowDate >= startDate) &&
                    (endDate === '' || rowDate <= endDate) &&
                    (invoiceStatus === '' || rowStatus.trim() === invoiceStatus);
            }).show();
             $("#variation_loader").hide();
             $("#invoice-filter-modal").modal('hide');
        });

        // Event listener for export button click
        $('#downlaod_report_button').on('click', function () {
            ProjectInvoice.DownlaodReport();
        });


        $(document).on( "change", '#invoice_sort', function() {
            var sort = $(this).val();
            ProjectInvoice.SortVariationDatatable(dataTable,sort);

        });
    },
    DownlaodReport:function(){
        // Get column headers excluding the last one
        var headers = [];
        $('#invoice_summary_register thead th:not(:last-child)').each(function () {
            headers.push($(this).text().trim());
        });

        // Fetch filtered data
        var filteredData = [headers];
        $('#invoice_summary_register tbody tr:visible').each(function () {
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
        link.setAttribute("download", "report.csv");
        document.body.appendChild(link); // Required for Firefox
        link.click();
        document.body.removeChild(link);
    },
    SortVariationDatatable:function(dataTable,sort){
        dataTable
        .column(0).search(sort)
        .draw();
    },



}

$(document).on('click','#downlaod_report_button', function () {
    ProjectInvoice.DownlaodReport();
});


$(document).on( "change", '#invoice_sort', function() {
    var sort = $(this).val();
    ProjectInvoice.SortVariationDatatable(dataTable,sort);

});

$(document).delegate( ".invoice-filter", "click", function() {

            
    $("#invoice-filter-modal").modal('show');
    $("#invoice_loader").hide();
    $("#filter_start_date").flatpickr({
        dateFormat: 'd-m-Y',                
     });
    $("#filter_end_date").flatpickr({
        dateFormat: 'd-m-Y',                
    });

});