export const debit = {

    // your configuration object here

    DirectDebitDataTable:function(){

        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')

            }

        });



        let table       = "direct_debit_list";

        table           = "#"+table;

        let columns     = [{"mData": "supplier"},{"mData": "payment_date"},{"mData": "recurring_type"},{"mData": "end_date"},{"mData": "total_amount"},{"mData": "action"}];

        var count       = $(table).data('count');



        /*if (count > 0) {

            if($(table).find('.filters').length == 0){

                $(table + ' thead tr')

                .clone(true)

                .addClass('filters')

                .appendTo(table+' thead');

                $('.filters').find('th:eq(0),th:eq(5)').empty();

            }

        }*/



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

                    .columns([0,1,2,3,4])

                    .eq(0)

                    .each(function (colIdx) {

                        // Set the header cell to contain the input element

                        var cell = $(table).find('.filters th').eq(

                            $(api.column(colIdx).header()).index()

                        );



                        var title   = $(cell).text();

                        $(cell).html('<input type="text" id="direct_debit_'+colIdx+'" class="form-control filter-input search-flatpickr" placeholder="Search ' + title + '" />');



                        // On every keypress in this input

                        $(table).find(

                            '#direct_debit_'+colIdx,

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

    DebitValidation:function(form_name){

        var document_format            = ['png','jpeg','jpg','doc','docx','pdf'];



        $("form[name='"+form_name+"']").validate({

            ignore: "[contenteditable='true'].fr-element.fr-view",

            rules: {

                supplier:{

                    required: true,

                },

                payment_date:{

                    required: true,

                },

                detail:{

                    required: true,

                },

                recurring_type:{

                    required: true,

                },

                end_date:{

                    required: true,

                },

                value:{

                    required: true,

                },

                value_ex_gst:{

                    required: true,

                },

                support_document:{

                    required: false,

                    extension: document_format.join('|')

                }

            },

        });



        $("#payment_date").flatpickr({dateFormat:'d-m-Y'});

        $("#end_date").flatpickr({dateFormat:'d-m-Y'});



         $('#support_document').dropify({

             messages: {

                 'default': 'Upload Support Document',

                 'remove':  'Remove',

             },

         });



        $(document).delegate('.debit_category', "change", function() {

            var category_id = $(this).val();

            var route       = $(this).data('route');

            var obj         = $(this);

            $.ajax({

                type: "POST",

                url: route,

                data:{'type':category_id},

                dataType: "json",

                success: function(response) {

                    if(response.status == 'success'){

                        obj.parent().next('td').find('select').prop('disabled',false);

                        var selectElement = obj.parent().next('td').find('select');

                        selectElement.find('option:not(:first)').remove();

                        selectElement.append(response.html);

                    }

                }

            });



        });



        /** Add More Invoice Category data */



        $(document).delegate(".add-more-debit-value", "click", function() {

            var row         = $(this).closest('tr').clone();

            var row_count   = $('#direct_debit_table_list tr').length;

            var mode        = $(this).data('mode');

            if(mode == 'edit'){

                row_count = parseInt(row_count) + 1;

            }



            row.find('select,input[type="text"]').val('').each(function() {

                var name  = $(this).attr('name');

                name      = name.replace(/\d+/, row_count);

                $(this).attr('name', name);

                var id    = $(this).attr('id');

                id        = id.replace(/\d+/, row_count);



                $(this).attr('id', id);

                if(mode == 'edit'){

                    if ($(this).hasClass('item')) {

                        $(this).prop('disabled', true);

                        $(this).find('option:not(:first)').remove();

                    }

                }

            });

            row.find('.add-more-debit-value').replaceWith('<a href="javascript:void(0)" class="btn btn-danger remove-debit-value"><i class="fa fa-trash"></i></a>');

            $('#direct_debit_table_list').append(row);

            // Remove the existing rows before adding new ones

            $('#debit_total_row').remove();



            // Append three new rows at the end

            $('#direct_debit_table_list').append('<tr id="debit_total_row"><td colspan="2" class="text-center text-uppercase">Total Debit Value</td><td id="debit_total_val"></td></tr>');

            debit.DebitTotalCalculation();

        });



        $(document).delegate(".remove-debit-value", "click", function() {

            $(this).closest('tr').remove();

            debit.DebitTotalCalculation();

        });



        $("#direct_debit_table_list").delegate(".debit_value", "keyup", function() {

            var value = $(this).val();

            var row   = $(this).closest('tr');

            if((typeof value !== 'undefined' && $.trim(value) !== '')){

                debit.DebitTotalCalculation();

            }else{

                debit.DebitTotalCalculation();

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

    DebitTotalCalculation:function(){

        var total       =  0;

        var grand_total =  0;



        $("#debit_total_val").empty();

        $( "#direct_debit_table_list tr" ).each(function() {

            total           = $( this ).find('td:nth-child(3) input').val();

            if(typeof total !== 'undefined' && $.trim(total) !== ''){

                grand_total   +=  parseFloat(total);

            }

        });



        if(grand_total > 0 && typeof grand_total !== 'undefined'){

            $("#debit_total_val").text(grand_total);

            $("#total_debit_amount").val(grand_total);

        }else{

            $("#total_debit_amount").val('');

        }

    },

   tooltip:function(){

      $('.action-tooltip').tooltip();

   }
};

$(document).ready(function() {
    $('#value').on('input', function() {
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





