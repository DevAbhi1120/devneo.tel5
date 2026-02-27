//Project Manager
export const ProjectVariation = {
    MultiStepForm:function(){
        ProjectVariation.SaveDraft();
        var step_mode                 = $("#step_mode").val();
        $.validator.addMethod('require-one', function(value, element, options) {
            var checkboxes = $(document).find('input[name="' + options + '"]');
                if(checkboxes.filter(':checked').length >= 1){
                    return true
                }else{
                    return false;
                }
            }, 'Please select one checkbox.');
     
        var form = $(".validation-wizard").show();

        $(".validation-wizard").steps({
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
            },

            headerTag: "h6"
            , bodyTag: "section"
            , transitionEffect: "none"
            , titleTemplate: '<span class="step">#title# #index#</span>'
            , labels: {
                finish: "SUBMIT & SEND",
            }
            , onStepChanging: function (event, currentIndex, newIndex) {
                if(newIndex  == 0){
                    $("#save_draft").remove();
                }
                if(newIndex == 1){
                    ProjectVariation.VariationCalculation();
                }
                if( currentIndex > newIndex){
                    return true;
                }

                if((currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form.validate().settings.ignore = ":disabled,:hidden", form.valid())){
                    ProjectVariation.SaveVariation(currentIndex,form,0);
                    var flag = $("#flag").val();
                    if(flag == 0){
                        return true;
                    }
                    if(flag == 1){
                        return false;
                    }
                }
            }
            , onFinishing: function (event, currentIndex) {
                //form.validate().settings.ignore = ":disabled", form.valid()
                ProjectVariation.SaveVariation(currentIndex,form,0);
            }
            , onFinished: function (event, currentIndex) {
                ProjectVariation.SaveVariation(currentIndex,form,0);
            },
            saveState: true
        }), $(".validation-wizard").validate({
            ignore: "[contenteditable='true'].fr-element.fr-view"          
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
            , rules: {
                description:{
                    required:true
                },
                project_name: {
                   required:true
                },
                project_no: {
                    required:true
                },
                principal: {
                    required:true
                },
                client_representative: {
                    required:true
                },
                neo_var_no: {
                    required:true
                },
                client_var_no: {
                    required:true
                },
                sep_portion: {
                    required:true
                },
                contract_no: {
                    required:true
                },
                rfi_ref_no: {
                    required:true
                },
                number_of_day:{
                    required:true
                },
                prepared_by:{
                    required:true
                },
                user_signature:{
                    required:true
                },
                date_approval:{
                    required:true
                },
                
                supervison_recovery:{
                    'require-one':'supervison_recovery'
                },
                supervison_recovery_above:{
                    'require-one':'supervison_recovery_above'
                }
                 
            },
            messages: {
                supervison_recovery:{
                    'require-one': 'Please select either Yes or No'
                },
                supervison_recovery_above:{
                    'require-one': 'Please select either Yes or No'
                }
            }
        })


        $('#user_signature').dropify({
           
            messages: {
                'default': 'Upload Signature',
                'remove':  'Remove',
            },
        });
        $('.textarea').wysihtml5();
        $("#date_approval").flatpickr({minDate: "today",dateFormat:'d-m-Y'});
        $(document ).delegate( "input[name='supervison_recovery']", "click", function() {
            if($(this).attr('id') == 'recovery_yes'){
                $("#recovery_no").prop('checked',false);
            }else if($(this).attr('id') == 'recovery_no'){
                $("#recovery_yes").prop('checked',false);
            }
        });
        $(document ).delegate( "input[name='supervison_recovery_above']", "click", function() {
            if($(this).attr('id') == 'supervision_recovery_yes'){
                $("#supervision_recovery_no").prop('checked',false);
            }else if($(this).attr('id') == 'supervision_recovery_no'){
                $("#supervision_recovery_yes").prop('checked',false);
            }
        });
    },
  
    AddMoreVariation:function(){
        $(document).delegate(".add-more-variation-value", "click", function() {
            var row         = $(this).closest('tr').clone();
            var row_count   = $('#variation_table_list tr').length;
            var mode        = $(this).data('mode');
            if(mode == 'edit'){
                row_count = parseInt(row_count) + 1;
            }
            row.find('input[type="text"]').val('').each(function() {
            
              var name  = $(this).attr('name');
              name      = name.replace(/\d+/, row_count);
              $(this).attr('name', name);
              var id    = $(this).attr('id');
              id        = id.replace(/\d+/, row_count);
            
              console.log(id);
              $(this).attr('id', id);
            });
            row.find('.add-more-variation-value').replaceWith('<a href="javascript:void(0)" class="btn btn-danger remove-variation-value"><i class="fa fa-trash"></i></a>');
            $('#variation_table_list').append(row);
            var claim_no = $("#claim_no").val();
            // Remove the existing rows before adding new ones
            $('#total_variation_claim_row, #progress_claim_row').remove();
           
            // Append two new rows at the end
            $('#variation_table_list').append('<tr id="total_variation_claim_row"><td></td><td colspan="3" class="text-center claim">TOTAL OF VARIATION CLAIM (EX. GST)</td><td></td><td></td></tr><tr id="progress_claim_row"><td></td><td colspan="3" class="text-center claim">To BE INCLUDED IN PROGRESS CLAIM NO.</td><td><input type="text" name="claim_no" id="claim_no" class="form-control" value="'+claim_no+'" /></td><td></td></tr>');
            ProjectVariation.VariationTotalCalculation();
          });
          
          $(document).delegate(".remove-variation-value", "click", function() {
            $(this).closest('tr').remove();
            ProjectVariation.VariationTotalCalculation();
          });
          
          
          
    },
    VariationCalculation:function(){
        $("#variation_table_list").delegate(".variation_qty", "keyup", function() {
            var qty  = $(this).val();
            var row  = $(this).closest('tr');
            var rate = row.find('td:nth-child(4) input').val();
            if(typeof rate !== 'undefined' && $.trim(rate) !== ''){
                var total =   parseFloat(qty) * parseFloat(rate);
                row.find('td:nth-child(5) input').val(total);
                ProjectVariation.VariationTotalCalculation();
            }else{
                var total = '';
                row.find('td:nth-child(5) input').val(total); 
            }
        });  
        
        $("#variation_table_list").delegate(".variation_rate", "keyup", function() {
            var rate = $(this).val();
            var row  = $(this).closest('tr');
            var qty  = row.find('td:nth-child(2) input').val();
            if((typeof qty !== 'undefined' && $.trim(qty) !== '') && (typeof rate !== 'undefined' && $.trim(rate) !== '')){
                var total =   parseFloat(qty) * parseFloat(rate);
                row.find('td:nth-child(5) input').val(total);
                ProjectVariation.VariationTotalCalculation();
            }else{
                var total = '';

                row.find('td:nth-child(5) input').val(total); 
            }
        }); 
    },
    VariationTotalCalculation:function(){
        var total       =  0;
        var grand_total =  0;
        $( "#variation_table_list tr" ).each(function() {
            total           = $( this ).find('td:nth-child(5) input').val(); 
            if(typeof total !== 'undefined' && $.trim(total) !== ''){
                grand_total   +=  parseFloat(total);
            }
            if(grand_total > 0 && typeof grand_total !== 'undefined'){
                $("#total_variation_claim_row").find('td:nth-child(3)').text(grand_total);
            }
        });
    },
    SaveVariation:function(step,form,flag){
        flag = 0;
        if(form.valid()){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                }
            });
            var form_step = parseInt(step)+1;
            ProjectVariation.SaveData(form_step,form,flag,'submit');
        }
    },
    SaveData:function(form_step,form,flag,event){
        var action      = form[0].action;
        var formData    = new FormData(form[0]);
        if (!formData.has('step')) {
            formData.append('step', form_step);
            formData.append('event', event);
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
                    if(form_step == 2){
                        $('.dropify-clear').click();
                    }
                    $("#project_id").val(response.project.id);
                    $("#form_step").val(response.variation.step);
                    $("#variation_id").val(response.variation.id);
                    $("#save_draft").remove();

                    if(form_step == 1){
                        $(document).find('.actions ul').append('<li aria-hidden="false" id="save_draft"><a href="javascript:void(0)" class="save_draft" role="menuitem">SAVE DRAFT</a></li>');
                    }
                    var step_mode = $("#step_mode").val();
                    if(form_step == 2){
                       
                        if(step_mode != '' && step_mode == 'edit'){
                            var message = 'Variation Updated Successfully';
                        }
                        var message = 'Variation Added Successfully';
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
                    $("#flag").val(0);
                   
                }else if(response.success == false){
                    if (response.form_step !== undefined) {
                        if(response.form_step == 2){
                            ProjectVariation.ResponseMessage(response.message,false);
                        }
                        $("#flag").val(1);
                    }
                }
            },error: function (err) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="'+i+'"]');
                        el.next('span').remove();
                        el.after($('<span style="color: red;">'+error[0]+'</span>'));
                    });
                    $("#flag").val(1);
                }
            }
        });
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

        let table       = "variation_register";
        table           = "#"+table;
        let columns     = [{"mData": "variation_no"},{"mData": "description"},{"mData": "date_notified"},{"mData": "submitted_value"},{"mData": "status"},{"mData": "approved_value"},{"mData": "eot_no"},{"mData": "date_approval"},{"mData": "action"}];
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
                    targets: 8,
                    orderable: false
                },
                {
                    targets: ':not(.filters) :input',
                    orderable: false
                },
                {
                    targets: 4, // Assuming the 'status' column is the 7th column (index 6)
                    render: function(data, type, row, meta) {
                        if(type === 'display') {
                                let statusMap = {
                                    1: 'Pending',
                                    2: 'Approved',
                                    3: 'Processed',
                                    4: 'Paid',
                                    5: 'Overdue',
                                    6: 'Part-Paid',
                                    7: 'Pending',
                                };

                                let statusOptions = [
                                    { value: 1, text: 'Pending' },
                                    { value: 2, text: 'Approved' },
                                    { value: 3, text: 'Processed' },
                                    { value: 4, text: 'Paid' },
                                    { value: 5, text: 'Overdue' },
                                    { value: 6, text: 'Part-Paid' },
                                    { value: 7, text: 'Pending' }
                                ];

                                let options = statusOptions.map(option => {
                                    let selected = data == option.value ? 'selected' : '';
                                    return `<option value="${option.value}" ${selected}>${option.text}</option>`;
                                }).join('');

                                return `
                                    <select class="form-control status-dropdown" data-id="${row.variation_no}">
                                        ${options}
                                    </select>
                                `;
                            }
                        return data;
                    }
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
           footerCallback: function (row, data, start, end, display) {
            var api = this.api();

            // Remove formatting to get integer data for summation
            var intVal = function (i) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '') * 1 :
                    typeof i === 'number' ?
                        i : 0;
            };

            // Total over all pages for Submitted Value
            var totalSubmitted = api
                .column(3, { page: 'current' })
                .data()
                .reduce(function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0);

            // Total over all pages for Approved Value
            var totalApproved = api
                .column(5, { page: 'current' })
                .data()
                .reduce(function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0);

            // Update footer
            $(api.column(3).footer()).html('$' + totalSubmitted.toFixed(2));
            $(api.column(5).footer()).html('$' + totalApproved.toFixed(2));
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

           $(table).on('change', '.status-dropdown', function() {
                var status = $(this).val();
                var id = $(this).data('id');
                $.ajax({
                    url: variationstatusUpdate,
                    method: 'POST',
                    data: {
                        id: id,
                        status: status,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        window.location.reload();
                    },
                    error: function(xhr) {
                        window.location.reload();
                        // Handle error response
                        console.log(xhr.responseText);
                    }
                });
            });
    },
    SaveDraft:function(){
        $(document).delegate( ".save_draft", "click", function() {
           if($("#steps-uid-0").valid()){
                var form_step   = 2;
                var form        = $("#steps-uid-0");
                var flag        = 0;
                ProjectVariation.SaveData(form_step,form,flag,'draft');
            }
        });
    },
    VariationFilter:function(){

        var dataTable = $('#variation_register').DataTable();
       

        $(document).delegate( ".variation-filter", "click", function() {
            //ProjectEot.ClearEotFilter(dataTable);
            $("#variation-filter-modal").modal('show');
            $("#variation_loader").hide();
            $("#variation_date_notified").flatpickr({
                dateFormat: 'd-m-Y',
                onChange: function(selectedDates, dateStr, instance) {
                  $("#variation_range_date_notified").val('');
                }
        
            });
            $("#variation_range_date_notified").flatpickr({
                mode: "range",
                dateFormat: 'd-m-Y',
                onChange: function(selectedDates, dateStr, instance) {
                    $("#variation_date_notified").val('');
                }
            });

        });  
        
        
        /** Filter datatable processed */

        $('#filter-variation').on('click', function() {
            // Get the filter values from the input fields and select boxes
            $("#variation_loader").show();
            var variationNumber               = $('#variation_number').val();
            var variationDescription          = $('#variation_description').val();
            var variationDateNotified         = $('#variation_date_notified').val();
            var variationDateNotifiedRange    = $('#variation_range_date_notified').val();
            var variationSubmittedValue       = $('#variation_submitted_value').val();
            var variationStatus               = $('#variation_status').val();
            var variationEotNo                = $('#variation_eot_no').val();

            dataTable
            .column(0).search(variationNumber)
            .column(1).search(variationDescription)
            .column(2).search(variationDateNotified)
            .column(3).search(variationDateNotifiedRange)
            .column(4).search(variationSubmittedValue)
            .column(5).search(variationStatus)
            .column(6).search(variationEotNo)
            .draw();
            $("#variation_loader").hide();
            $("#variation-filter-modal").modal('hide');
        });

            $('.clear-variation-filter').on('click', function() {
                ProjectVariation.ClearVariationFilter(dataTable);
            });

            $('#downlaod_variation_report_button').on('click', function () {
                ProjectVariation.DownlaodReport();
            });


        $(document).on( "change", '#variation_sort', function() {
            var sort = $(this).val();
            ProjectVariation.SortVariationDatatable(dataTable,sort);

        });
    },
    DownlaodReport:function(){
        // Get column headers excluding the last one
        var headers = [];
        $('#variation_register thead th:not(:last-child)').each(function () {
            headers.push($(this).text().trim());
        });

        // Fetch filtered data
        var filteredData = [headers];
        $('#variation_register tbody tr:visible').each(function () {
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
    ClearVariationFilter:function(dataTable){
        // Clear the values of all input fields and select boxes
        $('#variation_number').val('');
        $('#variation_description').val('');
        $('#variation_date_notified').val('');
        $('#variation_range_date_notified').val('');
        $('#variation_submitted_value').val('');
        $('#variation_status').val('');
        $('#variation_eot_no').val('');
        $('#variations_sort').val('');
        
        // Apply the filters to reset the DataTable
        // Use your own DataTable instance and filtering logic here
        dataTable
            .search('')
            .columns().search('')
            .draw();
    },
    SortVariationDatatable:function(dataTable,sort){
        dataTable
        .column(0).search(sort)
        .draw();
    }
 
}
