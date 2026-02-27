export const SubcontractorConfiguration = {

    // your configuration object here



    LoadDataTable: function(datatable) {

        if ( ! $.fn.DataTable.isDataTable( '#'+datatable ) ) {

            let hide_modal  = '';

            let form_action = 'subcontractor_form_action';

            if($("#manage_name_subcontractor").find('.action-button .clear-subcontractor-filter').length == 0){

               $("#manage_name_subcontractor").find('.action-button').prepend('<a href="javascript:void(0)" class="clear-subcontractor-filter btn btn-danger">Clear filter</a>');

               $('.clear-subcontractor-filter').hide(); // hide the "clear" button initially

            }



            let columns = [{"mData": "id"},{"mData": "name"},{"mData":"representative_name"},{"mData": "action"}];

            SubcontractorConfiguration.DataTable(datatable,hide_modal,form_action,columns);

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

                          //  $(cell).html('<select  id="'+form_action+'_'+colIdx+'" class="form-select filter-input search-flatpickr" placeholder="Search ' + title + '" />');

                          $(cell).html('<input type="text" id="'+form_action+'_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');





                            $(cell).on('change', 'select', function (e) {

                                e.stopPropagation();

                                var selectedValue = $(this).val();

                                api.column(colIdx).search(selectedValue).draw();

                                if (selectedValue !== '') {

                                    $('.clear-subcontractor-filter').show();

                                } else {

                                    $('.clear-subcontractor-filter').hide();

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

                                    $('.clear-subcontractor-filter').show();

                                } else {

                                    $('.clear-subcontractor-filter').hide();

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

     ModalSubcontractor: function(type,modal_id) {

        if(type == 'insert'){

            $( document).delegate( ".add_new_subcontractor", "click", function() {

                $("#"+modal_id).find('span.text-danger.error').remove();

                $("#"+modal_id).modal('show');

                $("#"+modal_id).find('button[type="submit"]').prop('disabled', false);

            });

        }else if(type == 'edit'){

            $( document).delegate( ".edit_subcontractor", "click", function() {

                let action   = $(this).data('action');

                let route    = $(this).data('route');

                SubcontractorConfiguration.EditSubcontractorModal(modal_id,action,route);

            });

        }

    },

    EditSubcontractorModal: function(modal_id,action,update_route) {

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

                    $("#edit_name").val(response.subcontractor_name_list.name);

                    $("#edit_representative_name").val(response.subcontractor_name_list.rep_name);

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

    SubcontractorValidation: function(datatable,type) {

        if(type == 'insert'){

            var formName = 'add-subcontractor-form';

        }else if(type == 'edit'){

            var formName = 'edit-subcontractor-form';

        }



        $("form[name="+formName+"]").validate({

            ignore: ":hidden",

            rules: {

                name: {

                  required: true,

               },

               representative_name:{

                required:true

               }

              

              

            },

            submitHandler: function(form) {

                SubcontractorConfiguration.SubcontractorInsertUpdate(form,type,datatable)

            },

         });

    },

    SubcontractorInsertUpdate:function(form,type,datatable){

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

                    SubcontractorConfiguration.ResponseMessage(response);

                }else if(response.success == false) {

                    SubcontractorConfiguration.ResponseMessage(response);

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



    DeletSubcontractor:function(datatable){

            $( document ).delegate( ".delete-subcontractor-list", "click", function() {

                let action         = $(this).attr('data-action');

                let confirm_msg    = 'Are you sure delete this subcontractor list?';

                SubcontractorConfiguration.ConfirmBox(action,confirm_msg,datatable);

            });

    },


     DeletSubcontractor1:function(datatable){
        
            $( document ).delegate( ".delete-subcontractor-type", "click", function() {

                let action         = $(this).attr('data-action');

                let confirm_msg    = 'Are you sure delete this subcontractor work type?';

                SubcontractorConfiguration.ConfirmBox(action,confirm_msg,datatable);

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

                        SubcontractorConfiguration.ResponseMessage(response);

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

    ClearFilterSubcontractor:function(datatable){

        $(document).on('click', '.clear-subcontractor-filter', function() {

            $("#unit_form_action_1").val('');

            $("#unit_form_action_2").val(' ');

            $('.clear-subcontractor-filter').hide();

            $("#"+datatable).dataTable().fnDestroy();

            SubcontractorConfiguration.LoadDataTable(datatable); 

        });

    },



    SubcontractorWorkLoadDataTable: function(datatable) {

        if ( ! $.fn.DataTable.isDataTable( '#'+datatable ) ) {

            let hide_modal  = '';

            let form_action = 'subcontractor_work_form_action';

            if($("#manage_name_subcontractor_type").find('.action-button .clear-subcontractor-work-filter').length == 0){

               $("#manage_name_subcontractor_type").find('.action-button').prepend('<a href="javascript:void(0)" class="clear-subcontractor-work-filter btn btn-danger">Clear filter</a>');

               $('.clear-subcontractor-work-filter').hide(); // hide the "clear" button initially

            }



            let columns = [{"mData": "id"},{"mData": "name"},{"mData": "action"}];

            SubcontractorConfiguration.WorkDataTable(datatable,hide_modal,form_action,columns);

        }

    },

    WorkDataTable: function(table,hide_modal,form_action,columns) {

        table           = "#"+table;

        console.log(table)

        let action      =  $(table).data('action');

        var count       =  $(table).data('count');

        if (count > 0) {

           if($(table).find('.filters').length == 0){

              $(table + ' thead tr')

              .clone(true)

              .addClass('filters')

              .appendTo(table+' thead');

              $('.filters').find('th:eq(0),th:eq(2)').empty();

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

                        $(cell).html('<input type="text" id="'+form_action+'_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');

                        

                        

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

                                    $('.clear-subcontractor-work-filter').show();

                                } else {

                                    $('.clear-subcontractor-work-filter').hide();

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

     ModalSubcontractorWork: function(type,modal_id) {

        if(type == 'insert'){

            $( document).delegate( ".add_new_subcontractor_work", "click", function() {

                $("#"+modal_id).find('span.text-danger.error').remove();

                $("#"+modal_id).modal('show');

                $("#"+modal_id).find('button[type="submit"]').prop('disabled', false);

            });

        }else if(type == 'edit'){

            $( document).delegate( ".edit_subcontractor_work", "click", function() {

                let action   = $(this).data('action');

                let route    = $(this).data('route');

                SubcontractorConfiguration.EditSubcontractorWorkModal(modal_id,action,route);

             



            });

        }

    },

    EditSubcontractorWorkModal: function(modal_id,action,update_route) {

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

                    $("#edit_work_name").val(response.subcontractor_type_of_work.name);

                   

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

    SubcontractorWorkValidation: function(datatable,type) {

        if(type == 'insert'){

            var formName = 'add-subcontractor-work-form';

        }else if(type == 'edit'){

            var formName = 'edit-subcontractor-work-form';

        }



        $("form[name="+formName+"]").validate({

            ignore: ":hidden",

            rules: {

                name: {

                  required: true,

               },

               

              

              

            },

            submitHandler: function(form) {

                SubcontractorConfiguration.SubcontractorWorkInsertUpdate(form,type,datatable)

            },

         });

    },

    SubcontractorWorkInsertUpdate:function(form,type,datatable){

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

                    SubcontractorConfiguration.ResponseMessage(response);

                }else if(response.success == false) {

                    SubcontractorConfiguration.ResponseMessage(response);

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

  

  

    ClearFilterSubcontractorWork:function(datatable){

        $(document).on('click', '.clear-subcontractor-work-filter', function() {

            $("#unit_form_action_1").val('');

           

            $('.clear-subcontractor-work-filter').hide();

            $("#"+datatable).dataTable().fnDestroy();

            SubcontractorConfiguration.SubcontractorWorkLoadDataTable(datatable); 

        });

    }



  };

  