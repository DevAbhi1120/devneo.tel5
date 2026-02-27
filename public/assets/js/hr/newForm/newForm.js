$(document).ready(function () {

    $('#contract_list_table').dataTable({
        columnDefs: [
            { orderable: false, targets: [6] } // Disable sorting on index 7 and 8
        ]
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

   //hide/show other reason
      $('#reason_for_adjustment').change(function(e){
         var reason=$(this).val();
         if(reason == 'other'){
            $('#other_reason').show();
         }else{
            $('#other_reason').hide();
         }
      });
    
   //Signature
      if ($(document).find('section.content.edit').length > 0) {
         $('#hr_sign').dropify({
             messages: {
                'default': 'Update Signature',
                'remove': 'Remove',
             },
         });
      } else {
         $('#hr_sign').dropify({
             messages: {
                'default': 'Add Signature',
                'remove': 'Remove',
             },
         });
      }


      if ($(document).find('section.content.edit').length > 0) {
         $('#employee_sign').dropify({
             messages: {
                'default': 'Update Signature',
                'remove': 'Remove',
             },
         });
      } else {
         $('#employee_sign').dropify({
             messages: {
                'default': 'Add Signature',
                'remove': 'Remove',
             },
         });
      }

      if ($(document).find('section.content.edit').length > 0) {
         $('#inductor_sign').dropify({
             messages: {
                'default': 'Update Signature',
                'remove': 'Remove',
             },
         });
      } else {
         $('#inductor_sign').dropify({
             messages: {
                'default': 'Add Signature',
                'remove': 'Remove',
             },
         });
      }
     


 });