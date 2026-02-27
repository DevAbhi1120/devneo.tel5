import { Diary } from './diary_custom.js';

$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
        }
    });
    Diary.MainDatatable();
    Diary.InitializeDatatable();
    Diary.InitializePlantDatatable();
    Diary.InitializeMaterialDatatable();
    Diary.AddNewDiaryValidation();
    Diary.ProjectOnchange();
    Diary.DiaryAdd();
    Diary.LabourType();
});




$(document).ready(function() {
    $('#categorySelect').on('change', function() {
        var categoryId = $(this).val();
        $.ajax({
            url: getProductUrl,
            method: 'POST',
            data: { categoryId: categoryId },
            success: function(data) {
                $('#productSelect').empty();
                if (data.length > 0) {
                    $.each(data, function(index, product) {
                        $('#productSelect').append($('<option>', {
                            value: product.id,
                            text: product.name
                        }));
                    });
                } else {
                    $('#productSelect').append($('<option>', {
                        value: '',
                        text: 'No products available'
                    }));
                }
            },
            error: function(xhr, textStatus, errorThrown) {
                console.error('Error: ' + errorThrown);
            }
        });
    });


    const items = [
        { checkboxId: '#leg_rammer_1_checkbox', supplierId: '#leg_rammer_1_supplier' },
        { checkboxId: '#quick_fill_checkbox', supplierId: '#quick_fill_supplier' },
        { checkboxId: '#leg_rammer_2_checkbox', supplierId: '#leg_rammer_2_supplier' },
        { checkboxId: '#vibe_plate_1_checkbox', supplierId: '#vibe_plate_1_supplier' },
        { checkboxId: '#dpu_checkbox', supplierId: '#dpu_supplier' },
        { checkboxId: '#vibe_plate_2_checkbox', supplierId: '#vibe_plate_2_supplier' },
        { checkboxId: '#toilet_checkbox', supplierId: '#toilet_supplier' },
        { checkboxId: '#site_office_large_checkbox', supplierId: '#site_office_large_supplier' },
        { checkboxId: '#toilet_block_checkbox', supplierId: '#toilet_block_supplier' },
        { checkboxId: '#internet_checkbox', supplierId: '#internet_supplier' },
        { checkboxId: '#site_office_small_checkbox', supplierId: '#site_office_small_supplier' },
        { checkboxId: '#printer_checkbox', supplierId: '#printer_supplier' }
    ];

    // Hide all supplier dropdowns initially
    items.forEach(item => $(item.supplierId).hide());

    // Function to toggle supplier dropdown visibility
    function toggleSupplier(checkboxId, supplierId) {
        $(checkboxId).on('change', function() {          
            if ($(this).is(':checked')) {
                $(supplierId).show(); // Show dropdown if checkbox is checked
            } else {
                $(supplierId).hide(); // Hide dropdown if checkbox is unchecked
            }
        });

        // Initialize visibility based on checkbox state on page load
        if ($(checkboxId).is(':checked')) {
            $(supplierId).show(); // Show if initially checked
        } else {
            $(supplierId).hide(); // Hide if initially unchecked
        }
    }

    // Initialize toggle functionality for each item
    items.forEach(item => toggleSupplier(item.checkboxId, item.supplierId));
});
