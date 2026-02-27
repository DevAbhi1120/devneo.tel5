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

$('.select2').select2();

$(document).ready(function() {
    $(document).on('change', '.categorySelect', function() {
        var categoryId = $(this).val();
        var $row = $(this).closest('tr');
        var $productSelect = $row.find('.productSelect'); 
        $productSelect.html('<option value="">Loading...</option>');
    
        if (categoryId) {
            $.ajax({
                url: getProductUrl, 
                method: 'POST',
                data: { categoryId: categoryId },
                dataType: 'json',
                success: function(data) {
                    $productSelect.empty().append('<option value="">SELECT</option>'); 
                    if (data.length > 0) {
                        $.each(data, function(index, product) {
                            $productSelect.append(`<option value="${product.id}">${product.name}</option>`);
                        });
                    } else {
                        $productSelect.append('<option value="">No products available</option>');
                    }
                },
                error: function(xhr, textStatus, errorThrown) {
                    console.error('Error: ' + errorThrown);
                    $productSelect.html('<option value="">Error loading products</option>');
                }
            });
        } else {
            $productSelect.html('<option value="">SELECT</option>'); 
        }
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

    items.forEach(item => $(item.supplierId).hide());
    function toggleSupplier(checkboxId, supplierId) {
        $(checkboxId).on('change', function() {          
            if ($(this).is(':checked')) {
                $(supplierId).show(); 
            } else {
                $(supplierId).hide(); 
            }
        });
        if ($(checkboxId).is(':checked')) {
            $(supplierId).show(); 
        } else {
            $(supplierId).hide(); 
        }
    }
    items.forEach(item => toggleSupplier(item.checkboxId, item.supplierId));
});

