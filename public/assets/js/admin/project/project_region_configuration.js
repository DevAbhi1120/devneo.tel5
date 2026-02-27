


export const ProjectRegionConfiguration = {

    // your configuration object here



    ProjectRegionInitializeDataTable:function(){

        $.ajaxSetup({

            headers: {

               'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')

            }

         });

        if($("#user_project_region").find('.action-button .clear-project-region-filter').length == 0){

            $("#user_project_region").find('.action-button').prepend('<a href="javascript:void(0)" class="clear-project-region-filter btn btn-danger">Clear filter</a>');

            $('.clear-project-region-filter').hide(); // hide the "clear" button initially

        }



        let table       = "project_region_list";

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

                        $(cell).html('<input type="text" id="project_regions_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');

                        // On every keypress in this input

                        $(table).find(

                            '#project_regions_'+colIdx,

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

                                    $('.clear-project-region-filter').show(); 

                                }else{

                                    $('.clear-project-region-filter').hide(); 

                                } 

                            });

                    });

            

                },

            });

           

           $(table).tooltip({

              selector: '[data-toggle=tooltip]'

           });

    },



    ModalProjectRegion: function(type,modal_id) {

        if(type == 'insert'){

            $( document).delegate( ".add_project_region", "click", function() {

                $("#"+modal_id).modal('show');

                $("#"+modal_id).find('button[type="submit"]').prop('disabled', false);

            });

        }else if(type == 'edit'){

            $( document).delegate( ".edit-project-region", "click", function() {

                let action   = $(this).data('action');

                let route    = $(this).data('route');

                ProjectRegionConfiguration.EditProjectRegionModal(modal_id,action,route);

            });

        }

    },



    EditProjectRegionModal: function(modal_id,action,update_route) {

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

                    $("#edit-project-region-name").val(response.project_region.name);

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



    ProjectRegionValidation: function(type,datatable) {

        if(type == 'insert'){

            var formName = 'project-region-form';

        }else if(type == 'edit'){

            var formName = 'edit-project-region-form';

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

                   required:"Please enter project region",

               },

            },

            submitHandler: function(form) {

                ProjectRegionConfiguration.ProjectRegionInsertUpdate(form,type,datatable)

            },

         });

    },



    ProjectRegionInsertUpdate:function(form,type,datatable){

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

                ProjectRegionConfiguration.ProjectRegionInitializeDataTable(datatable);

                ProjectRegionConfiguration.ResponseMessage(response);

             }else if(response.success == false) {

                ProjectRegionConfiguration.ResponseMessage(response);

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

    



    ClearFilterProjectRegion:function(datatable){

        $(document).on('click', '.clear-project-region-filter', function() {

            $("#project_region_1").val('');

            $('.clear-project-region-filter').hide();

            $("#"+datatable).dataTable().fnDestroy();

            ProjectRegionConfiguration.ProjectRegionInitializeDataTable(datatable); 

        });

    },

   

    getAllProjectRegionSelectList:function(cell,url){

        $.ajax({

            type: "get",

            url: url,

            data: {'action':'all_project_region'},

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

    DeleteProjectRegion:function(datatable){

            $( document ).delegate( ".delete-project-region", "click", function() {

                let action         = $(this).attr('data-action');

                let confirm_msg    = 'Are you sure delete this project region?';

                ProjectRegionConfiguration.ConfirmBox(action,confirm_msg,datatable);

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

                        if(datatable == 'project_region_list'){

                            ProjectRegionConfiguration.ProjectRegionInitializeDataTable();

                        }

                        ProjectRegionConfiguration.ResponseMessage(response);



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

  };

  