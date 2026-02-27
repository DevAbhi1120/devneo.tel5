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
