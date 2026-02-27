import { ReceiptUpload } from './receipt_custom.js';

$(document).ready(function () {
    ReceiptUpload.InitializeDatatable();
    ReceiptUpload.AddReceiptFormValidation();
});