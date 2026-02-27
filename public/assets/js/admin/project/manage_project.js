export const ProjectManage = {
    loadProjectDataTable:function(){
        if ( ! $.fn.DataTable.isDataTable( '#project_list_table' ) ) {
            var columns     = 
            [
                {"mData": "id"},
                {"mData": "project_name"},
                {"mData": "project_number"},
                {"mData": "project_code_id"},
                {"mData": "project_region"},
                {"mData": "client_id"},
                {"mData": "construction_manager"},
                {"mData": "project_manager"},
                {"mData": "supervisor"},
                {"mData": "project_engineer"},
                {"mData": "contract_admin"},
                {"mData": "commencement_date"},
                {"mData": "status"},
                {"mData": "action"}
            ];
            ProjectManage.LoadTable("project_list_table",columns);
            ProjectManage.DeleteProject();
        }
    },

    LoadTable: function(datatable,columns) {
        let table       = "#"+datatable;
        let action      =  $(table).data('action');
        $(table).DataTable({

            "columnDefs": [
                { "orderable": false, "targets": 11 },
                { "orderable": false, "targets": 2 },
                { "orderable": false, "targets": 4 },
                { "orderable": false, "targets": 6 },
                { "orderable": false, "targets": 12 },
                { "orderable": false, "targets": 13 },
                //{ "orderable": false, "targets": '_all' }
            ],
            processing: true,
            pageLength: 20,
            'language': {
            'loadingRecords': '&nbsp;',
            'processing': '<div class="ajaxspinner"></div>'
            }, 
            serverSide: true,
            responsive: true,
            dom: 'lfrtip',
            searching: true,
            bLengthChange : true, 
            order: [[0, 'desc']],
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