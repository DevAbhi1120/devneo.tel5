export const ReceiptUpload = {

    InitializeDatatable:function(){

        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')

            }

        });

        $("#approval_date").flatpickr({
            dateFormat: 'd-m-Y',
        });




        let table       = "receipt_list_table";

        table           = "#"+table;

        let columns     = [{"mData": "s_no"},{"mData": "date"},{"mData": "recept_type"},{"mData": "submitted_by"},{"mData": "status"},{"mData": "action"}];

        var count       = $(table).data('count');



        if (count > 0) {

            if($(table).find('.filters').length == 0){

                $(table + ' thead tr')

                .clone(true)

                .addClass('filters')

                .appendTo(table+' thead');

                $('.filters').find('th:eq(0),th:eq(5)').empty();

            }

        }

        let action      =  $(table).data('action');

        $(table).DataTable({

            columnDefs: [
                    {
                        targets: [4,5],
                        orderable: false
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

                    .columns([1,2,3,4])

                    .eq(0)

                    .each(function (colIdx) {

                        // Set the header cell to contain the input element

                        var cell = $(table).find('.filters th').eq(

                            $(api.column(colIdx).header()).index()

                        );

                       

                        var title       = $(cell).text();

                        if(colIdx == 1 || colIdx == 3){

                            $(cell).html('<input type="text" id="receipt_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');

                        }

                        if(colIdx == 2){

                            ReceiptUpload.ReceptTypeFilterHtml(cell,colIdx);

                        }

                        if(colIdx == 4){

                            ReceiptUpload.StatusFilterHtml(cell,colIdx);

                        }



                        // On every keypress in this input

                        $(table).find(

                            '#receipt_'+colIdx,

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



                            $("#receipt_1").flatpickr({dateFormat:'d-m-Y'});

            

                    });

            

                },

            });

           

           $(table).tooltip({

              selector: '[data-toggle=tooltip]'

           });

    },


    // AddReceiptFormValidation:function(){

    //     $("#approval_date").flatpickr({minDate: "today",dateFormat:'d-m-Y'});

    //     $('#user_signature').dropify({

    //         messages: {

    //             'default': 'Upload Signature',

    //             'remove':  'Remove',

    //         },

    //     });

    //     $('.textarea').wysihtml5();	

    //     var signature_format            = ['png','jpeg','jpg'];

    //     $("form[name='action-receipt']").validate({

    //         ignore: "[contenteditable='true'].fr-element.fr-view",

    //         rules: {

    //             approval_date: {

    //                 required: true,

    //             },

    //             user_signature:{

    //                 required: true,

    //                 extension: signature_format.join('|')

    //             },

              

    //         },

    //         messages: {

    //             user_signature:{

    //                 required:"Please upload signature",

    //                 extension:"Only png,jpg format is allowed."

    //             }

    //         }

    //       });

    // },



     AddReceiptFormValidation:function(){

        $("#receipt_date").flatpickr({dateFormat:'d-m-Y', minDate:'today'});

        $('#card_photo').dropify({

            messages: {

                'default': 'Upload Photo',

                'remove':  'Remove',

            },

        });



        

        $( document ).delegate( "#recept_type", "change", function() {

            var type = $(this).val();

            if(type == 1){

                $("#card_detail").removeClass('d-none').addClass('d-block');

            }else{

                $("#card_detail").removeClass('d-block').addClass('d-none');

            }

        });





        $( document ).delegate( "#claimed_value", "keyup", function() {

            var val = $(this).val();

            ReceiptUpload.calculateExcludeGst(val);

        });



        var card_photo_format            = ['png','jpeg','jpg'];

        $("form[name='receipt_create']").validate({

            ignore: "[contenteditable='true'].fr-element.fr-view",

            rules: {

                receipt_date: {

                    required: true,

                },

                employee_name: {

                    required: true,

                },

                recept_type:{

                    required:true

                },

                card_detail: {

                    required: function(element){

                        if( $("#recept_type").val() == 1){

                            return true;

                        }

                    }

                },

                card_photo:{
                    required: true,

                    extension: card_photo_format.join('|')
                },

                claimed_value:{

                    required:true

                },

                value_ex_gst:{

                    required:true

                },

                assigned_to:{

                    required:true

                },

                project_code:{

                    required:true

                },

                item_value:{

                    required:true

                },

                job_item:{

                    required:true

                },
            },

            messages: {

                card_photo:{

                    required:"Please upload photo",

                    extension:"Only png,jpg format is allowed."

                }

            }

          });

    },
    ReceptTypeFilterHtml:function(cell,colIdx){

        $(cell).html('<select id="receipt_'+colIdx+'" class="form-select"><option value="">SELECT</option><option value="1">Credit Card Bunnings</option><option value="2">Fuel Card</option><option value="3">Expense Claim</option><option value="4">Merchant Card</option></select>');
    },

    StatusFilterHtml:function(cell,colIdx){

        $(cell).html('<select id="receipt_'+colIdx+'" class="form-select"><option value="">SELECT</option><option value="1">TO BE APPROVED</option><option value="2">APPROVED</option><option value="3">REJECTED</option></select>');

    },
}

$(document).ready(function() {
    $('#claimed_value').on('input', function() {
        let inputValue = parseFloat($(this).val());
        
        if (!isNaN(inputValue)) {
            let GstValue = inputValue * 0.10;
            let valueExGst = inputValue - GstValue;
            $('#value_ex_gst').val(valueExGst.toFixed(2));
        } else {
            $('#value_ex_gst').val('');
        }
    });
});