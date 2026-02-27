export const docket = {
   DocketValidation: function(form_name) {
      $("#docket_date").flatpickr({dateFormat:'d-m-Y', minDate:"today"});
      $("#submitted_date").flatpickr({dateFormat:'d-m-Y', minDate:"today", defaultDate: new Date()});
      $("form[name='"+form_name+"']").validate({
         ignore: "[contenteditable='true'].fr-element.fr-view",
         rules: {
            supplier: {
               required: true
            },
            name: {
               required: true,
               maxlength: 255
            },
            email: {
               required: true,
               email: true,
               maxlength: 255
            },
            date_of_purchase: {
               required: true,
            },
            time_of_purchase: {
               required: false
            },
            name_on_card: {
               required: true,
               maxlength: 255
            },
            card_last_digit: {
               required: true,
               minlength: 4,
               maxlength: 4,
               digits: true
            },
            supplier_distributor: {
               required: true
            },
            service_station_location: {
               required: true,
               maxlength: 255
            },
            project_number: {
               required: true
            },
            asset_filled: {
               required: true,
               maxlength: 255
            },
            asset_number: {
               required: true,
               maxlength: 255
            },
            registration_number: {
               required: true,
               maxlength: 255
            },
            notes: {
               maxlength: 5000
            },
            'upload_photo_of_receipt[]': {
               extension: "jpg,jpeg,png,pdf",
               filesize: 5120 * 1024 // 5MB in bytes
            }
         },
         messages: {
            supplier: {
               required: "Please select supplier"
            },
            name: {
               required: "Please enter your name",
               maxlength: "Name cannot exceed 255 characters"
            },
            email: {
               required: "Please enter your email",
               email: "Please enter a valid email address",
               maxlength: "Email cannot exceed 255 characters"
            },
            date_of_purchase: {
               required: "Please select date of purchase",
            },
            card_last_digit: {
               minlength: "Card last digits must be exactly 4 digits",
               maxlength: "Card last digits must be exactly 4 digits",
               digits: "Card last digits must be numeric"
            },
            service_station_location: {
               maxlength: "Service station location cannot exceed 255 characters"
            },
            asset_filled: {
               maxlength: "Asset filled cannot exceed 255 characters"
            },
            asset_number: {
               maxlength: "Asset number cannot exceed 255 characters"
            },
            registration_number: {
               maxlength: "Registration number cannot exceed 255 characters"
            },
            notes: {
               maxlength: "Notes cannot exceed 5000 characters"
            },
            'upload_photo_of_receipt[]': {
               extension: "Only jpg, jpeg, png, pdf files are allowed",
               filesize: "Each file must not exceed 5MB"
            }
         },
         errorPlacement: function (error, element) {
            if (element.hasClass('select2-hidden-accessible')) {
               error.insertAfter(element.next('.select2'));
            } else if (element.closest('.dropify-wrapper').length) {
               error.insertAfter(element.closest('.dropify-wrapper'));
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
   function updateRemoveButtons() {
      $('.purchase-block').each(function (index) {
            if (index === 0) {
               $(this).find('.remove-purchase').hide(); // Hide remove button on first block
            } else {
               $(this).find('.remove-purchase').show(); // Show on others
            }
      });
   }
   
   $('.select2').select2();
   $('.dropify').dropify();

   updateRemoveButtons();
   $('#add_more_purchase').click(function () {
      const $original = $('.purchase-block').first();
      const $cleanClone = $original.clone();

      // Clear values
      $cleanClone.find('input[type="text"], input[type="number"], textarea').val('');
      $cleanClone.find('select').val('');

      // Replace Dropify wrappers
      $cleanClone.find('.dropify-wrapper').each(function () {
            const $wrapped = $(this);
            const $input = $wrapped.find('input[type="file"]');
            const name = $input.attr('name');
            const required = $input.prop('required') ? 'required' : '';

            const $newInput = $('<input>', {
               type: 'file',
               name: name,
               class: 'form-control dropify',
               required: required
            });

            $wrapped.replaceWith($newInput);
      });

      // Remove old Select2 DOM artifacts (not destroy)
      $cleanClone.find('.select2').removeClass('select2-hidden-accessible').removeAttr('data-select2-id').next('.select2').remove();

      // Append the clone
      $('#purchase_container').append($cleanClone);

      // Reinitialize plugins
      $cleanClone.find('.dropify').dropify();
      $cleanClone.find('.select2').select2(); // No destroy needed
      updateRemoveButtons();
   });

   $(document).on('click', '.remove-purchase', function () {
      $(this).closest('.purchase-block').remove();
      updateRemoveButtons();
   });
});

$('#multiple_purchase_edit').on('change', function () {
   var isChecked = $('#multiple_purchase_edit').prop('checked');
   if (isChecked) {
      $('#second-purchase-section-hide-show').removeClass('d-none');
   } else {
      $('#second-purchase-section-hide-show').addClass('d-none').find('input[type="text"], input[type="number"], input[type="file"]').val('');
   }
});

$(document).ready(function() {
    $('#card_last_digit').on('input', function() {
        $(this).val($(this).val().replace(/\D/g, ''));
    });
});

$.validator.addMethod('filesize', function (value, element, param) {
   var totalSize = 0;
   if (element.files.length > 0) {
      for (let i = 0; i < element.files.length; i++) {
         totalSize += element.files[i].size;
         if (element.files[i].size > param) {
            return false;
         }
      }
   }
   return true;
}, 'File size must be less than {0}');

$(document).ready(function () {
   $('#fuel_docket_csv').on('click', function () {
         var excludedFields = [13];
         exportTableToCSV('fuel_docket.csv', 'fuel_docket_list_table', excludedFields);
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
   var csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
   var downloadLink = document.createElement("a");
   downloadLink.download = filename;
   downloadLink.href = window.URL.createObjectURL(csvFile);
   downloadLink.style.display = "none";
   document.body.appendChild(downloadLink);
   downloadLink.click();
   document.body.removeChild(downloadLink);
}

document.addEventListener('DOMContentLoaded', function () {
    const topScroll = document.getElementById('top-scroll');
    const topScrollInner = document.getElementById('top-scroll-inner');
    const bottomScroll = document.getElementById('bottom-scroll');
    if (topScroll && bottomScroll) {
        const table = bottomScroll.querySelector('table');

        function adjustTopScrollbarWidth() {
            if (table) {
                topScrollInner.style.width = table.scrollWidth + 'px';
            }
        }

        topScroll.addEventListener('scroll', function () {
            bottomScroll.scrollLeft = topScroll.scrollLeft;
        });
        bottomScroll.addEventListener('scroll', function () {
            topScroll.scrollLeft = bottomScroll.scrollLeft;
        });

        setTimeout(adjustTopScrollbarWidth, 300);
        window.addEventListener('resize', function () {
            setTimeout(adjustTopScrollbarWidth, 100);
        });
    }
});
