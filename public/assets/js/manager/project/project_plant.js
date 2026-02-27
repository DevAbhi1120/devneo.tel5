// Admin
export const ProjectPlant = {
    PlantValidation:function(){

        $('#photo').dropify({
            messages: {
                'default': 'Upload Photo',
                'remove':  'Remove',
            },
        });
        $('#add_attachment').dropify({
            messages: {
                'default': 'Add Attachment',
                'remove':  'Remove',
            },
        });
        $('#notes').wysihtml5();
        $("#date_commenced").flatpickr({dateFormat:'d-m-Y'});
        $("#registration_expiry_date").flatpickr({dateFormat:'d-m-Y'});
        var photo_format     = ['png', 'jpeg', 'jpg'];
        var extension_format = ['png','jpeg','jpg','pdf','doc','docx'];


        $("form[name='plant']").validate({
           ignore: "[contenteditable='true'].fr-element.fr-view",
           rules: {
                belong_to: {
                    required: true
                },
                plant_id: {
                    required: true,
                },
                plant_name: {
                    required: true,
                },
                plant_make: {
                    required: true
                },
                plant_model: {
                    required: true,
                },
                date_commenced: {
                 required: true,
                },
                rate_inc_gst: {
                    required: true
                },
                rate_exc_gst: {
                    required: true
                },
                photo: {
                    required: true,
                    extension: photo_format.join('|')
                },
                "attachment[]" : {
                    extension: extension_format.join('|')
                }
           },
           messages: {
                photo: {
                    required: "Please upload photo",
                    extension: "Only png,jpg format is allowed."
                },
                "attachment[]":{
                    extension:"Only png,jpg,pdf,doc,docx format is allowed."
                }
           },
           submitHandler: function(form) {
                var action = $("#plant_frm").attr('action');
                $("#submit").prop('disabled',true);
                $.ajax({
                    type: "POST",
                    url: action,
                    data: new FormData(form),
                    contentType: false,
                    processData: false,
                    success: function(response) {

                        if (response.success == true) {
                            ProjectPlant.SuccessMessage(response.message,response.url);
                        }else if (response.success == false) {
                            $("#submit").prop('disabled',false);
                            ProjectPlant.ErrorMessage(response.message);
                        }
                    },error: function (err) {
                        $("#submit").prop('disabled',false);
                        if (err.status == 422) { // when status code is 422, it's a validation issue
                            $.each(err.responseJSON.errors, function (i, error) {
                                var el = $(document).find('[name="'+i+'"]');
                                el.next('span').remove();
                                el.after($('<span style="color: red;">'+error[0]+'</span>'));
                            });
                        }
                    }
                });
                return false;
            },
        });


        $("form[name='edit_plant']").validate({
            ignore: "[contenteditable='true'].fr-element.fr-view",
            rules: {
                 belong_to: {
                     required: true
                 },
                 plant_id: {
                     required: true,
                 },
                 plant_name: {
                     required: true,
                 },
                 plant_make: {
                     required: true
                 },
                 plant_model: {
                     required: true,
                 },
                 date_commenced: {
                  required: true,
                 },
                 rate_inc_gst: {
                     required: true
                 },
                 rate_exc_gst: {
                     required: true
                 },
                 photo: {
                     extension: photo_format.join('|')
                 },
                 "attachment[]" : {
                     extension: extension_format.join('|')
                 }
            },
            messages: {
                 photo: {
                     extension: "Only png,jpg format is allowed."
                 },
                 "attachment[]":{
                     extension:"Only png,jpg,pdf,doc,docx format is allowed."
                 }
            },
            submitHandler: function(form) {
                 var action = $("#edit_plant_frm").attr('action');
                 $("#submit").prop('disabled',true);
                 $.ajax({
                     type: "POST",
                     url: action,
                     data: new FormData(form),
                     contentType: false,
                     processData: false,
                     success: function(response) {

                         if (response.success == true) {
                             ProjectPlant.SuccessMessage(response.message,response.url);
                         }else if (response.success == false) {
                             $("#submit").prop('disabled',false);
                             ProjectPlant.ErrorMessage(response.message);
                         }
                     },error: function (err) {
                         $("#submit").prop('disabled',false);
                         if (err.status == 422) { // when status code is 422, it's a validation issue
                             $.each(err.responseJSON.errors, function (i, error) {
                                 var el = $(document).find('[name="'+i+'"]');
                                 el.next('span').remove();
                                 el.after($('<span style="color: red;">'+error[0]+'</span>'));
                             });
                         }
                     }
                 });
                 return false;
             },
         });
    },
    SuccessMessage:function(message,url){
        $.toast({
           heading: '',
           text: message,
           position: 'top-right',
           loaderBg: "#ff6849",
           icon: "success",
           hideAfter: 3500,
           stack: 6,
           afterHidden: function() {
                window.location.href = url;
            }
        });
    },
    ErrorMessage:function(message){
        $.toast({
           heading: '',
           text: message,
           position: 'top-right',
           loaderBg: "#bb2d3b",
           icon: "error",
           hideAfter: 3500,
           stack: 6,
        });
    },
    InitializeDataTable:function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });

        let table       = "plant_register";
        table           = "#"+table;
        let columns     = [{"mData": "belong_to"},{"mData": "plant_name"},{"mData": "make"},{"mData": "model"},{"mData": "date_commenced"},{"mData": "action"}];
        var count       = $(table).data('count');

        /*if (count > 0) {
            if($(table).find('.filters').length == 0){
                $(table + ' thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo(table+' thead');
                $('.filters').find('th:eq(0),th:eq(5)').empty();
            }
        }*/
        let action      =  $(table).data('action');
        $(table).DataTable({
            columnDefs: [
                {
                    targets: 5,
                    orderable: false
                },
                {
                    targets: ':not(.filters) :input',
                    orderable: false
                }
            ],
            orderCellsTop: true,
            order: [[2, 'desc']],
            processing: true,
            pageLength: 20,
            'language': {
            'loadingRecords': '&nbsp;',
            'processing': '<div class="ajaxspinner"></div>'
            },
            serverSide: true,
            searching: true,
            bLengthChange : false,
            ajax: {
                url: action,
                type: "post",
                dataType: "json",
            },
            aoColumns: columns,
            fixedHeader: false,
            initComplete: function () {
            var api = this.api();
                // For each column
                api
                    .columns([1,2,3,4])
                    .eq(0)
                    .each(function (colIdx) {
                        // Set the header cell to contain the input element
                        var cell = $(table).find('.filters th').eq(
                            $(api.column(colIdx).header()).index()
                        );

                        var title       = $(cell).text();
                        $(cell).html('<input type="text" id="receipt_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');
                        // On every keypress in this input
                        $(table).find(
                            '#receipt_'+colIdx,
                            $('.filters th').eq($(api.column(colIdx).header()).index())
                            )
                            .off('keyup change')
                            .on('keyup change', function (e) {
                            e.stopPropagation();
                            // Get the search value
                            $(this).attr('title', $(this).val());
                            var regexr          = '{filter_search}';
                            var cursorPosition  = this.selectionStart;
                            // Search the column for that value
                            api
                                .column(colIdx)
                                .search(
                                    this.value != '' ?
                                    this.value :
                                    '',
                                    this.value != '',
                                    this.value == ''
                                )
                                .draw();
                                if (this.value.length > 0) {
                                    $('.clear-code-category-filter').show();
                                }else{
                                    $('.clear-code-category-filter').hide();
                                }
                            });
                    });
                },
            });

           $(table).tooltip({
              selector: '[data-toggle=tooltip]'
           });
    },

    DeletePlantAttachment:function(){
        $( "body" ).delegate( ".delete-plant-attachment", "click", function() {
            var attachment_id,action;
            attachment_id   = $(this).data('attachmentid');
            action          = $(this).data('route');
            swal({
                title: "Are you sure delete this attachment?",
                text: "If yes this attachment will be removed and not recover.",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                cancelButtonText: "No",
              },
              function(isConfirm){
                if (isConfirm) {
                    $.ajax({
                            url: action,
                            type: "POST",
                            data: {
                                attachment_id: attachment_id,
                            },
                            dataType: "json",
                            success: function (response) {
                                if(response.success == true){
                                    swal("Done!", "Attachment successfully deleted!", "success");
                                    $("#attachment_"+attachment_id).remove();
                                }else{
                                    swal("Error deleting!", "Please try again", "error");
                                }
                            },
                            error: function (xhr, ajaxOptions, thrownError) {
                                swal("Error deleting!",thrownError, "error");
                            }
                    });
                  }
              });

        });
    },
    PlantFilter:function(){
        $(document).delegate( ".plant-filter", "click", function() {
            //ProjectEot.ClearEotFilter(dataTable);
            $("#plant-filter-modal").modal('show');
        });

        // Event listener for export button click
        $('#downlaod_plant_report_button').on('click', function () {
            ProjectPlant.DownlaodReport();
        });

        $('#filter-plant').on('click', function() {
            $("#variation_loader").show();
            var plantName = $('#plant_name').val();
            var plantMake = $('#plant_make').val();
            var plantModel = $('#plant_model').val();

             $('#plant_register tbody tr').hide().filter(function () {
                var rowPlantName = $(this).find('td:eq(1)').text();
                var rowPlantMake = $(this).find('td:eq(2)').text();
                var rowPlantModel = $(this).find('td:eq(3)').text();
                // Parse and format rowDate using moment.js


                return (plantName === '' || rowPlantName.includes(plantName)) &&
                    (plantMake === '' || rowPlantMake === plantMake) &&
                    (plantModel === '' || rowPlantModel === plantModel);
            }).show();
             $("#variation_loader").hide();
             $("#plant-filter-modal").modal('hide');
        });

    },
    DownlaodReport:function(){
        // Get column headers excluding the last one
        var headers = [];
        $('#plant_register thead th:not(:last-child)').each(function () {
            headers.push($(this).text().trim());
        });

        // Fetch filtered data
        var filteredData = [headers];
        $('#plant_register tbody tr:visible').each(function () {
            var rowData = [];
            // Exclude the last column
            $(this).find('td:not(:last-child)').each(function () {
                rowData.push($(this).text().trim());
            });
            filteredData.push(rowData);
        });

        // Convert data to CSV format
        var csvContent = "data:text/csv;charset=utf-8," + filteredData.map(row => row.join(',')).join('\n');

        // Create a download link and trigger the download
        var encodedUri = encodeURI(csvContent);
        var link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "Plant Report.csv");
        document.body.appendChild(link); // Required for Firefox
        link.click();
        document.body.removeChild(link);
    },
}

$(document).on('click','#downlaod_plant_report_button', function () {
    ProjectPlant.DownlaodReport();
});

$(document).delegate( ".plant-filter", "click", function() {
    $("#plant-filter-modal").modal('show');
});
