import { diaryProductValidation } from './diary_product_main.js';


$(document).ready(function () {
    $.ajaxSetup({
       headers: {
          'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
       }
    });

     // Subcontractor list
     diaryProductValidation.DiaryProductValidation('diary-product-add');
     diaryProductValidation.DiaryProductValidation('diary-product-edit');
     diaryProductValidation.tooltip();
});

$(document).ready(function() {
    $('#diary_product_list_table').DataTable({
        "searching": true,  // enables live search
        "paging": true,
        "ordering": true,
        "info": true,
        "columnDefs": [
            { "orderable": false, "targets": 3 } // disable ordering for Action column
        ]
    });
});

$(document).on('change', '.status-toggle', function () {
    let productId = $(this).data('id');
    console.log("Product ID:", productId); // Debugging line
    let status = $(this).prop('checked') ? 1 : 0;

    $.ajax({
        url: diaryProductChangeStatusURL,
        type: "POST",
        data: {
            // _token: "{{ csrf_token() }}",
            id: productId,
            status: status
        },
        success: function (response) {
            if(response.success){
                toastr.success(response.message);
            } else {
                toastr.error("Something went wrong!");
            }
        }
    });
});