export const Invoice = {

    InitiationStepForm: function() {
        var flag                      = true;
        var form                      = $(".upload-invoice").show();
        var step_mode                 = $("#step_mode").val();
        var upload_format             = ['png','jpeg','jpg'];

        $(".upload-invoice").steps({
            onInit: function(event, currentIndex) {

                if(step_mode != '' && step_mode == 'edit'){
                    $(".steps ul li").removeClass("disabled").addClass('done');
                }
                if(step_mode != '' && step_mode == 'add'){
                    var form_step = $("#form_step").val();
                    if(form_step > 1){
                        for(var i=0; i<form_step; i++) {
                            $(".steps ul li").eq(i).removeClass("disabled").addClass('done');
                        }
                        $("#steps-uid-0-t-"+form_step).trigger('click');
                    }
                }
            }
        ,
        headerTag: "h6"
        , bodyTag: "section"
        , transitionEffect: "none"
        , titleTemplate: '#title#'
        , labels: {
            finish: "SUBMIT FOR APPROVAL"
        }
        , onStepChanging: function (event, currentIndex, newIndex) {

            if( currentIndex > newIndex){
                $("#submitPreApproval").remove();
                return true;
            }/*else{
                $("#submitPreApproval").remove();
                $(".actions ul li:first-child").after('<li class="actions__item"><a href="javascript:void(0)" class="btn btn-primary" id="submitPreApproval">Submit to Pre-Approval</a></li>');
            }*/

            if((currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form.validate().settings.ignore = ":disabled,:hidden", form.valid())){
                Invoice.SaveInvoice(currentIndex,form,flag);
                return flag;
            }

            //return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form.validate().settings.ignore = ":disabled,:hidden", form.valid()) && (InsertProfile(currentIndex,form))
        }
        , onFinishing: function (event, currentIndex) {
                if(form.valid()){
                    console.log('finished')
                    Invoice.SaveInvoice(currentIndex,form,flag);
                }

            }
        , onFinished: function (event, currentIndex) {
            console.log('final')
            Invoice.SaveInvoice(currentIndex,form,flag);
        },
        saveState: true
    }), $(".upload-invoice").validate({
    ignore: "[contenteditable='true'].fr-element.fr-view"
    ,rules: {
            upload_invoice:{
                //required: true,

                required:{
                    depends:function(){
                        if($('#step_mode').val() !== 'edit' && $("#invoice_url").val() ==''){
                            return false;
                        }
                    }
                  },
                extension: upload_format.join('|')
            },
            date_entered:{
                required:true
            },
            entered_by:{
                required:true
            },
            received_via:{
                required:true
            },
            invoice_date:{
                required:true
            },
            supplier_name:{
                required:true
            },
            invoice_number:{
                required:true
            },
            invoice_value:{
                required:true
            },
            invoice_ex_gst:{
                required:true
            },
            term:{
                required:true
            },
            other_term:{
                required:{
                    depends:function(){
                        if($('#term').val() !=''){
                            return true;
                        }
                    }
                }
            },
            assigned_to:{
                required:true
            }
        }
        ,messages: {
            upload_invoice:{
                extension:"Only png,jpg format is allowed."
            }
        }
        , errorClass: "text-danger"
        , successClass: "text-success"
        , highlight: function (element, errorClass) {
            $(element).removeClass(errorClass)
        }
        , unhighlight: function (element, errorClass) {
            $(element).removeClass(errorClass)
        }
        , errorPlacement: function (error, element) {
            error.insertAfter(element)
        }
    })
        $('#upload_invoice').dropify({
            messages: {
                'default': '',
                'remove':  'Remove',
            },
        });

        $( document ).delegate( "#submitPreApproval", "click", function() {
            if(form.valid()){
                var currentIndex = 1;
                Invoice.SaveInvoice(currentIndex,form,flag);
            }
        });

        $('#term').on('change', function () {
            var selectedText = $(this).find('option:selected').text();
            if(selectedText == 'Other' || selectedText == 'other'){
                $(document).find('.other_term').removeClass('d-none').addClass('d-block');
            }else{
                $(document).find('.other_term').removeClass('d-block').addClass('d-none');
            }
        });

        $(document).delegate('.invoice_category', "change", function() {
            var category_id = $(this).val();
            var route       = $(this).data('route');
            var obj         = $(this);
            $.ajax({
                type: "POST",
                url: route,
                data:{'type':category_id},
                dataType: "json",
                success: function(response) {
                    console.log(response);

                    if(response.status == 'success'){
                        obj.parent().next('td').find('select').prop('disabled',false);
                        var selectElement = obj.parent().next('td').find('select');
                        console.log(selectElement);
                        selectElement.find('option:not(:first)').remove();
                        selectElement.append(response.html);
                    }
                }
            });

        });


        /** Add More Invoice Category data */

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
            $('#invoice_total_row').remove();

            // Append three new rows at the end
            $('#invoice_table_list').append('<tr id="invoice_total_row"><td colspan="2" class="text-center text-uppercase">Total Invoice Value</td><td id="invoice_total_val"></td></tr>');
            Invoice.InvoiceTotalCalculation();
          });

          $(document).delegate(".remove-invoice-value", "click", function() {
            $(this).closest('tr').remove();
            Invoice.InvoiceTotalCalculation();
          });


          $("#invoice_table_list").delegate(".invoice_value", "keyup", function() {
            var value = $(this).val();
            var row  = $(this).closest('tr');
            if((typeof value !== 'undefined' && $.trim(value) !== '')){
                Invoice.InvoiceTotalCalculation();
            }else{
                Invoice.InvoiceTotalCalculation();
            }
        });


        $("#date_entered").flatpickr({dateFormat:'d-m-Y'});
        $("#invoice_date").flatpickr({dateFormat:'d-m-Y'});

    },
    SaveInvoice:function(step,form,flag){
        flag = false;
        if(form.valid()){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                }
            });
            var form_step = parseInt(step)+1;
            Invoice.SaveData(form_step,form,flag);
        }
    },
    SaveData:function(form_step,form,flag){
        var action      = form[0].action;
        var formData    = new FormData(form[0]);
        if (!formData.has('step')) {
            formData.append('step', form_step);
        }


        $.ajax({
            type: "POST",
            url: action,
            data:formData,
            contentType: false,
            processData: false,
            dataType: "json",
            async:false,
            success: function(response) {
                if(response.success == true){
                    if(form_step == 1){
                        $('.dropify-clear').click();
                    }
                    $("#invoice_id").val(response.invoice.id)
                    $("#form_step").val(response.invoice.step);

                    var upload_path = $("#upload_path").val();
                    var invoice_img = upload_path+'/'+response.invoice_path;
                    $("#invoice_img").val(invoice_img);

                    if (response.form_step !== undefined) {
                        var step_mode = $("#step_mode").val();
                        if(response.form_step == 2){
                            var message = 'Invoice Added Successfully';
                            if(step_mode != '' && step_mode == 'edit'){
                                var message = 'Invoice Updated Successfully';
                            }
                            $.toast({
                                heading: '',
                                text: message,
                                position: 'top-right',
                                loaderBg: '#ff6849',
                                icon: 'success',
                                hideAfter: 3500,
                                stack: 6,
                                afterHidden: function() {
                                    window.location.href = $("#final_step").val();
                                }
                            });

                        }


                    }
                    flag = true;
                }else if(response.success == false){

                    if (response.form_step !== undefined) {
                        if(response.form_step == 13){
                            Invoice.ResponseMessage(response.message,false);
                        }
                        flag = false;
                    }

                }

            },error: function (err) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="'+i+'"]');
                        el.next('span').remove();
                        el.after($('<span style="color: red;">'+error[0]+'</span>'));
                    });

                }
                flag = false;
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
    EnteringProcessDataTable:function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });

        let table       = "invoice_entering_process";
        table           = "#"+table;
        let columns     = [{"mData": "date_entered"},{"mData": "invoice_date"},{"mData": "invoice_number"},{"mData": "supplier_name"},{"mData": "status"},{"mData": "action"}];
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
                    .columns([0,1,2,3,4])
                    .eq(0)
                    .each(function (colIdx) {
                        // Set the header cell to contain the input element
                        var cell = $(table).find('.filters th').eq(
                            $(api.column(colIdx).header()).index()
                        );

                        var title   = $(cell).text();
                        $(cell).html('<input type="text" id="invoice_entering_process_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');

                        // On every keypress in this input
                        $(table).find(
                            '#invoice_entering_process_'+colIdx,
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

    InvoiceTotalCalculation:function(){
        var total       =  0;
        var grand_total =  0;

        $("#invoice_total_val").empty();
        $( "#invoice_table_list tr" ).each(function() {
            total           = $( this ).find('td:nth-child(3) input').val();
            if(typeof total !== 'undefined' && $.trim(total) !== ''){
                grand_total   +=  parseFloat(total);
            }
        });

        if(grand_total > 0 && typeof grand_total !== 'undefined'){
            $("#invoice_total_val").text(grand_total);
        }
    }

}
