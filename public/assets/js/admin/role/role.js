$(document).ready(function () {
  $("form[name='add-role']").validate({
      rules: {
            role_name:{required: true},
            "permission[]":{required: true}
      },
      messages: {
        role_name:{
              required:"Please enter role name"
          },
          "permission[]": {
              required: "Please select permission",
          },
      },
      
  });

  if ( ! $.fn.DataTable.isDataTable( '#role_list_table' ) ) {
    $('#role_list_table').dataTable();
  }
});