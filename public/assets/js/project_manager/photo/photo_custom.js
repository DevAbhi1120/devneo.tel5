export const Photo = {
    formCount: 0,
    InitializeDatatable:function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });

        let table       = "photo_list_table";
        table           = "#"+table;
        let columns     = [{"mData": "name"},{"mData": "photo"},{"mData": "action"}];
        var count       = $(table).data('count');

        if (count > 0) {
            if($(table).find('.filters').length == 0){
                $(table + ' thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo(table+' thead');
                $('.filters').find('th:eq(1),th:eq(2)').empty();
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
                    .columns([0])
                    .eq(0)
                    .each(function (colIdx) {
                        // Set the header cell to contain the input element
                        var cell = $(table).find('.filters th').eq(
                            $(api.column(colIdx).header()).index()
                        );

                        var title       = $(cell).text();
                        $(cell).html('<input type="text" id="photo_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');
                        $(table).find(
                            '#photo_'+colIdx,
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


    RemoveFileDocument:function(){
        $( document ).delegate( ".remove-file", "click", function() {
            var url = $(this).data('url');
            var obj = $(this);

            swal({
                title: "Are you sure delete this photo?",
                text: "You will not be able to recover this photo file after delete!",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes',
                cancelButtonText: "No",
                closeOnConfirm: false,
                closeOnCancel: false,
                customClass: "document-remove"

             },
                function(isConfirm){
                    if (isConfirm) {
                        $.ajax({
                            type: "get",
                            url: url,
                            data: {
                                'delete': 'delete'
                            },
                            async: false,
                            success: function (response) {
                                swal.close();
                                if (response.success == true) {
                                    Photo.DeleteResponseMessage(response);
                                obj.parent().parent().remove();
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
                    }else{
                        swal.close();
                    }
                }
            );
        })
    },
    DeleteResponseMessage:function(response){
        $.toast({
           heading: '',
           text: response.message,
           position: 'top-right',
           loaderBg: (response.success == true) ? "#ff6849" : "#bb2d3b",
           icon: (response.success == true) ? "success" : "error",
           hideAfter: 5000,
           stack: 6,
        });
    },
    ResponseMessage:function(response){
        $.toast({
           heading: '',
           text: response.message,
           position: 'top-right',
           loaderBg: (response.success == true) ? "#ff6849" : "#bb2d3b",
           icon: (response.success == true) ? "success" : "error",
           hideAfter: 5000,
           stack: 6,
        });
    },
    DropzoneUpload:function(){
        var myDropzoneElement = document.getElementById('photoDropzone');
        if($("#photoDropzone").length > 0){
        Dropzone.autoDiscover = false;
        var myDropzone         = new Dropzone(myDropzoneElement, {
                addRemoveLinks: true,
                uploadMultiple:true,
                autoProcessQueue: false,
                parallelUploads: 20,
                acceptedFiles: 'image/*',

            });

            myDropzone.on('queuecomplete', function() {
                
                if($("form[name='photo_edit']").length > 0){
                    var msg = 'Photo updated successfully';
                }else{
                    var msg = 'Photo added successfully';
                }
                $.toast({
                    heading: '',
                    text: msg,
                    position: 'top-right',
                    loaderBg: "#ff6849",
                    icon: "success",
                    hideAfter: 5000,
                    stack: 6,
                    afterHidden: function() {
                        window.location.href = $("#route_url").val();
                    }
                 });
            });

            if($("form[name='photo_edit']").length > 0){
                $('#save-photo').prop('disabled', false);
            }else{
                $('#save-photo').prop('disabled', true);
            }
            myDropzone.on('addedfile', function(file) {
                $('#save-photo').prop('disabled', false);
            });
        }
        $('#save-photo').click(function(event){
            event.preventDefault();
            if (myDropzone.getQueuedFiles().length > 0) {
                myDropzone.processQueue();
            } else {
                $('#photoDropzone').submit();
            }
        });
    }
}
