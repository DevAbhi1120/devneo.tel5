import { Photo } from './photo_custom.js';
Photo.DropzoneUpload();

$(document).ready(function () {
    Photo.InitializeDatatable();
    Photo.RemoveFileDocument();
});