import { Diary } from './diary_custom.js';
$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
        }
    });
    Diary.MainDatatable();
    Diary.InitializeDatatable();
    Diary.InitializePlantDatatable();
    Diary.InitializeMaterialDatatable();
    Diary.AddNewDiaryValidation();
    Diary.ProjectOnchange();
    Diary.DiaryAdd();
    Diary.LabourType();
    Diary.ManagerDairyApproved();
    
});