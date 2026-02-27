$(document).ready(function () {
    $.ajaxSetup({
       headers: {
          'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
       }
    });

    $('#products_category_list_datatable').DataTable();
    $('#products_list_datatables').DataTable();



   $(".add_new_category").click(function () {
      $("#add_new_category").modal("show");
   });

    $(".add_new_product").click(function () {
        $("#add_new_product").modal("show");
    });

    $(".edit_category").click(function() {
        var categoryId = $(this).data("category-id");
        $.ajax({
            type: 'POST',
            url: getCategoryDataUrl,
            data: {
                'category_id': categoryId
            },
            success: function(data) {
                $("#edit_category_modal").modal('show'); // Show the modal
                $("#category_name").val(data.data.name); // Set the category name in the input field or any other suitable element
                $("#category_id").val(categoryId);
            },
            error: function(error) {
                console.log(error);
            }
        });
    });

    $(".edit_product").click(function() {
        var productId = $(this).data("product-id");
        $.ajax({
            type: 'POST',
            url: getProductDataUrl,
            data: {
                'product_id': productId
            },
            success: function(data) {
                $("#edit_product_configuration").modal('show'); // Show the modal
                $("#product_name").val(data.data.name); // Set the product name in the input field
                $("#edit_product_category").val(data.data.category_id); // Pre-select the category
                $('#edit_product_id').val(productId)
               
            },
            error: function(error) {
                console.log(error);
            }
        });
    });

        $(document).on('click', '.delete_product', function(){

            var productId = $(this).data('product-id');
            if (confirm('Are you sure you want to delete this product?')) {
                $.ajax({
                    url: deleteProductDataUrl, // Replace with your delete route
                    type: 'POST',
                    data:{'product_id':productId},
                    success: function(response) {
                        $.toast({
                            heading: '',
                            text: response.message,
                            position: 'top-right',
                            loaderBg: '#bb2d3b',
                            icon: 'success',
                            hideAfter: 3500,
                            stack: 6,
                         });
                         setTimeout(function() {
                            location.reload();
                        }, 3000);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error deleting product:', error);
                    }
                });
            }
        });



    $('.delete_product_category').on('click', function() {
        var categoryId = $(this).data('category-id');
        if (confirm('Are you sure you want to delete this Category?')) {
            $.ajax({
                url: deleteProductCategoryDataUrl, // Replace with your delete route
                type: 'POST',
                data:{'category_id':categoryId},
                success: function(response) {
                    $.toast({
                        heading: '',
                        text: response.message,
                        position: 'top-right',
                        loaderBg: '#bb2d3b',
                        icon: 'success',
                        hideAfter: 3500,
                        stack: 6,
                     });
                     setTimeout(function() {
                        location.reload();
                    }, 3000);
                },
                error: function(xhr, status, error) {
                    console.error('Error deleting product:', error);
                }
            });
        }
    });





});
