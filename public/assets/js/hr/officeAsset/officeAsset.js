$(document).ready(function () {   

    $('#contract_list_table').DataTable({
       columnDefs: [
           { orderable: false, targets: 8 } 
       ]
   });

    $('.editable_rate').keyup(function() {
      var newRate=$(this).val();
      if(previousRate != newRate){
         $('.effective_date').show();
      }else{
         $('.effective_date').hide();
      }
      
      
    });


   $("#date_to_employee").flatpickr({dateFormat:'d-m-Y',minDate:'today'});
   $("#returned_date").flatpickr({dateFormat:'d-m-Y',minDate:'today'});
   $("#effective_date").flatpickr({dateFormat:'d-m-Y',minDate:'today'});
   $('.docket').dropify({
          messages: {
              'default': 'Upload',
              'remove':  'Remove',
          },
        });
    $.ajaxSetup({
       headers: {
          'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
       }
    });  

    // Get all Employees with typing
      $("#employee_name").keyup(function(e){
         e.preventDefault();
         var val=$(this).val();
         $.ajax({
                 url: url,
                 method:"POST",
                 data: {
                    nameVal:val
                 },
                 dataType: "json",
                 success: function (data) {
                    response(data);
                    if (val.trim() === '') {
                        clearSuggestions();
                     }
                 }
             });
      });

      function response(data) {
         var suggestionsDiv = $("#suggestions");
         suggestionsDiv.empty();

         $.each(data, function (index, value) {
            var suggestionItem = $('<div class="suggestion">' + value + '</div>');
            suggestionItem.click(function () {
               // Set the clicked suggestion value to the input field
               $("#employee_name").val(value);

               // Hide the suggestions div
               suggestionsDiv.hide();
            });

            suggestionsDiv.append(suggestionItem);
         });

         suggestionsDiv.show();
      }

      function clearSuggestions() {
         var suggestionsDiv = $("#suggestions");
         suggestionsDiv.empty();
         suggestionsDiv.hide();
      }

      $(document).on('click', function(e) {
          // Check if the clicked element is not within the suggestions or input field
          if (!$(e.target).closest('#suggestions').length && !$(e.target).is('#employee_name')) {
             clearSuggestions();
          }
        });

      $('#asset-assignment-form').submit(function (e) {
         e.preventDefault();
         var assetType = $('#asset_type').val();
         var assetId = $('#asset_id').val();
         $.ajax({
            url: checkEmployeeAssign,
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
             },
            data: { asset_type: assetType, asset_id: assetId },
            success: function (response) {
               // Check the response from the server
               if (response.status === 'assigned') {
                   var empname=response.data.employee_name;
                   var returnedDate=response.data.returned_date;                 

                  $('#show-asset-confirmation-modal').find('.employee-name').text(empname);
                  $('#show-asset-confirmation-modal').find('.returned-date-input').val(returnedDate);

                   $('#show-asset-confirmation-modal').modal('show');
                  //alert('Asset is already assigned. Please choose another asset.');
               } else {
                  // If not assigned, submit the form
                  $('#asset-assignment-form').unbind('submit').submit();
               }
            },
            error: function (error) {
               console.error("Error checking asset assignment:", error);
               // Handle error as needed
            }
         });
      });

 });