// Admin
export const ProjectEot = {
    EOTMultiStepForm:function(){
        ProjectEot.SaveDraft();
        var step_mode                 = $("#step_mode").val();
        $.validator.addMethod('require-one', function(value, element, options) {
            var checkboxes = $(document).find('input[name="' + options + '"]');
            if(checkboxes.filter(':checked').length >= 1){
                return true
            }else{
                return false;
            }
        }, 'Please select one checkbox.');
        var signature_format    = ['png','jpeg','jpg'];
        var form                = $(".eto_register").show();
        $(".eto_register").steps({
            onInit: function(event, currentIndex) {
                if(step_mode != '' && step_mode == 'edit'){
                    $(".steps ul li").removeClass("disabled").addClass('done');
                }
                if(step_mode != '' && step_mode == 'create'){
                    $("#case_of_delay").wysihtml5();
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
                    $("#eot_save_draft").remove();
                }
                if( currentIndex > newIndex){
                    return true;
                }
                if((currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form.validate().settings.ignore = ":disabled,:hidden", form.valid())){
                    ProjectEot.SaveEOT(currentIndex,form,0);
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
                ProjectEot.SaveEOT(currentIndex,form,0);
            }
            , onFinished: function (event, currentIndex) {
                ProjectEot.SaveEOT(currentIndex,form,0);
            },
            saveState: true
        }), $(".eto_register").validate({
            ignore: "hidden"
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
                $('.eto_register span.p_prefix').addClass('extra')
            }
            , rules: {
                project_name:{
                    required:true
                },
                project_no:{
                    required:true
                },
                principal:{
                    required:true
                },
                client_representative:{
                    required:true
                },
                neo_eot_no:{
                    required:true
                },
                contract_no:{
                    required:true
                },
                case_of_delay:{
                    required:true
                },
                number_of_day:{
                    required:true
                },
                original_date_practical_completion:{
                    required:true
                },
                revised_date_practical_completion:{
                    required:true
                },
                is_variation:{
                    'require-one':'is_variation'
                },
                variation_no:{
                    required: function(element) {
                        return $("#is_variation_yes").is(":checked"); 
                    }
                },
                name:{
                    required:true
                },
                title:{
                    required:true
                },
                upload_signature:{
                    required:true,
                    extension: signature_format.join('|')
                },
                client_representative:{
                    required:true
                },
                signed:{
                    required:true
                }
            },
            messages: {
                is_variation:{
                    'require-one': 'Please select either Yes or No'
                },
                upload_signature:{
                    required:"Please upload signature",
                    extension:"Only png,jpg format is allowed."
                }
            }
        })


         $("#original_date_practical_completion").flatpickr({
        dateFormat: 'd-m-Y',
        // allow past and future dates
        onChange: function(selectedDates, dateStr, instance) {
            if (selectedDates.length > 0) {
                const originalDate = selectedDates[0];
                const numberOfDays = parseInt($("#number_of_day").val()) || 0;

                // Calculate revised date
                const revisedDate = new Date(originalDate);
                revisedDate.setDate(revisedDate.getDate() + numberOfDays);

                // Format revised date
                const formattedRevisedDate = revisedDate.toLocaleDateString('en-GB').split('/').join('-');

                // Set revised_date_practical_completion field
                $("#revised_date_practical_completion").val(formattedRevisedDate);
            }
        }
    });

    $(document).ready(function () {
        if (typeof $.fn.select2 !== "undefined") {
          $("#name_display").select2({
            placeholder: "Search and select user name",
            allowClear: true,
            width: "100%",
          });
        } else {
          console.warn("Select2 not loaded, using default select");
        }

        function updateRoleDisplay() {
          var selectedOption = $("#name_display").find("option:selected");
          var userId = selectedOption.data("user-id");
          var roleId = selectedOption.data("role-id");
          var roles = selectedOption.data("roles");

          if (roles && userId) {
            $("#title_display").val(roles);

            $("#name").val(userId); // Send user_id
            $("#title").val(roleId); // Send role_id
          } else {
            $("#title_display").val("No roles assigned");
            $("#name").val("");
            $("#title").val("");
          }
        }

        updateRoleDisplay();

        $("#name_display").on("change", function () {
          updateRoleDisplay();
        });
      });

    // Initialize flatpickr for revised_date_practical_completion (readonly)
    $("#revised_date_practical_completion").flatpickr({
        dateFormat: 'd-m-Y',
        clickOpens: false, // prevent manual opening
        allowInput: false  // make it readonly
    });

    // Update revised date automatically when number_of_day changes
    $("#number_of_day").on("input", function() {
        const originalDateStr = $("#original_date_practical_completion").val();
        if (originalDateStr) {
            const [day, month, year] = originalDateStr.split('-');
            const originalDate = new Date(`${year}-${month}-${day}`);
            const numberOfDays = parseInt($(this).val()) || 0;

            const revisedDate = new Date(originalDate);
            revisedDate.setDate(revisedDate.getDate() + numberOfDays);

            const formattedRevisedDate = revisedDate.toLocaleDateString('en-GB').split('/').join('-');
            $("#revised_date_practical_completion").val(formattedRevisedDate);
        }
    });
        // $("#original_date_practical_completion").flatpickr({
        //     minDate: "today",
        //     dateFormat: 'd-m-Y',
        //     onChange: function(selectedDates, dateStr, instance) {
        //         const nextDay = new Date(selectedDates[0]);
        //         nextDay.setDate(nextDay.getDate() + 1);
        //         $("#revised_date_practical_completion").flatpickr({
        //             minDate:nextDay,
        //             dateFormat: 'd-m-Y',
        //         });
        //         $("#revised_date_practical_completion").prop('readonly',false);
        //     }
        // });

        // $("#revised_date_practical_completion").flatpickr({dateFormat: 'd-m-Y'});

        $(document ).delegate( "input[name='is_variation']", "click", function() {
            if($(this).attr('id') == 'is_variation_yes'){
                $("#is_variation_no").prop('checked',false);
            }else if($(this).attr('id') == 'is_variation_no'){
                $("#is_variation_yes").prop('checked',false);
            }
        });
        $('#upload_signature').dropify({
            messages: {
                'default': 'Upload Signature',
                'remove':  'Remove',
            },
        });
    },
    SaveEOT:function(step,form,flag){
        flag = 0;
        if(form.valid()){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                }
            });
            var form_step = parseInt(step)+1;
            ProjectEot.SaveData(form_step,form,flag,'submit');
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
                    if (!response.eot || !response.eot.id) {
                        console.error('Invalid EOT response:', response);
                        $("#flag").val(1);
                        return false;
                    }
                    $("#form_step").val(response.eot.step);
                    $("#eot_id").val(response.eot.id);
                    $("#eot_save_draft").remove();
                    if(form_step == 1){
                        $(document).find('.actions ul').append('<li aria-hidden="false" id="eot_save_draft"><a href="javascript:void(0)" class="eto_save_draft" role="menuitem">SAVE DRAFT</a></li>');
                    }
                    var step_mode = $("#step_mode").val();
                    if(form_step == 2){
                        var message = 'Extension of time Added Successfully';
                        if(step_mode != '' && step_mode == 'edit'){
                            var message = 'Extension of time Updated Successfully';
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
                    $("#flag").val(0);
                } else if(response.success == false){
                    if (response.form_step !== undefined) {
                        if(response.form_step == 2){
                            ProjectEot.ResponseMessage(response.message,false);
                        }
                        $("#flag").val(1);
                    }
                }
            },error: function (err) {
                if (err.status == 422) {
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
    EOTInitializeDataTable:function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });
        let table       = "eto_register";
        table           = "#"+table;
        let columns     = [{"mData": "eot_no"},{"mData": "description"},{"mData": "date_notified"},{"mData": "day_requested"},{"mData": "status"},{"mData": "approved_day"},{"mData": "variation_no"},{"mData": "date_of_apporoval"},{"mData": "action"}]; 
        var count       = $(table).data('count');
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
    },
    SaveDraft:function(){
        $(document).delegate( ".eto_save_draft", "click", function() {
           if($("#steps-uid-0").valid()){
            console.log('hello')
                var form_step   = 2;
                var form        = $("#steps-uid-0");
                var flag        = 0;
                ProjectEot.SaveData(form_step,form,flag,'draft');
            }
        });
    },
    EotFilter:function(){
        var dataTable = $('#eto_register').DataTable();
        $(document).delegate( ".eot-filter", "click", function() {
            $("#eot-filter-modal").modal('show');
            $("#eot_loader").hide();
            $("#eot_date_notified").flatpickr({
                dateFormat: 'd-m-Y',
                onChange: function(selectedDates, dateStr, instance) {
                  $("#eot_date_notified_range").val('');
                }
            });
            $("#eot_date_notified_range").flatpickr({
                mode: "range",
                dateFormat: 'd-m-Y',
                onChange: function(selectedDates, dateStr, instance) {
                    $("#eot_date_notified").val('');
                }
            });
        });

        $('#filter-eot').on('click', function() {
            $("#eot_loader").show();
            var eotNumber               = $('#eot_number').val();
            var eotDescription          = $('#eot_description').val();
            var eotDateNotified         = $('#eot_date_notified').val();
            var eotDateNotifiedRange    = $('#eot_date_notified_range').val();
            var eotDayRequested         = $('#eot_day_requested').val();
            var eotApprovedDay          = $('#eot_approved_day').val();
            var eotStatus               = $('#eot_status').val();
            var eotVariationNo          = $('#eot_variation_no').val();
            var eotDateOfApporoval      = $('#eot_date_of_apporoval').val();
            dataTable
            .column(0).search(eotNumber)
            .column(1).search(eotDescription)
            .column(2).search(eotDateNotified)
            .column(3).search(eotDateNotifiedRange)
            .column(4).search(eotDayRequested)
            .column(5).search(eotApprovedDay)
            .column(6).search(eotStatus)
            .column(7).search(eotVariationNo)
            .column(8).search(eotDateOfApporoval)
            .draw();
            $("#eot_loader").hide();
            $("#eot-filter-modal").modal('hide');
        });
        $('.clear-eot-filter').on('click', function() {
            ProjectEot.ClearEotFilter(dataTable);
        });
        $('#downlaod_eot_report_button').on('click', function () {
            ProjectEot.DownlaodReport();
        });

        $(document).on( "change", '#eot_sort', function() {
            var sort = $(this).val();
            ProjectEot.SortEotDatatable(dataTable,sort);
        });
    },
    DownlaodReport:function(){
        var headers = [];
        $('#eto_register thead th:not(:last-child)').each(function () {
            headers.push($(this).text().trim());
        });
        var filteredData = [headers];
        $('#eto_register tbody tr:visible').each(function () {
            var rowData = [];
            $(this).find('td:not(:last-child)').each(function () {
                rowData.push($(this).text().trim());
            });
            filteredData.push(rowData);
        });
        var csvContent = "data:text/csv;charset=utf-8," + filteredData.map(row => row.join(',')).join('\n');
        var encodedUri = encodeURI(csvContent);
        var link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "Eot Report.csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    },
    ClearEotFilter:function(dataTable){
        $('#eot_number').val('');
        $('#eot_description').val('');
        $('#eot_date_notified').val('');
        $('#eot_date_notified_range').val('');
        $('#eot_day_requested').val('');
        $('#eot_approved_day').val('');
        $('#eot_status').val('');
        $('#eot_variation_no').val('');
        $('#eot_date_of_apporoval').val('');
        $('#eot_sort').val('');
        dataTable
            .search('')
            .columns().search('')
            .draw();
    },
    SortEotDatatable:function(dataTable,sort){
        dataTable
        .column(0).search(sort)
        .draw();
    }
}
