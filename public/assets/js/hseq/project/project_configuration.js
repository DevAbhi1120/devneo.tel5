

export const ProjectConfiguration = {

    // your configuration object here



    LoadDataTable: function(datatable) {

        if ( ! $.fn.DataTable.isDataTable( '#'+datatable ) ) {

            let hide_modal  = '';

            let form_action = 'code_category_form_action';

            if($("#user_code_category").find('.action-button .clear-code-category-filter').length == 0){

               $("#user_code_category").find('.action-button').prepend('<a href="javascript:void(0)" class="clear-code-category-filter btn btn-danger">Clear filter</a>');

               $('.clear-code-category-filter').hide(); // hide the "clear" button initially

            }



            let columns = [{"mData": "id"},{"mData": "name"},{"mData": "code"},{"mData": "assign_margin"},{"mData": "action"}];

            ProjectConfiguration.DataTable(datatable,hide_modal,form_action,columns);

        }

    },

    DataTable: function(table,hide_modal,form_action,columns) {

        table           = "#"+table;

        let action      =  $(table).data('action');

        $(table).DataTable({

            "columnDefs": [

                { "orderable": true, "targets": 0 },

                { "orderable": false, "targets": '_all' }

            ],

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

            orderCellsTop: true,

            fixedHeader: true,

            initComplete: function () {

            var api = this.api();

                // For each column

                api

                    .columns([1,2,3])

                    .eq(0)

                    .each(function (colIdx) {

                        // Set the header cell to contain the input element

                        var cell = $(table).find('.filters th').eq(

                            $(api.column(colIdx).header()).index()

                        );

                        var title = $(cell).text();

                        

                        $(cell).html('<input type="text" id="'+form_action+'_'+colIdx+'" class="form-control" placeholder="Search ' + title + '" />');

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

                                    $('.clear-code-category-filter').show(); 

                                }else{

                                    $('.clear-code-category-filter').hide(); 

                                } 

                            });

            

            

                    });

            

                },

            });

           var count = $(table).data('count');

           if (count > 0) {

              if($(table).find('.filters').length == 0){

                 $(table + ' thead tr')

                 .clone(true)

                 .addClass('filters')

                 .appendTo(table+' thead');

                 $('.filters').find('th:eq(0),th:eq(4)').empty();

              }

           }

        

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

     ModalCodeCategory: function(type,modal_id) {

        if(type == 'insert'){

            $( document).delegate( ".add_code_category", "click", function() {

                $("#"+modal_id).modal('show');

                $("#"+modal_id).find('button[type="submit"]').prop('disabled', false);

            });

        }else if(type == 'edit'){

            $( document).delegate( ".edit_code_category", "click", function() {

                let action   = $(this).data('action');

                let route    = $(this).data('route');

                



                ProjectConfiguration.EditCodeCategoryModal(modal_id,action,route);

            });

        }

    },

    EditCodeCategoryModal: function(modal_id,action,update_route) {

        $.ajax({

            type: "get",

            url: action,

            data: {'form':'show'},

            dataType: "json",

            async:false,

            success: function(response) {

                console.log(response);



            if(response.success == true){

                $("#"+modal_id).modal('show');

                $("#"+modal_id).find('button[type="submit"]').prop('disabled', false);

                $("#"+modal_id).find('form').attr('action',update_route);

                $("#edit_category_name").val(response.value.name);
                $("#edit_code_name").val(response.value.code_name);
                $("#edit_assign_margin").val(response.value.assign_margin);

            }

            },error: function (err) {

                if (err.status == 422) { // when status code is 422, it's a validation issue

                    $.each(err.responseJSON.errors, function (i, error) {

                        var el = $(document).find('[name="'+i+'"]');

                        el.next('span').remove();

                        el.after($('<span style="color: red;">'+error[0]+'</span>'));

                    });

                }

            }

        });

    },

    CodeCategoryValidation: function(datatable,type) {

        if(type == 'insert_category'){

            var formName = 'add-code-category-form';

        }else if(type == 'update_category'){

            var formName = 'edit-code-category-form';

        }



        $("form[name="+formName+"]").validate({

            ignore: ":hidden",

            rules: {

                category_name: {

                  required: true,

               },

               code_name: {

                  required: true,

               },

            },

            messages: {

                category_name:{

                   required:"Please enter category name",

               },

               code_name:{

                   required:"Please enter code name",

               }

            },

            submitHandler: function(form) {

                ProjectConfiguration.CodeCategoryInsertUpdate(form,type,datatable)

            },

         });

    },

    CodeCategoryInsertUpdate:function(form,type,datatable){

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

                $("#"+datatable).dataTable().fnDestroy();

                ProjectConfiguration.LoadDataTable(datatable);

                ProjectConfiguration.ResponseMessage(response);

             }else if(response.success == false) {

                ProjectConfiguration.ResponseMessage(response);

             }

          },error: function (err) {

             if (err.status == 422) { // when status code is 422, it's a validation issue

                $.each(err.responseJSON.errors, function (i, error) {

                    el.next('span').remove();

                    var el = $(document).find('[name="'+i+'"]');

                    el.after($('<span style="color: red;">'+error[0]+'</span>'));

                });

             }

          }

        });

        return false;

    },

    DeleteCodeCategory:function(datatable){

        $( document ).delegate( ".delete-code-category", "click", function() {

            let action         = $(this).attr('data-action');

            let confirm_msg    = 'Are you sure delete this category?';

            ProjectConfiguration.ConfirmBox(action,confirm_msg,datatable);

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

    ConfirmBox:function(action,confirm_msg,datatable){

        swal({

            title: confirm_msg,

            text: "",

            type: "warning",

            showCancelButton: true,

            confirmButtonColor: "#DD6B55",

            confirmButtonText: "Yes",

            cancelButtonText: "No",

            closeOnConfirm: false,

            closeOnCancel: false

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

                        $("#"+datatable).dataTable().fnDestroy();

                        if(datatable == 'plant_type_list'){

                            ProjectConfiguration.PlantTypeInitializeDataTable();

                        }else if(datatable == 'plant_capacity_list'){

                            ProjectConfiguration.PlantCapacityInitializeDataTable();

                        }

                        else{

                            ProjectConfiguration.LoadDataTable(datatable);

                        }

                        ProjectConfiguration.ResponseMessage(response);



                     } else if (response.success == false) {

                        $.toast({

                           heading: '',

                           text: 'Oops something went wrong please try again.Please refresh page',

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

        $(document).on('click', '.clear-code-category-filter', function() {

            $("#code_category_form_action").val('');

            $('.clear-code-category-filter').hide();

            $("#"+datatable).dataTable().fnDestroy();

            ProjectConfiguration.LoadDataTable(datatable); 

        });

    }

    ,

    PlantTypeInitializeDataTable:function(){

        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')

            }

        });

        if($("#user_plant_type").find('.action-button .clear-plant-type-filter').length == 0){

            $("#user_plant_type").find('.action-button').prepend('<a href="javascript:void(0)" class="clear-plant-type-filter btn btn-danger">Clear filter</a>');

            $('.clear-plant-type-filter').hide(); // hide the "clear" button initially

        }



        let table       = "plant_type_list";

        table           = "#"+table;

        let columns     = [{"mData": "id"},{"mData": "name"},{"mData": "action"}];

        var count       = $(table).data('count');



        if (count > 0) {

            if($(table).find('.filters').length == 0){

                $(table + ' thead tr')

                .clone(true)

                .addClass('filters')

                .appendTo(table+' thead');

                $('.filters').find('th:eq(0),th:eq(2)').empty();

            }

        }

        let action      =  $(table).data('action');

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

                    .columns([1])

                    .eq(0)

                    .each(function (colIdx) {

                        // Set the header cell to contain the input element

                        var cell = $(table).find('.filters th').eq(

                            $(api.column(colIdx).header()).index()

                        );

                        var title       = $(cell).text();

                        $(cell).html('<input type="text" id="plant_type_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');

                        // On every keypress in this input

                        $(table).find(

                            '#plant_type_'+colIdx,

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

                                    $('.clear-plant-type-filter').show(); 

                                }else{

                                    $('.clear-plant-type-filter').hide(); 

                                } 

                            });

                    });

            

                },

            });

           

           $(table).tooltip({

              selector: '[data-toggle=tooltip]'

           });

    },



    ModalPlantType: function(type,modal_id) {

        if(type == 'insert'){

            $( document).delegate( ".add_plant_type", "click", function() {

                $("#"+modal_id).modal('show');

                $("#"+modal_id).find('button[type="submit"]').prop('disabled', false);

            });

        }else if(type == 'edit'){

            $( document).delegate( ".edit_plant_type", "click", function() {

                let action   = $(this).data('action');

                let route    = $(this).data('route');

                ProjectConfiguration.EditPlantTypeModal(modal_id,action,route);

            });

        }

    },



    EditPlantTypeModal: function(modal_id,action,update_route) {

        $.ajax({

            type: "get",

            url: action,

            data: {'form':'show'},

            dataType: "json",

            async:false,

            success: function(response) {

                if(response.success == true){

                    $("#"+modal_id).modal('show');

                    $("#"+modal_id).find('button[type="submit"]').prop('disabled', false);

                    $("#"+modal_id).find('form').attr('action',update_route);

                    $("#edit_plant_type_name").val(response.plant_type.name);

                }

            },error: function (err) {

                if (err.status == 422) { // when status code is 422, it's a validation issue

                    $.each(err.responseJSON.errors, function (i, error) {

                        var el = $(document).find('[name="'+i+'"]');

                        el.next('span').remove();

                        el.after($('<span style="color: red;">'+error[0]+'</span>'));

                    });

                }

            }

        });

    },



    PlantTypeValidation: function(type,datatable) {

        if(type == 'insert'){

            var formName = 'plant-type-form';

        }else if(type == 'edit'){

            var formName = 'edit-plant-type-form';

        }

        $("form[name="+formName+"]").validate({

            ignore: ":hidden",

            rules: {

                name: {

                  required: true,

               },

            },

            messages: {

                name:{

                   required:"Please enter plant name",

               },

            },

            submitHandler: function(form) {

                ProjectConfiguration.PlantTypeInsertUpdate(form,type,datatable)

            },

         });

    },



    PlantTypeInsertUpdate:function(form,type,datatable){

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

                if(type == 'insert'){

                    $(form)[0].reset();

                }

                $("#"+datatable).dataTable().fnDestroy();

                ProjectConfiguration.PlantTypeInitializeDataTable(datatable);

                ProjectConfiguration.ResponseMessage(response);

             }else if(response.success == false) {

                ProjectConfiguration.ResponseMessage(response);

             }

          },error: function (err) {

             if (err.status == 422) { // when status code is 422, it's a validation issue

                $.each(err.responseJSON.errors, function (i, error) {

                    el.next('span').remove();

                    var el = $(document).find('[name="'+i+'"]');

                    el.after($('<span style="color: red;">'+error[0]+'</span>'));

                });

             }

          }

        });

        return false;

    },

    DeletePlantType:function(datatable){

        $( document ).delegate( ".delete-plant-type", "click", function() {

            let action         = $(this).attr('data-action');

            let confirm_msg    = 'Are you sure delete this plant type?';

            ProjectConfiguration.ConfirmBox(action,confirm_msg,datatable);

        });

    },



    ClearFilterPlantType:function(datatable){

        $(document).on('click', '.clear-plant-type-filter', function() {

            $("#plant_type_1").val('');

            $('.clear-plant-type-filter').hide();

            $("#"+datatable).dataTable().fnDestroy();

            ProjectConfiguration.PlantTypeInitializeDataTable(datatable); 

        });

    },

    PlantCapacityInitializeDataTable:function(){

        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')

            }

        });

        if($("#user_plant_capacities").find('.action-button .clear-plant-capacity-filter').length == 0){

            $("#user_plant_capacities").find('.action-button').prepend('<a href="javascript:void(0)" class="clear-plant-capacity-filter btn btn-danger">Clear filter</a>');

            $('.clear-plant-capacity-filter').hide(); // hide the "clear" button initially

        }



        let table               = "plant_capacity_list";

        table                   = "#"+table;

        let columns             = [{"mData": "id"},{"mData": "name"},{"mData": "plant_type"},{"mData": "action"}];

        var count               = $(table).data('count');

        var plantTypeUrl        = $(table).data('planttypeurl');



        if (count > 0) {

            if($(table).find('.filters').length == 0){

                $(table + ' thead tr')

                .clone(true)

                .addClass('filters')

                .appendTo(table+' thead');

                $('.filters').find('th:eq(0),th:eq(3)').empty();

            }

        }

        let action      =  $(table).data('action');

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

                    .columns([1,2])

                    .eq(0)

                    .each(function (colIdx) {

                        // Set the header cell to contain the input element

                        var cell = $(table).find('.filters th').eq(

                            $(api.column(colIdx).header()).index()

                        );

                        var title       = $(cell).text();

                        if(colIdx == 1){

                            $(cell).html('<input type="text" id="plant_capacity_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');

                        }else if(colIdx == 2){

                             ProjectConfiguration.getAllPlantTypeSelectList(cell,plantTypeUrl);



                             $(cell).on('change', 'select', function (e) {

                                e.stopPropagation();

                                var selectedValue = $(this).val();

                                api.column(colIdx).search(selectedValue).draw();

                                if (selectedValue !== '') {

                                    $('.clear-plant-capacity-filter').show();

                                } else {

                                    $('.clear-plant-capacity-filter').hide();

                                }

                            });

                        }



                        // On every keypress in this input

                        $(table).find(

                            '#plant_capacity_'+colIdx,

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

                                    $('.clear-plant-capacity-filter').show(); 

                                }else{

                                    $('.clear-plant-capacity-filter').hide(); 

                                } 

                            });

                    });

            

                },

            });

           

           $(table).tooltip({

              selector: '[data-toggle=tooltip]'

           });

    },

    getAllPlantTypeSelectList:function(cell,url){

        $.ajax({

            type: "get",

            url: url,

            data: {'action':'all_plant_type'},

            contentType: false, 

            processData: false,

            success: function(response) {

               if (response.success == true) {

                    $(cell).empty();

                    $(cell).html(response.html);

               }

            }

          });

    },

    ModalPlantCapacity: function(type,modal_id) {

        if(type == 'insert'){

            $( document).delegate( ".add_plant_capacity", "click", function() {

                $("#"+modal_id).modal('show');

                $("#"+modal_id).find('button[type="submit"]').prop('disabled', false);

            });

        }else if(type == 'edit'){

            $( document).delegate( ".edit_plant_capacity", "click", function() {

                let action   = $(this).data('action');

                let route    = $(this).data('route');

                ProjectConfiguration.EditPlantCapacityModal(modal_id,action,route);

            });

        }

    },

    PlantCapacityValidation: function(type,datatable) {

        if(type == 'insert'){

            var formName = 'plant-capacity-form';

        }else if(type == 'edit'){

            var formName = 'edit-plant-capacity-form';

        }

        $("form[name="+formName+"]").validate({

            ignore: ":hidden",

            rules: {

                name: {

                  required: true,

               },

               plant_type: {

                  required: true,

               },

            },

            messages: {

                name:{

                   required:"Please enter plant capacity",

                },

                plant_type:{

                    required:"Please enter plant type",

                 },

            },

            submitHandler: function(form) {

                ProjectConfiguration.PlantCapacityInsertUpdate(form,type,datatable)

            },

         });

    },

    PlantCapacityInsertUpdate:function(form,type,datatable){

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

                if(type == 'insert'){

                    $(form)[0].reset();

                }

                $("#"+datatable).dataTable().fnDestroy();

                ProjectConfiguration.PlantCapacityInitializeDataTable();

                ProjectConfiguration.ResponseMessage(response);

             }else if(response.success == false) {

                ProjectConfiguration.ResponseMessage(response);

             }

          },error: function (err) {

             if (err.status == 422) { // when status code is 422, it's a validation issue

                $.each(err.responseJSON.errors, function (i, error) {

                    el.next('span').remove();

                    var el = $(document).find('[name="'+i+'"]');

                    el.after($('<span style="color: red;">'+error[0]+'</span>'));

                });

             }

          }

        });

        return false;

    },

    EditPlantCapacityModal: function(modal_id,action,update_route) {

        $.ajax({

            type: "get",

            url: action,

            data: {'form':'show'},

            dataType: "json",

            async:false,

            success: function(response) {

                if(response.success == true){

                    $("#"+modal_id).modal('show');

                    $("#"+modal_id).find('button[type="submit"]').prop('disabled', false);

                    $("#"+modal_id).find('form').attr('action',update_route);

                    $("#edit_plant_capacity_name").val(response.plant_capacity.name);

                    $("#edit_plant_type").val(response.plant_capacity.plant_type_id);

                }

            },error: function (err) {

                if (err.status == 422) { // when status code is 422, it's a validation issue

                    $.each(err.responseJSON.errors, function (i, error) {

                        var el = $(document).find('[name="'+i+'"]');

                        el.next('span').remove();

                        el.after($('<span style="color: red;">'+error[0]+'</span>'));

                    });

                }

            }

        });

    },

    DeletePlantCapacity:function(datatable){

        $( document ).delegate( ".delete-plant-capacity", "click", function() {

            let action         = $(this).attr('data-action');

            let confirm_msg    = 'Are you sure delete this plant capacity?';

            ProjectConfiguration.ConfirmBox(action,confirm_msg,datatable);

        });

    },

    ClearFilterPlantCapacity:function(datatable){

        $(document).on('click', '.clear-plant-capacity-filter', function() {

            $("#plant_capacity_1").val('');

            $("#plant_capacity_2").val('');

            $('.clear-plant-capacity-filter').hide();

            $("#"+datatable).dataTable().fnDestroy();

            ProjectConfiguration.PlantCapacityInitializeDataTable(); 

        });

    },

  };

  