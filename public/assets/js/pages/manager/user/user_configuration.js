import { PaymentFrequency } from './payment_frequency_configuration.js';
import { TimeSheet } from './timesheet_configuration.js';
$(document).ready(function () {
    $.ajaxSetup({
        headers: {
           'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
        }
     });

    /** Payment Frequency  */ 
    PaymentFrequency.LoadDataTable();
    PaymentFrequency.LoadPaymentFrequencyModal();
    PaymentFrequency.AddPaymentFrequencyValidation();
    PaymentFrequency.UpdatePaymentFrequencyValidation();
    PaymentFrequency.DeletePaymentFrequency();
    PaymentFrequency.ClearFilter();

    /** Timesheet Required  */ 
    TimeSheet.LoadDataTable();
    TimeSheet.LoadTimesheetModal();
    TimeSheet.AddTimeSheetValidation();
    TimeSheet.UpdateTimesheetValidation();
    TimeSheet.DeleteTimeSheet();
    TimeSheet.ClearFilter();

});