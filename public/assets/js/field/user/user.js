 $(document).ready(function () {

    $("form[name='change_password']").validate({

        rules: {

            old_password: "required",

            password_new: {

                required: true,

                minlength: 8 

            },            

            password_confirm: {

                required: true,
                equalTo: "#password_new" 

            }

        },

        messages: {

            old_password: {

                required: "Please Enter Old Password",

            },

            password_new: {

                required: "Please Enter New Password",

            },

            password_confirm: {

                required: "Please Enter Confirm Password",

                equalTo: "Password do not match"

            }

        }

    });

    

});

