export const UnitConfiguration = {

    // your configuration object here



    LoadDataTable: function(datatable) {

        if ( ! $.fn.DataTable.isDataTable( '#'+datatable ) ) {

            let hide_modal  = '';

            let form_action = 'unit_form_action';

            if($("#manage_unit").find('.action-button .clear-unit-filter').length == 0){

               $("#manage_unit").find('.action-button').prepend('<a href="javascript:void(0)" class="clear-unit-filter btn btn-danger">Clear filter</a>');

               $('.clear-unit-filter').hide(); // hide the "clear" button initially

            }



            let columns = [{"mData": "id"},{"mData": "name"},{"mData":"unit_type"},{"mData": "action"}];

            UnitConfiguration.DataTable(datatable,hide_modal,form_action,columns);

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

              $('.filters').find('th:eq(0),th:eq(3)').empty();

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

                    .columns([1,2])

                    .eq(0)

                    .each(function (colIdx) {

                        // Set the header cell to contain the input element

                        var cell = $(table).find('.filters th').eq(

                            $(api.column(colIdx).header()).index()

                        );

                        var title = $(cell).text();

                        if(colIdx == 1){

                            $(cell).html('<input type="text" id="'+form_action+'_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');





                        } else if(colIdx == 2){

                            $(cell).html('<select  id="'+form_action+'_'+colIdx+'" class="form-select filter-input search-flatpickr"><option value="">Select Unit Type</option><option value="1">Material</option><option value="2">Plant</option></select>');



                            $(cell).on('change', 'select', function (e) {

                                e.stopPropagation();

                                var selectedValue = $(this).val();

                                api.column(colIdx).search(selectedValue).draw();

                                if (selectedValue !== '') {

                                    $('.clear-unit-filter').show();

                                } else {

                                    $('.clear-unit-filter').hide();

                                }

                            });



                        }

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

                                    $('.clear-unit-filter').show();

                                } else {

                                    $('.clear-unit-filter').hide();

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

     ModalUnit: function(type,modal_id) {

        if(type == 'insert'){

            $( document).delegate( ".add_new_unit", "click", function() {

                $("#"+modal_id).find('span.text-danger.error').remove();

                $("#"+modal_id).modal('show');

                $("#"+modal_id).find('button[type="submit"]').prop('disabled', false);

            });

        }else if(type == 'edit'){

            $( document).delegate( ".edit_unit", "click", function() {

                let action   = $(this).data('action');

                let route    = $(this).data('route');

                UnitConfiguration.EditUnitModal(modal_id,action,route);

             



            });

        }

    },

    EditUnitModal: function(modal_id,action,update_route) {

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

                    $("#edit_name").val(response.unit.name);

                    $("#edit_unit_type").val(response.unit.type);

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

    UnitValidation: function(datatable,type) {

        if(type == 'insert'){

            var formName = 'add-unit-form';

        }else if(type == 'edit'){

            var formName = 'edit-unit-form';

        }



        $("form[name="+formName+"]").validate({

            ignore: ":hidden",

            rules: {

                name: {

                  required: true,

               },

               unit_type:{

                required:true

               }

              

            },

            submitHandler: function(form) {

                UnitConfiguration.UnitInsertUpdate(form,type,datatable)

            },

         });

    },

    UnitInsertUpdate:function(form,type,datatable){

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

                    UnitConfiguration.ResponseMessage(response);

                }else if(response.success == false) {

                    UnitConfiguration.ResponseMessage(response);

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

    DeleteUnit:function(datatable){

        $( document ).delegate( ".delete-unit", "click", function() {

            let action         = $(this).attr('data-action');

            let confirm_msg    = 'Are you sure delete this unit?';

            let swalclass      = 'unit-swal';

            UnitConfiguration.ConfirmBox(action,confirm_msg,datatable,swalclass);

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

                        UnitConfiguration.ResponseMessage(response);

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

    ClearFilterUnit:function(datatable){

        $(document).on('click', '.clear-unit-filter', function() {

            $("#unit_form_action_1").val('');

            $("#unit_form_action_2").val(' ');

            $('.clear-unit-filter').hide();

            $("#"+datatable).dataTable().fnDestroy();

            UnitConfiguration.LoadDataTable(datatable); 

        });

    }



  };

  