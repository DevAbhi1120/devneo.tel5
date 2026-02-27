import { SubcontractorConfiguration } from './subcontractor_configuration.js';
import { Subcontractor } from './subcontractor_main.js';


$(document).ready(function () {
    $.ajaxSetup({
       headers: {
          'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
       }
    });


     //Manage Subcontractor Name list  Configuration

     SubcontractorConfiguration.LoadDataTable('subcontractor_list');
     SubcontractorConfiguration.ModalSubcontractor('insert','add-subcontractor-modal');
     SubcontractorConfiguration.ModalSubcontractor('edit','edit-subcontractor-modal');
     SubcontractorConfiguration.SubcontractorValidation('subcontractor_list','insert');
     SubcontractorConfiguration.SubcontractorValidation('subcontractor_list','edit');
    // SubcontractorConfiguration.DeletSubcontractor('subcontractor_list');
     SubcontractorConfiguration.ClearFilterSubcontractor('subcontractor_list');


     //Manage Subcontractor Work list  Configuration

     SubcontractorConfiguration.SubcontractorWorkLoadDataTable('subcontractor_work_type_list');
     SubcontractorConfiguration.ModalSubcontractorWork('insert','add-subcontractor-type-modal');
     SubcontractorConfiguration.ModalSubcontractorWork('edit','edit-subcontractor-type-modal');
     SubcontractorConfiguration.SubcontractorWorkValidation('subcontractor_work_type_list','insert');
     SubcontractorConfiguration.SubcontractorWorkValidation('subcontractor_work_type_list','edit');
    // SubcontractorConfiguration.DeletSubcontractor('subcontractor_list');
     SubcontractorConfiguration.ClearFilterSubcontractorWork('subcontractor_work_type_list');

     // Subcontractor list
     Subcontractor.SubcontractorValidation('subcontractor-add');
     Subcontractor.SubcontractorValidation('subcontractor-edit');
     Subcontractor.ChangeBusinessNameOther();
     Subcontractor.ChangeTypeOfWorkOther();
     Subcontractor.ISDocketValidation();
     Subcontractor.tooltip();





});