import { supplier } from './main_supplier.js';
import { SupplierConfiguration } from './supplier_configuration.js';

$(document).ready(function () {
    $.ajaxSetup({
       headers: {
          'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
       }
    });

    supplier.AddSupplierValidation();
    supplier.InitializeDatatable();
    supplier.FilterApplied();

    //Manage Supplier Configuration

    SupplierConfiguration.LoadDataTable('supplier_category_list');
    SupplierConfiguration.ModalSupplierCategory('insert','add-supplier-category-modal');
    SupplierConfiguration.ModalSupplierCategory('edit','edit-supplier-category-modal');
    SupplierConfiguration.SupplierCategoryValidation('supplier_category_list','insert_category');
    SupplierConfiguration.SupplierCategoryValidation('supplier_category_list','update_category');
    SupplierConfiguration.DeleteSupplierCategory('supplier_category_list');
    SupplierConfiguration.ClearFilterCodeCategory('supplier_category_list');



});

$(document).ready(function () {
   $('.select2').select2();
});