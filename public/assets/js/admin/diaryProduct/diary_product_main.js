export const diaryProductValidation = {
    DiaryProductValidation:function(form_name){
      $("form[name='"+form_name+"']").validate({
         ignore: "[contenteditable='true'].fr-element.fr-view",
         rules: {
            name: {
               required: true
            }, 
            category_id: {
               required: true
            }, 
         },
         messages: {
            name: {
               required: "Please enter name "
            },
            category_id: {
               required: "Please select diary product category "
            }
         }
      });
   },

   tooltip:function(){
      $('.action-tooltip').tooltip();
   }
};






     