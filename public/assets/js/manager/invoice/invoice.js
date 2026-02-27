import { Invoice } from './invoice_custom.js';

$(document).ready(function () {
   $.ajaxSetup({
      headers: {
         'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
      }
   });
   Invoice.InitiationStepForm();
   Invoice.EnteringProcessDataTable();
   Invoice.AddDocket();
   Invoice.AddDiary();
});

$(document).ready(function () {
   $(document).on('change','#filter_status,#filter_start_date,#filter_end_date', function(){
      applyFilters();
   })

   //  $(document).on('input change', '#filter_supplier, #invoice_filter_status, #filter_start_date, #filter_end_date', function () {
   //      invoiceApplyFilters();
   //  });

   $('#filter_category').on('keyup', function () {
      applyFilters();
   });

   $("#filter_start_date").flatpickr({
      dateFormat: 'd-m-Y',
   });

   $("#filter_end_date").flatpickr({
      dateFormat: 'd-m-Y',
   });

   $('#export_csv_button').on('click', function () {
      exportCSV();
   });   

   $(document).ready(function () {
      $('.select2').select2();
   });

   $(document).ready(function() {
      const startDatePicker = flatpickr("#filter_start_date", {
         dateFormat: "d-m-Y", 
         onChange: function(selectedDates) {
            if (selectedDates.length) {
               var startDate = selectedDates[0];
               endDatePicker.set('minDate', startDate);
            }
         }
      });

      const endDatePicker = flatpickr("#filter_end_date", {
         dateFormat: "d-m-Y", 
         onChange: function(selectedDates) {
            if (selectedDates.length) {
               var endDate = selectedDates[0];
               startDatePicker.set('maxDate', endDate);
            }
         }
      });
   });

   function formatDate(inputDate) {
      var dateObj = new Date(inputDate);
      if (isNaN(dateObj)) {
         console.warn('Invalid date:', inputDate);
         return null; 
      }
      var day = String(dateObj.getDate()).padStart(2, '0'); 
      var month = String(dateObj.getMonth() + 1).padStart(2, '0');
      var year = dateObj.getFullYear();
      return `${day}-${month}-${year}`;
   }

   function parseDate(dateStr) {
      var parts = dateStr.split("-");
      return new Date(parts[2], parts[1] - 1, parts[0]); 
   }

   function applyFilters() {
      var category = ($('#filter_category').val() || '').toLowerCase();
      var filterStartDate = $('#filter_start_date').val();
      var filterEndDate = $('#filter_end_date').val();
      var status = $('#filter_status').val();

      var startDate = filterStartDate ? parseDate(filterStartDate) : null;
      var endDate = filterEndDate ? parseDate(filterEndDate) : null;

      $('#invoice_summary_register tbody tr').hide().filter(function () {
         var $row = $(this);
         var rowCategory = $row.find('td:eq(1)').text().trim().toLowerCase();
         var rowInvoiceDateStr = $row.find('td:eq(0)').text().trim();
         var rowStatus = $row.find('td:eq(5)').text().trim();
         var dateMatch = true;
         if (rowInvoiceDateStr) {
               var rowInvoiceDate = parseDate(rowInvoiceDateStr);
               if (startDate && rowInvoiceDate < startDate) dateMatch = false;
               if (endDate && rowInvoiceDate > endDate) dateMatch = false;
         }
         return (category === '' || rowCategory.includes(category)) &&
                  (status === '' || rowStatus === status) &&
                  dateMatch;
      }).show();
   }

   $(document).ready(function () {
      var table = $('#invoice_listing_data').DataTable({
         order: [[0, 'desc']], 
         pageLength: 10
      });

      $('#filter_supplier').on('keyup', function () {
         table.search(this.value).draw();
      });

      $('#invoice_filter_status').on('change', function () {
         let status = this.value;
         table.column(6).search(status).draw(); 
      });

      $('#filter_start_date, #filter_end_date').on('change', function () {
         table.draw();
      });

      $('#clear-filters-btn').on('click', function () {
         $('#filter_supplier').val('');
         $('#filter_start_date').val('');
         $('#filter_end_date').val('');
         $('#invoice_filter_status').val('');
         table.search('').columns().search('').draw();
      });

      $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
         let start = $('#filter_start_date').val();
         let end = $('#filter_end_date').val();
         let date = data[0]; 
         if (start === "" && end === "") return true;
         let d = moment(date, "DD-MM-YYYY");
         if (start && !end) {
               return d.isSameOrAfter(moment(start));
         } else if (!start && end) {
               return d.isSameOrBefore(moment(end));
         } else {
               return d.isBetween(moment(start), moment(end), undefined, '[]');
         }
      });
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

   function exportCSV() {
      var headers = [];
      $('#invoice_summary_register thead th').each(function () {
         headers.push($(this).text().trim());
      });
      var filteredData = [headers];
      $('#invoice_summary_register tbody tr:visible').each(function () {
         var rowData = [];
         $(this).find('td').each(function () {
               rowData.push($(this).text().trim());
         });
         filteredData.push(rowData);
      });
      var csvContent = "data:text/csv;charset=utf-8," + filteredData.map(row => row.join(',')).join('\n');
      var encodedUri = encodeURI(csvContent);
      var link = document.createElement("a");
      link.setAttribute("href", encodedUri);
      link.setAttribute("download", "invoice_summery.csv");
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
   }
});
