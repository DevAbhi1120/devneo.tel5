import { TimesheetUpload } from './create_timesheet_upload.js';

$(document).ready(function () {

     const form = $('form[data-form-id]');
    const formId = form.attr('data-form-id');
    
    /*** TimeSheet create upload datatable */
    TimesheetUpload.InitializeDatatable();
    TimesheetUpload.TimesheetUploadFormSubmit(formId);
    TimesheetUpload.TimesheetActionUploadFormSubmit('action-timesheet');
    TimesheetUpload.OfficeDataTable();
    TimesheetUpload.OfficeTimeSheetWeekendDatatable();
    TimesheetUpload.UnpaidHourCalculation();
    TimesheetUpload.StartFinishTimeCalculation();
    TimesheetUpload.EditTimesheetOffice();
   
});