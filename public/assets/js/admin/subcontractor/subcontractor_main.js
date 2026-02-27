export const Subcontractor = {

    // your configuration object here

    SubcontractorValidation:function(form_name){

        $("form[name='"+form_name+"']").validate({

            ignore: "[contenteditable='true'].fr-element.fr-view",

            rules: {

               business_name: {

                    required: true

                 }, 

                 // business_name_other:{

                 //  required:{

                 //    depends:function(){

                 //      if ($("#business_name").find('option:selected').text() ==='Other' ||  $("#business_name").find('option:selected').text() ==='other'){

                 //        return true;  

                 //      }else{

                 //        return false;

                 //      }

                 //    }

                 //  }

                 // },               

                 rep_name: {

                    required: true,

                 },

               //   subcontractor_asset_id: {

               //      required: true

               //   },

                 type_works: {

                    required: true, 

                 },

                 type_of_work_other:{

                  required:{

                    depends:function(){

                      if ($("#type_works").find('option:selected').text() ==='Other' ||  $("#type_works").find('option:selected').text() ==='other'){

                        return true;  

                      }else{

                        return false;

                      }

                    }

                  }

                 },  

                 is_docket: {

                    required: true

                 },

                

            },

            messages: {

               business_name: {

                    required: "Please enter Business Name "

                 },

                 rep_name: {

                    required: "Please enter Repersentive Name "

                 },

               //   subcontractor_asset_id: {

               //      required: "Please enter Subcontractor Asset Id "

               //   },

                 type_works: {

                    required:"Please enter Type  Work Type"

                 },

                 is_docket: {

                    required: "Please enter Is Docket"

                 },

                 // business_name_other:{

                 //  required:"Please enter Is Business Name Other"

                 // },

                 

                 type_of_work_other:{

                  required:"Please enter Is Type Of Work Other"

                 }

                 

            }

      

         });

    },

    

   



    ChangeBusinessNameOther: function() {

      

         // $("#business_name").change(function() {

         //    var selectedText = $(this).find('option:selected').text();

         //    const selectedValue = $(this).val();

         //    const selectedOption = $(this).find('option[value="' + selectedValue + '"]');

         //    const dataName = selectedOption.data('name');

              

         //    $("#rep_name").val(dataName);

         //    if (selectedText == "Other" || selectedText == "other" ) {

         //       $(".business_name_other").show();

         //       $(".business_name_other").removeClass('d-none').addClass('d-block');
               
         //       $("#rep_name").removeAttr("readonly");

         //       $('.business_name_1').removeClass('col-md-6').addClass('col-md-4');

         //       $('.rep_name_1').removeClass('col-md-6').addClass('col-md-4');

         //    } else {



         //       $(".business_name_other").hide();

         //       $(".business_name_other").removeClass('d-block').addClass('d-none');

         //       $("#business_name_other").val('');

         //       $('.business_name_1').removeClass('col-md-4').addClass('col-md-6');

         //       $('.rep_name_1').removeClass('col-md-4').addClass('col-md-6');

               

         //    }

         // });

         

     },

     ChangeTypeOfWorkOther: function() {

      $("#type_of_work").change(function() {

         var selectedText = $(this).find('option:selected').text();

         

         if (selectedText == "Other" || selectedText == "other" ) {

            $(".type_of_work_other").show();

            $(".type_of_work_other").removeClass('d-none').addClass('d-block');

            $('.type_works_1').removeClass('col-md-6').addClass('col-md-4');

            $('.subcontractor_asset_id_1').removeClass('col-md-6').addClass('col-md-4');

         } else {

            $(".type_of_work_other").hide();

            $(".type_of_work_other").removeClass('d-block').addClass('d-none');

            $("#type_of_work_other").val('');

            $('.type_works_1').removeClass('col-md-4').addClass('col-md-6');

            $('.subcontractor_asset_id_1').removeClass('col-md-4').addClass('col-md-6');

         }

      });

   },

   ISDocketValidation:function(){

      $('input[name="is_docket"]').on('change', function() {

         $('input[name="is_docket"]').not(this).prop('checked', false);

      });

   },

   tooltip:function(){

      $('.action-tooltip').tooltip();

   

   }







};





     