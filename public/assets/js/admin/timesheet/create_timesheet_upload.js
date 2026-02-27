export const TimesheetUpload = {
    InitializeDatatable:function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });
        $(".flatpickr").flatpickr({minDate: "today",dateFormat:'d-m-Y'});
        $(".timesheet_date").flatpickr({minDate: "today",dateFormat:'d-m-Y'});

        $('.select2').select2();
        $('.textarea').wysihtml5();	
        $('#user_signature').dropify({
            messages: {
                'default': 'Upload Signature',
                'remove':  'Remove',
            },
        });

        $(document).on('keyup', '.rl_hours', function(event) {
            var rl_hours,project_id,sl_hours,al_hours,unpaid_hours;
            rl_hours = $(this).val();
            if(rl_hours!='' && rl_hours!='undefined'){
                project_id      = $(this).data('projectid');
                sl_hours        = $("#sl_hours_"+project_id).val();
                al_hours        = $("#al_hours_"+project_id).val();
                unpaid_hours    = $("#unpaid_hours_"+project_id).val();
                TimesheetUpload.CalculatorDailySummary(project_id,rl_hours,sl_hours,al_hours,unpaid_hours);
            }
        });

        $(document).on('keyup', '.sl_hours', function(event) {
            var rl_hours,project_id,sl_hours,al_hours,unpaid_hours;
            sl_hours = $(this).val();
            if(sl_hours!='' && sl_hours!='undefined'){
                project_id      = $(this).data('projectid');
                rl_hours        = $("#rl_hours_"+project_id).val();
                al_hours        = $("#al_hours_"+project_id).val();
                unpaid_hours    = $("#unpaid_hours_"+project_id).val();
                TimesheetUpload.CalculatorDailySummary(project_id,rl_hours,sl_hours,al_hours,unpaid_hours);
            }
        });

        $(document).on('keyup', '.al_hours', function(event) {
            var rl_hours,project_id,sl_hours,al_hours,unpaid_hours;
            al_hours = $(this).val();
            if(al_hours!='' && al_hours!='undefined'){
                project_id      = $(this).data('projectid');
                rl_hours        = $("#rl_hours_"+project_id).val();
                sl_hours        = $("#sl_hours_"+project_id).val();
                unpaid_hours    = $("#unpaid_hours_"+project_id).val();
                TimesheetUpload.CalculatorDailySummary(project_id,rl_hours,sl_hours,al_hours,unpaid_hours);
            }
        });

        $(document).on('keyup', '.unpaid_hours', function(event) {
            var rl_hours,project_id,sl_hours,al_hours,unpaid_hours;
            unpaid_hours = $(this).val();
            if(unpaid_hours!='' && unpaid_hours!='undefined'){
                project_id      = $(this).data('projectid');
                rl_hours        = $("#rl_hours_"+project_id).val();
                sl_hours        = $("#sl_hours_"+project_id).val();
                al_hours        = $("#al_hours_"+project_id).val();
                TimesheetUpload.CalculatorDailySummary(project_id,rl_hours,sl_hours,al_hours,unpaid_hours);
            }
        });
        let datatable       = 'timesheet_list_table';
        let hide_modal      = '';
        let columns         = [{"mData": "timesheet_submitted"},{"mData": "employer_name"},{"mData": "timesheet_date"},{"mData": "assigned_to"},{"mData": "status"},{"mData": "project_number"},{"mData": "payment_status"},{"mData":"comments"},{"mData": "action"}];
        TimesheetUpload.DataTable(datatable,hide_modal,columns);
        TimesheetUpload.DeleteTimesheet();
        TimesheetUpload.getWeekCommencing('week_commencing_date');
        TimesheetUpload.ApplyHoursToCodes();
        TimesheetUpload.ApplyAddMoreJobCode();
    },

    DataTable: function(table,hide_modal,columns) {
        table           = "#"+table;
        var count       = $(table).data('count');
        if (count > 0) {
            if($(table).find('.filters').length == 0){
                $(table + ' thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo(table+' thead');
                $('.filters').find('th:eq(0),th:eq(2),th:eq(4),th:eq(5)').empty();
            }
        }
        let action      =  $(table).data('action');
        $(table).DataTable({
            columnDefs: [
              
                {
                    targets: [3,6,8],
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
                    .columns([0,1,2,3,4,5,6,7,8])
                    .eq(0)
                    .each(function (colIdx) {
                        var cell = $(table).find('.filters th').eq(
                            $(api.column(colIdx).header()).index()
                        );
                        if(colIdx == 0 || colIdx == 2){
                            var title      = 'Timesheet Submitted';
                            var className  = 'search-flatpickr';
                        }
                        else if(colIdx == 5){
                            $(cell).html('<input type="text" id="timesheet_'+colIdx+'" class="form-control filter-input" placeholder="Search..." />');

                        } else {
                            var className   = '';
                            var title       = $(cell).text();
                        }
                        if(colIdx == 3){
                            $(cell).html('');
                         } else if(colIdx == 4) {
                            $(cell).html('<select id="timesheet_'+colIdx+'" class="form-select select2 filter-input"><option value="">Select Status</option><option value="0">PENDING</option><option value="1">APPROVED</option><option value="2">REJECTED</option></select>');
                         } 
                         else if(colIdx == 5){
                            $(cell).html('<input type="text" id="timesheet_'+colIdx+'" class="form-control filter-input" placeholder="Search..." />');
                        } else if(colIdx == 6) {
                            $(cell).html('');
                        } else if(colIdx == 7) {
                            $(cell).html('');
                        } else if(colIdx == 8) {
                            $(cell).html('');
                        } else if(colIdx == 1) {
                            $(cell).html('');
                        } else {
                            if(colIdx != 5) {
                                $(cell).html('<input type="text" id="timesheet_'+colIdx+'" class="form-control filter-input timesheet_date'+className+'" placeholder="Select Date Range ' + title + '" />');
                            }
                        }

                        $(table).find(
                            '#timesheet_'+colIdx,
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
                            if (className == 'search-flatpickr') {
                                $('#timesheet_' + colIdx).flatpickr({
                                    dateFormat: 'd-m-Y',
                                    mode: 'range',
                                    onChange: function(selectedDates, dateStr, instance) {
                                        if (selectedDates.length === 2) {
                                            const formatDate = (date) => {
                                                const d = new Date(date);
                                                return d.getDate().toString().padStart(2, '0') + '-' +
                                                    (d.getMonth() + 1).toString().padStart(2, '0') + '-' +
                                                    d.getFullYear();
                                            };
                                            const start = formatDate(selectedDates[0]);
                                            const end = formatDate(selectedDates[1]);
                                            api.column(colIdx).search(start + ' to ' + end).draw();
                                        } else {
                                            api.column(colIdx).search('').draw();
                                        }
                                    }
                                    // onChange: function(selectedDates, dateStr, instance) {
                                    //     let range = dateStr.split(' to ');
                                    //     console.log(range,'range=========================');
                                    //     if (range.length === 2) {
                                    //         api.column(colIdx).search(range[0] + ' - ' + range[1]).draw();
                                    //     } else {
                                    //         api.column(colIdx).search('').draw();
                                    //     }
                                    // }
                                });
                            }
                    });
                },
            });
           
        
            $(table).tooltip({
               selector: '[data-toggle=tooltip]'
            });
        
            if(hide_modal !='' && hide_modal !=null && hide_modal != undefined){
                setTimeout(function() { 
                    if(form_action == 'add'){
                        $(hide_modal).find('form')[0].reset();
                    }
                    $(hide_modal).modal('hide')
                }, 1000);
            }
    },


    TimesheetActionUploadFormSubmit:function(formName){
    },

    TimesheetUploadFormSubmit:function (formName) {
    // Flatpickr initializations
    $("#timesheet_date").flatpickr({ dateFormat: 'd-m-Y', maxDate: "today", defaultDate: "today" });
    $("#timesheet_date_edit").flatpickr({ dateFormat: 'd-m-Y', maxDate: "today" });

    // Custom validation rule to check one checkbox
    $.validator.addMethod('require-one', function (value, element, options) {
        var checkboxes = $(document).find('input[name="' + options + '"]');
        return checkboxes.filter(':checked').length >= 1;
    }, 'Please select one checkbox.');

    // 🔽 Custom method for file type check
    $.validator.addMethod('valid-signature-format', function (value, element) {
        if (value === '') return true; // required rule handles empty
        const ext = value.split('.').pop().toLowerCase();
        const allowed = ['png', 'jpeg', 'jpg', 'pdf'];
        return allowed.includes(ext);
    }, 'Invalid file type. Allowed: png, jpeg, jpg, pdf.');

    // 🔽 Check if signature already exists
    var signatureExists = $('#signature_exists').val() === 'yes';

    // jQuery Validate setup
    $("form[name=" + formName + "]").validate({
        ignore: ":hidden",
        rules: {
            assigned_to: { required: true },
            confirm_information: { required: true },
            user_signature: {
                required: !signatureExists,         // Only required if not already uploaded
                'valid-signature-format': true      // Validate file type
            }
        },
        messages: {
            user_signature: {
                required: "Please upload signature."
            }
        },
        errorPlacement: function (error, element) {
            // Show error message below Dropify
            if (element.hasClass("dropify")) {
                error.insertAfter(element.closest('.dropify-wrapper'));
            } else {
                error.insertAfter(element);
            }
        }
    });

    // Project summary validation
    var summary = $("#project-daily-summary input,select");
    $.each(summary, function (index, value) {
        var rl_hours = "summary[" + index + "][rl_hours]";
        var project_code = "summary[" + index + "][project_code]";
        var start_time = "summary[" + index + "][start_time]";
        var end_time = "summary[" + index + "][end_time]";
        var $form = $("form[name=" + formName + "]");
        if (!$form.data('validator')) {
            $form.validate();
        }

        var $rl_hours_input = $form.find("[name='" + rl_hours + "']");
        if ($rl_hours_input.length > 0 && $form.find("#rl_hours_" + index).length < 1) {
            $rl_hours_input.rules("add", {
                required: true,
                messages: {
                    required: "Regular hours is required."
                }
            });
        }

        if ($("form[name=" + formName + "]").find("#project_code_" + index).length > 1) {
            $("form[name=" + formName + "]").validate().settings.rules[project_code] = {
                required: true
            };
            $("form[name=" + formName + "]").validate().settings.messages[project_code] = {
                required: "Please select project code"
            };

            $("#project_code_" + index).on('change', function () {
                if ($(this).val() != '') {
                    $("#project_code_" + index + "-error").hide();
                }
            });
        }
    });
},


    CalculatorDailySummary:function(project_id,rl_hours,sl_hours,al_hours,unpaid_hours){
        var total_hours;
        $("#total_hours_"+project_id).val('');
        if(rl_hours!= '' && sl_hours!='' && al_hours!='' && unpaid_hours!=''){
            total_hours = parseFloat(sl_hours) + parseFloat(al_hours) + parseFloat(unpaid_hours) + parseFloat(rl_hours);
        }else if(rl_hours!= '' && sl_hours!='' && al_hours!=''){
            total_hours = parseFloat(sl_hours) + parseFloat(al_hours) + parseFloat(rl_hours);
        }else if(rl_hours!= '' && sl_hours!=''){
            total_hours = parseFloat(sl_hours) + parseFloat(rl_hours);
        }else if(rl_hours!= ''){
            total_hours = parseFloat(rl_hours);
        } else {
            total_hours = '';
        }
        $("#total_hours_"+project_id).val(total_hours);
    },
    DeleteTimesheet:function(){
        $( document ).delegate( ".delete-timesheet", "click", function() {
            let action         = $(this).attr('data-action');
            let timesheet_url  = $(this).attr('data-url');
            let confirm_msg    = 'Are you sure delete this timesheet?';
            TimesheetUpload.ConfirmBox(action,confirm_msg,timesheet_url);
        });
    },

    ConfirmBox:function(action,confirm_msg,timesheet_url){
            swal({
                title: confirm_msg,
                text: "",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                cancelButtonText: "No",
                closeOnConfirm: false,
                closeOnCancel: false
            },

            function (isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        type: "get",
                        url: action,
                        data: {
                            'delete': 'delete'
                        },
                        async: false,
                        success: function (response) {
                            swal.close();
                            if (response.success == true) {
                                $('#timesheet_list_table').DataTable().ajax.reload();
                                TimesheetUpload.DeleteResponseMessage(response,timesheet_url);
                            } else if (response.success == false) {
                                $.toast({
                                    heading: '',
                                    text: 'Oops something went wrong please try again.Please refresh page',
                                    position: 'top-right',
                                    loaderBg: '#bb2d3b',
                                    icon: 'error',
                                    hideAfter: 3500,
                                    stack: 6,
                                });
                            }
                        }
                    });
                }
                swal.close();
            }
        );
    },

    DeleteResponseMessage:function(response,timesheet_url){
        $.toast({
           heading: '',
           text: response.message,
           position: 'top-right',
           loaderBg: (response.success == true) ? "#ff6849" : "#bb2d3b",
           icon: (response.success == true) ? "success" : "error",
           hideAfter: 5000,
           stack: 6,
        });
    },
    ResponseMessage:function(response){
        $.toast({
           heading: '',
           text: response.message.charAt(0).toUpperCase() + response.message.slice(1),
           position: 'top-right',
           loaderBg: (response.success == true) ? "#ff6849" : "#bb2d3b",
           icon: (response.success == true) ? "success" : "error",
           hideAfter: 3500,
           stack: 6,
        });
    },

    OfficeDataTable: function(){
        let table       = "timesheet_office_list_table";
        table           = "#"+table;
        let columns     = [{"mData": "s_no"},{"mData": "employer_name"},{"mData": "action"}];
        var count       = $(table).data('count');
        if (count > 0) {
            if($(table).find('.filters').length == 0){
                $(table + ' thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo(table+' thead');
                $('.filters').find('th:eq(0),th:eq(2)').empty();
            }
        }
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
                    .columns([1])
                    .eq(0)
                    .each(function (colIdx) {
                        var cell = $(table).find('.filters th').eq(
                            $(api.column(colIdx).header()).index()
                        );
                        var title       = $(cell).text();
                        $(cell).html('<input type="text" id="timesheet_office_'+colIdx+'" class="form-control filter-input" placeholder="Search ' + title + '" />');
                        $(table).find(
                            '#timesheet_'+colIdx,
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
                        $(".search-flatpickr").flatpickr({dateFormat:'d-m-Y'});
                    });
                },
            });

        $(table).tooltip({
            selector: '[data-toggle=tooltip]'
        });
    },

    getWeekCommencing:function(week_commencing){
        var datepicker = flatpickr('#'+week_commencing, {
            defaultDate: null,
            dateFormat: 'd-m-Y',
            weekNumbers: true,
            onValueUpdate: function(selectedDates, dateStr, instance) {
                var selectedDate = selectedDates[0];
                var weekStart = new Date(selectedDate.getTime());
                weekStart.setDate(selectedDate.getDate() - selectedDate.getDay() + 1);
                var weekEnd = new Date(selectedDate.getTime());
                weekEnd.setDate(selectedDate.getDate() - selectedDate.getDay() + 7);
                var days = [];
                for (var d = weekStart; d <= weekEnd; d.setDate(d.getDate() + 1)) {
                    days.push(new Date(d));
                }
                var startDate   = instance.formatDate(days[0], 'd-m-Y');
                var endDate     = instance.formatDate(days[6], 'd-m-Y');
                instance.setDate(days, false, 'd-m-Y');
                instance.element.value = startDate + ', ' + endDate;
                TimesheetUpload.getOfficeData(startDate,endDate);
                TimesheetUpload.SaveOfficeData();
                TimesheetUpload.UpdateOfficeData();
            }
        });
    },

    getOfficeData:function(startDate,endDate){
        var total_hours_class;
        var url = $("#week_commencing").data('action')
        $.ajax({
                url: url,
                type: 'post',
                data:{'startDate':startDate,'endDate':endDate},
                success: function(response) {
                $("#ajax_respones").empty();
                if(response.success == true){
                    $("#ajax_respones").html(response.html);
                    $('.start_time').clockTimePicker();
                    $('.finish_time').clockTimePicker();
                    $('#manager_signature').dropify({
                        messages: {
                            'default': 'Upload Signature',
                            'remove':  'Remove',
                        },
                    });
                }
                if(response.success == false){
                    $("#ajax_respones").html('<p class="text-center no-weekend-record_found">No record found.please select another week commencing </p>')
                }
            },
            error: function() {
            }
        });
    },

    ApplyAddMoreJobCode:function(){
        $(document).delegate( ".dropdown-toggle-icon.job-code", "click", function(e) {
            e.stopPropagation();
            const dropdownJobCell   = $(this).closest('.dropdown-cell.job-code');
            var key                 = $(this).parent().next('.job_code_section').find('input').data('key');
            var job_code            = dropdownJobCell.find('.job_code_section.add-more');
            var job_html            = '<div class="job_code_additional"><input type="text" name="timesheet['+key+'][job_code]" data-key="'+key+'" class="form-control mb-1"></div><div class="job-code-trash"><a href="javascript:void(0)" ><i class="fa fa-trash"></i></a></div>';
            var obj                 = $(this).parent().parent().parent();
            var hour_to_project     = $(this).parent().parent().next('td').find('.project_hour');
            var onKeypress          = "oninput='if (parseFloat(this.value) > 99.99 || this.value == 0) this.value = \"\";' onkeypress='return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf(\".\") !== -1 && (this.value.length - this.value.indexOf(\".\")) <= 3 && (this.value.indexOf(\".\") <= 2)) && this.value.length < 6' maxlength='5'";
            var hour_to_code_html   = '<div class="project-hour-section"> <input type="text" name="timesheet['+key+'][hours_to_code]hc][]" '+onKeypress+' data-pcode="p'+key+'" class="form-control project_hour additional_project"/> </div>';
            var newRow              = TimesheetUpload.AddNewRow(obj,job_html,hour_to_code_html)
            TimesheetUpload.AdditionalProjectHourToCodeCalculation()
        });

        $(document ).delegate( ".job-code-trash a", "click", function(e) {
            e.stopPropagation();
            var rowobj                          =   $(this).closest('tr').prev('tr');
            var current_row                     =   $(this).closest('tr');
            var grand_total                     =   rowobj.find('td:nth-child(10) span').text();
            var additional_project_hourtocode   =   current_row.find('td:nth-child(8) input').val(); 
            var total                           =   0;
            var count = $(this).parent().parent().parent().find(".job_code_additional").length;
            if(count == 1){
                $(this).parent().parent().parent().find(".job_code_section").removeAttr("style");
            }
            count = parseInt(count)+1;
            $(this).parent().parent().parent().next('td').find('.project_hour .project-hour-section:nth-child('+count+')').remove();
            $(this).parent().prev('.job_code_additional').remove();
            if((typeof grand_total !== 'undefined' && $.trim(grand_total) !== '') && (additional_project_hourtocode !='' && typeof additional_project_hourtocode !== 'undefined')){
                total  =  parseFloat(grand_total) - parseFloat(additional_project_hourtocode);
            }else if((typeof grand_total !== 'undefined' && $.trim(grand_total) !== '')){
                total  =  parseFloat(grand_total);
            }
            if(total == 0){
                rowobj.find('td:nth-child(10) span').text('');
            }else{
                rowobj.find('td:nth-child(10) span').text(total);
            }
            $(this).parent().parent().parent().remove();
        });
    },

    AdditionalProjectHourToCodeCalculation:function(){
        $( document ).delegate( ".additional_project", "keyup", function() {
            var rowobj                =   $(this).closest('tr').prev('tr');
            var grand_total           =   rowobj.find('td:nth-child(10) span').text();
            var unpaid_hours          =   $.trim(rowobj.find('td:nth-child(9) input').val());
            var total                 =   0;
            var val                   =   $(this).val();
            var hour_to_code_hours    =   rowobj.find('td:nth-child(8) input').val();
            var al_val                =   rowobj.find('td:nth-child(8) .hours_to_code .al_code .code_input input').val();
            var sl_val                =   rowobj.find('td:nth-child(8) .hours_to_code .sl_code .code_input input').val();
            if(typeof val !== 'undefined' && $.trim(val) !== ''){
                total         += parseFloat(val);
                if(typeof hour_to_code_hours !== 'undefined' && $.trim(hour_to_code_hours) !== ''){
                    total         +=  parseFloat(hour_to_code_hours);
                }
                if(typeof al_val !== 'undefined' && $.trim(al_val) !== ''){
                    total         +=  parseFloat(al_val);
                }
                if(typeof sl_val !== 'undefined' && $.trim(sl_val) !== ''){
                    total         +=  parseFloat(sl_val);
                }
                if(typeof unpaid_hours !== 'undefined' && $.trim(unpaid_hours) !== ''){
                    total         += parseFloat(unpaid_hours);
                }
            } else {
                if(typeof hour_to_code_hours !== 'undefined' && $.trim(hour_to_code_hours) !== ''){
                    total         +=  parseFloat(hour_to_code_hours);
                }
                if(typeof al_val !== 'undefined' && $.trim(al_val) !== ''){
                    total         +=  parseFloat(al_val);
                }
                if(typeof sl_val !== 'undefined' && $.trim(sl_val) !== ''){
                    total         +=  parseFloat(sl_val);
                }
                if(typeof unpaid_hours !== 'undefined' && $.trim(unpaid_hours) !== ''){
                    total         +=  parseFloat(unpaid_hours);
                }
            }
            if(total == 0){
                rowobj.find('td:nth-child(10) span').text('');
            } else {
                rowobj.find('td:nth-child(10) span').text(total);
            }
        });
    },

    AddNewRow:function(obj,job_html,hour_code_html){
        var cell1 = '<td></td>';
        var cell2 = '<td></td>';
        var cell3 = '<td></td>';
        var cell4 = '<td></td>';
        var cell5 = '<td></td>';
        var cell6 = '<td></td>';
        var cell7 = '<td>'+job_html+'</td>';
        var cell8 = '<td>'+hour_code_html+'</td>';
        var cell9 = '<td></td>';
        var cell10 = '<td></td>';
        var row = '<tr>'+cell1+''+cell2+''+cell3+''+cell4+''+cell5+''+cell6+''+cell7+''+cell8+''+cell9+''+cell10+'</tr>';
        obj.after(row)
    },

    UnpaidHourCalculation:function(){
        $( document ).delegate( ".unpaid_hours", "keyup", function() {
            var additional_project_hourtocode   = '';
            var val                             =   $(this).val();
            var row                             =   $(this).closest('tr');
            var next_row                        =   $(this).closest('tr').next('tr');
            var next_first_row                  =   next_row.find('td:nth-child(1)').text();
            if(next_first_row == ''){
                additional_project_hourtocode   =   next_row.find('td:nth-child(8) input').val(); 
            }
            var hour_to_code_hours              =   row.find('td:nth-child(8) input').val();
            var al_val                          =   row.find('td:nth-child(8) .hours_to_code .al_code .code_input input').val();
            var sl_val                          =   row.find('td:nth-child(8) .hours_to_code .sl_code .code_input input').val();
            var total                           =   0;
            if(val!=''){
                total                 =   parseFloat(val);
                if(typeof hour_to_code_hours !== 'undefined' && $.trim(hour_to_code_hours) !== ''){
                    total         +=  parseFloat(hour_to_code_hours);
                }
                if(typeof al_val !== 'undefined' && $.trim(al_val) !== ''){
                    total         +=  parseFloat(al_val);
                }
                if(typeof sl_val !== 'undefined' && $.trim(sl_val) !== ''){
                    total         +=  parseFloat(sl_val);
                }
                if(typeof additional_project_hourtocode !== 'undefined' && $.trim(additional_project_hourtocode) !== ''){
                    total         +=  parseFloat(additional_project_hourtocode);
                }
            } else {
                if(typeof hour_to_code_hours !== 'undefined' && $.trim(hour_to_code_hours) !== ''){
                    total         +=  parseFloat(hour_to_code_hours);
                }
                if(typeof al_val !== 'undefined' && $.trim(al_val) !== ''){
                    total         +=  parseFloat(al_val);
                }
                if(typeof sl_val !== 'undefined' && $.trim(sl_val) !== ''){
                    total         +=  parseFloat(sl_val);
                }
                if(typeof additional_project_hourtocode !== 'undefined' && $.trim(additional_project_hourtocode) !== ''){
                    total         +=  parseFloat(additional_project_hourtocode);
                }
            }
            if(total == 0){
                row.find('td:nth-child(10) span').text('');
            }else{
                row.find('td:nth-child(10) span').text(total);
                TimesheetUpload.GrandTotalHours();
            }
        });
    },
    StartFinishTimeCalculation:function(){
        $( document ).delegate( ".finish_time", "change", function() {
            var total,finish_time,start_time,break_time,duration_minutes,duration_time;
            var hour_to_code_hours;
            var row     =   $(this).closest('tr');
            finish_time =   $(this).clockTimePicker('val');
            start_time  =   row.find('td:nth-child(3) input').val();
            if((typeof start_time !== 'undefined'  && $.trim(start_time) !== '') && (typeof finish_time !== 'undefined'  && $.trim(finish_time) !== '')){
                hour_to_code_hours  = row.find('td:nth-child(8) input').val();
                start_time          = TimesheetUpload.convertToMinutes(start_time);
                finish_time         = TimesheetUpload.convertToMinutes(finish_time);
                duration_minutes    = finish_time - start_time;
                duration_time       = TimesheetUpload.convertToTime(duration_minutes);
                var parts   = duration_time.split(':');
                var hours   = parseInt(parts[0]);
                var minutes = parseInt(parts[1]);
                var decimal = hours + minutes / 60;
                decimal     = decimal.toFixed(2);
                total       = parseFloat(decimal);
                row.find('td:nth-child(8) input').addClass('filled');
                row.find('td:nth-child(8) .project_hour .project-hour-section input').val(total);
                var project_hour_id = row.find('td:nth-child(2)').text();
                var al_id           = 'timesheet_'+project_hour_id+'_al';
                var sl_id           = 'timesheet_'+project_hour_id+'_sl';
                var al_val          = $("#"+al_id).val();
                var sl_val          = $("#"+sl_id).val();
                if((al_val !='' && typeof al_val !== 'undefined') && (sl_val !='' && typeof sl_val !== 'undefined')){
                    total += parseFloat(al_val) + parseFloat(sl_val);
                }
                else if(al_val !='' && typeof al_val !== 'undefined'){
                    total += parseFloat(al_val);
                }
                else if(sl_val !='' && typeof sl_val !== 'undefined'){
                    total += parseFloat(sl_val);
                }
                row.find('td:nth-child(10) span').text(total);
                TimesheetUpload.GrandTotalHours();
            }
        });
    },
    convertToMinutes:function(time) {
        var parts = time.split(':');
        return parseInt(parts[0]) * 60 + parseInt(parts[1]);
    },
    convertToTime:function(minutes) {
        var hours = Math.floor(minutes / 60);
        var minutes = minutes % 60;
        return (hours < 10 ? '0' : '') + hours + ':' + (minutes < 10 ? '0' : '') + minutes;
    },
    ApplyHoursToCodes:function(){
        $(document).delegate( ".dropdown-toggle-icon", "click", function(e) {
            e.stopPropagation();
            const dropdownCell = $(this).closest('.dropdown-cell');
            if (dropdownCell.hasClass('active')) {
                dropdownCell.removeClass('active');
            } else {
                $('.dropdown-cell').removeClass('active');
                dropdownCell.addClass('active');
            }
        });

        $(document).click(function() {
            $('.dropdown-cell').removeClass('active');
        });

        $(document).delegate( ".dropdown-menu li", "click", function(e) {
            e.stopPropagation();
            $(this).addClass('disabled');
            var hour_code = $(this).text();
            $('.dropdown-cell').removeClass('active');
                var hours_to_code = $(this).parent().parent().find('div.hours_to_code');
                var ClassName     = hour_code.toLowerCase();
                var CodeName      = hour_code.toLowerCase();
                var key           = $(this).data('key');
                var name          = 'timesheet['+key+'][hours_to_code]['+CodeName+']';
                var id            = 'timesheet_'+key+'_'+CodeName;
                $("#"+id).remove();
                var onKeypress    = "oninput='if (parseFloat(this.value) > 99.99 || this.value == 0) this.value = \"\";' onkeypress='return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf(\".\") !== -1 && (this.value.length - this.value.indexOf(\".\")) <= 3 && (this.value.indexOf(\".\") <= 2)) && this.value.length < 6' maxlength='5'";
                var html          = '<div class="'+ClassName+'_code code-heading"><div class="code_name mb-1">'+hour_code+'</div><div class="code_input mb-1"><input type="text" name="'+name+'" id="'+id+'" '+onKeypress+' data-code="'+CodeName+'" class="form-control hour_code" /></div><div class="code-trash"><a href="javascript:void(0)" data-code="'+CodeName+'"><i class="fa fa-trash"></i></a></div></div>';
                hours_to_code.append(html);
            });

            $(document ).delegate( ".code-trash a", "click", function(e) {
                e.stopPropagation();
                var additional_project_hourtocode = '';
                var CodeName                      = $(this).data('code');
                var total                         = 0;
                var rowobj                        = $(this).closest('tr');
                var grand_total                   = rowobj.find('td:nth-child(10) span').text();
                var al_val                        = rowobj.find('td:nth-child(8) .hours_to_code .al_code .code_input input').val();
		        var sl_val                        = rowobj.find('td:nth-child(8) .hours_to_code .sl_code .code_input input').val();
                var hour_to_code_hours            = rowobj.find('td:nth-child(8) input').val();
                var next_first_row                = rowobj.next('tr').find('td:nth-child(1)').text();
                if(next_first_row == ''){
                    additional_project_hourtocode = rowobj.next('tr').find('td:nth-child(8) input').val(); 
                }
                var unpaid_hours                  = rowobj.find('td:nth-child(9) input').val();
                if((CodeName == 'al' && typeof al_val !== 'undefined') && al_val!=''){
                    if(al_val !='' && typeof al_val !== 'undefined' && grand_total !=''){
                        total = parseFloat(grand_total) - parseFloat(al_val); 
                    }
                    else if(((al_val !='' && typeof al_val !== 'undefined')) && (sl_val !='' && typeof sl_val !== 'undefined')){
                        total =  parseFloat(sl_val); 
                    }
                }
                if(CodeName == 'sl' && typeof sl_val !== 'undefined' && sl_val!=''){
                    if((sl_val !='' && typeof sl_val !== 'undefined') && grand_total !='' ){
                        total = parseFloat(grand_total) - parseFloat(sl_val);
                    }else if((sl_val !='' && typeof sl_val !== 'undefined') && (al_val !='' && typeof al_val !== 'undefined')){
                        total =   parseFloat(al_val); 
                    } else {
                        total += parseFloat(sl_val);
                    }
                }
                if((al_val == '' && sl_val == '') && (hour_to_code_hours == '')){
                    total = 0;
                }
                if((al_val == '' && sl_val == '') && (hour_to_code_hours != '' && typeof hour_to_code_hours !== 'undefined')){
                    if(additional_project_hourtocode!=''  && typeof additional_project_hourtocode !== 'undefined'){
                        total = parseFloat(hour_to_code_hours) + parseFloat(additional_project_hourtocode);
                    } else if(unpaid_hours!=''  && typeof unpaid_hours !== 'undefined'){
                        total = parseFloat(hour_to_code_hours) + parseFloat(unpaid_hours);
                    } else {
                        total = parseFloat(hour_to_code_hours);
                    }
                } else if((al_val == '') && (sl_val !='' && typeof sl_val !== 'undefined') && (hour_to_code_hours != '' && typeof hour_to_code_hours !== 'undefined')){
                    if(additional_project_hourtocode!=''  && typeof additional_project_hourtocode !== 'undefined'){
                        total = parseFloat(hour_to_code_hours) + parseFloat(sl_val) + parseFloat(additional_project_hourtocode);
                    } else if(unpaid_hours!=''  && typeof unpaid_hours !== 'undefined'){
                        total = parseFloat(hour_to_code_hours) + parseFloat(unpaid_hours) + parseFloat(sl_val);
                    } else {
                        total = parseFloat(hour_to_code_hours) + parseFloat(sl_val);
                    }
                } else if((sl_val == '') && (al_val !='' && typeof al_val !== 'undefined') && (hour_to_code_hours != '' && typeof hour_to_code_hours !== 'undefined')){
                    if(additional_project_hourtocode!=''  && typeof additional_project_hourtocode !== 'undefined'){
                        total = parseFloat(hour_to_code_hours) + + parseFloat(al_val) + parseFloat(additional_project_hourtocode);
                    } else if(unpaid_hours!=''  && typeof unpaid_hours !== 'undefined'){
                        total = parseFloat(hour_to_code_hours) + parseFloat(unpaid_hours) + parseFloat(al_val);
                    } else {
                        total = parseFloat(hour_to_code_hours) + parseFloat(al_val);
                    }
                } else if((al_val == '' ) && (hour_to_code_hours != '' && typeof hour_to_code_hours !== 'undefined')){
                    if(additional_project_hourtocode!=''  && typeof additional_project_hourtocode !== 'undefined'){
                        total = parseFloat(hour_to_code_hours) + parseFloat(additional_project_hourtocode);
                    } else if(unpaid_hours!=''  && typeof unpaid_hours !== 'undefined'){
                        total = parseFloat(hour_to_code_hours) + parseFloat(unpaid_hours);
                    } else {
                        total = parseFloat(hour_to_code_hours);
                    }
                } else if((sl_val == '' )&& (hour_to_code_hours != '' && typeof hour_to_code_hours !== 'undefined')){
                    if(additional_project_hourtocode!=''  && typeof additional_project_hourtocode !== 'undefined'){
                        total = parseFloat(hour_to_code_hours) + parseFloat(additional_project_hourtocode);
                    } else if(unpaid_hours!=''  && typeof unpaid_hours !== 'undefined'){
                        total = parseFloat(hour_to_code_hours) + parseFloat(unpaid_hours);
                    } else {
                        total = parseFloat(hour_to_code_hours);
                    }
                } else if(al_val == ''){
                    total = 0;
                } else if(sl_val == ''){
                    total = 0;
                }
                if(total == 0){
                    rowobj.find('td:nth-child(10) span').text('');
                }else{
                    rowobj.find('td:nth-child(10) span').text(total);
                    TimesheetUpload.GrandTotalHours();
                }
                $(".dropdown-menu").find("."+CodeName).removeClass('disabled');
                $(this).parent().parent().remove();
            });

            $(document ).delegate( ".hour_code", "keyup", function(e) {
                e.stopPropagation();
                var code_val =  $(this).val();
                var rowobj   =  $(this).closest('tr');
                var code     =  $(this).data('code');
                $(this).parent().attr('data-code_' + code, code_val);
                if(code_val!='' && typeof code_val !== 'undefined'){
                    var type    = 'hour_code';
                    TimesheetUpload.CalculatorOfficeTimeSheet(rowobj,type,code_val,code);
                } else {
                    var total               = 0;
                    var sl                  = rowobj.find('td:nth-child(8) .hours_to_code .sl_code .code_input input').val();
                    var al                  = rowobj.find('td:nth-child(8) .hours_to_code .al_code .code_input input').val();
                    var hour_to_code_hours  = rowobj.find('td:nth-child(8) input').val();
                    var unpaid_hours        = rowobj.find('td:nth-child(9) input').val();
                    if((al == '' && hour_to_code_hours !='') && (sl !='' && typeof sl !== 'undefined')  ){
                        total += parseFloat(hour_to_code_hours) + parseFloat(sl);
                    } else if((sl == '' && hour_to_code_hours !='') && (al !='' && typeof al !== 'undefined') ){
                        total += parseFloat(hour_to_code_hours) + parseFloat(al);
                    } else if(al == '' && hour_to_code_hours !='' ){
                        total += parseFloat(hour_to_code_hours);
                    } else if(al == '' && sl == '' && hour_to_code_hours !=''){
                        total += parseFloat(hour_to_code_hours);
                    } else if(al == '' && hour_to_code_hours !='' ){
                        total += parseFloat(hour_to_code_hours);
                    } else if(sl == '' && hour_to_code_hours !='' ){
                        total += parseFloat(hour_to_code_hours);
                    } else if(sl!='' && typeof sl !== 'undefined' && hour_to_code_hours !=''){
                        total += parseFloat(hour_to_code_hours) + parseFloat(sl);
                    }else  if(al!=''  && typeof al !== 'undefined' && hour_to_code_hours !=''){
                        total += parseFloat(hour_to_code_hours) + parseFloat(al);
                    } else if(al!='' && typeof al !== 'undefined' ){
                        total +=  parseFloat(al);
                    } else if(sl!='' && typeof sl !== 'undefined' ){
                        total +=  parseFloat(sl);
                    }
                    if(unpaid_hours!='' && typeof unpaid_hours !== 'undefined'){
                        total +=  parseFloat(unpaid_hours);
                    }
                    if(total == 0){
                        rowobj.find('td:nth-child(10) span').text('');
                    }else{
                        rowobj.find('td:nth-child(10) span').text(total);
                        TimesheetUpload.GrandTotalHours();
                    }
                }
            });
    },

    CalculatorOfficeTimeSheet:function(rowobj,type,code_val,code) {
       var total = 0;
       if(type == 'hour_code'){
            var additional_project_hourtocode   = '';
            var hour_to_code_hours              = rowobj.find('td:nth-child(8) input').val();
            var al_val                          = rowobj.find('td:nth-child(8) .hours_to_code .al_code .code_input input').val();
            var sl_val                          = rowobj.find('td:nth-child(8) .hours_to_code .sl_code .code_input input').val();
            var next_first_row                  = rowobj.next('tr').find('td:nth-child(1)').text();
            if(next_first_row == ''){
              additional_project_hourtocode     = rowobj.next('tr').find('td:nth-child(8) input').val(); 
            }
            var unpaid_hours                    = $.trim(rowobj.find('td:nth-child(9) input').val());
            if(code == 'al' && typeof al_val !== 'undefined' && al_val!=''){
                if(((code_val !='' && typeof code_val !== 'undefined')) && (sl_val !='' && typeof sl_val !== 'undefined') && (additional_project_hourtocode !='' && typeof additional_project_hourtocode !== 'undefined')){
                    total =  parseFloat(code_val) + parseFloat(sl_val) + parseFloat(additional_project_hourtocode); 
                } else if(((code_val !='' && typeof code_val !== 'undefined')) && (sl_val !='' && typeof sl_val !== 'undefined') && (hour_to_code_hours!='' && typeof hour_to_code_hours !== 'undefined')){
                    if((unpaid_hours !='' && typeof unpaid_hours !== 'undefined')){
                        total =  parseFloat(unpaid_hours) + parseFloat(code_val) + parseFloat(sl_val) + parseFloat(hour_to_code_hours); 
                    } else {
                        total =  parseFloat(code_val) + parseFloat(sl_val) + parseFloat(hour_to_code_hours); 
                    }
                } else if(((code_val !='' && typeof code_val !== 'undefined')) && (sl_val !='' && typeof sl_val !== 'undefined')){
                    total =  parseFloat(code_val) + parseFloat(sl_val);
                } else  if((code_val !='' && typeof code_val !== 'undefined') &&  (hour_to_code_hours !='' && typeof hour_to_code_hours !== 'undefined')){
                    if(unpaid_hours !='' && typeof unpaid_hours !== 'undefined'){
                        total = parseFloat(hour_to_code_hours) + parseFloat(code_val) + parseFloat(unpaid_hours); 
                    }else{
                        total = parseFloat(hour_to_code_hours) + parseFloat(code_val); 
                    }
                } else if((unpaid_hours!='' && typeof unpaid_hours !== 'undefined') && (code_val !='' && typeof code_val !== 'undefined') ){
                    total = parseFloat(unpaid_hours) + parseFloat(code_val); 
                } else {
                    total = parseFloat(code_val); 
                }
            }

            if(code == 'sl' && typeof sl_val !== 'undefined' && sl_val!=''){
                if(((code_val !='' && typeof code_val !== 'undefined')) && (al_val !='' && typeof al_val !== 'undefined') && (additional_project_hourtocode !='' && typeof additional_project_hourtocode !== 'undefined')){
                    total =  parseFloat(code_val) + parseFloat(al_val) + parseFloat(additional_project_hourtocode); 
                } else if((code_val !='' && typeof code_val !== 'undefined') && (hour_to_code_hours !='' && typeof hour_to_code_hours !== 'undefined') && (al_val !='' && typeof al_val !== 'undefined') ){
                    total = parseFloat(hour_to_code_hours) + parseFloat(code_val) + parseFloat(al_val); 
                    if((unpaid_hours !='' && typeof unpaid_hours !== 'undefined')){
                        total = parseFloat(hour_to_code_hours) + parseFloat(code_val) + parseFloat(al_val) + parseFloat(unpaid_hours); 
                    }else{
                        total = parseFloat(hour_to_code_hours) + parseFloat(code_val) + parseFloat(al_val); 
                    }
                } else if((code_val !='' && typeof code_val !== 'undefined') && (hour_to_code_hours !='' && typeof hour_to_code_hours !== 'undefined')  ){
                    if((unpaid_hours !='' && typeof unpaid_hours !== 'undefined')){
                        total = parseFloat(hour_to_code_hours) + parseFloat(code_val) + parseFloat(unpaid_hours); 
                    } else {
                        total = parseFloat(hour_to_code_hours) + parseFloat(code_val); 
                    }
                } else if((code_val !='' && typeof code_val !== 'undefined') && (al_val !='' && additional_project_hourtocode!='')){
                    total =  parseFloat(code_val) + parseFloat(al_val) + parseFloat(additional_project_hourtocode); 
                } else if((code_val !='' && typeof code_val !== 'undefined') && (al_val !='' && typeof al_val !== 'undefined')){
                    total =  parseFloat(code_val) + parseFloat(al_val); 
                } else {
                    total += parseFloat(code_val);
                }
            }
            if(typeof additional_project_hourtocode !== 'undefined' && additional_project_hourtocode!=''){
                total += parseFloat(additional_project_hourtocode);
            }
            rowobj.find('td:nth-child(10) span').text(total);
            TimesheetUpload.GrandTotalHours();
        }
    },

    SaveOfficeData:function(){
        var signature_format   = ['png','jpeg','jpg'];
        $("form[name='save-office-form']").validate({
            ignore: "[contenteditable='true'].fr-element.fr-view",
            rules: {
                week_commencing_date:{required: true},
                assigned_to:{required: true},
                manager_signature:{required: true,extension: signature_format.join('|')},
            },
            messages: {
                manager_signature:{
                    required:"Please upload signature",
                    extension:"Only png,jpg format is allowed."
                }
            },
        });
    },

    UpdateOfficeData:function(){
        var signature_format   = ['png','jpeg','jpg'];
        $("form[name='update-office-form']").validate({
            ignore: "[contenteditable='true'].fr-element.fr-view",
            rules: {
                assigned_to:{required: true},
                manager_signature:{extension: signature_format.join('|')},
            },
            messages: {
                manager_signature:{
                    extension:"Only png,jpg format is allowed."
                }
            },
        });
    },

    OfficeTimeSheetWeekendDatatable:function(){
        let table       = "timesheet_office_weekend_list_table";
        table           = "#"+table;
        let columns     = [{"mData": "s_no"},{"mData": "week_commencing"},{"mData": "status"},{"mData": "action"}];
        var count       = $(table).data('count');
        if (count > 0) {
            if($(table).find('.filters').length == 0){
                $(table + ' thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo(table+' thead');
                $('.filters').find('th:eq(0),th:eq(2),th:eq(3)').empty();
            }
        }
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
                    .columns([1])
                    .eq(0)
                    .each(function (colIdx) {
                        var cell = $(table).find('.filters th').eq(
                            $(api.column(colIdx).header()).index()
                        );
                        var title       = $(cell).text();
                        $(cell).html('<input type="text" id="timesheet_office_weekend_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');
                        $(table).find(
                            '#timesheet_office_weekend_'+colIdx,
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
                        TimesheetUpload.WeekCalendar();
                    });
                },
            });

        $(table).tooltip({
            selector: '[data-toggle=tooltip]'
        });
    },

    WeekCalendar:function(){
        var datepicker = flatpickr('#timesheet_office_weekend_1', {
            defaultDate: null,
            dateFormat: 'd-m-Y',
            weekNumbers: true,
            onValueUpdate: function(selectedDates, dateStr, instance) {
                var selectedDate = selectedDates[0];
                var weekStart = new Date(selectedDate.getTime());
                weekStart.setDate(selectedDate.getDate() - selectedDate.getDay() + 1);
                var weekEnd = new Date(selectedDate.getTime());
                weekEnd.setDate(selectedDate.getDate() - selectedDate.getDay() + 7);
                var startDate = weekStart.getDate() + '-' + (weekStart.getMonth() + 1) + '-' + weekStart.getFullYear();
                var endDate = weekEnd.getDate() + '-' + (weekEnd.getMonth() + 1) + '-' + weekEnd.getFullYear();
                instance.setDate([weekStart, weekEnd], false, 'd-m-Y');
                instance.close();
                instance.element.value = startDate + ', ' + endDate;
            }
        });
    },

    GrandTotalHours:function(){
        var total_hour              = 0;
        var sum_unpaid_hour         = 0;
        var sum_hour_code_hour      = 0;
        var next_row_sum            = 0;
        $("#week_commencing_datatable tr:not(:last)").each(function(index, value) {
            var row      = $(this);
            var first_td = row.find('td:nth-child(1)').text();
            if (first_td !== '' && typeof first_td !== 'undefined') {
                var hour = parseFloat(row.find('td:nth-child(10) span').text());
                if (!isNaN(hour)) {
                    total_hour += hour;
                }
                var unpaid_hours = parseFloat(row.find('td:nth-child(9) input').val());
                if (!isNaN(unpaid_hours)) {
                    sum_unpaid_hour += unpaid_hours;
                }
                var hour_to_code = parseFloat(row.find('td:nth-child(8) input').val());
                if (!isNaN(hour_to_code)) {
                    sum_hour_code_hour += hour_to_code;
                }
                var al_code  = row.find('td:nth-child(8) .hours_to_code .al_code .code_input input').val();
                var sl_code  = row.find('td:nth-child(8) .hours_to_code .sl_code .code_input input').val();
                if((al_code !='' && typeof al_code !== 'undefined')){
                    sum_hour_code_hour  = parseFloat(sum_hour_code_hour) + parseFloat(al_code);
                }
                if((sl_code !='' && typeof sl_code !== 'undefined')){
                    sum_hour_code_hour = parseFloat(sum_hour_code_hour) + parseFloat(sl_code);
                }
            }
        });

        $("#week_commencing_datatable tr:last").find('td:nth-child(9)').text(total_hour);
        if(sum_unpaid_hour > 0){
            $("#week_commencing_datatable tr:last").find('td:nth-child(8)').text(sum_unpaid_hour);
        }
        if(sum_hour_code_hour > 0){
            var next_row_sum   = TimesheetUpload.nextRowCalculation();
            sum_hour_code_hour = parseFloat(next_row_sum) + parseFloat(sum_hour_code_hour);
            $("#week_commencing_datatable tr:last").find('td:nth-child(7)').text(sum_hour_code_hour);
        }
    },
    nextRowCalculation:function(){
        var next_row_sum = 0;
        $('#week_commencing_datatable tr').each(function() {
            var text = $(this).find('td:nth-child(1)').text();
            if (text == '') {
                var next_row_hour_to_code = $(this).find('td:nth-child(8) input').val();
                if((next_row_hour_to_code !='' && typeof next_row_hour_to_code !== 'undefined')){
                    next_row_sum   +=  parseFloat(next_row_hour_to_code);
                }
            }
        });
        return next_row_sum;
    },

    EditTimesheetOffice:function(){
        var edit = $(document).find('.office-edit').length;
        if(edit > 0){
            $('.start_time').clockTimePicker();
            $('.finish_time').clockTimePicker();
            $('#manager_signature').dropify({
                messages: {
                    'default': 'Upload Signature',
                    'remove':  'Remove',
                },
            });
        }
    }
};

// function calculateTotalHours(row) {
//     const rlHours = parseFloat(row.querySelector('.rl_hours').value) || 0;
//     const slHours = parseFloat(row.querySelector('.sl_hours').value) || 0;
//     const alHours = parseFloat(row.querySelector('.al_hours').value) || 0;
//     const unpaidHours = parseFloat(row.querySelector('.unpaid_hours').value) || 0;
//     const totalHours = rlHours + slHours + alHours + unpaidHours;
//     row.querySelector('.total_hours').value = totalHours.toFixed(0);
// }

// function calculateTotalHours(row) {
//   const rlHours = parseFloat(row.querySelector('.rl_hours')?.value) || 0;
//   const slHours = parseFloat(row.querySelector('.sl_hours')?.value) || 0;
//   const alHours = parseFloat(row.querySelector('.al_hours')?.value) || 0;
//   const unpaidHours = parseFloat(row.querySelector('.unpaid_hours')?.value) || 0;

//   // Get break time input values
//   const breakStart = row.querySelector('[name*="[break_start_time]"]')?.value;
//   const breakEnd = row.querySelector('[name*="[break_end_time]"]')?.value;
//   let breakHours = 0;

//   if (breakStart && breakEnd) {
//     const [startHour, startMin] = breakStart.split(':').map(Number);
//     const [endHour, endMin] = breakEnd.split(':').map(Number);

//     const startTotalMinutes = startHour * 60 + startMin;
//     const endTotalMinutes = endHour * 60 + endMin;

//     if (endTotalMinutes > startTotalMinutes) {
//       const breakMinutes = endTotalMinutes - startTotalMinutes;
//       breakHours = breakMinutes / 60;
//     }
//   }

//   const total = rlHours - slHours - alHours - unpaidHours - breakHours;

//   row.querySelector('.total_hours').value = total > 0 ? total.toFixed(2) : '0.00';
// }

// document.addEventListener('input', function (e) {
//   const row = e.target.closest('tr.project-row');
//   if (!row) return;

//   if (
//     e.target.classList.contains('rl_hours') ||
//     e.target.classList.contains('sl_hours') ||
//     e.target.classList.contains('al_hours') ||
//     e.target.classList.contains('unpaid_hours') ||
//     e.target.name.includes('break_start_time') ||
//     e.target.name.includes('break_end_time')
//   ) {
//     calculateTotalHours(row);
//   }
// });

// document.addEventListener('input', function (e) {
//     if ( e.target.classList.contains('rl_hours') ||
//     e.target.classList.contains('sl_hours') ||
//     e.target.classList.contains('al_hours') ||
//     e.target.classList.contains('unpaid_hours')) {
//         const row = e.target.closest('tr');
//         calculateTotalHours(row);
//     }
// });

// document.addEventListener('DOMContentLoaded', function () {
//   const addRowBtn = document.getElementById('add-row');
//   if (!addRowBtn) return;

//   addRowBtn.addEventListener('click', function () {
//     const tableBody = document.querySelector('#project-daily-summary tbody');
//     const rowCount = tableBody.children.length;

//     let optionsHtml = '<option value="">Select Area</option>';
//     projectCodes.forEach(code => {
//       optionsHtml += `<option value="${code.project_id}">${code.code}</option>`;
//     });

//     let optionsHtml1 = '<option value="">Select</option>';
//     projectRegion.forEach(code => {
//       optionsHtml1 += `<option value="${code.id}">${code.name}</option>`;
//     });

//     const newRow = `
//       <tr class="project-row">
//         <td><input name="summary[${rowCount}][rl_hours]" class="form-control rl_hours" type="number" placeholder="TYPE.." /></td>
//         <td>
//           <select name="summary[${rowCount}][project_code]" class="form-control select2">
//             ${optionsHtml}
//           </select>
//         </td>
//         <td><input name="summary[${rowCount}][job_number]" class="form-control job_number" type="number" placeholder="TYPE.." /></td>
//         <td><input name="summary[${rowCount}][sl_hours]" class="form-control sl_hours" type="number" placeholder="TYPE.." /></td>
//         <td><input name="summary[${rowCount}][al_hours]" class="form-control al_hours" type="number" placeholder="TYPE.." /></td>
//         <td><input name="summary[${rowCount}][unpaid_hours]" class="form-control unpaid_hours" type="number" placeholder="TYPE.." /></td>
//         <td><input name="summary[${rowCount}][start_time]" class="form-control" type="time" /></td>
//         <td><input name="summary[${rowCount}][end_time]" class="form-control" type="time" readonly /></td>
//         <td><input name="summary[${rowCount}][break_start_time]" class="form-control" type="time" /></td>
//         <td><input name="summary[${rowCount}][break_end_time]" class="form-control" type="time" /></td>
//         <td>
//           <select name="summary[${rowCount}][project_region_id]" class="form-control select2">
//             ${optionsHtml1}
//           </select>
//         </td>
//         <td><input name="summary[${rowCount}][total_hours]" class="form-control total_hours" readonly /></td>
//         <td><button type="button" class="btn btn-danger remove-row">Remove</button></td>
//       </tr>`;

//     tableBody.insertAdjacentHTML('beforeend', newRow);
//     $(tableBody).find('tr:last-child .select2').select2({
//       placeholder: 'Select',
//       width: '100%'
//     });
//     attachTimeListeners(rowCount);
//   });
//   document.addEventListener('click', function (e) {
//     if (e.target.classList.contains('remove-row')) {
//       const row = e.target.closest('tr');
//       const tableBody = document.querySelector('#project-daily-summary tbody');
//       if (tableBody.children.length > 1) {
//         row.remove();
//       } else {
//         alert('At least one row must remain.');
//       }
//     }
//   });
//   attachTimeListeners(0);
// });

// function attachTimeListeners(index) {
//   const startInput = document.querySelector(`input[name="summary[${index}][start_time]"]`);
//   const rlInput = document.querySelector(`input[name="summary[${index}][rl_hours]"]`);
//   const endInput = document.querySelector(`input[name="summary[${index}][end_time]"]`);
//   if (startInput && rlInput && endInput) {
//     startInput.addEventListener('change', () => calculateEndTime(index));
//     rlInput.addEventListener('input', () => {
//       startInput.value = '';
//       endInput.value = '';
//     });
//   }
// }

// function calculateEndTime(index) {
//   const rlInput = document.querySelector(`input[name="summary[${index}][rl_hours]"]`);
//   const startInput = document.querySelector(`input[name="summary[${index}][start_time]"]`);
//   const endInput = document.querySelector(`input[name="summary[${index}][end_time]"]`);

//   const rl_hours = parseFloat(rlInput?.value);
//   const start_time = startInput?.value;

//   if (!isNaN(rl_hours) && start_time) {
//     const [hours, minutes] = start_time.split(':').map(Number);
//     let totalMinutes = hours * 60 + minutes + rl_hours * 60;
//     let endHours = Math.floor(totalMinutes / 60) % 24;
//     let endMinutes = totalMinutes % 60;

//     let formattedEnd = `${endHours.toString().padStart(2, '0')}:${endMinutes.toString().padStart(2, '0')}`;
//     if (endInput) endInput.value = formattedEnd;
//   }
// }

function calculateTotalHours(row) {
    const rlHours = parseFloat(row.querySelector('.rl_hours')?.value) || 0;
    const slHours = parseFloat(row.querySelector('.sl_hours')?.value) || 0;
    const alHours = parseFloat(row.querySelector('.al_hours')?.value) || 0;
    const unpaidHours = parseFloat(row.querySelector('.unpaid_hours')?.value) || 0;

    const breakStart = row.querySelector('[name*="[break_start_time]"]')?.value;
    const breakEnd = row.querySelector('[name*="[break_end_time]"]')?.value;
    let breakHours = 0;

    if (breakStart && breakEnd) {
      const [startHour, startMin] = breakStart.split(':').map(Number);
      const [endHour, endMin] = breakEnd.split(':').map(Number);

      const startTotalMinutes = startHour * 60 + startMin;
      const endTotalMinutes = endHour * 60 + endMin;

      if (endTotalMinutes > startTotalMinutes) {
        const breakMinutes = endTotalMinutes - startTotalMinutes;
        breakHours = breakMinutes / 60;
      }
    }

    const total = rlHours - slHours - alHours - unpaidHours - breakHours;
    row.querySelector('.total_hours').value = total > 0 ? total.toFixed(2) : '0.00';
  }

  document.addEventListener('input', function (e) {
    const row = e.target.closest('tr.project-row');
    if (!row) return;

    if (
      e.target.classList.contains('rl_hours') ||
      e.target.classList.contains('sl_hours') ||
      e.target.classList.contains('al_hours') ||
      e.target.classList.contains('unpaid_hours') ||
      e.target.name.includes('break_start_time') ||
      e.target.name.includes('break_end_time')
    ) {
      calculateTotalHours(row);
    }
  });

  document.addEventListener('DOMContentLoaded', function () {
    const addRowBtn = document.getElementById('add-row');
    if (!addRowBtn) return;

    addRowBtn.addEventListener('click', function () {
      const tableBody = document.querySelector('#project-daily-summary tbody');
      const rowCount = tableBody.children.length;

      let optionsHtml = '<option value="">Select Area</option>';
      projectCodes.forEach(code => {
        optionsHtml += `<option value="${code.project_id}">${code.code}</option>`;
      });

      let optionsHtml1 = '<option value="">Select</option>';
      projectRegion.forEach(code => {
        optionsHtml1 += `<option value="${code.id}">${code.name}</option>`;
      });

      const newRow = `
        <tr class="project-row">
          <td><input name="summary[${rowCount}][rl_hours]" step="0.01" class="form-control width-auto rl_hours" type="number" placeholder="TYPE.." /></td>
          <td>
            <select name="summary[${rowCount}][project_code]" class="form-control select2 clone-project-code" disabled>
              ${optionsHtml}
            </select>
          </td>
          <td><input name="summary[${rowCount}][job_number]" step="0.01" style="width: 50px; padding: 6px 7px;" class="form-control width-auto job_number" type="number" placeholder="TYPE.." /></td>
          <td><input name="summary[${rowCount}][sl_hours]" step="0.01" class="form-control width-auto sl_hours" type="number" placeholder="TYPE.." /></td>
          <td><input name="summary[${rowCount}][al_hours]" step="0.01" class="form-control width-auto al_hours" type="number" placeholder="TYPE.." /></td>
          <td><input name="summary[${rowCount}][unpaid_hours]" step="0.01" class="form-control width-auto unpaid_hours" type="number" placeholder="TYPE.." /></td>
          <td><input name="summary[${rowCount}][start_time]" class="form-control width-auto" type="time" /></td>
          <td><input name="summary[${rowCount}][end_time]" class="form-control width-auto" type="time" readonly /></td>
          <td><input name="summary[${rowCount}][break_start_time]" class="form-control width-auto" type="time" /></td>
          <td><input name="summary[${rowCount}][break_end_time]" class="form-control width-auto" type="time" /></td>
          <td>
            <select name="summary[${rowCount}][project_region_id]" class="form-control select2">
              ${optionsHtml1}
            </select>
          </td>
          <td><input name="summary[${rowCount}][total_hours]" class="form-control width-auto total_hours" readonly /></td>
          <td><button type="button" class="btn btn-danger remove-row">Remove</button></td>
        </tr>`;

      tableBody.insertAdjacentHTML('beforeend', newRow);

      // Initialize Select2
      $(tableBody).find('tr:last-child .select2').select2({
        placeholder: 'Select',
        width: '100%'
      });

      // Set cloned project_code from first
      const firstSelect = document.querySelector('select[name="summary[0][project_code]"]');
      const clonedSelect = tableBody.querySelector(`tr:last-child select[name="summary[${rowCount}][project_code]"]`);
      if (firstSelect && clonedSelect) {
        clonedSelect.value = firstSelect.value;
        $(clonedSelect).val(firstSelect.value).trigger('change');
      }

      attachTimeListeners(rowCount);
    });

    // Handle Remove
    document.addEventListener('click', function (e) {
      if (e.target.classList.contains('remove-row')) {
        const row = e.target.closest('tr');
        const tableBody = document.querySelector('#project-daily-summary tbody');
        if (tableBody.children.length > 1) {
          row.remove();
        } else {
          alert('At least one row must remain.');
        }
      }
    });

    // Sync cloned project_code when first one is changed
    document.addEventListener('change', function (e) {
      if (e.target.name === 'summary[0][project_code]') {
        const selectedValue = e.target.value;

        document.querySelectorAll('.clone-project-code').forEach(select => {
          select.value = selectedValue;
          $(select).val(selectedValue).trigger('change');
        });
      }
    });

    // Prevent user from opening cloned dropdowns
    document.addEventListener('mousedown', function (e) {
      if (e.target.classList.contains('clone-project-code')) {
        e.preventDefault();
      }
    });

    attachTimeListeners(0);
  });

  function attachTimeListeners(index) {
    const startInput = document.querySelector(`input[name="summary[${index}][start_time]"]`);
    const rlInput = document.querySelector(`input[name="summary[${index}][rl_hours]"]`);
    const endInput = document.querySelector(`input[name="summary[${index}][end_time]"]`);
    if (startInput && rlInput && endInput) {
      startInput.addEventListener('change', () => calculateEndTime(index));
      rlInput.addEventListener('input', () => {
        startInput.value = '';
        endInput.value = '';
      });
    }
  }

  function calculateEndTime(index) {
    const rlInput = document.querySelector(`input[name="summary[${index}][rl_hours]"]`);
    const startInput = document.querySelector(`input[name="summary[${index}][start_time]"]`);
    const endInput = document.querySelector(`input[name="summary[${index}][end_time]"]`);

    const rl_hours = parseFloat(rlInput?.value);
    const start_time = startInput?.value;

    if (!isNaN(rl_hours) && start_time) {
      const [hours, minutes] = start_time.split(':').map(Number);
      let totalMinutes = hours * 60 + minutes + rl_hours * 60;
      let endHours = Math.floor(totalMinutes / 60) % 24;
      let endMinutes = totalMinutes % 60;

      let formattedEnd = `${endHours.toString().padStart(2, '0')}:${endMinutes.toString().padStart(2, '0')}`;
      if (endInput) endInput.value = formattedEnd;
    }
}

$(document).ready(function() {
    $('select[name="summary[0][project_code]"]').on('change', function() {
        var selectedValue = $(this).val();
        $('select.clone-project-code').each(function(index) {
            $(this).val(selectedValue).trigger('change');
        });
    });
});

$(document).ready(function () {
    $('#toggle-extra-data').on('click', function () {
        const extraData = $('.extra-data');
        extraData.toggle();
        if (extraData.is(':visible')) {
            $(this).text('Hide Details');
        } else {
            $(this).text('Show Details');
        }
    });
    $('.extra-data').hide();
});

$(document).ready(function () {
    $('#export_csv_button').on('click', function () {
        exportTableToCSV('timesheet.csv');
    });
});

function exportTableToCSV(filename) {
    var csv = [];
    var rows = document.querySelectorAll("#invoice_listing_data tr");

    rows.forEach(function (row) {
        var rowData = [];
        row.querySelectorAll("th, td").forEach(function (cell) {
            let text = cell.innerText.replace(/(\r\n|\n|\r)/gm, '').trim();
            rowData.push('"' + text + '"');
        });
        csv.push(rowData.join(","));
    });

    // Trigger download
    var csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
    var downloadLink = document.createElement("a");
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = "none";
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}
