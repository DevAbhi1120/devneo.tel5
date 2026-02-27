export const Asset = {

    AddAssetValidation:function(){
        $('#asset_description').wysihtml5();
        $("#registration_expiry_date").flatpickr({dateFormat:'d-m-Y',minDate: "today"});
        $('#supporting_document').dropify({
            messages: {
                'default': 'Drag and drop a supporting document here or click to browse and add from your local computer',
                'remove':  'Remove',
            },
        });
        var extension_format = ['png','jpeg','jpg','pdf','doc','docx'];
        $("form[name='asset']").validate({
            ignore: "[contenteditable='true'].fr-element.fr-view",
            rules: {
                asset_type: {
                    required: true
                 },
                 asset_capacity: {
                    required: true
                 },
                //  asset_number: {
                //     required: true,
                //  },
                 asset_name: {
                    required: true,
                 },
                 asset_code: {
                    required: true,
                 },
                //  supplier: {
                //     required: true,
                //  },
                 registration_number: {
                    required: true,
                 },
                 make_of_asset: {
                    required: true,
                 },
                 model_of_asset: {
                    required: true,
                 },
                //  unit: {
                //     required: true,
                //  },
                //  rate: {
                //     required: true,
                //  },
                 "supporting_document[]": {
                    extension: extension_format.join('|')
                 },
            },
            messages: {
                "supporting_document[]": {
                    extension:"Only png,jpg,pdf,doc,docx format is allowed."
                },
           },
           
            submitHandler: function(form) {
                 var action = $("#asset_frm").attr('action');
                 $("#submit").prop('disabled',true);
                 $.ajax({
                     type: "POST",
                     url: action,
                     data: new FormData(form),
                     contentType: false, 
                     processData: false,
                     success: function(response) {
                         if (response.success == true) {
                            Asset.SuccessMessage(response.message,response.url);
                         }else if (response.success == false) {
                             $("#submit").prop('disabled',false);
                             Asset.ErrorMessage(response.message);
                         }
                     },error: function (err) {
                         $("#submit").prop('disabled',false);
                         if (err.status == 422) { // when status code is 422, it's a validation issue
                             $.each(err.responseJSON.errors, function (i, error) {
                                 var el = $(document).find('[name="'+i+'"]');
                                 el.next('span').remove();
                                 el.after($('<span class="text-danger error">'+error[0]+'</span>'));
                             });
                         }
                     }
                 });
                 return false;
             },
        });

        $("form[name='edit_asset']").validate({
            ignore: "[contenteditable='true'].fr-element.fr-view",
            rules: {
                asset_type: {
                    required: true
                 },
                 asset_capacity: {
                    required: true
                 },
                //  asset_number: {
                //     required: true,
                //  },
                 asset_name: {
                    required: true,
                 },
                 asset_code: {
                    required: true,
                 },
                //  supplier: {
                //     required: true,
                //  },
                 registration_number: {
                    required: true,
                 },
                 make_of_asset: {
                    required: true,
                 },
                 model_of_asset: {
                    required: true,
                 },
                 unit: {
                    required: true,
                 },
                 rate: {
                    required: true,
                 },
                 "supporting_document[]": {
                    extension: extension_format.join('|')
                 },
            },
            messages: {
                "supporting_document[]": {
                    extension:"Only png,jpg,pdf,doc,docx format is allowed."
                },
           },
           
            submitHandler: function(form) {
                 var action = $("#edit_asset_frm").attr('action');
                 $("#submit").prop('disabled',true);
                 $.ajax({
                     type: "POST",
                     url: action,
                     data: new FormData(form),
                     contentType: false, 
                     processData: false,
                     success: function(response) {
                         if (response.success == true) {
                            Asset.SuccessMessage(response.message,response.url);
                         }else if (response.success == false) {
                             $("#submit").prop('disabled',false);
                             Asset.ErrorMessage(response.message);
                         }
                     },error: function (err) {
                         $("#submit").prop('disabled',false);
                         if (err.status == 422) { // when status code is 422, it's a validation issue
                             $.each(err.responseJSON.errors, function (i, error) {
                                 var el = $(document).find('[name="'+i+'"]');
                                 el.next('span').remove();
                                 el.after($('<span class="text-danger error">'+error[0]+'</span>'));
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
    InitializeDatatable:function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });

        let table       = "asset_register";
        table           = "#"+table;

    
        // let columns     = [{"mData": "asset_type"},{"mData": "asset_capacity"},{"mData": "asset_name"},{"mData": "asset_number"},{"mData": "asset_code"},{"mData": "supplier"},{"mData": "registration_number"},{"mData": "make_of_asset"},{"mData": "model_of_asset"},{"mData": "unit"},{"mData": "rate"},{"mData": "action"}];
        let columns     = [
            {"mData": "asset_type"},
            {"mData": "asset_capacity"},
            {"mData": "asset_code"},
            {"mData": "year_of_manufacture"},
            {"mData": "make_of_asset"},
            {"mData": "model_of_asset"},
            {"mData": "asset_name"},
            {"mData": "registration_number"},
            {"mData": "registration_expiry_date"},
            {"mData": "unit"},
            {"mData": "rate"},
            {"mData": "action"}
        ];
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
                    targets: [11], // Disabling sorting on columns 3 and 6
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
                            //console.log('val',$(this).val());
                            var regexr = '{filter_search}';
                            var cursorPosition = this.selectionStart;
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
    DeleteAssetAttachment:function(){
        $( "body" ).delegate( ".delete-asset-document", "click", function() {
            var document_id,action;
            document_id     = $(this).data('documentid');
            action          = $(this).data('route');
            swal({
                title: "Are you sure delete this document?",
                text: "If yes this document will be removed and not recover.",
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
                                document_id: document_id,
                            },
                            dataType: "json",
                            success: function (response) {
                                if(response.success == true){
                                    swal("Done!", "Document succesfully deleted!", "success");
                                    $("#document_"+document_id).remove();
                                }else{
                                    swal("Error deleting!", "Please try again", "error");
                                }
                            },
                            error: function (xhr, ajaxOptions, thrownError) {
                                //console.log(thrownError);
                                swal("Error deleting!",thrownError, "error");
                            }
                    });
                  } 
              });
    
        });
    },
    AssetCapacityLoad:function(){
        $(document).delegate('#asset_type', "change", function() {    
           var asset_type_id = $(this).val();
           var action        = $(this).data('route');

           if(asset_type_id !=''){
                $.ajax({
                    type: "get",
                    url: action,
                    data: {'asset_type_id':asset_type_id},
                    success: function(response) {
                        if (response.success == true) {
                            var capacities = response.capacities;
                            if(capacities){
                                $('#asset_capacity').empty();
                                $('#asset_capacity').prop('disabled',false);
                                $.each(capacities, function(index, object) {
                                    var id          = object.id;
                                    var name        = object.name;
                                    var optionHTML  = '<option value="' + id + '">' + name + '</option>';
                                    $('#asset_capacity').append(optionHTML);
                                });
                            }
                        }
                    
                    }
                });
           }else{
                var optionHTML  = '<option value="" selected> Select </option>';
                $('#asset_capacity').empty();
                $('#asset_capacity').append(optionHTML);
                $('#asset_capacity').prop('disabled',true);
           }
            
           
        });
    }
}

$(document).ready(function() {
    const currentYear = new Date().getFullYear();
    const yearInput = $("#year_of_manufacture");
    
    // Check if the input already has a value
    if (!yearInput.val()) {
        yearInput.val(currentYear);
    }
});