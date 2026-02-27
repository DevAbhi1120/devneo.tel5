

export const AssetConfiguration = {
    LoadDataTable: function(datatable) {

        if ( ! $.fn.DataTable.isDataTable( '#'+datatable ) ) {

            let hide_modal  = '';

            let form_action = 'asset_type_form_action';

            if($("#asset_type").find('.action-button .clear-asset-type-filter').length == 0){

               $("#asset_type").find('.action-button').prepend('<a href="javascript:void(0)" class="clear-asset-type-filter btn btn-danger">Clear filter</a>');

               $('.clear-asset-type-filter').hide(); // hide the "clear" button initially

            }



            let columns = [{"mData": "id"},{"mData": "name"},{"mData":"type"},{"mData": "action"}];

            AssetConfiguration.DataTable(datatable,hide_modal,form_action,columns);

        }

    },

    DataTable: function(table,hide_modal,form_action,columns) {

        table           = "#"+table;

        let action      =  $(table).data('action');

        var count       =  $(table).data('count');

        if (count > 0) {

           if($(table).find('.filters').length == 0){

              $(table + ' thead tr')

              .clone(true)

              .addClass('filters')

              .appendTo(table+' thead');

              $('.filters').find('th:eq(0),th:eq(2),th:eq(3)').empty();

           }

        }

        $(table).DataTable({

            columnDefs: [

                {

                    targets: '_all',

                    orderable: true

                },

                {

                    targets: ':not(.filters) :input',

                    orderable: false

                }

            ],

            orderCellsTop: true,

            processing: true,

            pageLength: 20,

            'language': {

            'loadingRecords': '&nbsp;',

            'processing': '<div class="ajaxspinner"></div>'

            }, 

            serverSide: true,

            responsive: true,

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

                    .columns([1])

                    .eq(0)

                    .each(function (colIdx) {

                        // Set the header cell to contain the input element

                        var cell = $(table).find('.filters th').eq(

                            $(api.column(colIdx).header()).index()

                        );

                        var title = $(cell).text();

                        

                        $(cell).html('<input type="text" id="'+form_action+'_'+colIdx+'" class="form-control filter-input" placeholder="Search ' + title + '" />');

                        // On every keypress in this input

                        $(table).find(

                            '#'+form_action+'_'+colIdx,

                            $('.filters th').eq($(api.column(colIdx).header()).index())

                            )

                            .off('keyup change')

                            .on('keyup change', function (e) {

                            e.stopPropagation();

                            // Get the search value

                            $(this).attr('title', $(this).val());

                           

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

                                    $('.clear-asset-type-filter').show(); 

                                }else{

                                    $('.clear-asset-type-filter').hide(); 

                                } 

                            });

            

            

                    });

            

                },

            });

          

           

           $(table).tooltip({

              selector: '[data-toggle=tooltip]'

           });

        

           if(hide_modal !='' && hide_modal !=null && hide_modal != undefined){

              setTimeout(function() { 

                 if(form_action == 'add'){

                       $(hide_modal).find('form')[0].reset();

                 }

                 $(hide_modal).modal('hide')

              }, 1000);

           }

     },

     ModalAssetType: function(type,modal_id) {

        if(type == 'insert'){

            $( document).delegate( ".add_new_asset_type", "click", function() {

                $("#"+modal_id).find('span.text-danger.error').remove();

                $("#"+modal_id).modal('show');

                $("#"+modal_id).find('button[type="submit"]').prop('disabled', false);

            });

        }else if(type == 'edit'){

            $( document).delegate( ".edit_asset_type", "click", function() {

                let action   = $(this).data('action');

                let route    = $(this).data('route');

                AssetConfiguration.EditAssetTypeModal(modal_id,action,route);

            });

        }

    },

    EditAssetTypeModal: function(modal_id,action,update_route) {

        $.ajax({

            type        : "get",

            url         : action,

            data        : {'form':'show'},

            dataType    : "json",

            async       :  false,

            success: function(response) {

                if(response.success == true){

                    $("#"+modal_id).modal('show');

                    $("#"+modal_id).find('span.text-danger.error').remove();

                    $("#"+modal_id).find('button[type="submit"]').prop('disabled', false);

                    $("#"+modal_id).find('form').attr('action',update_route);

                    $("#edit_name").val(response.value.name);

                }

                else if (response.success == false) {

                    $.toast({

                       heading: '',

                       text: response.message,

                       position: 'top-right',

                       loaderBg: '#bb2d3b',

                       icon: 'error',

                       hideAfter: 3500,

                       stack: 6,

                    });

                 }

            },error: function (err) {

                if (err.status == 422) { // when status code is 422, it's a validation issue

                    $.each(err.responseJSON.errors, function (i, error) {

                        var el = $(document).find('[name="'+i+'"]');

                        el.next('span').remove();

                        el.after($('<span class="text-danger error">'+error[0]+'</span>'));

                    });

                }

            }

        });

    },

    AssetTypeValidation: function(datatable,type) {

        if(type == 'insert_type'){

            var formName = 'add-asset-type-form';

        }else if(type == 'update_type'){

            var formName = 'edit-asset-type-form';

        }



        $("form[name="+formName+"]").validate({

            ignore: ":hidden",

            rules: {

                category_name: {

                  required: true,

               },

              

            },

            submitHandler: function(form) {

                AssetConfiguration.AssetTypeInsertUpdate(form,type,datatable)

            },

         });

    },

    AssetTypeInsertUpdate:function(form,type,datatable){

        const action        = $(form).attr('action');

        const formData      = new FormData(form);

        if (!formData.has('type')) {

            formData.append('type', type);

        }

        $(form).find('button[type="submit"]').prop('disabled',true);

        $.ajax({

                type: "POST",

                url: action,

                data: formData,

                contentType: false, 

                processData: false,

                success: function(response) {

                if (response.success == true) {

                    let modal = $(form).parent().parent().parent().attr('id');

                    $("#"+modal).modal('hide');

                    if(type == 'insert_type'){

                        $(form)[0].reset();

                    }

                    $("#"+datatable).DataTable().ajax.reload();

                    AssetConfiguration.ResponseMessage(response);

                }else if(response.success == false) {

                    AssetConfiguration.ResponseMessage(response);

                }

            },error: function (err) {

                if (err.status == 422) { // when status code is 422, it's a validation issue

                    $(form).find('button[type="submit"]').prop('disabled',false);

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

    DeleteAssetType:function(datatable){

        $( document ).delegate( ".delete-asset-type", "click", function() {

            let action         = $(this).attr('data-action');

            let confirm_msg    = 'Are you sure delete this asset type?';

            let swalclass      = 'asset-swal';

            AssetConfiguration.ConfirmBox(action,confirm_msg,datatable,swalclass);

        });

    },

    ResponseMessage:function(response){

        $.toast({

           heading: '',

           text: response.message.charAt(0).toUpperCase() + response.message.slice(1),

           position: 'top-right',

           loaderBg: (response.success == true) ? "#ff6849" : "#bb2d3b",

           icon: (response.success == true) ? "success" : "error",

           hideAfter: 3500,

           stack: 6,

        });

    },

    ConfirmBox:function(action,confirm_msg,datatable,swalclass){

        swal({

            title: confirm_msg,

            text: "",

            type: "warning",

            showCancelButton: true,

            confirmButtonColor: "#DD6B55",

            confirmButtonText: "Yes",

            cancelButtonText: "No",

            closeOnConfirm: false,

            closeOnCancel: false,

            customClass: swalclass



         },

         function (isConfirm) {

            if (isConfirm) {

            

               $.ajax({

                  type: "get",

                  url: action,

                  data: {

                     'delete': 'delete'

                  },

                  async: false,

                  success: function (response) {

                     swal.close();

                     if (response.success == true) {

                        $("#"+datatable).DataTable().ajax.reload();

                        AssetConfiguration.ResponseMessage(response);

                     } else if (response.success == false) {

                        $.toast({

                           heading: '',

                           text: response.message,

                           position: 'top-right',

                           loaderBg: '#bb2d3b',

                           icon: 'error',

                           hideAfter: 3500,

                           stack: 6,

                        });

                     }

                  }

               });

            }

            swal.close();

         }

      );

    },

    ClearFilterCodeCategory:function(datatable){

        $(document).on('click', '.clear-asset-type-filter', function() {

            $("#asset_type_form_action_1").val('');

            $('.clear-asset-type-filter').hide();

            $("#"+datatable).dataTable().fnDestroy();

            AssetConfiguration.LoadDataTable(datatable); 

        });

    }



  };

  