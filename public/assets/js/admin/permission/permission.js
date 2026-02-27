$(document).ready(function () {
  $("form[name='permission-add']").validate({
      rules: {
        permission_name:{required: true},
        permission_category:{required: true},
      },
      messages: {
          permission_name:{
              required:"Please enter permission name"
          },
          permission_category:{
              required:"Please select permission category"
          },
      },
      
  });

  if ( ! $.fn.DataTable.isDataTable( '#permission_list_table' ) ) {
    $('#permission_list_table').dataTable();
  }

  $('.select2').select2();
});