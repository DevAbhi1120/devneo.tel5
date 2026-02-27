

export const SupplierConfiguration = {

    // your configuration object here



    LoadDataTable: function(datatable) {

        if ( ! $.fn.DataTable.isDataTable( '#'+datatable ) ) {

            let hide_modal  = '';

            let form_action = 'supplier_category_form_action';

            if($("#supplier_category").find('.action-button .clear-supplier-category-filter').length == 0){

               $("#supplier_category").find('.action-button').prepend('<a href="javascript:void(0)" class="clear-supplier-category-filter btn btn-danger">Clear filter</a>');

               $('.clear-supplier-category-filter').hide(); // hide the "clear" button initially

            }



            let columns = [{"mData": "id"},{"mData": "name"},{"mData": "action"}];

            SupplierConfiguration.DataTable(datatable,hide_modal,form_action,columns);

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

                            console.log('val',$(this).val());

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

                                    $('.clear-supplier-category-filter').show(); 

                                }else{

                                    $('.clear-supplier-category-filter').hide(); 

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

     ModalSupplierCategory: function(type,modal_id) {

        if(type == 'insert'){

            $( document).delegate( ".add_new_supplier_category", "click", function() {

                $("#"+modal_id).find('span.text-danger.error').remove();

                $("#"+modal_id).modal('show');

                $("#"+modal_id).find('button[type="submit"]').prop('disabled', false);

            });

        }else if(type == 'edit'){

            $( document).delegate( ".edit_supplier_category", "click", function() {

                let action   = $(this).data('action');

                let route    = $(this).data('route');

                SupplierConfiguration.EditSupplierCategoryModal(modal_id,action,route);

            });

        }

    },

    EditSupplierCategoryModal: function(modal_id,action,update_route) {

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

                    $("#edit_category_name").val(response.value.name);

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

    SupplierCategoryValidation: function(datatable,type) {

        if(type == 'insert_category'){

            var formName = 'add-supplier-category-form';

        }else if(type == 'update_category'){

            var formName = 'edit-supplier-category-form';

        }



        $("form[name="+formName+"]").validate({

            ignore: ":hidden",

            rules: {

                category_name: {

                  required: true,

               },

              

            },

            submitHandler: function(form) {

                SupplierConfiguration.SupplierCategoyInsertUpdate(form,type,datatable)

            },

         });

    },

    SupplierCategoyInsertUpdate:function(form,type,datatable){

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

                    if(type == 'insert_category'){

                        $(form)[0].reset();

                    }

                    $("#"+datatable).DataTable().ajax.reload();

                    SupplierConfiguration.ResponseMessage(response);

                }else if(response.success == false) {

                    SupplierConfiguration.ResponseMessage(response);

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

    DeleteSupplierCategory:function(datatable){

        $( document ).delegate( ".delete-supplier-category", "click", function() {

            let action         = $(this).attr('data-action');

            let confirm_msg    = 'Are you sure delete this category?';

            let swalclass      = 'supplier-swal';

            SupplierConfiguration.ConfirmBox(action,confirm_msg,datatable,swalclass);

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

                        SupplierConfiguration.ResponseMessage(response);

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

        $(document).on('click', '.clear-supplier-category-filter', function() {

            $("#supplier_category_form_action_1").val('');

            $('.clear-supplier-category-filter').hide();

            $("#"+datatable).dataTable().fnDestroy();

            SupplierConfiguration.LoadDataTable(datatable); 

        });

    }



  };

  