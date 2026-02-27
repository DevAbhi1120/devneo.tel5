export const Diary = {
    AddNewDiaryValidation:function(){
      $(document).delegate('.add-new-diary', "click", function() {
        if($("#add-new-diary").valid()){
          var diary_date          = $("#diary_date").val();
          var uid                 = $(this).data('uid');
          var role                = $(this).data('action');
          if(role){
            var submitted_by      = $(this).data('userid');
          }else{
            var submitted_by      = $("#submitted_by").data('userid');
          }
          var route_url         = '/supervisor/diary/create/'+diary_date+'/'+submitted_by+'/'+uid;
          window.location.href  = route_url;
        }
      });

      var signature_format            = ['png','jpeg','jpg'];
      $("form[name='submit-diary']").validate({
          ignore: "[contenteditable='true'].fr-element.fr-view",
          rules: {
              signature:{
                  required: true,
                  extension: signature_format.join('|')
              },
          },
          messages: {
            signature:{
                  required:"Please upload signature",
                  extension:"Only png,jpg format is allowed."
              },
          }
        });



      (function () {
        'use strict'

        // Fetch all the forms we want to apply custom Bootstrap validation styles to
        var forms = document.querySelectorAll('.needs-validation')

        // Loop over them and prevent submission
        Array.prototype.slice.call(forms)
          .forEach(function (form) {
            form.addEventListener('submit', function (event) {
              if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
              }

              form.classList.add('was-validated')
            }, false)
          })
      })()


    },

    ProjectOnchange:function(){
        //$('.employee_name').select2();


        $('#signature').dropify({
          messages: {
              'default': '',
              'remove':  'Remove',
          },
        });

        $('.docket').dropify({
          messages: {
              'default': 'Upload',
              'remove':  'Remove',
          },
        });
        $(document).delegate('#project_number', "change", function() {
           var length           = $(document).find('.project_assign_btn').length;
           var project_number   = $(this).val();
           if(length > 0 && project_number!=''){
            var url = '/supervisor/diary/create/'+project_number;
             var obj = $(document).find('.project_assign_btn');
             $("#add_diary").remove();
             obj.append('<a class="btn btn-primary" id="add_diary" href="'+url+'"><i class="fa fa-plus-circle"></i> Add Diary</a>')
           }else{
             $("#add_diary").remove();
           }

        });

        $(document).delegate('#labour_type', "change", function() {
           var val = $(this).val();
           if(val!=''){
              var selectedOption = $(this).find('option:selected');
              var route_url      = selectedOption.data('route');
              window.location.href = route_url;
           }
        });

        $(document).delegate('.add-labour-modal', "click", function() {
           $("#labour-type-modal").modal('show');
        });

    },
    DiaryAdd:function(){
        $("#diary_date").flatpickr({dateFormat:'d-m-Y'});
        var url = $('#submitted_by').data('route');

        $("#submitted_by").on('keyup', function() {
          var val = $(this).val();
          if(val == '' || val == undefined){
            $(this).removeAttr('data-userid');
            $(".add-new-diary").addClass('disabled');
          }

        });


        $('.start_time').clockTimePicker();
        Diary.AutoCompleteUser(url);
        Diary.LabourTableClone();
    },
    AutoCompleteUser:function(url){
        $('#submitted_by').typeahead({
            ajax: {
                url: url,
                method: 'POST',
                triggerLength: 1
            },
            scrollBar:true,
            onSelect: function(item) {
                //console.log('item',item);
                $("#submitted_by").attr('data-userid',item.value);
                $('.add-new-diary').removeClass('disabled');
                Diary.displayResult(item,url);
              }
        });
    },
    displayResult:function(item,url) {
        if(item.value){
            $.ajax({
                type: "POST",
                url: url,
                data: {'id':item.value},
                dataType: "json",
                async:false,
                success: function(response) {
                    if(response){
                       console.log(response);
                    }
                },error: function (err) {

                }
            });
        }
    },
    LabourTableClone:function(){
       // Update the last header cell
       if ($('#labour_table tbody tr').length == 1) {
        $('#labour_table thead tr:last').append('<th class="last"></th>');

      }


      if($("#labour_table").find('.list_form_table').length == 1){
        $("#labour_table").find('thead tr').append('<th></th>');
      }
      $('.next_row_btn').on('click', function() {
        var $firstRow     = $('.list_form_table:first');
        var rowCount      = $('.list_form_table:not(.code_hour)').length;
        var $clonedRow    = $firstRow.clone();

        // Generate a new ID for the cloned row
        var newID = 'list_form_table_' + (rowCount + 1);
        $clonedRow.attr('id', newID);

        // Clear the values of input fields in the cloned row
        $clonedRow.find('input[type="text"]').val('');
        $clonedRow.find('select').val('');
        $clonedRow.find('td:last').parent().append('<td><a class="remove-row btn-danger" href="javascript:void(0)"><i class="fa-solid fa-trash"></i></a></td>');

        // Increment the index in the name attribute for labour
        var index = rowCount;
        $clonedRow.find('select[name^="labour[code]"]').attr('name', function(i, val) {
          return val.replace(/\[(\d+)\]/, '[' + index + ']');
        });

        $clonedRow.find('input[name^="labour[code_hour]"]').attr('name', function(i, val) {
          return val.replace(/\[(\d+)\]/, '[' + index + ']');
        });


        // Increment the index in the name attribute for plant
        $clonedRow.find('select[name^="plant[code]"]').attr('name', function(i, val) {
          return val.replace(/\[(\d+)\]/, '[' + index + ']');
        });

        $clonedRow.find('input[name^="plant[qty]"]').attr('name', function(i, val) {
          return val.replace(/\[(\d+)\]/, '[' + index + ']');
        });

        // Increment the index in the name attribute for material
        $clonedRow.find('select[name^="material[code]"]').attr('name', function(i, val) {
          return val.replace(/\[(\d+)\]/, '[' + index + ']');
        });

        $clonedRow.find('input[name^="material[qty]"]').attr('name', function(i, val) {
          return val.replace(/\[(\d+)\]/, '[' + index + ']');
        });

        if($clonedRow.find('input[name^="material[docket]"]')){
          $(".dropify-clear").click();
        }



      // Initialize validation for the first row

        // Append the cloned row to the table body
        $clonedRow.appendTo('tbody');
        //$('.employee_name').select2();
        $('.start_time').clockTimePicker();
      });




          // Delete row when delete icon is clicked
          $(document).on('click', '.list_form_table td:last .fa-trash', function() {
            $(this).closest('tr').remove();

            // Update the last header cell
            if ($('#labour_table tbody tr').length === 1) {
              $('#labour_table th.last').remove();
            }
          });

          // For labour neo and Labour Hire
          $(document).on('click', '.add_more_code', function() {
            var row    =  $(this).closest('tr');
            var tr_id  =  $(this).closest('tr').attr('id');
            // var code_select_option_count = Diary.LabourCodeOptionCount();
            // var code_hour_row_count      = Diary.LabourCodehourRowCount(tr_id);

              var code_hour_length = row.find('tr.code_hour:last').length;
              if (code_hour_length > 0) {
                var parentRow = row.find('tr.code_hour:last');
              } else {
                var parentRow = $(this).closest('tr');
              }
              var clonedTds     = parentRow.find('td:nth-child(5), td:nth-child(6), td:nth-child(7)').clone();
              clonedTds.find('input[name^="labour"]').val('');
              clonedTds.find('i').removeClass('add_more_code a-solid fa-circle-plus').addClass('remove_labour_code fas fa-trash-alt');
              var newRow = $('<tr class="list_form_table code_hour" data-rowid="'+tr_id+'"></tr>')
                .append('<td></td>'.repeat(4))
                .append(clonedTds)
                .append('<td></td>'.repeat(2));
              parentRow.after(newRow);
          });

          $(document).on('click', '.remove_labour_code', function() {
            $(this).closest('tr').remove();
          });

          // For Plant
          $(document).on('click', '.add_more_plant_code', function() {
            var row    =  $(this).closest('tr');
            var tr_id  =  $(this).closest('tr').attr('id');
            // var code_select_option_count = Diary.LabourCodeOptionCount();
            // var code_hour_row_count      = Diary.LabourCodehourRowCount(tr_id);

              var code_hour_length = row.find('tr.code_hour:last').length;
              if (code_hour_length > 0) {
                var parentRow = row.find('tr.code_hour:last');
              } else {
                var parentRow = $(this).closest('tr');
              }
              var clonedTds     = parentRow.find('td:nth-child(5), td:nth-child(6), td:nth-child(7)').clone();
              clonedTds.find('input[name^="plant"]').val('');


              clonedTds.find('i').removeClass('add_more_plant_code a-solid fa-circle-plus').addClass('remove_plant_code fas fa-trash-alt');

                var newRow = $('<tr class="list_form_table code_hour" data-rowid="'+tr_id+'"></tr>')
                  .append('<td></td>'.repeat(4))
                  .append(clonedTds)
                  .append('<td></td>'.repeat(2));
                parentRow.after(newRow);


          });

          $(document).on('click', '.remove_plant_code', function() {
            $(this).closest('tr').remove();
          });

          // For Material
          $(document).on('click', '.add_more_material_code', function() {
            var row    =  $(this).closest('tr');
            var tr_id  =  $(this).closest('tr').attr('id');
            // var code_select_option_count = Diary.MaterialCodeOptionCount();
            // var code_hour_row_count      = Diary.LabourCodehourRowCount(tr_id);


              var code_hour_length = row.find('tr.code_hour:last').length;
              if (code_hour_length > 0) {
                var parentRow = row.find('tr.code_hour:last');
              } else {
                var parentRow = $(this).closest('tr');
              }
              var clonedTds     = parentRow.find('td:nth-child(4), td:nth-child(5), td:nth-child(6)').clone();
              clonedTds.find('input[name^="material"]').val('');

              clonedTds.find('i').removeClass('add_more_material_code a-solid fa-circle-plus').addClass('remove_material_code fas fa-trash-alt');

              var newRow = $('<tr class="list_form_table code_hour" data-rowid="'+tr_id+'"></tr>')
                .append('<td></td>'.repeat(3))
                .append(clonedTds)
                .append('<td></td>'.repeat(2));
              parentRow.after(newRow);

          });

          $(document).on('click', '.remove_material_code', function() {
            $(this).closest('tr').remove();
          });


    },

    LabourCodeOptionCount:function(){
      var selectBox = $("#labour_table tbody tr:first").find('td:nth-child(5) select');
      var options = selectBox.children('option');
      var optionCount = 0;

      options.each(function() {
        if ($(this).val() !== '') {
          optionCount++;
        }
      });

       return optionCount;
    },
    LabourCodehourRowCount : function(row_id){
      var rowCount = $('tr.list_form_table[data-rowid="'+row_id+'"]').length;
      return rowCount + 1;
    },

    MaterialCodeOptionCount:function(){
      var selectBox = $("#labour_table tbody tr:first").find('td:nth-child(6) select');
      var options = selectBox.children('option');
      var optionCount = 0;

      options.each(function() {
        if ($(this).val() !== '') {
          optionCount++;
        }
      });

       return optionCount;
    },
    MaterialQtyRowCount : function(row_id){
      var rowCount = $('tr.list_form_table[data-rowid="'+row_id+'"]').length;
      return rowCount + 1;
    },
    LabourType:function(){
      $(document).delegate('#labour_type', "change", function() {
        var text = $(this).find('option:selected').text();
        if($(this).val() !=''){
          $('.dailydiaryentry-labour-section').show();
          $('.dailydiaryentry-labour-section').find('h2').text(text);
        }else{
          $('.dailydiaryentry-labour-section').hide();

        }
      });
    },
    InitializeDatatable:function(){
      $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
          }
      });


      let table           = '#labour_diary_list_table';
      let hide_modal      = '';
      let count           =  $(table).data('count');

      let columns         = [{"mData": "s_no"},{"mData": "diary_date"},{"mData": "submitted_by"},{"mData": "status"},{"mData": "action"}];
       if (count > 0) {
            if($(table).find('.filters').length == 0){
                $(table + ' thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo(table+' thead');
                $('.filters').find('th:eq(0),th:eq(4)').empty();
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
                    .columns([1,2,3])
                    .eq(0)
                    .each(function (colIdx) {
                        // Set the header cell to contain the input element
                        var cell = $(table).find('.filters th').eq(
                            $(api.column(colIdx).header()).index()
                        );

                        var title       = $(cell).text();
                        if(colIdx == 3){
                          Diary.StatusFilterHtml(cell,colIdx);
                        }else{
                          $(cell).html('<input type="text" id="diary_labour_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');
                        }


                        // On every keypress in this input
                        $(table).find(
                            '#diary_labour_'+colIdx,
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

                            $("#diary_labour_1").flatpickr({dateFormat:'d-m-Y'});

                    });

                },
            });

           $(table).tooltip({
              selector: '[data-toggle=tooltip]'
           });

    },
    InitializePlantDatatable:function(){
      $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
          }
      });


      let table           = '#plant_diary_list_table';
      let hide_modal      = '';
      let count           =  $(table).data('count');

      let columns         = [{"mData": "s_no"},{"mData": "diary_date"},{"mData": "submitted_by"},{"mData": "status"},{"mData": "action"}];
       if (count > 0) {
            if($(table).find('.filters').length == 0){
                $(table + ' thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo(table+' thead');
                $('.filters').find('th:eq(0),th:eq(4)').empty();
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
                    .columns([1,2,3])
                    .eq(0)
                    .each(function (colIdx) {
                        // Set the header cell to contain the input element
                        var cell = $(table).find('.filters th').eq(
                            $(api.column(colIdx).header()).index()
                        );

                        var title       = $(cell).text();
                        if(colIdx == 3){
                          Diary.StatusFilterHtml(cell,colIdx);
                        }else{
                          $(cell).html('<input type="text" id="diary_labour_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');
                        }


                        // On every keypress in this input
                        $(table).find(
                            '#diary_labour_'+colIdx,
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

                            $("#diary_labour_1").flatpickr({dateFormat:'d-m-Y'});

                    });

                },
            });

           $(table).tooltip({
              selector: '[data-toggle=tooltip]'
           });

    },
    InitializeMaterialDatatable:function(){
      $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
          }
      });


      let table           = '#material_diary_list_table';
      let hide_modal      = '';
      let count           =  $(table).data('count');

      let columns         = [{"mData": "s_no"},{"mData": "diary_date"},{"mData": "submitted_by"},{"mData": "status"},{"mData": "action"}];
       if (count > 0) {
            if($(table).find('.filters').length == 0){
                $(table + ' thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo(table+' thead');
                $('.filters').find('th:eq(0),th:eq(4)').empty();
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
                    .columns([1,2,3])
                    .eq(0)
                    .each(function (colIdx) {
                        // Set the header cell to contain the input element
                        var cell = $(table).find('.filters th').eq(
                            $(api.column(colIdx).header()).index()
                        );

                        var title       = $(cell).text();
                        if(colIdx == 3){
                          Diary.StatusFilterHtml(cell,colIdx);
                        }else{
                          $(cell).html('<input type="text" id="diary_material_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');
                        }


                        // On every keypress in this input
                        $(table).find(
                            '#diary_material_'+colIdx,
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

                            $("#diary_material_1").flatpickr({dateFormat:'d-m-Y'});

                    });

                },
            });

           $(table).tooltip({
              selector: '[data-toggle=tooltip]'
           });

    },
    StatusFilterHtml:function(cell,colIdx){
      $(cell).html('<select id="diary_material_'+colIdx+'" class="form-select"><option value="">SELECT</option><option value="1">TO BE APPROVED</option><option value="2">APPROVED</option><option value="3">REJECTED</option></select>');
    },

    MainDatatable: function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
        }
    });

    let table = '#diary_list';
    let hide_modal = '';
    let count = $(table).data('count');

    let columns = [
        { "mData": "diary_date" },
        { "mData": "submitted_by" },
        { "mData": "status" },
        { "mData": "action" },
        { "mData": "submit_to_diary" }
    ];

    if (count > 0) {
        if ($(table).find('.filters').length == 0) {
            $(table + ' thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo(table + ' thead');
            $('.filters').find('th:eq(0),th:eq(3),th:eq(4)').empty();
        }
    }
    
    let action = $(table).data('action');
    
    $(table).DataTable({
        columnDefs: [
            {
                targets: [0, 1],  // Enable sorting only for columns 0 (diary_date) and 1 (submitted_by)
                orderable: true
            },
            {
                targets: '_all',  // Disable sorting for all other columns
                orderable: false
            },
            {
                targets: 2,  // Custom render for the 'status' column
                render: function (data, type, row, meta) {
                    if (row.show_dropdown) {
                        if (type === 'display') {
                            let statusMap = {
                                1: 'Pending',
                                2: 'Approved',
                                3: 'Processed'
                            };

                            let statusOptions = [
                                { value: 1, text: 'Pending' },
                                { value: 2, text: 'Approved' },
                                { value: 3, text: 'Processed' }
                            ];

                            let options = statusOptions.map(option => {
                                let selected = data == option.value ? 'selected' : '';
                                return `<option value="${option.value}" ${selected}>${option.text}</option>`;
                            }).join('');

                            return `
                                <select class="form-control status-dropdown" data-id="${row.diary_id}">
                                    <option value="0">Update status</option>
                                    ${options}
                                </select>
                            `;
                        }
                    } else {
                        return '<span class="pending">Pending</span>';
                    }

                    return data;
                }
            }
        ],
        orderCellsTop: true,
        order: [[0, 'desc'], [1, 'desc']],  // Initial sorting on columns 0 and 1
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
            dataType: "json"
        },
        aoColumns: columns,
        fixedHeader: false,
        initComplete: function () {
            var api = this.api();
            api.columns([1, 2])
                .eq(0)
                .each(function (colIdx) {
                    var cell = $(table).find('.filters th').eq(
                        $(api.column(colIdx).header()).index()
                    );
                    var title = $(cell).text();
                    if (colIdx == 2) {
                        Diary.StatusFilterHtml(cell, colIdx);
                    } else {
                        $(cell).html('<input type="text" id="diary_material_' + colIdx + '" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');
                    }

                    $(table).find(
                        '#diary_material_' + colIdx,
                        $('.filters th').eq($(api.column(colIdx).header()).index())
                    )
                        .off('keyup change')
                        .on('keyup change', function (e) {
                            e.stopPropagation();
                            $(this).attr('title', $(this).val());
                            var regexr = '{filter_search}';
                            var cursorPosition = this.selectionStart;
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

                    $("#diary_material_0").flatpickr({ dateFormat: 'd-m-Y' });
                });
        }
    });

    $(table).tooltip({
        selector: '[data-toggle=tooltip]'
    });

    $(table).on('change', '.status-dropdown', function () {
        var status = $(this).val();
        var id = $(this).data('id');
        $.ajax({
            url: diaryStatusUpdate,
            method: 'POST',
            data: {
                id: id,
                status: status,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                window.location.reload();
            },
            error: function (xhr) {
                window.location.reload();
                console.log(xhr.responseText);
            }
        });
    });

    Diary.ActionColumnDisbaleSortable(table);
},


    ActionColumnDisbaleSortable:function(table){
        var lastTh = $(table+" thead tr").find('th:last');
        // Remove the desired attributes using chained .removeAttr() calls
        lastTh.removeAttr('class')
              .removeAttr('tabindex')
              .removeAttr('aria-controls')
              .removeAttr('rowspan')
              .removeAttr('colspan')
              .removeAttr('style')
              .removeAttr('aria-label');

        lastTh.attr('id','not_sortable');
    },
    ManagerDairyApproved:function(){
      $(document).delegate(".approved,.rejected", "click", function(){

         var action = $(this).data('action');
         var date   = $(this).data('date');
         var type   = $(this).data('type');
        if(type == 1){
          $("#diary-action-modal").modal('show');
          $("#approval_diary_action").attr('action',action);
          $("#diary_date_info").empty();
          $("#diary_date_info").text(date);
          $("#manager_signature").dropify({
             messages: {
               'default': 'Upload Signature',
               'remove':  'Remove',
             },
          });
        }else if(type == 2){
          $("#diary-action-rejected-modal").modal('show');
          $("#rejected_diary_action").attr('action',action);
          $("#diary_rejected_date_info").empty();
          $("#diary_rejected_date_info").text(date);
          $("#manager_rejected_signature").dropify({
             messages: {
               'default': 'Upload Signature',
               'remove':  'Remove',
             },
          });
        }


         Diary.ManagerDairyActionValidation();
      });

    },
    ManagerDairyActionValidation:function(){
      //console.log('Action');
      var signature_format            = ['png','jpeg','jpg'];
      $("form[name='diary_action']").validate({
          ignore: "[contenteditable='true'].fr-element.fr-view",
          rules: {
            manager_signature:{
                  required: true,
                  extension: signature_format.join('|')
              },
          },
          messages: {
            signature:{
                  required:"Please upload signature",
                  extension:"Only png,jpg format is allowed."
              },
          }
        });
    }

}
