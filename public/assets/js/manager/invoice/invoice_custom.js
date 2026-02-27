// Manager
export const Invoice = {
    InitiationStepForm: function() {
        var flag                      = true;
        var form                      = $(".upload-invoice").show();
        var upload_format             = ['png','pdf','jpeg','jpg','png'];

    $(".upload-invoice").validate({
    ignore: "[contenteditable='true'].fr-element.fr-view"
    ,rules: {
            upload_invoice:{
                required:{
                    depends: function() {
                        return $("#invoice_url").val() === '';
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
            approved_status:{
                required:true
            },
            project_number:{
                required:true
            },
            assigned_to:{
                required:true
            }
        }
        ,messages: {
            upload_invoice:{
                extension:"Only pdf,jpg,jpeg and png format is allowed."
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
            'default': 'Drag and drop an import a file here or click to browse and add from your local computer',
            'remove':  'Remove',
        },
    });
    $('#upload_relevant_documents').dropify({
        messages: {
            'default': 'Drag and drop an import a file here or click to browse and add from your local computer',
            'remove':  'Remove',
        },
    });
    $('#invoice_e_signature').dropify({
        messages: {
            'default': 'Drag and drop an import a file here or click to browse and add from your local computer',
            'remove':  'Remove',
        },
    });
    $('#dispute_files').dropify({
        messages: {
            'default': 'Drag and drop an import a file here or click to browse and add from your local computer',
            'remove':  'Remove',
        },
    });

    $(document).ready(function () {
        if ($('.select2').length > 0) {
            $('.select2').select2();
        }
    });

    $(document).ready(function () {
        function validateField(id, message) {
            const $field = $(id);
            const value = $field.val().trim();
            const $error = $field.siblings('.text-danger');
            if (value === '') {
                if ($error.length === 0) {
                    $field.after(`<label class="text-danger">${message}</label>`);
                }
                return false;
            } else {
                $error.remove();
                return true;
            }
        }
        $('#upload_invoice').on('change', function () {
            validateField('#upload_invoice', 'Please upload an invoice.');
        });
        $('#date_entered').on('blur change', function () {
            validateField('#date_entered', 'Date is required.');
        });
        $('#entered_by').on('blur', function () {
            validateField('#entered_by', 'This field is required.');
        });
        $('#received_via').on('change', function () {
            validateField('#received_via', 'Please upload the file.');
        });
        $('#invoice_date').on('blur change', function () {
            validateField('#invoice_date', 'Invoice date is required.');
        });
        $('#supplier_name').on('change', function () {
            validateField('#supplier_name', 'Please select a supplier.');
        });
        $('#invoice_number').on('keyup blur', function () {
            validateField('#invoice_number', 'Invoice number is required.');
        });
        $('#invoice_value').on('keyup blur', function () {
            validateField('#invoice_value', 'Invoice value (inc. GST) is required.');
        });
        $('#invoice_ex_gst').on('blur', function () {
            validateField('#invoice_ex_gst', 'Invoice value (exc. GST) is required.');
        });
        $('#term').on('change', function () {
            validateField('#term', 'Please select a term.');
            if ($(this).val().toLowerCase() === 'other') {
                $('.other_term').removeClass('d-none');
            } else {
                $('.other_term').addClass('d-none');
                $('#other_term').val('').siblings('.text-danger').remove();
            }
        });
        $('#other_term').on('keyup blur', function () {
            if (!$('.other_term').hasClass('d-none')) {
                validateField('#other_term', 'Other term is required.');
            }
        });
        $('#assigned_to').on('change', function () {
            validateField('#assigned_to', 'Please select a person.');
        });
        $('form.upload-invoice').on('submit', function (e) {
            let isValid = true;
            isValid &= validateField('#upload_invoice', 'Please upload an invoice.');
            isValid &= validateField('#date_entered', 'Date is required.');
            isValid &= validateField('#entered_by', 'This field is required.');
            isValid &= validateField('#received_via', 'Please upload the file.');
            isValid &= validateField('#invoice_date', 'Invoice date is required.');
            isValid &= validateField('#supplier_name', 'Please select a supplier.');
            isValid &= validateField('#invoice_number', 'Invoice number is required.');
            isValid &= validateField('#invoice_value', 'Invoice value (inc. GST) is required.');
            isValid &= validateField('#invoice_ex_gst', 'Invoice value (exc. GST) is required.');
            isValid &= validateField('#term', 'Please select a term.');
            isValid &= validateField('#assigned_to', 'Please select a assigned to.');
            if (!$('.other_term').hasClass('d-none')) {
                isValid &= validateField('#other_term', 'Other term is required.');
            }
            const $field = $('#upload_invoice');
            const $error = $field.siblings('.text-danger');
            if ($error.length) {
                const $existingBelow = $field.closest('.dropify-wrapper').next('.text-danger');
                if ($existingBelow.length === 0) {
                    $field.closest('.dropify-wrapper').after($error);
                } else {
                    $error.remove();
                }
            }
            if (!isValid) {
                e.preventDefault();
            }
        });
    });

    $(document).ready(function () {
        function toggleApprovedDueFields() {
            const selected = $('#payment_type').val();
            if (selected === 'approved_for_part_payment') {
                $('#approved_value_group, #due_value_group').show();
            } else {
                $('#approved_value_group, #due_value_group').hide();
            }
        }
        $('#payment_type').on('change', toggleApprovedDueFields);
        toggleApprovedDueFields();
        function validateField($field, message) {
            let value;
            if ($field.attr('type') === 'file') {
                value = $field.prop('files').length > 0 ? 'has-file' : '';
            } else {
                value = ($field.val() || '').toString().trim();
            }
            const $error = $field.next('.text-danger');
            if ($field.is(':visible') && value === '') {
                if ($error.length === 0) {
                    $field.after(`<label class="text-danger">${message}</label>`);
                }
                return false;
            } else {
                $error.remove();
                return true;
            }
        }
        $('form.update-upload-invoice').on('submit', function (e) {
            let isValid = true;
            isValid &= validateField($('#approved_status'), 'Approval status is required.') ? 1 : 0;
            isValid &= validateField($('select[name="project_number"]'), 'Project number is required.') ? 1 : 0;
            isValid &= validateField($('#invoice_e_signature'), 'E-Signature is required.') ? 1 : 0;
            isValid &= validateField($('#e_signature_credit_input'), 'E-Signature credit is required.') ? 1 : 0;  // <-- here changed selector
            isValid &= validateField($('#payment_type'), 'Payment type is required.') ? 1 : 0;
            isValid &= validateField($('#approved_value'), 'Approved amount is required.') ? 1 : 0;
            isValid &= validateField($('#due_value'), 'Due amount is required.') ? 1 : 0;
            if (!isValid) {
                e.preventDefault();
            }
        });
        const fields = [
            '#approved_status',
            'select[name="project_number"]',
            '#invoice_e_signature',
            '#e_signature_credit',
            '#payment_type',
            '#approved_value',
            '#due_value'
        ];
        fields.forEach(function (selector) {
            $(selector).on('input change', function () {
                const $field = $(this);
                let value;
                if ($field.attr('type') === 'file') {
                    value = $field.prop('files').length > 0 ? 'has-file' : '';
                } else {
                    value = ($field.val() || '').toString().trim();
                }
                const $error = $field.next('.text-danger');
                if ($field.is(':visible') && value !== '') {
                    $error.remove();
                }
            });
        });
    });

    $('#e_signature_credit_input').on('change input', function () {
        const $field = $(this);
        const filesSelected = $field.prop('files').length > 0;
        const $error = $field.next('.text-danger');
        if (filesSelected) {
            $error.remove();
        }
    });
    $('#upload_invoice').on('change', function () {
        const value = $(this).val().trim();
        if (value === '') {
            $('#upload_invoice-error').text('Please upload an invoice.');
        } else {
            $('#upload_invoice-error').text('');
        }
    });
    $(document).ready(function () {
        $('#toggle-invoice-preview').on('click', function () {
            const preview = $('#invoice-preview');
            if (preview.is(':visible')) {
                preview.slideUp();
                $(this).text('Show Invoice');
            } else {
                preview.slideDown();
                $(this).text('Hide Invoice');
            }
        });
    });
    $(document).ready(function() {
        function updateButtonLabel() {
            const approvedStatus = $('#approved_status').val();
            const disputeType = $('#payment_type').val();
            if (typeof hasCreditValue !== 'undefined' && hasCreditValue) {
                $('#submitBtn').val('APPROVED FOR PAYMENT');
                const btn = $('#submitBtn');
                if (btn.is(':disabled')) {
                    btn.css({
                        'background-color': '#b8d8ba ',
                        'color': 'white',
                        'cursor': 'not-allowed'
                    });
                } else if (typeof hasCreditValue !== 'undefined' && hasCreditValue) {
                    btn.css({
                        'background-color': '#FFDE59',
                        'color': 'black',
                        'cursor': 'pointer'
                    });
                } else {
                    btn.css({
                        'background-color': '',  
                        'color': '',
                        'cursor': 'pointer'
                    });
                }
            } else if (disputeType === 'approved_for_part_payment') {
                $('#submitBtn').val('AWAITING CREDIT');
            } else if (disputeType === 'approved_for_void') {
                $('#submitBtn').val('VOID');
            } else if (approvedStatus === 'approved') {
                $('#submitBtn').val('APPROVED FOR PAYMENT');
            } else {
                $('#submitBtn').val('UPDATE INVOICE');
            }
        }
        updateButtonLabel();
        $('#approved_status, #payment_type').on('change', updateButtonLabel);
    });

    $(document).ready(function () {
        function toggleSubmitButton() {
            const isChecked = $('#approve_credit_amount').is(':checked');
            if (typeof hasCreditValue !== 'undefined' && hasCreditValue) {
                if (isChecked) {
                    $('#submitBtn').prop('disabled', false);
                    $('#e_signature_credit').show();
                } else {
                    $('#submitBtn').prop('disabled', true);
                    $('#e_signature_credit').hide();
                }
            } else {
                $('#submitBtn').prop('disabled', false);
                $('#e_signature_credit').hide();
            }
        }
        toggleSubmitButton();
        $('#approve_credit_amount').on('change', toggleSubmitButton);
    });


    $(document).ready(function () {
        $('#invoice_entering_process_csv').on('click', function () {
            exportTableToCSV('invoice_entering_process.csv');
        });
    });

        function exportTableToCSV(filename) {
            var csv = [];
            var rows = document.querySelectorAll("#invoice_entering_process tr");

            // Indices of columns to exclude (0-based)
            var excludeIndices = [8];

            rows.forEach(function (row) {
                var rowData = [];
                row.querySelectorAll("th, td").forEach(function (cell, index) {
                    // Skip columns by index
                    if (!excludeIndices.includes(index)) {
                        let text = cell.innerText.replace(/(\r\n|\n|\r)/gm, '').trim();
                        rowData.push('"' + text + '"');
                    }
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

    $(document).ready(function(){
        $('#toggleSectionBtn').click(function(){
            let section = $('#toggle-section');
            if(section.is(':visible')){
                section.slideUp();
                $(this).text('Show Details');
            } else {
                section.slideDown();
                $(this).text('Hide Details');
            }
        });
    });

    $(document).ready(function () {
        $('#invoice_e_signature').on('change', function () {
            var file = this.files[0];
            var preview = $('#invoice_preview');
            preview.empty(); 
            if (!file) return;
            var fileType = file.type;
            if (fileType.startsWith('image/')) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    preview.html('<img src="' + e.target.result + '" style="max-width:200px; max-height:100px;" class="img-fluid" />');
                };
                reader.readAsDataURL(file);
            } else if (fileType === 'application/pdf') {
                var fileURL = URL.createObjectURL(file);
                preview.html('<embed src="' + fileURL + '" type="application/pdf" width="200px" height="100px" />');
            } else if (
                fileType === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' ||
                fileType === 'application/msword'
            ) {
                preview.html('<p><i class="bi bi-file-earmark-word"></i> ' + file.name + '</p>');
            } else {
                preview.html('<p class="text-danger">Unsupported file type</p>');
            }
        });
    });

    $(document).ready(function () {
        $('#dispute_files').on('change', function () {
            var file = this.files[0];
            var preview = $('#dispute_preview');
            preview.empty(); 
            if (!file) return;
            var fileType = file.type;
            if (fileType.startsWith('image/')) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    preview.html('<img src="' + e.target.result + '" style="max-width:200px; max-height:100px;" class="img-fluid" />');
                };
                reader.readAsDataURL(file);
            } else if (fileType === 'application/pdf') {
                var fileURL = URL.createObjectURL(file);
                preview.html('<embed src="' + fileURL + '" type="application/pdf" width="200px" height="100px" />');
            } else if (
                fileType === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' ||
                fileType === 'application/msword'
            ) {
                preview.html('<p><i class="bi bi-file-earmark-word"></i> ' + file.name + '</p>');
            } else {
                preview.html('<p class="text-danger">Unsupported file type</p>');
            }
        });
    });

    $(document).ready(function () {
        $('#approved_e_signature').on('change', function () {
            var file = this.files[0];
            var preview = $('#approved_preview');
            preview.empty(); 
            if (!file) return;
            var fileType = file.type;
            if (fileType.startsWith('image/')) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    preview.html('<img src="' + e.target.result + '" style="max-width:200px; max-height:100px;" class="img-fluid" />');
                };
                reader.readAsDataURL(file);
            } else if (fileType === 'application/pdf') {
                var fileURL = URL.createObjectURL(file);
                preview.html('<embed src="' + fileURL + '" type="application/pdf" width="200px" height="100px" />');
            } else if (
                fileType === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' ||
                fileType === 'application/msword'
            ) {
                preview.html('<p><i class="bi bi-file-earmark-word"></i> ' + file.name + '</p>');
            } else {
                preview.html('<p class="text-danger">Unsupported file type</p>');
            }
        });
    });

    $(document).ready(function () {
        $('#e_signature_credit_input').on('change', function () {
            const file = this.files[0];
            const preview = $('#invoice_img_preview');
            preview.hide(); 
            if (!file) return;
            const fileType = file.type;
            const fileName = file.name.toLowerCase();
            preview.replaceWith('<div id="invoice_img_preview_container"></div>');
            if (fileType.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    $('#invoice_img_preview_container').html(
                        '<img src="' + e.target.result + '" style="max-width: 200px; max-height: 100px;" class="img-fluid" />'
                    );
                };
                reader.readAsDataURL(file);
            } else if (fileType === 'application/pdf') {
                const fileURL = URL.createObjectURL(file);
                $('#invoice_img_preview_container').html(
                    '<embed src="' + fileURL + '" type="application/pdf" width="200px" height="100px" />'
                );
            } else if (fileName.endsWith('.docx')) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    mammoth.convertToHtml({ arrayBuffer: e.target.result })
                        .then(function (result) {
                            $('#invoice_img_preview_container').html(
                                '<div style="border:1px solid #ddd; padding:10px;">' + result.value + '</div>'
                            );
                        })
                        .catch(function (err) {
                            $('#invoice_img_preview_container').html(
                                '<p class="text-danger">Error reading DOCX: ' + err.message + '</p>'
                            );
                        });
                };
                reader.readAsArrayBuffer(file);
            } else {
                $('#invoice_img_preview_container').html(
                    '<p class="text-danger">Unsupported file type: ' + file.name + '</p>'
                );
            }
        });
    });

	$(document).ready(function() {
        // $('#invoice_entering_process_filter').hide();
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

    $(document).ready(function () {
        $('.invoice_category').each(function () {
            if ($(this).val()) {
                $(this).trigger('change');
            }
        });
    });

    $(document).ready(function () {
        $('#upload_invoice').on('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;
            const fileType = file.type;
            const fileName = file.name.toLowerCase();
            const previewContainer = $('#invoice-preview');
            const previewContent = $('#invoice-preview-content');
            previewContent.html(''); 
            const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
            if (!allowedTypes.includes(fileType)) {
                previewContainer.hide();
                alert('Only PDF, JPG, JPEG, and PNG files are allowed.');
                $(this).val(''); 
                return;
            }
            const fileURL = URL.createObjectURL(file);
            if (fileType === 'application/pdf') {
                previewContent.html(`<iframe src="${fileURL}" width="100%" height="400px"></iframe>`);
            } else if (fileType.startsWith('image/')) {
                previewContent.html(`<img src="${fileURL}" alt="Image Preview" class="img-fluid" style="max-height: 400px;" />`);
            }
            previewContainer.show();
        });
    });

    $('#upload_relevant_documents').on('change', function () {
        $('#file-preview-area').empty();
        const files = this.files;
        $.each(files, function (index, file) {
            const ext = file.name.split('.').pop().toLowerCase();
            const reader = new FileReader();
            const previewBlock = $('<div class="me-2 mb-2 text-center d-inline-block"></div>').css({ width: '100px' });
            const fileName = $('<div style="font-size: 10px; word-break: break-word;"></div>').text(file.name.substring(0, 10) + '...');
            if (['jpg', 'jpeg', 'png'].includes(ext)) {
                reader.onload = function (e) {
                    const img = $('<img>').attr('src', e.target.result)
                        .addClass('img-thumbnail')
                        .css({ width: '100px', height: '100px', objectFit: 'cover' });
                    previewBlock.append(img).append(fileName);
                    $('#file-preview-area').append(previewBlock);
                };
                reader.readAsDataURL(file);
            } else if (ext === 'pdf') {
                const objectUrl = URL.createObjectURL(file);
                const pdf = $('<embed>').attr('src', objectUrl)
                    .attr('type', 'application/pdf')
                    .css({ width: '100px', height: '100px' });
                previewBlock.append(pdf).append(fileName);
                $('#file-preview-area').append(previewBlock);
            } else if (['doc', 'docx'].includes(ext)) {
                const wordIcon = $('<i class="fa fa-file-word text-primary"></i>')
                    .css({ fontSize: '40px', lineHeight: '100px' });
                previewBlock.append(wordIcon).append(fileName);
                $('#file-preview-area').append(previewBlock);
            } else {
                previewBlock.append('<span style="font-size:12px;">Unsupported</span>').append(fileName);
                $('#file-preview-area').append(previewBlock);
            }
        });
    });

    $(document).ready(function () {
        $('#term').on('change', function () {
            var selectedTerm = $(this).val();
            if (selectedTerm == 8) {
                $('.other_term').removeClass('d-none'); 
                $('#term').closest('.col-lg-6').removeClass('col-lg-6').addClass('col-lg-3');
            } else {
                $('.other_term').addClass('d-none'); 
                $('#term').closest('.col-lg-3').removeClass('col-lg-3').addClass('col-lg-6');
            }
        });
    });
        
    $('label[for="received_via"]').on('click', function(e) {
        e.preventDefault(); 
        $('#received_via').click(); 
    });

    $(document).ready(function () {
        $('#docket_upload').on('change', function () {
            previewFile(this, '#docket_preview');
        });
        $('#diary_upload').on('change', function () {
            previewFile(this, '#diary_preview');
        });
        $('#purchase_order_upload').on('change', function () {
            previewFile(this, '#purchase_order_preview');
        });
        function previewFile(input, previewSelector) {
            const file = input.files[0];
            const $preview = $(previewSelector);
            $preview.empty();
            if (!file) return;
            const fileType = file.type;
            if (fileType.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    $preview.html(`<img src="${e.target.result}" class="img-fluid border rounded" style="height: 200px;">`);
                };
                reader.readAsDataURL(file);
            } else if (fileType === 'application/pdf') {
                const fileURL = URL.createObjectURL(file);
                $preview.html(`<iframe src="${fileURL}" width="100%" height="300px" class="border rounded"></iframe>`);
            } else {
                $preview.html(`<p class="text-muted">Unsupported file type: ${file.name}</p>`);
            }
        }
    });

    $(document).ready(function () {
        function toggleOtherTerm() {
            if ($('#term').val() == 8) {
                $('.other_term').removeClass('d-none');
            } else {
                $('.other_term').addClass('d-none');
            }
        }
        toggleOtherTerm();
        $('#term').on('change', toggleOtherTerm); 
    });

    $(document).ready(function () {
        const $dropZone = $('#custom-received-box');
        const $fileInput = $('#received_via');
        const $preview = $('#file-preview');
        $dropZone.on('click', function () {
            $fileInput.click();
        });
        $dropZone.on('dragover', function (e) {
            e.preventDefault();
            e.originalEvent.dataTransfer.dropEffect = 'copy';
            $dropZone.css({
                'border-color': 'green',
                'background-color': '#f0fff0'
            });
        });
        $dropZone.on('dragleave', function (e) {
            e.preventDefault();
            $dropZone.css({
                'border-color': '',
                'background-color': ''
            });
        });
        $dropZone.on('drop', function (e) {
            e.preventDefault();
            $dropZone.css({
                'border-color': '',
                'background-color': ''
            });
            const files = e.originalEvent.dataTransfer.files;
            if (files.length) {
                const file = files[0];
                if (validateFile(file)) {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    $fileInput[0].files = dt.files;
                    showPreview(file);
                } else {
                    alert("Only PDF and image extention files are allowed.");
                }
            }
        });
        $fileInput.on('change', function () {
            const file = this.files[0];
            if (file) {
                if (validateFile(file)) {
                    showPreview(file);
                } else {
                    alert("Only PDF and image files (JPG, JPEG, PNG) are allowed.");
                    $(this).val('');
                    $preview.hide().html('');
                }
            }
        });
        $(document).on('click', '#remove-file', function (e) {
            e.stopPropagation(); 
            $preview.hide().html('');
            $fileInput.val('');
        });
        function validateFile(file) {
            return (
                file.type === 'application/pdf' || file.type === 'application/msword' || file.type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' || file.type.startsWith('image/')
            );
        }
        function showPreview(file) {
            $preview.hide().html('');
            const fileURL = URL.createObjectURL(file);
            if (file.type === 'application/pdf') {
                $preview.html(`
                    <iframe src="${fileURL}" class="preview-pdf"></iframe>
                    <div><i class="fas fa-file-pdf"></i> ${file.name}
                    <span class="remove-file" id="remove-file">❌</span></div>
                `);
            } else if (file.type.startsWith('image/')) {
                $preview.html(`
                    <img src="${fileURL}" class="preview-image" alt="Preview"/>
                    <div><i class="fas fa-image"></i> ${file.name}
                    <span class="remove-file" id="remove-file">❌</span></div>
                `);
            } else if ( file.type === 'application/msword' || file.type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' ) { 
                $preview.html(`
                    <div class="docx-preview">
                        <i class="fas fa-file-word" style="font-size: 24px; color: #2B579A;"></i> ${file.name}
                        <span class="remove-file" id="remove-file">❌</span>
                        <p class="text-muted mt-2">Preview not available. Will be uploaded as is.</p>
                    </div>
                `);
            }
            $preview.show();
        }
    });

    $(document).ready(function () {
        $('.invoice_inc_gst').on('keyup', function () {
            let invoiceVal = parseFloat($(this).val());
            let row = $(this).closest('.form-group');
            if (!isNaN(invoiceVal)) {
                let exGst = invoiceVal / 1.1;
                row.parent().next().find('.invoice_exc_gst').val(exGst.toFixed(2));
            } else {
                row.parent().next().find('.invoice_exc_gst').val('');
            }
        });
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
                if(response.status == 'success'){
                    obj.parent().next('td').find('select').prop('disabled',false);
                    var selectElement = obj.parent().next('td').find('select');
                    var selectedItemId = obj.data('item');
                    selectElement.find('option:not(:first)').remove();
                    selectElement.append(response.html);
                    if (selectedItemId) {
                        selectElement.val(selectedItemId);
                    }
                }
            }
        });
    });

    $(document).ready(function () {
        function toggleFields(status) {
            if (status === 'approved') {
                $('#e_signature_fields').show();
                $('#payment_type').val('');
                $('#approved_value_group, #due_value_group, #part_payment_note_group, #approved_e_signature_group').slideUp();
            } else {
                $('#e_signature_fields').hide();
            }
        }
        toggleFields($('#approved_status').val());
        $('#approved_status').on('change', function () {
            toggleFields($(this).val());
        });
    });

    $(document).ready(function () {
        function toggleFields() {
            var approvedStatus = $('#approved_status').val();
            var disputeType = $('#payment_type').val();
            if (approvedStatus === 'approved') {
                $('#approve_fields').show();
                $('#dispute_fields').hide();
                $('select[name="status"]').prop('required', true);
            } else if (approvedStatus === 'disputed') {
                $('#approve_fields').hide();
                $('select[name="status"]').prop('required', false);
            } else {
                $('#approve_fields, #dispute_fields').hide();
                $('select[name="status"]').prop('required', false);
            }
            $(document).ready(function () {
                $('#approved_status').on('change', function () {
                    const approvedStatus = $(this).val();
                    if (approvedStatus === 'approved') {
                        $('select[name="status"]').val('1');
                        $('#approve_fields').show(); 
                    } 
                });
            });
            
            $(document).ready(function () {
                $('#approved_status').on('change', function () {
                    const approvedStatus = $(this).val();
                    if (approvedStatus === 'disputed') {
                        $('#payment_type').closest('.col-lg-12').show();
                        if (!$('#payment_type').val()) {
                            $('#payment_type').val('approved_for_part_payment');
                        }
                    } else {
                        $('#payment_type').val('');
                        $('#payment_type').closest('.col-lg-12').hide();
                    }
                });
                $('#approved_status').trigger('change');
            });
            if (disputeType === 'approved_for_payment' || disputeType === 'approved_for_part_payment') {
                $('#approved_value_group').show();
                $('#approved_value').prop('required', true);
            } else {
                $('#approved_value_group').hide();
                $('#approved_value').prop('required', false);
            }
            if (disputeType === 'approved_for_part_payment') {
                $('#due_value_group').show();
                $('#part_payment_note_group').show();
                $('#due_value, #payment_note').prop('required', true);
            } else {
                $('#due_value_group, #part_payment_note_group').hide();
                $('#due_value, #payment_note').prop('required', false);
            }
            if (disputeType === 'approved_for_payment' || disputeType === 'approved_for_void') {
                $('#approved_e_signature_group').show();
            } else {
                $('#approved_e_signature_group').hide();
            }
        }
        toggleFields();
        $('#approved_status, #payment_type').on('change', function () {
            toggleFields();
        });
    });

    $(document).ready(function () {
        $('#invoice_value, #approved_value').on('blur', function () {
            let val = $(this).val();
            if (val) {
                let formatted = parseFloat(val).toFixed(2);
                $(this).val(formatted);
            }
        });
    });

    $(document).ready(function () {
        $('#approved_status').on('change', function () {
            if ($(this).val() === 'approved') {
                $('#approve_fields, #e_signature_fields').slideDown();
            } else {
                $('#approve_fields, #e_signature_fields').slideUp();
            }
        });
        if ($('#approved_status').val() === 'approved') {
            $('#approve_fields, #e_signature_fields').show();
        }
    });
	
    $(document).ready(function() {
        $('#new_caim_value_approved').change(function() {
            let newClaimVal = parseFloat($('#new_claim_label').text()) || 0;
            let approvedVal = parseFloat($('#approved_value').val()) || 0;
            if ($(this).is(':checked')) {
                let updatedVal = approvedVal + newClaimVal;
                $('#approved_value').val(updatedVal); // Update approved value
                $('#new_claim_label').text('');        // Clear the label
                $('#new_claim_value').val(0);          // Set hidden input to 0
            } else {
                $('#new_claim_label').text('');        // Clear the label
                $('#new_claim_value').val('');         // Reset hidden input
            }
        });
    });
        
    $(document).ready(function () {
        function toggleDisputeFields() {
            let status = $('#approved_status').val();
            if (status === 'disputed') {
                $('#dispute_payment_type_update').show();
            } else {
                $('#dispute_payment_type_update').hide();
            }
        }
        toggleDisputeFields();
        $('#approved_status').change(function () {
            toggleDisputeFields();
        });
    });

    $(document).ready(function () {
        $('#approved_status').on('change', function () {
            if ($(this).val() === 'disputed') {
                $('#dispute_fields, #dispute_payment_type_update').slideDown();
            } else {
                $('#dispute_fields, #dispute_payment_type_update').slideUp();
            }
        });
        if ($('#approved_status').val() === 'disputed') {
            $('#dispute_fields, #dispute_payment_type_update').show();
        }
    });

	$(document).ready(function () {
        function toggleInvoiceFields() {
            let invoiceVal = ($('#invoice_value').val() || '').trim();
            if (invoiceVal !== '') {
                $('#value_0').prop('disabled', false);
                $('#add_more_btn').prop('disabled', false);
            } else {
                $('#value_0').prop('disabled', true);
                $('#add_more_btn').prop('disabled', true);
            }
        }
        $('#invoice_value').on('input', function () {
            toggleInvoiceFields();
        });
        toggleInvoiceFields();
    });

    function fetchLiveInvoiceValue(invoiceId) {
        let url = getInvoiceValueUrl.replace(':invoiceId', invoiceId);
        let selectedOption = $('#payment_type').find('option:selected');
        let disputeType = selectedOption.val();
        $.ajax({
            url: url,
            type: 'GET',
            success: function (response) {
                if (disputeType === 'approved_for_payment') {
                    if (response.invoice_value !== undefined) {
                        $('#approved_value').val(response.invoice_value);
                    } 
                } else {
                    if (response.approved_value !== undefined) {
                        $('#approved_value').val(response.approved_value);
                    } 
                }
            },
            error: function (xhr, status, error) {
                console.error('Failed to fetch live value.', status, error);
            }
        });
    }

    $(document).ready(function () {
        $('#approved_value').on('keyup', function () {
            let that = $(this);
            let approved_value = parseFloat(that.val());
            let total_invoice_value = parseFloat(
                that.closest('#dispute_payment_type_update')
                    .find('#payment_type option:selected')
                    .data('value')
            );
            if (!isNaN(approved_value) && approved_value > total_invoice_value) {
                toastr.error('Approved value cannot be greater than Total Invoice Value: ' + total_invoice_value);
                that.val('');
                $('#due_value').val('');
                return;
            }
            if (!isNaN(approved_value) && !isNaN(total_invoice_value)) {
                let due_value = total_invoice_value - approved_value;
                $('#due_value').val(due_value.toFixed(2));
            } else {
                $('#due_value').val('');
            }
        });
    });

    $(document).ready(function () {
        $(document).on('focusin', '.invoice_value', function () {
            $(this).data('previous', $(this).val());
        });
        $(document).on('keyup change', '.invoice_value', function () {
            let totalInvoiceInput = $('#invoice_value');
            if (!totalInvoiceInput.length) {
                console.error('#invoice_value input not found');
                return;
            }
            let total_invoice_value_raw = totalInvoiceInput.val();
            if (!total_invoice_value_raw || typeof total_invoice_value_raw !== 'string') {
                return;
            }
            let total_invoice_value = parseFloat(total_invoice_value_raw.trim());
            if (isNaN(total_invoice_value)) return;
            let sum = 0;
            $('.invoice_value').each(function () {
                let val = parseFloat($(this).val());
                if (!isNaN(val)) {
                    sum += val;
                }
            });
            if (sum > total_invoice_value) {
                let previous = $(this).data('previous') || '';
                $(this).val(previous);
                    Invoice.InvoiceTotalCalculation();
                toastr.error('Sum of item values cannot exceed Total Invoice Value: ' + total_invoice_value.toFixed(2));
            } else {
                $(this).data('previous', $(this).val());
            }
        });
    });
        
    $(document).ready(function () {
        function handleDisputePaymentTypeChange() {
            let selectedOption = $('#payment_type').find(':selected');
            let paymentType = selectedOption.val();
            let rawValue = selectedOption.data('value');
            let invoiceId = selectedOption.data('invoice-id');
            let formattedValue = rawValue !== undefined ? parseFloat(rawValue).toFixed(2) : '';
            $('#approved_value, #payment_note, #approved_e_signature').prop('required', false);
            if (paymentType === 'approved_for_payment') {
                $('#approved_value_group, #part_payment_note_group, #approved_e_signature_group').slideDown();
                $('#due_value_group').slideUp();
                $('#approved_value').prop('readonly', true);
                fetchLiveInvoiceValue(invoiceId);
            } 
            else if (paymentType === 'approved_for_part_payment') {
                $('#approved_value_group, #due_value_group, #part_payment_note_group, #approved_e_signature_group').slideDown();
                $('#approved_value').prop('readonly', false);
                fetchLiveInvoiceValue(invoiceId);
            } 
            else if (paymentType === 'approved_for_void') {
                $('#approved_value_group, #due_value_group').slideUp();
                $('#part_payment_note_group, #approved_e_signature_group').slideDown();
            } 
            else {
                $('#approved_value_group, #due_value_group, #part_payment_note_group, #approved_e_signature_group').slideUp();
            }
        }
        handleDisputePaymentTypeChange();
        $('#payment_type').on('change', handleDisputePaymentTypeChange);
    });
        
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
            if(mode == 'edit'){
                if ($(this).hasClass('item')) {
                    $(this).prop('disabled', true);
                    $(this).find('option:not(:first)').remove();
                }
            }
        });
        row.find('.add-more-invoice-value').replaceWith('<a href="javascript:void(0)" class="btn btn-danger remove-invoice-value"><i class="fa fa-trash"></i></a>');
        $('#invoice_table_list').append(row);
        $('#invoice_total_row').remove();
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
        
        $("#date_entered").flatpickr({
            dateFormat: 'd-m-Y',
            minDate: "today",
            maxDate: "today",
            defaultDate: "today",
            clickOpens: false
        });
        $("#due_date").flatpickr({dateFormat:'d-m-Y',minDate: "today"});
        $("#invoice_date").flatpickr({
            dateFormat: 'd-m-Y',
            maxDate: "today",
            allowInput: false
        });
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
                } else if(response.success == false){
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
        let columns     = [{"mData": "date_entered"},{"mData": "invoice_date"},{"mData": "invoice_number"},{"mData": "invoice_amount"},{"mData": "supplier_name"},{"mData": "approved_status"},{"mData": "comment"},{"mData": "status"},{"mData": "action"}];
        var count       = $(table).data('count');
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
                }
            ],
            orderCellsTop: true,
            order: [[0, 'desc']],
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
                .columns([0,1,2,3,4])
                .eq(0)
                .each(function (colIdx) {
                    var cell = $(table).find('.filters th').eq(
                        $(api.column(colIdx).header()).index()
                    );
                    var title   = $(cell).text();
                    $(cell).html('<input type="text" id="invoice_entering_process_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');
                    $(table).find(
                        '#invoice_entering_process_'+colIdx,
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
            $("#invoice_total_val").text('$ ' + grand_total);
            $("#total_invoice_amount").val(grand_total);
        }else{
            $("#total_invoice_amount").val('');
        }
    },

    AddDocket:function(){
        $(document).delegate(".invoice_add_docket", "click", function(){
            $("#add-docket").modal('show');
            $("#docket-button").hide();
            var action   = $(this).data('route');
            var docketid = $("#docket_ids").val();
            console.log('docketid',docketid);
            let ids = '';
            if (docketid !== undefined && docketid !== '') {
                const idArray = docketid.split(',');
                ids = idArray.join(',');
            }
            Invoice.InvoiceModalListByType('docket',action,ids);
        });
    },

    AddDiary:function(){
        $(document).delegate(".invoice_add_diary_entry", "click", function(){
            $("#add-diary").modal('show');
            $("#diary-button").hide();
        });
    },

    InvoiceModalListByType:function(type,action,ids){
        $.ajax({
            type: "POST",
            url: action,
            data:{'type':type,'ids':ids},
            dataType: "json",
            success: function(response) {
                if(response.success == true){
                    if(type == 'docket'){
                        $("#docket_list").empty();
                        $("#docket_list").html(response.html);
                        $("#docket-button").show();
                    }
                }else{
                    if(type == 'docket'){
                        $("#docket_list").empty();
                    }
                }
            }
        });
    },

    AddDocketAttached:function(){
        var selectedDockets = []; 
        $(document).delegate(".add_to_invoice", "change", function(){
            var checkboxValue = $(this).val();
            if ($(".add_to_invoice:checked").length === 0) {
              $(".error-message").empty();
              $(".error-message").html('<p>Please select at least one docket to add to the invoice.</p>');
            } else {
                $(".error-message").empty();
                if ($(this).is(":checked")) {
                    selectedDockets.push(checkboxValue);
                } else {
                    var index = selectedDockets.indexOf(checkboxValue);
                    if (index !== -1) {
                    selectedDockets.splice(index, 1);
                    }
                }
            }
        });
          
        $(document).delegate(".docket_attached", "click", function(){
            if (selectedDockets.length === 0) {
                $(".error-message").empty();
                $(".error-message").html('<p>Please select at least one docket to add to the invoice.</p>');
                return;
            } else {
                $(".error-message").empty();
                var uniqueSelectedDockets = Array.from(new Set(selectedDockets));
                $(document).find('.invoice_add_docket').empty();
                $(document).find('.invoice_add_docket').html('Docket Attached ('+uniqueSelectedDockets.length+') <i class="fas fa-check-circle"></i>');
                $(document).find('.invoice_add_docket').attr('data-docketid',uniqueSelectedDockets);
                $("#docket_ids").val(uniqueSelectedDockets);
                $("#add-docket").modal('hide');
            }
        });
    }
}



