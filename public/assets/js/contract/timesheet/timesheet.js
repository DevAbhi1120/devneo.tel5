import { TimesheetUpload } from './create_timesheet_upload.js';

$(document).ready(function () {
    /*** TimeSheet create upload datatable */
    TimesheetUpload.InitializeDatatable();
    TimesheetUpload.TimesheetUploadFormSubmit('add-timesheet');
    TimesheetUpload.TimesheetUploadFormSubmit('edit-timesheet');
    TimesheetUpload.TimesheetActionUploadFormSubmit('action-timesheet');
    TimesheetUpload.OfficeDataTable();
    TimesheetUpload.OfficeTimeSheetWeekendDatatable();
    TimesheetUpload.UnpaidHourCalculation();
    TimesheetUpload.StartFinishTimeCalculation();
    TimesheetUpload.EditTimesheetOffice();
   
});