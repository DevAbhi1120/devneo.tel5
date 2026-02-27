export const Document = {

    formCount: 0,

    InitializeDatatable: function () {

        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')

            }

        });



        let table = "document_list_table";

        table = "#" + table;

        let columns = [{ "mData": "document_title" }, { "mData": "document_type" }, { "mData": "category_title" }, { "mData": "date_submitted" }, { "mData": "submitted_by" }, { "mData": "job_no" }, { "mData": "notes" }, { "mData": "action" }];

        var count = $(table).data('count');



        if (count > 0) {

            if ($(table).find('.filters').length == 0) {

                $(table + ' thead tr')

                    .clone(true)

                    .addClass('filters')

                    .appendTo(table + ' thead');

                $('.filters').find('th:eq(3),th:eq(5),th:eq(6)').empty();

            }

        }

        let action = $(table).data('action');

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
            language: {
                loadingRecords: '&nbsp;',
                processing: '<div class="ajaxspinner"></div>'
            },
            serverSide: true,
            searching: true,
            bLengthChange: false,
            ajax: {
                url: action,
                type: "post",
                dataType: "json",
                data: function (d) {
                    d.date_range = $(`#date_range`).val();
                }
            },
            columns: columns,
            fixedHeader: false,
            initComplete: function () {
                var api = this.api();
                var cell;

                api.columns().eq(0).each(function (colIdx) {
                    cell = $(table).find('.filters th').eq(
                        $(api.column(colIdx).header()).index()
                    );

                    if (colIdx === 0) {
                        $(cell).html('');
                    } else if (colIdx === 1) {
                        Document.DocumentTypeFilterHtml(cell, colIdx);
                    } else if (colIdx === 2) {
                        $(cell).html('');
                    } else if (colIdx === 3) {
                        $(cell).html(`
                            <div class="date-range">
                                <input type="text" id="date_range" class="form-control filter-input search-flatpickr" placeholder="Select Date Range" />
                            </div>
                        `);

                        flatpickr("#date_range", {
                            mode: "range",
                            dateFormat: 'd-m-Y',
                            placeholder: 'Select Date Range',
                            onChange: function (selectedDates, dateStr, instance) {
                                api.draw();
                            }
                        });
                    } else if (colIdx === 4) {
                        $(cell).html('');
                    } else if (colIdx === 5) {
                        Document.JobCodeFilterHtml(cell, colIdx);
                    } else if (colIdx === 7) {
                        $(cell).html('');
                    }

                    $(table).find(`#document_${colIdx}`)
                        .off('keyup change')
                        .on('keyup change', function (e) {
                            e.stopPropagation();
                            $(this).attr('title', $(this).val());

                            api.column(colIdx)
                                .search(this.value != '' ? this.value : '', this.value != '', this.value == '')
                                .draw();

                            if (this.value.length > 0) {
                                $('.clear-code-category-filter').show();
                            } else {
                                $('.clear-code-category-filter').hide();
                            }
                        });
                });
            }
        });

        $(table).tooltip({

            selector: '[data-toggle=tooltip]'

        });

    },




    InitializeCategoryDatatable: function () {

        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')

            }

        });

        let table = "document_list_table1";

        table = "#" + table;

        let columns = [{ "mData": "title" }, { "mData": "status" }, { "mData": "action" }];

        var count = $(table).data('count');



        if (count > 0) {

            if ($(table).find('.filters').length == 0) {

                $(table + ' thead tr')

                    .clone(true)

                    .addClass('filters')

                    .appendTo(table + ' thead');

                $('.filters').find('th:eq(3),th:eq(5),th:eq(6)').empty();

            }

        }

        let action = $(table).data('action');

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

            bLengthChange: false,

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

                    .columns([0, 1, 2])

                    .eq(0)

                    .each(function (colIdx) {
                        // Set the header cell to contain the input element

                        var cell = $(table).find('.filters th').eq(

                            $(api.column(colIdx).header()).index()

                        );



                        var title = $(cell).text();

                        if (colIdx == 0) {

                            $(cell).html('<input type="text" id="document_' + colIdx + '" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');

                        }

                        if (colIdx == 2) {

                            // Document.DocumentTypeFilterHtml(cell,colIdx);
                            $(cell).html('');

                        }

                        if (colIdx == 1) {

                            // Document.DocumentTypeFilterHtml(cell,colIdx);
                            $(cell).html('');

                        }

                        if (colIdx == 4) {

                            // Document.JobCodeFilterHtml(cell,colIdx);
                            $(cell).html('');

                        }

                        $(table).find(

                            '#document_' + colIdx,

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

                                } else {

                                    $('.clear-code-category-filter').hide();

                                }

                            });



                        $("#document_2").flatpickr({ dateFormat: 'd-m-Y' });



                    });



            },

        });



        $(table).tooltip({

            selector: '[data-toggle=tooltip]'

        });

    },

    AddDocumentFormValidation: function () {

        $('#document_upload_0').dropify({

            messages: {

                'default': 'Upload Document',

                'remove': 'Remove',

            },

        });

        $('.textarea').wysihtml5();

        $("#date_submitted").flatpickr({ minDate: "today", dateFormat: 'd-m-Y' });

        // var document_format            = ['png','jpeg','jpg','doc','docx','pdf'];

        var document_format = ['png', 'jpeg', 'jpg', 'webp', 'pdf'];



        $("form[name='document_create']").validate({

            ignore: "[contenteditable='true'].fr-element.fr-view",

            rules: {

                document_title: {

                    required: true,

                },

                document_type: {

                    required: true,

                },

                date_submitted: {

                    required: true

                },

                "document_upload[]": {

                    required: true,

                    extension: document_format.join('|')

                },



                submitted_by: {

                    required: true

                },

                job_number: {

                    required: true

                },





            },

            messages: {

                "document_upload[]": {

                    required: "Please upload document",

                    // extension:"Only png,jpg,doc,docx,pdf format is allowed."
                    extension: "Only png, jpeg, jpg and pdf format is allowed."

                },



            },



        });

        $("form[name='document_edit']").validate({

            ignore: "[contenteditable='true'].fr-element.fr-view",

            rules: {

                document_title: {

                    required: true,

                },

                document_type: {

                    required: true,

                },

                date_submitted: {

                    required: true

                },

                "document_upload[]": {

                    extension: document_format.join('|')

                },



                submitted_by: {

                    required: true

                },

                job_number: {

                    required: true

                },
            },

            messages: {

                "document_upload[]": {

                    // extension:"Only png,jpg,doc,docx,pdf format is allowed."
                    extension: "Only png, jpg, jpeg and pdf format is allowed."

                },
            },
        });
    },



    addMoreDocument: function () {

        $('.add-new-doc').click(function () {

            var newId = "document_upload_" + ++Document.formCount;

            var newForm = '<div class="document_file_list"> <div class="doc-file"> <div class="form-group"> <input type="file" name="document_upload[]"  id="' + newId + '"   class="form-control document_file document_upload_class" /> </div> </div> <div class="doc-add"> <a class="btn btn-danger delete-doc" href="javascript:void(0)"><i class="fa fa-trash"></i> Delete Document</a> </div> </div>';

            $('#document_upload').append(newForm);



            $('#' + newId).dropify({

                messages: {

                    'default': 'Upload Document',

                    'remove': 'Remove',

                },

            });



        });

    },



    DeleteDocument: function () {

        $(document).delegate(".delete-doc", "click", function () {

            $(this).parent().parent().remove();

            Document.formCount--;

        })

    },

    JobCodeFilterHtml: function (cell, colIdx) {
        let projectOptions = '<option value="">Select</option>';

        // Use the JS variable from Laravel
        projects.forEach(project => {
            projectOptions += `<option value="${project.id}">${project.project_number}</option>`;
        });

        $(cell).html(`<select id="document_${colIdx}" class="form-select">${projectOptions}</select>`);
    },
    // JobCodeFilterHtml:function(cell,colIdx){

    //     $(cell).html('<select id="document_'+colIdx+'" class="form-select"><option value="">Select</option> <option value="1">PSV001</option> <option value="2">PSV002</option> <option value="3">PSV003</option> <option value="4">PSV004</option></select>');

    // },

    DocumentTypeFilterHtml: function (cell, colIdx) {

        $(cell).html('<select id="document_' + colIdx + '" class="form-select"> <option value="">Select</option> class="form-select"> <option value="0">Other</option> <option value="1">Safe Work Method Statement (SWMS)</option> <option value="2">Job Safety Analysis (JSA)</option> <option value="3">Personal Protective Equipment (PPE) Register</option> <option value="4">Site Safety Inspection Checklist</option> <option value="5">Hazard Report Form</option> <option value="6">Incident Report Form</option> <option value="7">Risk Assessment Form</option> <option value="8">Emergency Response Plan</option> <option value="9">Work Health and Safety (WHS) Management Plan</option> <option value="10">Site Induction Checklist</option> <option value="11">Toolbox Meeting Record</option> <option value="12">Plant and Equipment Register</option> <option value="13">Chemical Register</option> <option value="14">First Aid Register</option></select>');

    },

    RemoveFileDocument: function () {

        $(document).delegate(".remove-file", "click", function () {

            var url = $(this).data('url');

            var obj = $(this);



            swal({

                title: "Are you sure delete this document?",

                text: "You will not be able to recover this document file after delete!",

                type: "warning",

                showCancelButton: true,

                confirmButtonColor: '#DD6B55',

                confirmButtonText: 'Yes',

                cancelButtonText: "No",

                closeOnConfirm: false,

                closeOnCancel: false,

                customClass: "document-remove"



            },

                function (isConfirm) {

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

                                    Document.DeleteResponseMessage(response);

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

                    } else {

                        swal.close();

                    }

                }

            );

        })

    },

    DeleteResponseMessage: function (response) {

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
    DownloadDocumentRepot: function () {
        $('#downlaod_document_report_button').on('click', function () {
            Document.DownlaodReport();
        });
    },
    DownlaodReport: function () {
        // Get column headers excluding the last one and filter fields
        var headers = [];
        $('#document_list_table thead th:not(:last-child):not(.filters)').each(function () {
            headers.push($(this).text().trim());
        });

        // Fetch filtered data
        var filteredData = [headers];
        $('#document_list_table tbody tr:visible').each(function () {
            var rowData = [];
            // Exclude the last column
            $(this).find('td:not(:last-child)').each(function () {
                rowData.push($(this).text().trim());
            });
            filteredData.push(rowData);
        });

        // Convert data to CSV format
        var csvContent = "data:text/csv;charset=utf-8," + filteredData.map(row => row.join(',')).join('\n');

        // Create a download link and trigger the download
        var encodedUri = encodeURI(csvContent);
        var link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "Document Report.csv");
        document.body.appendChild(link); // Required for Firefox
        link.click();
        document.body.removeChild(link);
    },

   


}