import { supplier } from './main_supplier.js';



$(document).ready(function () {

    $.ajaxSetup({

       headers: {

          'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')

       }

    });



    supplier.AddSupplierValidation();

    supplier.InitializeDatatable();
    supplier.FilterApplied();

});