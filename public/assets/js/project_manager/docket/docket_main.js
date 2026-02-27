export const docket = {
   DocketValidation:function(form_name){
      //$("#docket_date").flatpickr({dateFormat:'d-m-Y'});
      //$("#submitted_date").flatpickr({dateFormat:'d-m-Y',defaultDate: new Date(),});
      $("#docket_date").flatpickr({dateFormat:'d-m-Y',maxDate:"today",defaultDate: "today"});
    //   $("#submitted_date").flatpickr({dateFormat:'d-m-Y',minDate:"today",defaultDate: "today"});
        let existingDate = $("#submitted_date").val(); 
        if (!existingDate) {
            const today = new Date();
            const dd = String(today.getDate()).padStart(2, '0');
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const yyyy = today.getFullYear();
            existingDate = `${dd}-${mm}-${yyyy}`;
            $("#submitted_date").val(existingDate); 
        }

        $("#submitted_date").flatpickr({
            dateFormat: "d-m-Y",
            defaultDate: existingDate,
            minDate: existingDate,
            maxDate: existingDate,
            allowInput: false,
            clickOpens: false
        });
      $("#docket_date_edit").flatpickr({dateFormat:'d-m-Y',minDate:"today"});
      $("#submitted_date_edit").flatpickr({dateFormat:'d-m-Y',minDate:"today"});

      $(document).ready(function(){
         $('.dropify').dropify();
      });
      
      let approval_e_signature_file = $('#approval_e_signature_file').val() === "1";

      console.log('approval_e_signature_file',approval_e_signature_file)


      $.validator.addMethod("multiFileRequired", function(value, element) {
         return element.files.length > 0;
      }, "Please upload at least one docket file.");



      // Setup validation rules
      let docketRules = {
           docket_number: { required: true },
           docket_date: { required: true },
           supplier: { required: true },
           submitted_date: { required: true },
           job_code: { required: true },
           sub_contractor: { required: true },
           is_invoice: { required: true },
           category: { required: true },
           manager_id: { required: true },
           invoice_id: { required: true },
           project_number: { required: true },
      };

      

      let docketMessages = {
           docket_number: { required: "Please enter docket number" },
           docket_date: { required: "Please select docket date" },
           supplier: { required: "Please select supplier" },
           job_code: { required: "Please select cost code" },
           sub_contractor: { required: "Please select cartage provider" },
           is_invoice: { required: "Please check add invoice" },
           category: { required: "Please select category" },
           manager_id: { required: "Please select manager" },
           invoice_id: { required: "Please allocate invoice" },
           project_number: { required: "Please select project number" },
      };

      if(form_name == "docket-add") {
        docketRules['docket_file[]'] = { multiFileRequired: true };
        docketMessages['docket_file'] = { multiFileRequired: "Please upload docket file" };

        docketRules.e_signature_file = { required: true };
        docketMessages.e_signature_file = { required: "Please upload e-signature file" };
      }  

       if (!approval_e_signature_file) {
           docketRules.approval_e_signature_file = { required: true };
           docketMessages.approval_e_signature_file = { required: "Please upload approval signature file" };
       }

      $("form[name='" + form_name + "']").validate({
           ignore: "[contenteditable='true'].fr-element.fr-view",
           rules: docketRules,
           messages: docketMessages,
           errorPlacement: function(error, element) {
                // For Dropify file fields, place error below the dropify wrapper
                if (element.hasClass('dropify')) {
                    element.closest('.dropify-wrapper').after(error);
                } else {
                    error.insertAfter(element);
                }
            }
      });
   },

   IsInvoiceValidation:function(){
      $('input[name="is_invoice"]').on('change', function() {
            $('input[name="is_invoice"]').not(this).prop('checked', false);
      });
   },
   tooltip:function(){
      $('.action-tooltip').tooltip();
   }
};

$(document).ready(function () {
    // Loop through all fields with the class 'edit-field'
    $('.edit-field').each(function () {
        // For text, textarea, and select fields, check if they have a value
        if ($(this).is('input[type="text"], textarea, select') && $(this).val() !== '' || 
            // For checkboxes and radio buttons, check if they are checked
            $(this).is('input[type="checkbox"], input[type="radio"]') && $(this).prop('checked')) {
            // Disable the field if it has a value or is checked
            $(this).prop('disabled', true);
        }
    });
});

$(document).ready(function () {

    $('#docket_process_csv').on('click', function () {

        var excludedFields = [7];

        exportTableToCSV('docket_list.csv', 'docket_list_table', excludedFields);

    });

});

function exportTableToCSV(filename, tableId, excludeIndices) {
    var csv = [];
    var rows = document.querySelectorAll('#' + tableId + ' tr');
    rows.forEach(function (row) {
        var rowData = [];
        row.querySelectorAll("th, td").forEach(function (cell, index) {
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

     