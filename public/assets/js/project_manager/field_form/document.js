import { Document } from './document_custom.js';

$(document).ready(function () {
    Document.InitializeDatatable();
    Document.addMoreDocument();
    Document.DeleteDocument();
    Document.AddDocumentFormValidation();
    Document.RemoveFileDocument();
});
