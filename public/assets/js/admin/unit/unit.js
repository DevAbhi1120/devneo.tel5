import { UnitConfiguration } from './unit_configuration.js';


$(document).ready(function () {
    $.ajaxSetup({
       headers: {
          'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
       }
    });


     //Manage Payment Rule Configuration

     UnitConfiguration.LoadDataTable('unit_list');
     UnitConfiguration.ModalUnit('insert','add-unit-modal');
     UnitConfiguration.ModalUnit('edit','edit-unit-modal');
     UnitConfiguration.UnitValidation('unit_list','insert');
     UnitConfiguration.UnitValidation('unit_list','edit');
     UnitConfiguration.DeleteUnit('unit_list');
     UnitConfiguration.ClearFilterUnit('unit_list');

});