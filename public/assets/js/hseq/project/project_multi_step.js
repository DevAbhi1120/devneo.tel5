
// hseq
export const ProjectMultiStep = {

    InitiationStepForm: function() {
            var flag                      = true;
            var form                      = $(".add-project").show();
            var step_mode                 = $("#step_mode").val();
            var pricing_schedule_format   = ['csv','xlsx','xls'];
            $.validator.addMethod('require-one', function(value, element, options) {
            var checkboxes = $(document).find('input[name="' + options + '"]');
                if(checkboxes.filter(':checked').length >= 1){
                    return true
                }else{
                    return false;
                }
            }, 'Please select one checkbox.');
            jQuery.validator.addMethod("phone", function(value, element) {
                value = value.replace(/^0|^(61)|^ /g, '');
                return this.optional(element) || /^([0-9]{9})$/.test(value);
            }, "Please enter a valid phone number");
            $(".add-project").steps({
                onInit: function(event, currentIndex) {
                    if(currentIndex == 0){
                        $('#project_description').wysihtml5();
                        $('#project_address').wysihtml5();
                    }
                    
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

                finish: "Submit"

            }

            , onStepChanging: function (event, currentIndex, newIndex) {
                if( currentIndex > newIndex){
                    return true;
                }
                if((currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form.validate().settings.ignore = ":disabled,:hidden", form.valid())){
                    ProjectMultiStep.SaveProject(currentIndex,form,flag);
                    return flag;
                }
                //return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form.validate().settings.ignore = ":disabled,:hidden", form.valid()) && (InsertProfile(currentIndex,form)) 
            }
            , onFinishing: function (event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid()
            }
            , onFinished: function (event, currentIndex) {
                ProjectMultiStep.SaveProject(currentIndex,form,flag);
            },
            saveState: true
        }), $(".add-project").validate({

        ignore: "[contenteditable='true'].fr-element.fr-view"
        ,rules: {
                contractor: {
                    'require-one': 'contractor'
                },
                contract_number:{
                    required: true,
                    //phone:true
                },
                commencement_date:{
                    required: true
                },
                completion_date:{
                    required: true
                },
                contract_type_other: {
                    required: {
                        depends: function(element) {
                            return ($("#contract_type").val() == 8);
                        }
                    }
                },
                payment_term:{
                    required: true
                },
                payment_term_other: {

                    required: {

                        depends: function(element) {

                            return ($("#payment_term").val() == "other");

                        }

                    }

                },

                claims_certification_period:{

                    required: true

                },

                claims_certification_period_other: {

                    required: {

                        depends: function(element) {

                            return ($("#claims_certification_period").val() == "other");

                        }

                    }

                },

                bank_guarantee_required:{

                    'require-one': 'bank_guarantee_required'

                },

                custom_practical_completion: {

                    required: {

                        depends: function(element) {

                            return ($("#practical_completion").val() == "custom");

                        }

                    }

                },

                custom_final_completion: {

                    required: {

                        depends: function(element) {

                            return ($("#final_completion").val() == "custom");

                        }

                    }

                },

                practical_completion_amount:{

                    required: function(element){

                        return $("#practical_completion").val()!="";

                    }

                },

                final_completion_amount:{

                    required: function(element){

                        return $("#final_completion").val()!="";

                    }

                },

                cash_retentions_required:{

                    'require-one': 'cash_retentions_required'

                },

                custom_cash_practical_completion: {

                    required: {

                        depends: function(element) {

                            return ($("#cash_practical_completion").val() == "custom");

                        }

                    }

                },

                custom_cash_final_completion: {

                    required: {

                        depends: function(element) {

                            return ($("#cash_final_completion").val() == "custom");

                        }

                    }

                },

                cash_practical_completion_amount:{

                    required: function(element){

                        return $("#cash_practical_completion").val()!="";

                    }

                },

                cash_final_completion_amount:{

                    required: function(element){

                        return $("#cash_final_completion").val()!="";

                    }

                },
                

                pricing_schedule:{

                    required: {
                        // required: function(element){
                        //     return $("#pricing_schedule").val()!="";
                        // },
                        depends: function(element) {

                           // $("#pricing_schedule-error1").empty().hide();
                            
                            if($("#pricing_schedule_count").val() > 0){

                                return false;

                            }else{

                                return true;

                            }
                            

                        }

                    },

                    extension: pricing_schedule_format.join('|')

                }

            }

            ,messages: {

                contractor: {

                    'require-one': 'Please select one contractor.'

                },

                contract_number:{

                    required:"This field is required",

                    //phone:"Please enter a valid phone number"

                },

                payment_term_other:{

                    required:"This field is required",

                },

                contract_type_other:{

                    required:"This field is required",

                },

                bank_guarantee_required:{

                    'require-one': 'Please select either Yes or No to proceed with this action'

                },

                cash_retentions_required:{

                    'require-one': 'Please select either Yes or No to proceed with this action'

                },

                pricing_schedule:{

                    extension:"Only csv, xlsx, xls file formats are allowed."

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

        $(document).ready(function () {
            let form_id = 'labour-add1';
            let $form = $("#" + form_id);
            
            if ($form.length) { // Check if the form exists in the DOM
                let autocomplete_route = $form.find('.findLabour').data('route');
                ProjectMultiStep.AutoCompleteLabour(autocomplete_route, 'add');
            }
        });


 $('#pricing_schedule').dropify({
        messages: {
            'default': 'Drag and drop an import pricing schedule here or click to browse and add from your local computer',
            'remove': 'Remove',
        }
    }).on('change', function(event) {
        const file = event.target.files[0];

        if (file) {
            const allowedExtensions = ['csv', 'xlsx', 'xls'];
            const fileExtension = file.name.split('.').pop().toLowerCase();

            if (!allowedExtensions.includes(fileExtension)) {
                //alert('Please upload a file with one of the following formats: .csv, .xls, .xlsx');
                return;
            }

            if (fileExtension === 'csv') {
                // Handle CSV file
                handleCSVFile(file);
            } else if (fileExtension === 'xls' || fileExtension === 'xlsx') {
                // Handle XLS/XLSX file and convert to CSV
                handleExcelFile(file);
            }
        }
    });

    // Handle CSV File
    function handleCSVFile(file) {
        const allowedHeaders = ['Item', 'Description', 'Unit', 'Quantity', 'Unit Rate', 'Amount', 'Code'];
        const fileReader = new FileReader();

        fileReader.onload = function(e) {
            const content = e.target.result;

            // Split by lines and filter empty lines
            const lines = content.split(/\r\n|\n/).filter(line => line.trim() !== '');
            if (lines.length === 0) {
                alert('The CSV file is empty.');
                return;
            }

            // Extract headers and validate
            const headers = lines[0].split(',').map(header => header.trim().toLowerCase());

            // Validate headers
            const isValid = allowedHeaders.every(header => headers.includes(header.toLowerCase()));
            if (!isValid) {
                showError('Please upload the file in the required format.');
            } else {
                hideError();
            }
        };

        fileReader.onerror = function() {
            alert('Error reading the CSV file. Please try again.');
        };

        fileReader.readAsText(file);
    }

    // Handle XLS/XLSX File (Convert to CSV and Process)
    function handleExcelFile(file) {
        const reader = new FileReader();
        
        reader.onload = function(event) {
            const data = event.target.result;

            // Use SheetJS to read the XLS/XLSX data
            const workbook = XLSX.read(data, { type: 'binary' });

            // Get the first sheet
            const sheetName = workbook.SheetNames[0];
            const sheet = workbook.Sheets[sheetName];

            // Convert to CSV
            const csv = XLSX.utils.sheet_to_csv(sheet);

            // Process the CSV data
            handleCSVContent(csv);
        };

        reader.onerror = function() {
            alert('Error reading the file. Please try again.');
        };

        reader.readAsBinaryString(file);
    }

    // Process CSV Content (for both native CSV and converted XLS/XLSX)
    function handleCSVContent(content) {
        const allowedHeaders = ['Item', 'Description', 'Unit', 'Quantity', 'Unit Rate', 'Amount', 'Code'];

        // Split by lines and filter empty lines
        const lines = content.split(/\r\n|\n/).filter(line => line.trim() !== '');
        if (lines.length === 0) {
            alert('The file is empty.');
            return;
        }

        // Extract headers and validate
        const headers = lines[0].split(',').map(header => header.trim().toLowerCase());

        // Validate headers
        const isValid = allowedHeaders.every(header => headers.includes(header.toLowerCase()));
        if (!isValid) {
            showError('Please upload the file in the required format.');
        } else {
            hideError();
        }
    }

    // Show error message
    function showError(message) {
        //$("#pricing_schedule-error").empty().hide();

        $("#pricing_schedule-error").empty().show().append('<p>' + message + '</p>');
        $('a[href="#next"]').parent().css({
            'pointer-events': 'none',
            'cursor': 'not-allowed',
            'opacity': '0.5'
        });
        $('#pricing_schedule-error').css('visibility', 'visible');
    }

    // Hide error message
    function hideError() {
        $('a[href="#next"]').parent().css({
            'pointer-events': '',
            'cursor': '',
            'opacity': ''
        });
        $('#pricing_schedule-error').css('visibility', 'hidden');
    }




        $(document ).delegate( "input[name='contractor']", "click", function() {

            if($(this).attr('id') == 'md_checkbox_4'){

                $("#md_checkbox_3").prop('checked',false);

            }else if($(this).attr('id') == 'md_checkbox_3'){

                $("#md_checkbox_4").prop('checked',false);

            }

        });

    

        $(document ).delegate( "input[name='bank_guarantee_required']", "click", function() {

            if($(this).attr('id') == 'yes'){

                $("#no").prop('checked',false);

            }else if($(this).attr('id') == 'no'){

                $("#yes").prop('checked',false);

            }

        });



        $(document ).delegate( "input[name='cash_retentions_required']", "click", function() {

            if($(this).attr('id') == 'cash_yes'){

                $("#cash_no").prop('checked',false);

            }else if($(this).attr('id') == 'cash_no'){

                $("#cash_yes").prop('checked',false);

            }

        });



        $(document ).delegate( "input[name='is_docket_required']", "click", function() {

            if($(this).attr('id') == 'docket_yes'){

                $("#docket_no").prop('checked',false);

            }else if($(this).attr('id') == 'docket_no'){

                $("#docket_yes").prop('checked',false);

            }else if($(this).attr('id') == 'edit_docket_yes'){

                $("#edit_docket_no").prop('checked',false);

            }else if($(this).attr('id') == 'edit_docket_no'){

                $("#edit_docket_yes").prop('checked',false);

            }

        });

    

        /**

         * "If a payment term select other value then, a new text field will be displayed."

        */

          $("#payment_term").on( "change", function() {

            let term = $(this).val();

            if(term == 'other'){

                $("#payment_term_other").parent().removeClass('d-none').addClass('d-block');

            }else{

                $("#payment_term_other").parent().removeClass('d-block').addClass('d-none');

            }

          });
          
        //   $("#assign_profit_margin").on( "keyup", function() {
        //       let that = $(this);
        //       let contractValue = that.parents('.wizard-content').find('#contract_value').val();
        //       let budgetValue = that.parents('.wizard-content').find('#assign_profit_margin_value').val();
        //       let profitValue = contractValue * budgetValue;
        //       let profitValueData = that.parents('.wizard-content').find('#profit_value').val();
        //       console.log(profitValue);
        //   });
        
        $("#assign_profit_margin").on("keyup", function() {
            let that = $(this);
            let contractValue = that.parents('.wizard-content').find('#contract_value_gst').val();
            let budgetValue = that.parents('.wizard-content').find('#assign_profit_margin_value').val();
            let profitValue = contractValue - budgetValue;
            that.parents('.wizard-content').find('#profit_value').val(profitValue.toFixed(2));
        });
        

        // $("#assign_profit_margin").on("keyup", function () {
        //     updateProfitValue();
        // });
        // $("#contract_value").on("keyup change", function () {
        //     updateProfitValue();
        // });

        // function updateProfitValue() {
        //     let contractValue = parseFloat($('#contract_value_gst').val()) || 0;
        //     let budgetValue = parseFloat($('#assign_profit_margin_value').val()) || 0;
        //     let profitValue = contractValue - budgetValue;
        //     $('#profit_value').val(profitValue.toFixed(2));
        // }
        
        // $('#insurance_percentage').on('input',function(e){
        //     let that = $(this);
        //     let insurancePercentage = that.val();
        //     let budgetValue = that.parents('.wizard-content').find('#assign_profit_margin_value').val();
        //     let insuranceValue = budgetValue - (budgetValue*100/(100+insurancePercentage));
        //     that.parents('.wizard-content').find('#insurance_percentage_value').val(insuranceValue);
        // });
        
        $('#insurance_percentage').on('input', function (e) {
            let that = $(this);
            let insurancePercentage = parseFloat(that.val());
            let budgetValue = parseFloat(that.parents('.wizard-content').find('#assign_profit_margin_value').val());
            if (isNaN(insurancePercentage) || isNaN(budgetValue)) {
                return;
            }
            let insuranceValue = budgetValue - (budgetValue * 100 / (100 + insurancePercentage));
            insuranceValue = insuranceValue.toFixed(2);
            that.parents('.wizard-content').find('#insurance_percentage_value').val(insuranceValue);
        });

        $('#contract_value').on('input keyup', function(e) {
            let budgetValue = $('#assign_profit_margin_value').val();
            let insurancePercentage = $('#insurance_percentage').val();
            budgetValue = parseFloat(budgetValue) || 0;
            insurancePercentage = parseFloat(insurancePercentage) || 0;
            let insuranceValue = budgetValue - (budgetValue * 100 / (100 + insurancePercentage));
            insuranceValue = insuranceValue.toFixed(2);
            if(insurancePercentage){
                $(this).parents('.wizard-content').find('#insurance_percentage_value').val(insuranceValue);
            }
        });
        


        $("#claims_certification_period").on( "change", function() {

            let term = $(this).val();

            if(term == 'other'){

                $("#claims_certification_period_other").parent().removeClass('d-none').addClass('d-block');

            }else{

                $("#claims_certification_period_other").parent().removeClass('d-block').addClass('d-none');

            }

        });



        $("#contract_type").on( "change", function() {

            let term = $(this).val();

            if(term == 24){

                $("#contract_type_other").parent().removeClass('d-none').addClass('d-block');

            }else{

                $("#contract_type_other").parent().removeClass('d-block').addClass('d-none');

            }

        });


            document.addEventListener('DOMContentLoaded', function() {
                    var lumpSumCheckbox = document.getElementById('lump_sum');
                    var scheduleOfRateCheckbox = document.getElementById('schedule_of_rate');

                    if (lumpSumCheckbox) {
                        lumpSumCheckbox.addEventListener('change', function() {
                            if (this.checked) {
                                scheduleOfRateCheckbox.checked = false;
                            }
                        });
                    }

                    if (scheduleOfRateCheckbox) {
                        scheduleOfRateCheckbox.addEventListener('change', function() {
                            if (this.checked) {
                                lumpSumCheckbox.checked = false;
                            }
                        });
                    }

                    var plantDocketYesCheckbox = document.getElementById('plant_docket_yes');
                    var plantDocketNoCheckbox = document.getElementById('plant_docket_no');

                    if (plantDocketYesCheckbox) {
                        plantDocketYesCheckbox.addEventListener('change', function() {
                            if (this.checked) {
                                plantDocketNoCheckbox.checked = false;
                            }
                        });
                    }

                    if (plantDocketNoCheckbox) {
                        plantDocketNoCheckbox.addEventListener('change', function() {
                            if (this.checked) {
                                plantDocketYesCheckbox.checked = false;
                            }
                        });
                    }
            });


           /**

           * Bank guarantee required section

           */

          $("#practical_completion").on( "change", function() {

             let val     = $(this).val();

             let action  = $(this).data('action');

             let type    = 'practical_completion';

             if(val == 'custom'){

                $("#practical_completion_amount").val('');

                $(this).parent().parent().next('.custom_practical_completion').removeClass('d-none').addClass('d-block');

             }else{

                $(this).parent().parent().next('.custom_practical_completion').removeClass('d-block').addClass('d-none');

                ProjectMultiStep.CalculatorCompletionAmount(val,action,type);

             }

          });

    

          $("#final_completion").on( "change", function() {

             let val     = $(this).val();

             let action  = $(this).data('action');

             let type    = 'final_completion';

             if(val == 'custom'){

                $("#final_completion_amount").val('');

                $(this).parent().parent().next('.custom_final_completion').removeClass('d-none').addClass('d-block');

             }else{

                $(this).parent().parent().next('.custom_final_completion').removeClass('d-block').addClass('d-none');

                ProjectMultiStep.CalculatorCompletionAmount(val,action,type);

             }

          });

    

          $('#custom_practical_completion').on('input',function(e){

             let val     = $(this).val();

             if($("#practical_completion").val() == 'custom'){

                let action  = $("#practical_completion").data('action');

                let type    = 'practical_completion';

                ProjectMultiStep.CalculatorCompletionAmount(val,action,type);

             }

          });

    

          $('#custom_final_completion').on('input',function(e){

             let val     = $(this).val();

             if($("#final_completion").val() == 'custom'){

                let action  = $("#final_completion").data('action');

                let type    = 'final_completion';

                ProjectMultiStep.CalculatorCompletionAmount(val,action,type);

             }

          });

          $("#cash_practical_completion").on( "change", function() {
             let val     = $(this).val();
             let action  = $(this).data('action');
             let type    = 'cash_practical_completion';
             if(val == 'custom'){
                $("#cash_practical_completion_amount").val('');
                $(this).parent().parent().next('.custom_cash_practical_completion').removeClass('d-none').addClass('d-block');
             }else{
                $(this).parent().parent().next('.custom_cash_practical_completion').removeClass('d-block').addClass('d-none');
                ProjectMultiStep.CalculatorCompletionAmount(val,action,type);
             }
          });

          $("#cash_final_completion").on( "change", function() {

             let val     = $(this).val();

             let action  = $(this).data('action');

             let type    = 'cash_final_completion';

             if(val == 'custom'){

                $("#cash_final_completion_amount").val('');

                $(this).parent().parent().next('.custom_cash_final_completion').removeClass('d-none').addClass('d-block');

             }else{

                $(this).parent().parent().next('.custom_cash_final_completion').removeClass('d-block').addClass('d-none');

                ProjectMultiStep.CalculatorCompletionAmount(val,action,type);

             }

          });

    

          $('#custom_cash_practical_completion').on('input',function(e){

             let val     = $(this).val();

             if($("#cash_practical_completion").val() == 'custom'){

                let action  = $("#cash_practical_completion").data('action');

                let type    = 'cash_practical_completion';

                ProjectMultiStep.CalculatorCompletionAmount(val,action,type);

             }

          });

    

          $('#custom_cash_final_completion').on('input',function(e){

             let val     = $(this).val();

             if($("#cash_final_completion").val() == 'custom'){

                let action  = $("#cash_final_completion").data('action');

                let type    = 'cash_final_completion';

                ProjectMultiStep.CalculatorCompletionAmount(val,action,type);

             }

          });

        $('#contract_value').on('input keyup',function(e){
            let contract_value      = parseFloat($(this).val()) || 0;
            let contract_value_ex_gst      = parseFloat($('#contract_value_gst').val()) || 0;
            let gst_rate            = $(this).data('gstrate');
            let gst_val             = 'contract_value_gst';
            let calculator_val      = 'assign_profit_margin_value';
            let percentage = $('#assign_profit_margin').val();
            let assign_profit_margin = $(this).parents('.wizard-content').find('#assign_profit_margin').val();
            let budgetValue = $(this).parents('.wizard-content').find('#assign_profit_margin_value').val();
            let profitValue = contract_value_ex_gst - budgetValue;
            if(budgetValue){
                $(this).parents('.wizard-content').find('#profit_value').val(profitValue.toFixed(2));
            }
            if(assign_profit_margin){
                ProjectMultiStep.CalculatorPercentage(contract_value,percentage,calculator_val);
            }
            ProjectMultiStep.CalculatorGst(contract_value,gst_rate,gst_val);
        });

        $('#provisional_sum_total').on('input',function(e){

            let pst_value           = $(this).val();

            let pst_gst_rate        = $(this).data('gstrate');

            let gst_val             = 'provisional_sum_total_gst';

            ProjectMultiStep.CalculatorGst(pst_value,pst_gst_rate,gst_val);

        });

        $('#assign_profit_margin').on('input',function(e){

            let contract_value      = $("#contract_value").val();

            let calculator_val      = 'assign_profit_margin_value';

            let percentage          = $(this).val();

            ProjectMultiStep.CalculatorPercentage(contract_value,percentage,calculator_val);

        });


            // $('#insurance_percentage').on('input',function(e){

            //     let contract_value      = $("#contract_value").val();

            //     let calculator_val      = 'insurance_percentage_value';

            //     let percentage          = $(this).val();
                
            //     console.log(percentage);

            //     ProjectMultiStep.CalculatorPercentage(contract_value,percentage,calculator_val);

            // });

    },
    SaveProject:function(step,form,flag){
        flag = false;
        if(form.valid()){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                }
            });
            var form_step = parseInt(step)+1;
            ProjectMultiStep.SaveData(form_step,form,flag);
        }
    },

    SaveData:function(form_step,form,flag){
        var action      = form[0].action;
        
        var formData    = new FormData(form[0]);

        if (!formData.has('step')) {

            formData.append('step', form_step);

        }

        if(form_step == 8){

            Pace.restart();

        }

        $.ajax({

            type: "POST",

            url: action,

            // data: $(form).serialize() + '&step=' + form_step,

            data:formData,

            contentType: false, 

            processData: false, 

            dataType: "json",

            async:false,

            xhr: function() {

                var xhr = $.ajaxSettings.xhr();

                xhr.upload.addEventListener('progress', function(event) {

                    if (event.lengthComputable) {

                        var percent = (event.loaded / event.total) * 100;

                        Pace.set(Math.floor(percent)); // Use Math.floor instead of Math.round

                    }

                }, false);

                return xhr;

            },

            success: function(response) {

                if(form_step == 8){

                    Pace.stop();

                }

                if(form_step == 9){
                    let pricingSchedules = response.project.pricing_schedules;
                    if (pricingSchedules && pricingSchedules.length > 0) {
                        $('#pricing_schedule_count').val(pricingSchedules.length);
                        let tableBody = $('#project_spreadsheet tbody');
                        let assign_code = JSON.parse($('#project_spreadsheet tbody').attr('data-assign-code'));
                        tableBody.empty(); 

                        pricingSchedules.forEach(function (row) {
                            tableBody.append(`
                                <tr>
                                    <td>${row.item}</td>
                                    <td>
                                        <input type="text" class="form-control code_${row.id}" name="description[${row.id}]" id="code_${row.description}" value="${row.description}"/>
                                    </td>
                                    <td>${row.qty}</td>
                                    <td>${row.unit}</td>
                                    <td>$${row.rate}</td>
                                    <td>$${row.amount}</td>
                                    <td>
                                        <select class="form-select code-select" data-row-id="${row.id}" name="code[${row.id}]" id="code${row.id}">
                                            ${assign_code.map(code => 
                                                `<option data-code="${code.name}" data-code-name="${code.code_name}" value="${code.id}" ${row.code === code.code_name ? 'selected' : ''}>
                                                    ${code.code_name.length > 10 ? code.code_name.substring(0, 10) + '...' : code.code_name}
                                                </option>`
                                            ).join('')}
                                        </select>
                                    </td>
                                </tr>
                            `);
                        });

                    }
                }
                
                // if (form_step === 9) {
                //     localStorage.setItem('scrollPosition', window.scrollY);
                //     window.location.reload(); 
                // } else {
                //     var savedScrollPosition = localStorage.getItem('scrollPosition');
                //     if (savedScrollPosition) {
                //         window.scrollTo(0, parseInt(savedScrollPosition, 10));
                //         localStorage.removeItem('scrollPosition'); 
                //     }
                // }

                // if (form_step === 9) {
                //     // Check if the page has already reloaded
                //     if (!localStorage.getItem('hasReloaded')) {
                //         localStorage.setItem('scrollPosition', window.scrollY);
                //         localStorage.setItem('hasReloaded', 'true'); // Set the reload flag
                //         window.location.reload(); 
                //     }
                // } else {
                //     var savedScrollPosition = localStorage.getItem('scrollPosition');
                //     if (savedScrollPosition) {
                //         window.scrollTo(0, parseInt(savedScrollPosition, 10));
                //         localStorage.removeItem('scrollPosition'); 
                //         localStorage.removeItem('hasReloaded'); // Clear the reload flag
                //     }
                // }
                

                if(response.success == true){



                    if(form_step == 8){

                        //$('.dropify-clear').click();

                    }

                    if(form_step == 7){

                        // var fileUrl = response.fileUrl; 
                        //   $('#pricing_schedule').attr('data-default-file', fileUrl);


                        // $('#pricing_schedule').dropify('refresh');
                    }


                    var practical_completion_amount = $("#practical_completion_amount").val();

                    if (practical_completion_amount !== '' && typeof practical_completion_amount !== 'undefined') {

                        $("#practical_completion_amount").val(response.project.practical_completion_amount);

                    }



                    var final_completion_amount = $("#final_completion_amount").val();

                    if (final_completion_amount !== '' && typeof final_completion_amount !== 'undefined') {

                        $("#final_completion_amount").val(response.project.final_completion_amount);

                    }



                    var cash_practical_completion_amount = $("#cash_practical_completion_amount").val();

                    if (cash_practical_completion_amount !== '' && typeof cash_practical_completion_amount !== 'undefined') {

                        $("#cash_practical_completion_amount").val(response.project.cash_practical_completion_amount);

                    }

                    var cash_final_completion_amount = $("#cash_final_completion_amount").val();

                    if (cash_final_completion_amount !== '' && typeof cash_final_completion_amount !== 'undefined') {

                        $("#cash_final_completion_amount").val(response.project.cash_final_completion_amount);

                    }



                    

                    $("#project_id").val(response.project.id);

                    $("#form_step").val(response.project.step);



                    if (response.form_step !== undefined) {

                        var step_mode = $("#step_mode").val();

                        if(response.form_step == 13){

                            var message = 'Project Added Successfully';

                            if(step_mode != '' && step_mode == 'edit'){

                                var message = 'Project Updated Successfully';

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

                            ProjectMultiStep.ResponseMessage(response.message,false);

                        }

                        flag = false;

                    }

                    if (response.errorpage !== undefined) {

                        if(Array.isArray(response.message)){

                            $("#pricing_schedule-error").empty();

                            $("#pricing_schedule-error").show();

                            // $("#pricing_schedule-error").append('<h4>Please correct the following error(s) in the uploaded Excel sheet</h4>');
                            // $("#pricing_schedule-error").append('<h4>Please upload sample excel sheet downloaded file</h4>');
                            $("#pricing_schedule-error").append('<h4>Please upload the file in the required format.</h4>');

                            var error = response.message;

                            for (let i = 0; i < error.length; i++) {

                                let errorMsg = error[i];

                                let row = errorMsg.match(/Row \d+/);

                                if (row) {

                                    row = row[0];

                                    errorMsg = errorMsg.replace(row + ": ", "<br><i class='fa fa-exclamation-triangle' aria-hidden='true'></i> ");

                                } else {

                                    row = "";

                                }

                                if (errorMsg.indexOf(',') !== -1) {

                                    var errorArray = errorMsg.split(",");

                                    errorMsg = errorArray.join("<br><i class='fa fa-exclamation-triangle' aria-hidden='true'></i>");

                                }

                                // $("#pricing_schedule-error").append('<p> ' + row + ' ' + errorMsg + '</p>');
                                $("#pricing_schedule-error").append('<p> ' + errorMsg + '</p>');

                                break;
                            }

                        }

                    }

                    else{
                        console.log('1275');

                        $("#pricing_schedule-error").empty();

                        $("#pricing_schedule-error").hide();

                    }

                    flag = false;

                }

        

            },error: function (err) {

                Pace.stop();

                if (err.status == 422) { // when status code is 422, it's a validation issue

                    $.each(err.responseJSON.errors, function (i, error) {

                        var el = $(document).find('[name="'+i+'"]');

                        el.next('span').remove();

                        el.after($('<span style="color: red;">'+error[0]+'</span>'));

                    });

                    flag = false;

                }

            }

        });

    },

    CalculatorPercentage:function(value,percentage,val){

        // if(value !='' && percentage != ''){

            var price         = parseFloat(value) || 0;
            
            if(price){
                price = price;
            }else
            {
                price = 0;
            }

            var percentage    = parseFloat(percentage) || 0;

            var result        = (price * 100) / (100 + percentage);
            
            $('#'+val).val(result.toFixed(2));

        // }

    },

    CalculatorGst:function(value,gst_rate,gst_val){

        // if(value !='' && gst_rate != ''){

            var price         = parseFloat(value) || 0;
            if(price){
                price = price;
            }else
            {
                price = 0;
            }

            var gstRate       = parseFloat(gst_rate) || 0;
            var result        = (price * 100) / (100 + gstRate);
            
            $('#'+gst_val).val(result.toFixed(2));

        // }

    },

    CalculatorCompletionAmount:function(percentage,url,type){

        if(percentage !== null && percentage !== undefined){

            let project_id = $("#project_id").val();

            $.ajax({

                type: "get",

                url: url,

                data: {'percentage':percentage,'type':type,'project_id':project_id},

                dataType: "json",

                async:false,

                success: function(response) {

                if(response.success == true){
                    
                    if(type == 'practical_completion'){

                        $("#practical_completion_amount").val(response.value);

                    }else if(type == 'final_completion'){

                        $("#final_completion_amount").val(response.value);

                    }

                    else if(type == 'cash_practical_completion'){

                        $("#cash_practical_completion_amount").val(response.value);

                    }else if(type == 'cash_final_completion'){

                        $("#cash_final_completion_amount").val(response.value);

                    }

                    }

                    if(response.success == false){

                    if(type == 'practical_completion'){

                        $("#practical_completion_amount").val('');

                    }else if(type == 'final_completion'){

                        $("#final_completion_amount").val('');

                    }else if(type == 'cash_practical_completion'){

                        $("#cash_practical_completion_amount").val('');

                    }else if(type == 'cash_final_completion'){

                        $("#cash_final_completion_amount").val('');

                    }

        

                    }

                },error: function (err) {

                    // $("#client_id-error").empty();

                    // $("#client_id-error").html(response.message);

                }

            });

        }

    },

    LoadProjectMultiStepDataTable: function(datatable) {

        var urlPath = window.location.pathname;


        if ( ! $.fn.DataTable.isDataTable( '#'+datatable ) ) {
            
            let hide_modal  = '';

            if(datatable == 'project_plant'){

                var columns     = [{"mData": "plant_id"},{"mData": "plant_type"},{"mData": "plant_capacity"},{"mData": "supplier"},{"mData": "plant_name"},{"mData": "unit"},{"mData": "rate"},{"mData": "dockets"},{"mData": "add_to_diary"},{"mData": "action"}];

                var form_action = 'plant_form_action';

                if($("#steps-uid-0-p-11").find('.action-button .clear-plant-filter').length == 0){

                    $("#steps-uid-0-p-11").find('.action-button').prepend('<a href="javascript:void(0)" class="clear-plant-filter btn btn-danger">Clear filter</a>');

                    $('.clear-plant-filter').hide(); 

                }

           }else if(datatable == 'project_labour'){

                if(urlPath === '/hseq/project/labour/listing'){
                    var columns     = [{"mData": "name"},{"mData": "employment_type"},{"mData": "position"},{"mData": "supplier"},{"mData": "rate"},{"mData": "region"},{"mData": "action"}];
                } else{
                    var columns     = [{"mData": "name"},{"mData": "employment_type"},{"mData": "position"},{"mData": "supplier"},{"mData": "rate"},{"mData": "region"},{"mData": "add_to_diary"},{"mData": "action"}];
                }

                var form_action = 'labour_form_action';

                if($("#steps-uid-0-p-12").find('.action-button .clear-labour-filter').length == 0){

                    $("#steps-uid-0-p-12").find('.action-button').prepend('<a href="javascript:void(0)" class="clear-labour-filter btn btn-danger">Clear filter</a>');

                    $('.clear-labour-filter').hide(); 

                }

           }

           else{

            if(urlPath === '/hseq/project/material/listing'){
                var columns     = [{"mData": "item"},{"mData": "category_id"},{"mData": "supplier"},{"mData": "unit"},{"mData": "rate"},{"mData": "dockets"},{"mData": "action"}];
            } else{
                var columns     = [{"mData": "item"},{"mData": "category_id"},{"mData": "supplier"},{"mData": "unit"},{"mData": "rate"},{"mData": "dockets"},{"mData": "add_to_diary"},{"mData": "action"}];
            }

                var form_action = 'material_form_action';

                if($("#steps-uid-0-p-10").find('.action-button .clear-material-filter').length == 0){

                    $("#steps-uid-0-p-10").find('.action-button').prepend('<a href="javascript:void(0)" class="clear-material-filter btn btn-danger">Clear filter</a>');

                    $('.clear-material-filter').hide(); 

                }

           }

             // Material Module

            ProjectMultiStep.LoadTable(datatable,hide_modal,form_action,columns);

            ProjectMultiStep.AddNewMaterialModal();

            ProjectMultiStep.MaterialAddToDiary();

            ProjectMultiStep.DeleteMaterial();



            // Plant Module

            ProjectMultiStep.AddNewPlantModal();

            ProjectMultiStep.PlantAddToDiary();

            ProjectMultiStep.DeletePlant();



            // Labour Module

           

            ProjectMultiStep.AddNewLabourModal();

            ProjectMultiStep.LabourAddToDiary();

            ProjectMultiStep.DeleteLabour();

           

        }

    },

    LoadTable: function(datatable,hide_modal,form_action,columns) {

        let table       = "#"+datatable;

        let action      =  $(table).data('action');

        let getAttribut = $(table).attr('data-attr'); 
        $(table).DataTable({

            "columnDefs": [

                { "orderable": true, "targets": 0 },

                { "orderable": false, "targets": '_all' }

            ],

            processing: true,

            pageLength: 20,

            'language': {

                paginate: {

                    next: 'Next Record', // or '→'

                    previous: 'Prev Record' // or '←' 

                  },

            'loadingRecords': '&nbsp;',

            'processing': '<div class="ajaxspinner"></div>'

            }, 

            

            serverSide: true,

            responsive: true,

            searching: true,

            bLengthChange : false, 

            ajax: {

                url: action,

                type: "post",

                dataType: "json",

            },

            aoColumns: columns,

            orderCellsTop: true,

            fixedHeader: false,

            initComplete: function () {

            var api = this.api();

                // For each column

                api

                    .columns([1,2,3])

                    .eq(0)

                    .each(function (colIdx) {

                        // Set the header cell to contain the input element

                        var cell = $(table).find('.filters th').eq(

                            $(api.column(colIdx).header()).index()

                        );

                        var title = $(cell).text();

                        

                        $(cell).html('<input type="text" id="'+form_action+'_'+colIdx+'" class="form-control" placeholder="Search ' + title + '" />');

                        // On every keypress in this input

                        $(table).find(

                            '#'+form_action+'_'+colIdx,

                            $('.filters th').eq($(api.column(colIdx).header()).index())

                            )

                            .off('keyup change')

                            .on('keyup change', function (e) {

                            e.stopPropagation();

                            // Get the search value

                            $(this).attr('title', $(this).val());

                           // console.log('val',$(this).val());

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

           var count = $(table).data('count');

           if (count > 0) {

              if($(table).find('.filters').length == 0){

                 $(table + ' thead tr')

                 .clone(true)

                 .addClass('filters')

                 .appendTo(table+' thead');

                 $('.filters').find('th:eq(0),th:eq(4)').empty();

              }

           }

        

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

     AddNewMaterialModal:function(){

        $( document ).delegate( ".add-project-material", "click", function() {

           let modal =  $( this ).data('modal');

           $("#"+modal).modal('show');

           let form_id = $("#"+modal).find('form').attr('id');

           $("#"+form_id).find('button[type="submit"]').prop('disabled',false);

           $("#"+form_id)[0].reset();

           ProjectMultiStep.SaveMaterialForm(form_id);
        });

        $( document ).delegate( ".edit_material", "click", function() {

           let modal    =  $( this ).data('modal');

           let route    =  $( this ).data('route');

           let material =  $( this ).data('material');

           $("#"+modal).modal('show');
           $("#edit_product_name").hide();
           $("#"+modal).find('form').attr('action',route);

           let form_id = $("#"+modal).find('form').attr('id');

           $("#"+form_id).find('button[type="submit"]').prop('disabled',false);


           if (material.category_id !=""){
                $.ajax({
                    url: getProductUrl,
                    method: 'POST',
                    data: { categoryId: material.category_id },
                    success: function(data) {
                        $('#edit_material_item').empty();
                        if (data.length > 0) {
                            $.each(data, function(index, product) {
                                $('#edit_material_item').append($('<option>', {
                                        value: product.id,
                                        text: product.name
                                    }));
                                
                            });
                            $('#edit_material_item').append($('<option>', {
                                    value: 'other',
                                    text: 'Other'
                            }));
                            $('#edit_material_item option[value="'+material.item+'"]').prop('selected', true);
                        } else {
                            $('#edit_material_item').append($('<option>', {
                                    value: '',
                                    text: 'No products available'
                                }));
                        }
                    },
                });
           }
           
         

           //$("#edit_material_supplier").val(material.supplier);

           $('#edit_material_supplier option[value="'+material.supplier+'"]').prop('selected', true);

           $('#edit_material_category option[value="'+material.category_id+'"]').prop('selected', true);



           $("#edit_material_unit").val(material.unit);

           $("#edit_material_rate").val(material.rate);



           if(material.is_docket == 1){

             $("#edit_docket_yes").prop('checked',true);

             $("#edit_docket_no").prop('checked',false);

           }

           else if(material.is_docket == 0){

            $("#edit_docket_no").prop('checked',true);

            $("#edit_docket_yes").prop('checked',false);

          }



           ProjectMultiStep.SaveMaterialForm(form_id);

        });

     },

     SaveMaterialForm:function(form_id){

       

            $.validator.addMethod('require-docket', function(value, element, options) {

                var checkboxes = $(document).find('input[name="' + options + '"]');

                if(checkboxes.filter(':checked').length >= 1){

                    return true

                }else{

                    return false;

                }

            }, 'Please select one checkbox.');

            $("#"+form_id).validate({

                ignore: "[contenteditable='true'].fr-element.fr-view",

                rules: {

                    material_item: {

                    required: true

                },

                material_supplier: {

                    required: true,

                },

                material_unit: {

                    required: true,

                },

                material_rate: {

                    required: true,

                    number: true

                },

                is_docket_required: {

                    'require-docket':'is_docket_required'

                },

                

                },

                messages: {

                    is_docket_required: {

                    'require-docket': "Please select either Yes or No to proceed with this action"

                },

                },

                submitHandler: function(form,form_id) {
                    let project_id =  $("#project_id").val();

                    let form_step  =  $("#form_step").val();

                    form_step      =  parseInt(form_step)+1;

                    var action     =  $(form).attr('action');

                    $(form).find('button[type="submit"]').prop('disabled',true);

                    $(form).find('#pid').remove();

                    $(form).find('#sid').remove();

                    $(form).append('<input type="hidden" name="pid" id="pid" value="'+project_id+'">');

                    $(form).append('<input type="hidden" name="sid" id="sid" value="'+form_step+'">');

                

                    $.ajax({

                        type: "POST",

                        url: action,

                        data: new FormData(form),

                        contentType: false, 

                        processData: false,

                        success: function(response) {
                            $('#edit_product_name').empty();
                            $('#edit_product_name').hide();

                            if (response.success == true) {

                                var modal_id = $("#"+form_id.target.id).parent().parent().parent().attr('id');

                                $("#"+modal_id).modal('hide');

                                $("#project_materials").dataTable().fnDestroy();

                                ProjectMultiStep.LoadProjectMultiStepDataTable("project_materials");

                            }

                        },error: function (err) {

                            if (err.status == 422) { // when status code is 422, it's a validation issue

                                $.each(err.responseJSON.errors, function (i, error) {

                                    var el = $(document).find('[name="'+i+'"]');

                                    el.next('span').remove();

                                    el.after($('<span style="color: red;">'+error[0]+'</span>'));

                                });

                            }

                        }

                    });

                    return false;

                },

            });

    },

    MaterialAddToDiary:function(){

        $(document).delegate(".material_add_to_diary", "change", function() {

            let material_id     = $(this).data('mid');

            let url             = $(this).data('route');

            var ischecked       = $(this).is(':checked');

            let add_to_diary    = '';

            if(ischecked) {

                add_to_diary = 1; 

            } else {

                add_to_diary = 0;

            }

            ProjectMultiStep.UpdateAddToDiary(material_id,add_to_diary,url)

        });

        

    },

    UpdateAddToDiary:function(material_id,add_to_diary,url){

        $.ajax({

            type: "get",

            url: url,

            data: {'material_id':material_id,'add_to_diary':add_to_diary},

            dataType: "json",

            async:false,

            success: function(response) {

            },error: function (err) {

               

            }

        });

    },

    DeleteMaterial:function(){

        $( document ).delegate( ".delete_material", "click", function() {

            let obj            = $(this);

            let action         = obj.attr('data-action');

            let confirm_msg    = 'Are you sure delete this Material?';

            let datatable      = 'project_materials';

            ProjectMultiStep.ConfirmBox(obj,action,confirm_msg,datatable);

         });

    },

    ConfirmBox:function(obj,action,message,datatable){

            swal({

                title: message,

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

                        'action': 'delete'

                    },

                    async: false,

                    success: function (response) {

                        

                        if (response.success == true) {

                           

                           $("#"+datatable).DataTable().ajax.reload();

                            // $("#"+datatable).dataTable().fnDestroy();

                           // ProjectMultiStep.LoadProjectMultiStepDataTable(datatable);

                            ProjectMultiStep.ResponseMessage(response.message,true);

                            swal.close();

                        }else if (response.success == false) {

                            ProjectMultiStep.ResponseMessage(response.message,false);

                            swal.close();

                        }

                    }

                });

                }

                swal.close();

            }

        );

    },

    AddNewPlantModal:function(){

        $( document ).delegate( ".add-project-plant", "click", function() {

           let modal        =  $( this ).data('modal');

           let PlantRoute   =  $( this ).attr('data-plantRoute');

           let type         =  'add';

           $("#"+modal).modal('show');

           let form_id = $("#"+modal).find('form').attr('id');

           $("#"+form_id).find('button[type="submit"]').prop('disabled',false);

           $("#"+form_id)[0].reset();

           ProjectMultiStep.SavePlantForm(form_id);

           ProjectMultiStep.AutoCompletePlant(PlantRoute,type);

        });

        $( document ).delegate( ".edit_plant", "click", function() {

           let modal        =  $( this ).data('modal');

           let route        =  $( this ).data('route');

           let plant        =  $( this ).data('plant');

           let PlantRoute   =  $( this ).attr('data-plantRoute');

           let type         =  'edit';



           $("#"+modal).modal('show');

           $("#"+modal).find('form').attr('action',route);

           let form_id = $("#"+modal).find('form').attr('id');

           $("#"+form_id).find('button[type="submit"]').prop('disabled',false);



           $("#edit_plant_id").val(plant.plant_id);

           $('#edit_plant_type option[value="'+plant.plant_type+'"]').prop('selected', true);



           //$("#edit_plant_supplier").val(plant.supplier);

            $('#edit_plant_supplier option[value="'+plant.supplier+'"]').prop('selected', true);

            if(plant.plant_type){

                ProjectMultiStep.plantCapacityDropdown(plant.plant_type,PlantRoute,plant.plant_capacity,type);

                ProjectMultiStep.PlantCapacityLoad('edit_plant_type');

            }

           $("#edit_plant_code").val(plant.plant_code);

           $("#edit_plant_registration_number").val(plant.registration_number);

           $("#edit_plant_registration_number").val(plant.registration_number);

           $("#edit_registration_expiry_date").val(plant.registration_expiry_date);

           $("#edit_plant_make_of_asset").val(plant.make_of_asset);

           $("#edit_plant_model_of_asset").val(plant.model_of_asset);

           $("#edit_plant_name").val(plant.plant_name);

           $('#edit_plant_unit option[value="'+plant.unit+'"]').prop('selected', true);



           $("#edit_plant_rate").val(plant.rate);



           if(plant.is_docket == 1){

             $("#edit_plant_docket_yes").prop('checked',true);

             $("#edit_plant_docket_no").prop('checked',false);

           }

           else if(plant.is_docket == 0){

            $("#edit_plant_docket_no").prop('checked',true);

            $("#edit_plant_docket_yes").prop('checked',false);

          }

          

           ProjectMultiStep.AutoCompletePlant(PlantRoute,type);

           ProjectMultiStep.SavePlantForm(form_id);

        });

     },

     SavePlantForm:function(form_id){

       

            $.validator.addMethod('require-docket', function(value, element, options) {

                var checkboxes = $(document).find('input[name="' + options + '"]');

                    if(checkboxes.filter(':checked').length >= 1){

                        return true

                    }else{

                        return false;

                    }

            }, 'Please select one checkbox.');

            $("#"+form_id).validate({

                    ignore: "[contenteditable='true'].fr-element.fr-view",

                    rules: {

                        plant_id: {

                            required: true

                        },

                        plant_supplier: {

                            required: true

                        },

                        plant_name: {

                            required: true,

                        },

                        plant_unit: {

                            required: true,

                        },

                        plant_rate: {

                            required: true,

                            number: true

                        },

                        is_plant_docket_required: {

                            'require-docket':'is_plant_docket_required'

                        },

                    

                    },

                    messages: {

                    is_plant_docket_required: {

                    'require-docket': "Please select either Yes or No to proceed with this action"

                },

                },

                submitHandler: function(form,form_id) {

                    let project_id =  $("#project_id").val();

                    let form_step  =  $("#form_step").val();

                    form_step      =  parseInt(form_step)+1;

                    var action     =  $(form).attr('action');

                    $(form).find('button[type="submit"]').prop('disabled',true);

                    $(form).find('#pid').remove();

                    $(form).find('#sid').remove();

                    $(form).append('<input type="hidden" name="pid" id="pid" value="'+project_id+'">');

                    $(form).append('<input type="hidden" name="sid" id="sid" value="'+form_step+'">');

                

                    $.ajax({

                        type: "POST",

                        url: action,

                        data: new FormData(form),

                        contentType: false, 

                        processData: false,

                        success: function(response) {

                            if (response.success == true) {

                                var modal_id = $("#"+form_id.target.id).parent().parent().parent().attr('id');

                                $("#"+modal_id).modal('hide');

                                $("#project_plant").DataTable().ajax.reload();

                                // $("#project_plant").dataTable().fnDestroy();

                                // ProjectMultiStep.LoadProjectMultiStepDataTable("project_plant");

                                ProjectMultiStep.ResponseMessage(response.message,true);

                            }

                        },error: function (err) {

                            if (err.status == 422) { // when status code is 422, it's a validation issue

                                var modal_id = $("#"+form_id.target.id).parent().parent().parent().attr('id');

                                

                                $("#"+modal_id).find('.save-plant').prop('disabled',false);

                                $.each(err.responseJSON.errors, function (i, error) {

                                  

                                    var el = $(document).find('[name="'+i+'"]');

                                    el.next('span').remove();

                                    el.after($('<span style="color: red;">'+error[0]+'</span>'));

                                });

                            }

                        }

                    });

                    return false;

                },

            });

    },

    PlantAddToDiary:function(){

        $(document).off('change', '.plant_add_to_diary').on('change', '.plant_add_to_diary', function() {

            let plant_id        = $(this).data('pid');

            let url             = $(this).data('route');

            var ischecked       = $(this).is(':checked');

            let add_to_diary    = '';

            if(ischecked) {

                add_to_diary = 1; 

            } else {

                add_to_diary = 0;

            }

            ProjectMultiStep.UpdatePlantAddToDiary(plant_id,add_to_diary,url)

        });

        

    },

    UpdatePlantAddToDiary:function(plant_id,add_to_diary,url){

        $.ajax({

            type: "get",

            url: url,

            data: {'plant_id':plant_id,'add_to_diary':add_to_diary},

            dataType: "json",

            async:false,

            success: function(response) {

            },error: function (err) {

               

            }

        });

    },




    DeletePlant:function(){

        $( document ).delegate( ".delete_plant", "click", function() {

            let obj            = $(this);

            let action         = obj.attr('data-action');

            let confirm_msg    = 'Are you sure delete this Plant?';

            let datatable      = 'project_plant';

            ProjectMultiStep.ConfirmBox(obj,action,confirm_msg,datatable);

         });

    },

    AddNewLabourModal:function(){

        $( document ).delegate( ".add-project-labour", "click", function() {


           let modal =  $( this ).data('modal');

           $("#"+modal).modal('show');

           let form_id = $("#"+modal).find('form').attr('id');


           $("#"+form_id).find('button[type="submit"]').prop('disabled',false);

           $("#"+form_id)[0].reset();

           ProjectMultiStep.SaveLabourForm(form_id,'add');

           var autocomplete_route =  $("#"+form_id).find('.findLabour').data('route');

           ProjectMultiStep.AutoCompleteLabour(autocomplete_route,'add');

        });

        $( document ).delegate( ".edit_labour", "click", function() {




           let modal    =  $( this ).data('modal');

           let route    =  $( this ).data('route');

           let labour   =  $( this ).data('labour');

           let labourData   =  $( this ).data('labourdata');
           
           $("#"+modal).modal('show');

           $("#edit_region_name").hide();

           $("#"+modal).find('form').attr('action',route);

           let form_id = $("#"+modal).find('form').attr('id');

           //$("#"+form_id).find('button[type="submit"]').prop('disabled',true);



           if( labour.contract.staff== 2){

                $("#edit_employer_type").val('FIELD');

            }else if( labour.contract.staff== 1){

                $("#edit_employer_type").val('OFFICE');

            }

            $("#edit_name").val(labourData.name);
            

             $('#region option').each(function() {
                if ($(this).val() == labourData.region_id) {
                    $(this).prop('selected', true);
                }
            });

            $('#edit_employment_type option').each(function() {
                if ($(this).val() == labourData.employment_type) {
                    $(this).prop('selected', true);
                }
            });

            $('#edit_employer_position option').each(function() {
                if ($(this).val() == labourData.position) {
                    $(this).prop('selected', true);
                }
            });

            $('#edit_employer_supplier option').each(function() {
                if ($(this).val() == labourData.employer_supplier) {
                    $(this).prop('selected', true);
                }
            });



            //console.log(labour.name);



           // $('#edit_labour_name option[value="'+labour.name+'"]').prop('selected', true);

           $('#edit_labour_name option').filter(function() {

                return $(this).text() === labour.name;

            }).prop('selected', true);

            $("#edit_employer_name").val(labour.contract.employment_name);

            $("#edit_employer_rate").val(labour.contract.salary_rate);

            $("#edit_employer_timesheet").val(labour.contract.timesheet);

            if(labour.employer_position){

                $("#edit_employer_position").val(labour.employer_position.title);

            }


            var inputid = $(document).find("input[name='name']").attr('id');

            if(form_id) {
                var form = $("#" + form_id);

                    // Check if the form exists
                    if (form.length > 0) {
                        form.attr('data-user_id', labour.id);
                    }
            }


            // var form    = $(document).find("#"+inputid).closest('form');

            // form.attr('data-userid',labour.id);



           ProjectMultiStep.SaveLabourForm(form_id,'edit');

           var autocomplete_route =  $("#"+form_id).find('.findLabour').data('route');

           ProjectMultiStep.AutoCompleteLabour(autocomplete_route,'edit');

        });

     },

     SaveLabourForm:function(form_id,type){


            // $(document).delegate('#labour_name', "change", function() {    

            //     var val                 =  $(this).val();

            //     var autocomplete_route  =  $("#"+form_id).find('#labour_name').data('route');

            //     ProjectMultiStep.AutoCompleteLabour(autocomplete_route,type,val);

            // });



            // $(document).delegate('#edit_labour_name', "change", function() {    

            //     var val                 =  $(this).val();

            //     var autocomplete_route  =  $("#"+form_id).find('#edit_labour_name').data('route');

            //     ProjectMultiStep.AutoCompleteLabour(autocomplete_route,type,val);

    

            // });

            $.validator.addMethod('require-docket', function(value, element, options) {

                var checkboxes = $(document).find('input[name="' + options + '"]');

                    if(checkboxes.filter(':checked').length >= 1){

                        return true

                    }else{

                        return false;

                    }

            }, 'Please select one checkbox.');

            $("#"+form_id).validate({

                    ignore: "[contenteditable='true'].fr-element.fr-view",

                    rules: {

                        name: {

                            required: true,

                        },

                        employer_type:{

                            required: true,

                        },

                        employment_type:{

                            required: true,

                        },

                        employer_position:{

                            required: true,

                        },

                        employer_supplier:{

                            required: true,

                        },

                        employer_rate:{

                            required: true,

                        }



                    },

                submitHandler: function(form,form_id) {

                    let user_id    =  $("#"+form_id.target.id).data('user_id');

                    if (user_id !== '' && typeof user_id !== 'undefined') {

                       user_id     = user_id;

                    }else{

                        user_id    = 0;

                    }

                    let project_id =  $("#project_id").val();

                    let form_step  =  $("#form_step").val();

                    form_step      =  parseInt(form_step)+1;

                    var action     =  $(form).attr('action');

                    // $(form).find('button[type="submit"]').prop('disabled',true);

                    $(form).find('#pid').remove();

                    $(form).find('#sid').remove();

                    $(form).find('#user_id').remove();

                    $(form).append('<input type="hidden" name="pid" id="pid" value="'+project_id+'">');

                    $(form).append('<input type="hidden" name="sid" id="sid" value="'+form_step+'">');

                    $(form).append('<input type="hidden" name="user_id" id="user_id" value="'+user_id+'">');

                

                    $.ajax({

                        type: "POST",

                        url: action,

                        data: new FormData(form),

                        contentType: false, 

                        processData: false,

                        success: function(response) {

                            if (response.success == true) {

                                var modal_id = $("#"+form_id.target.id).parent().parent().parent().attr('id');

                                $("#"+modal_id).modal('hide');

                                $("#project_labour").dataTable().fnDestroy();

                                ProjectMultiStep.LoadProjectMultiStepDataTable("project_labour");

                            }

                        },error: function (err) {

                            if (err.status == 422) { // when status code is 422, it's a validation issue

                                $.each(err.responseJSON.errors, function (i, error) {

                                    var el = $(document).find('[name="'+i+'"]');

                                    el.next('span').remove();

                                    el.after($('<span style="color: red;">'+error[0]+'</span>'));

                                });

                            }

                        }

                    });

                    return false;

                },

            });

    },

    LabourAddToDiary:function(){
        $(document).off('change', '.labour_add_to_diary').on('change', '.labour_add_to_diary', function() {

            let labour_id       = $(this).data('lid');

            let url             = $(this).data('route');

            var ischecked       = $(this).is(':checked');

            let add_to_diary    = '';

            if(ischecked) {

                add_to_diary    = 1; 

            } else {

                add_to_diary    = 0;

            }

            ProjectMultiStep.UpdateLabourAddToDiary(labour_id,add_to_diary,url)

        });

        

    },

    UpdateLabourAddToDiary:function(labour_id,add_to_diary,url){

        $.ajax({

            type: "get",

            url: url,

            data: {'labour_id':labour_id,'add_to_diary':add_to_diary},

            dataType: "json",

            async:false,

            success: function(response) {

            },error: function (err) {

               

            }

        });

       

    },

    AutoCompletePlant:function(plant_url,type){

        $.ajaxSetup({

            headers: {

               'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')

            }

         });



        $('.plant_id').typeahead({

            ajax: {

                url: plant_url,

                method: 'POST',

                triggerLength: 1,

                preProcess: function(data) {

                    if (Array.isArray(data) && data.length === 0) {

                        if(type == 'add'){

                            //$("#plant-add")[0].reset();

                            $("#plant-add").find("input[type!='hidden'],select").not("#plant_id").val('');

                        }else if(type == 'edit'){

                            //$("#plant-edit")[0].reset();

                            $("#plant-edit").find("input[type!='hidden'],select").not("#edit_plant_id").val('');

                        }

                       

                        return []; 

                    } else {

                        return $.map(data, function(item) {

                            return { id: item.id, name: item.name };

                        });

                    }

                }

            },

            scrollBar:true,

            onSelect: function(item) {

                ProjectMultiStep.displayPlantResult(item,plant_url,type);

            }

        });

    },

    PlantCapacityLoad:function(id){

        $(document).delegate('#'+id, "change", function() {    

           var asset_type_id = $(this).val();

           var action        = $(this).data('route');



           if(asset_type_id !=''){

                $.ajax({

                    type: "get",

                    url: action,

                    data: {'asset_type_id':asset_type_id},

                    success: function(response) {

                        if (response.success == true) {

                            var capacities = response.capacities;

                            if(capacities){

                                $('#plant_capacity').empty();

                                $('#plant_capacity').prop('disabled',false);

                                $.each(capacities, function(index, object) {

                                    var id          = object.id;

                                    var name        = object.name;

                                    var optionHTML  = '<option value="' + id + '">' + name + '</option>';

                                    $('#plant_capacity').append(optionHTML);

                                });

                            }

                        }

                    

                    }

                });

           }else{

                var optionHTML  = '<option value="" selected> Select </option>';

                $('#asset_capacity').empty();

                $('#asset_capacity').append(optionHTML);

                $('#asset_capacity').prop('disabled',true);

           }

            

           

        });

    },

    displayPlantResult:function(item,url,type){

        if(item.value){

            $.ajax({

                type: "POST",

                url: url,

                data: {'id':item.value},

                dataType: "json",

                async:false,

                success: function(response) {

                    if (response) {

                        if(type == 'add'){
                            $('#plant_type').val(response.asset_type);

                            if(response.asset_type){

                                ProjectMultiStep.plantCapacityDropdown(response.asset_type,url,response.asset_capacity,type);

                                if(type == 'add'){

                                    ProjectMultiStep.PlantCapacityLoad('plant_type');



                                }else if(type == 'edit'){

                                    ProjectMultiStep.PlantCapacityLoad('edit_plant_type');



                                }

                            }

                            $('#plant_supplier').val(response.supplier);

                            $('#plant_unit').val(response.unit);

                            $("#plant_name").val(response.asset_name);

                            $("#plant_code").val(response.asset_code);

                            $("#plant_code").val(response.asset_code);

                            $("#plant_registration_number").val(response.registration_number);

                            if (response.registration_expiry_date === '0000-00-00') {

                                $("#registration_expiry_date").val('');

                            }else{

                                $("#registration_expiry_date").val(response.registration_expiry_date);

                            }

                            $("#plant_make_of_asset").val(response.make_of_asset);

                            $("#plant_model_of_asset").val(response.model_of_asset);

                            $("#plant_rate").val(response.rate);

                        }

                        if(type == 'edit'){

                            $('#edit_plant_type').val(response.asset_type);

                            if(response.asset_type){

                                ProjectMultiStep.plantCapacityDropdown(response.asset_type,url,response.asset_capacity,type);

                                ProjectMultiStep.PlantCapacityLoad('edit_plant_type');

                            }

                            $('#edit_plant_supplier').val(response.supplier);

                            $('#edit_plant_unit').val(response.unit);

                            $("#edit_plant_name").val(response.asset_name);

                            $("#edit_plant_code").val(response.asset_code);

                            $("#edit_plant_code").val(response.asset_code);

                            $("#edit_plant_registration_number").val(response.registration_number);

                            if (response.registration_expiry_date === '0000-00-00') {

                                $("#edit_registration_expiry_date").val('');

                            }else{

                                $("#edit_registration_expiry_date").val(response.registration_expiry_date);

                            }

                            $("#edit_plant_make_of_asset").val(response.make_of_asset);

                            $("#edit_plant_model_of_asset").val(response.model_of_asset);

                            $("#edit_plant_rate").val(response.rate);

                        }

                    }else{

                        $("#plant-add")[0].reset();

                    }

                },error: function (err) {

                   

                }

            });

        }

    },

    plantCapacityDropdown:function(asset_type,url,asset_capacity,type){

        $.ajax({

            type: "POST",

            url: url,

            data: {'asset_type':asset_type,'asset_capacity':asset_capacity},

            dataType: "json",

            async:false,

            success: function(response) {

                if(response){

                    if(type == 'add'){

                        if (response.html) {

                            $("#plant_capacity").prop('disabled',false);

                            $("#plant_capacity").empty(); // Clear previous options

                            $("#plant_capacity").append(response.html);

                        }else{

                            $("#plant_capacity").prop('disabled',true);

                        }

                    }else if(type == 'edit'){

                        if (response.html) {

                            $("#edit_plant_capacity").prop('disabled',false);

                            $("#edit_plant_capacity").empty(); // Clear previous options

                            $("#edit_plant_capacity").append(response.html);

                        }else{

                            $("#edit_plant_capacity").prop('disabled',true);

                        } 

                    }

                    

                }

            },error: function (err) {

               

            }

        });

    },

    AutoCompleteLabour:function(url,type){

        $.ajaxSetup({

            headers: {

               'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')

            }

         });

        $('.findLabour').typeahead({

            ajax: {

                url: url,

                method: 'POST',

                triggerLength: 1,

                preProcess: function(data) {

                    if (Array.isArray(data) && data.length === 0) {

                        if(type == 'add'){
                            //$("#plant-add")[0].reset();

                            $("#labour-add").find("input[type!='hidden'],select").not("#name").val('');

                            $("#employer_type").prop('disabled', false);

                            $("#employment_type").prop('disabled', false);

                            //$("#employer_rate").attr('readonly', false);

                            $("#labour_type").attr('readonly', false);

                            $("#labour-add").find('button[type="submit"]').prop('disabled',false);

                            $("#labour-add").attr('data-user_id',0);



                        }else if(type == 'edit'){

                            //$("#plant-edit")[0].reset();

                            $("labour-edit").find("input[type!='hidden'],select").not("#edit_name").val('');

                            $("#edit_employer_type").prop('disabled', false);

                            $("#edit_employment_type").prop('disabled', false);

                          //  $("#edit_employer_rate").attr('readonly', false);

                            $("#edit_labour_type").attr('readonly', false);

                            $("#edit_labour-add").find('button[type="submit"]').prop('disabled',true);

                        }

                       

                        return []; 

                    } else {

                        return $.map(data, function(item) {

                            return { id: item.id, name: item.name };

                        });

                    }

                }

            },

            scrollBar:true,

            onSelect: function(item) {

                ProjectMultiStep.displayResult(item,type,url);

              }

        });

    },

    displayResult:function(item,type,AutoCompleteLabour) {

       var url = AutoCompleteLabour;

      

        if(item.value){

            $.ajax({

                type: "POST",

                url: url,

                data: {'id':item.value},

                dataType: "json",

                async:false,

                success: function(response) {

                    if(response){

                        if(type == 'add'){
                            $("#employer_type").prop('disabled',true);

                            //$("#employment_type").prop('disabled',true);

                            //$("#employer_rate").attr('readonly',true);

                            $("#labour_type").attr('readonly',true);

                            $("#labour-add").attr('data-user_id',item.value);

                            $("#employer_type").val(response.contract.staff);

                            $("#labour_type").val('NEO');

                            $("#employment_type").val(response.contract.employment_name);

                            $("#employer_rate").val(response.contract.salary_rate);

                            $("#employer_timesheet").val(response.contract.timesheet);

                            var inputid = $(document).find("input[name='employer_type']").attr('id');

                            var form = $(document).find("#"+inputid).closest('form');

                            form.attr('data-userid',response.id);

                            var form_id = form.attr('id');

                            $("#"+form_id).find('button[type="submit"]').prop('disabled',false);

                        }else if(type == 'edit'){

                            if( response.contract.staff== 2){

                                $("#edit_employer_type").val('FIELD');

                            }else if( response.contract.staff== 1){

                                $("#edit_employer_type").val('OFFICE');

                            }

                            $("#edit_employer_name").val(response.contract.employment_name);

                            $("#edit_employer_rate").val(response.contract.salary_rate);

                            $("#edit_employer_timesheet").val(response.contract.timesheet);

                            if(response.employer_position){

                                $("#edit_employer_position").val(response.employer_position.title);

                            }

                            //  $('#region option').each(function() {
                            //     if ($(this).val() == labourData.region_id) {
                            //         $(this).prop('selected', true);
                            //     }
                            // });

                            // $('#edit_employment_type option').each(function() {
                            //     if ($(this).val() == labourData.employment_type) {
                            //         $(this).prop('selected', true);
                            //     }
                            // });

                            // $('#edit_employer_position option').each(function() {
                            //     if ($(this).val() == labourData.position) {
                            //         $(this).prop('selected', true);
                            //     }
                            // });

                            // $('#edit_employer_supplier option').each(function() {
                            //     if ($(this).val() == labourData.employer_supplier) {
                            //         $(this).prop('selected', true);
                            //     }
                            // });

                            var form = $("#labour-edit");

                            if (form.length > 0) {
                                form.attr('data-user_id', response.id);
                            }
                            $("#labour-edit").find('button[type="submit"]').prop('disabled',false);

                        }
                    }
                },error: function (err) {

                }

            });

        }

    },

    DeleteLabour:function(){

        $( document ).delegate( ".delete_labour", "click", function() {

            let obj            =  $(this);

            let action         =  obj.attr('data-action');

            let confirm_msg    = 'Are you sure delete this labour?';

            let datatable      = 'project_labour';

            ProjectMultiStep.ConfirmBox(obj,action,confirm_msg,datatable);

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
};

// Rakesh
$(document).ready(function() {
    var urlParams = new URLSearchParams(window.location.search);
    var tabValue = urlParams.get('tab');
    function triggerClickOnElement(selector) {
        var $element = $(selector);
        if ($element.length) {
            $element.trigger('click');
            return true; 
        }
        return false; 
    }
    if (triggerClickOnElement("#steps-uid-0-t-"+tabValue)) {
        return; 
    }
    var observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (triggerClickOnElement("#steps-uid-0-t-"+tabValue)) {
                observer.disconnect(); 
            }
        });
    });
    observer.observe(document.body, { childList: true, subtree: true });
});

$(document).delegate('.change-region', "change", function() {    
    var region       = $(this).val();
    var url          = $(this).data('route');
    console.log(url);
    var project_id   = $("#project_id").val();
     $.ajax({
         type: "POST",
         url: url,
         data: {'region':region,'project_id':project_id},
         dataType: "json",
         async:false,
         success: function(response) {
             if(response){
                 $("#project_number").val(response.value);
             }
         },error: function (err) {
            
         }
     });
 
} );


$(document).ready(function () {
    $('body').on('change', '#region', function () {
        let value = $(this).val();
        if (value == 6) { 
            $('.other_region').removeClass('d-none'); 
        } else {
            $('.other_region').addClass('d-none'); 
        }
    });
});

$(document).ready(function () {
    $('.select2').select2();
});

$(document ).delegate( "input[name='project_type']", "click", function() {

    if($(this).attr('id') == 'schedule_of_rate'){

        $("#lump_sum").prop('checked',false);

    }else if($(this).attr('id') == 'lump_sum'){

        $("#schedule_of_rate").prop('checked',false);

    }

});

function validateFileInput() {
    var $fileInput = $('#pricing_schedule');
    var $errorLabel = $('#pricing_schedule-error');

    if ($fileInput[0].files.length === 0) {
        $errorLabel.text('Please upload a pricing schedule file.');
        return false;  
    }

    $errorLabel.text('');
    return true;  
}

$('#project_submit').on('submit', function(event) {
    
    if (!validateFileInput()) {
        event.preventDefault();  
    }
});

$(document).ready(function() {
    $(document).on('click','.dropify-clear', function(){
        $('#pricing_schedule_count').val('');
    })
});


$('input[name="project_type"]').on('click', function () {
    $('input[name="project_type"]').not(this).prop('checked', false);
});

$('input[name="is_plant_docket_required"]').on('click', function () {
    $('input[name="is_plant_docket_required"]').not(this).prop('checked', false);
});

$(document).ready(function() {
    $(document).on('change', '.code-select', function() {
        let selectedOption = $(this).find(':selected');
        let selectedCode = selectedOption.data('code'); 
        let selectedCodeName = selectedOption.data('code-name'); 
        let codeArray = ['P','D','V','WW','IW','SD','F'];
        if (codeArray.includes(selectedCodeName)) {
            let rowId = $(this).data('row-id'); 
            let descriptionInput = $('.code_' + rowId);
            descriptionInput.val(selectedCode); 
            descriptionInput.prop('readonly', true);
        } else {
            let rowId = $(this).data('row-id'); 
            let descriptionInput = $('.code_' + rowId);
            descriptionInput.prop('readonly', false);
        }
    });
});


$(document).ready(function() {
    $("#jcc_clear_report_button").click(function() {
        $("#jcc_detail").load(location.href + " #jcc_detail");
    });
});

// $(document).ready(function () {
//     let projectIdField = $("#project_id");
//     projectIdField.prop("readonly", false);
//     if (!projectIdField.val()) {
//         let randomNumber = Math.floor(1000 + Math.random() * 9000); // Generate 4-digit random number
//         let newProjectId = "NEOP" + randomNumber; // Example: NEOP1234

//         projectIdField.val(newProjectId); // Set value
//         console.log("Generated Project ID:", newProjectId); // Debugging
//     } else {
//         console.log("Existing Project ID:", projectIdField.val());
//     }

//     // Restore readonly attribute after setting value
//     projectIdField.prop("readonly", true);
// });

