$(document).ready(function () {   

    $('#contract_list_table').dataTable({
        columnDefs: [
            { orderable: false, targets: [5] }
        ]
    });

   
    $('#expiry_date').flatpickr({dateFormat:'d-m-Y',minDate:'today'});
      

   if ($(document).find('section.content.edit').length > 0) {
         $('#training_file').dropify({
             messages: {
                'default': 'Update File',
                'remove': 'Remove',
             },
             defaultFile: imgUrl,
         });
      } else {
         $('#training_file').dropify({
             messages: {
                'default': 'Add File',
                'remove': 'Remove',
             },
         });
      }
 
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


      $('.delete-record').on('click', function (e) {
            e.preventDefault();
            var recordId = $(this).data('id');
        
            if (confirm('Are you sure you want to delete this training register?')) {
               $.ajax({
                    url: deleteurl,
                    type: 'POST',
                    data: { id: recordId }, // Include the recordId in the request data
                    success: function (response) {
                        toastr.success(response.message);                       
                    },
                    error: function (xhr) {
                        alert('Error: ' + xhr.responseText);
                    }
                });
            }
      });

 });