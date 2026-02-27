import { PaymentRule } from './main_payment_rule.js';

$(document).ready(function () {
    $.ajaxSetup({
       headers: {
          'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
       }
    });

    PaymentRule.AddPaymentRuleValidation();
    PaymentRule.InitializeDatatable();
    PaymentRule.DeletePaymentRuleAttachment();
});