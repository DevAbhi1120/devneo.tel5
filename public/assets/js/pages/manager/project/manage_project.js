export const ProjectManage = {

    loadProjectDataTable:function(){

        if ( ! $.fn.DataTable.isDataTable( '#project_list_table' ) ) {

            var columns     = [{"mData": "id"},{"mData": "project_region"},{"mData": "project_code"},{"mData": "project_name"},{"mData": "client_name"},{"mData": "date_commerced"},{"mData": "project_manager"},{"mData": "project_engineer"},{"mData": "contract_admin"},{"mData": "supervisor"},{"mData":"status"},{"mData": "action"}];

            ProjectManage.LoadTable("project_list_table",columns);

            ProjectManage.DeleteProject();

        }

    },

    LoadTable: function(datatable,columns) {

        let table       = "#"+datatable;

        let action      =  $(table).data('action');

       

        $(table).DataTable({

            "columnDefs": [

                { "orderable": true, "targets": 0 },

                { "orderable": false, "targets": '_all' },

                {
                    targets: 10, // Assuming the 'status' column is the 10th column (index 9)
                    render: function(data, type, row, meta) {
                        if(type === 'display') {

                                let statusMap = {
                                    1: 'Active',
                                    2: 'Pending',
                                    3: 'Archive',
                                    4: 'Defects Period',
                                    5: 'Complete',
                                };

                                let statusOptions = [
                                    { value: 1, text: 'Active' },
                                    { value: 2, text: 'Pending' },
                                    { value: 3, text: 'Archive' },
                                    { value: 4, text: 'Defects Period' },
                                    { value: 5, text: 'Complete' },
                                ];

                                let options = statusOptions.map(option => {
                                    let selected = data == option.text ? 'selected' : '';

                                    return `<option value="${option.value}" ${selected}>${option.text}</option>`;
                                }).join('');
                                
                                return `
                                    <select class="form-control status-dropdown" data-id="${row.id}">
                                        ${options}
                                    </select>
                                `;
                            }
                        return data;
                    }
                }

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

            fixedHeader: false,

            initComplete: function () {

            var api = this.api();

                // For each column

                api

                    .columns([0])

                    .eq(0)

                    .each(function (colIdx) {

                        // Set the header cell to contain the input element

                        var cell = $(table).find('.filters th').eq(

                            $(api.column(colIdx).header()).index()

                        );

                        var title = $(cell).text();

                        $(cell).html('<input type="text"  id="'+colIdx+'" class="form-control" placeholder="Search ' + title + '" />');

                        // On every keypress in this input

                        $(table).find(

                            '#'+colIdx,

                            $('.filters th').eq($(api.column(colIdx).header()).index())

                            )

                            .off('keyup change')

                            .on('keyup change', function (e) {

                            e.stopPropagation();

                            // Get the search value

                            $(this).attr('title', $(this).val());

                           // console.log('val',$(this).val());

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



        /*if (count > 0) {

            if($(table).find('.filters').length == 0){

                $(table + ' thead tr')

                .clone(true)

                .addClass('filters')

                .appendTo(table+' thead');

                $('.filters').find('th:eq(0),th:eq(3),th:eq(4),th:eq(5),th:eq(6)').empty();

            }

        }*/

        

        $(table).tooltip({

            selector: '[data-toggle=tooltip]'

        });

        $(table).on('change', '.status-dropdown', function() {
            var status = $(this).val();
            var id = $(this).data('id');
            $.ajax({
                url: projectStatusUpdate,
                method: 'POST',
                data: {
                    id: id,
                    status: status,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    window.location.reload();
                },
                error: function(xhr) {
                   window.location.reload();
                    // Handle error response
                    console.log(xhr.responseText);
                }
            });
        });

    

     },



     DeleteProject:function(){

        $( document ).delegate( ".delete_project", "click", function() {

            let obj            = $(this);

            let action         = obj.attr('data-action');

            let confirm_msg    = 'Are you sure delete this project?';

            let datatable      = 'project_list_table';

            ProjectManage.ConfirmBox(obj,action,confirm_msg,datatable);

         });

     },

     ConfirmBox:function(obj,action,message,datatable){

        swal({

            title: message,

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

                    'action': 'delete'

                },

                async: false,

                success: function (response) {

                    

                    if (response.success == true) {

                        $("#"+datatable).dataTable().fnDestroy();

                        ProjectManage.loadProjectDataTable(datatable);

                        ProjectManage.ResponseMessage(response.message,true);

                        swal.close();

                    }else if (response.success == false) {

                        ProjectManage.ResponseMessage(response.message,false);

                        swal.close();

                    }

                }

            });

            }

            swal.close();

        }

        );

    },

    ResponseMessage:function(message,type){

        $.toast({

        heading: '',

        text: message,

        position: 'top-right',

        loaderBg: (type == true) ? "#ff6849" : "#bb2d3b",

        icon: (type == true) ? "success" : "error",

        hideAfter: 3500,

        stack: 6,

        });

    }

}