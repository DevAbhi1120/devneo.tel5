$(document).ready(function () {
    $("form[name='login']").validate({
        rules: {
            user_email:{
                        required: true,
                        email: true
                    },
            user_password:"required"
        },
        messages: {
            user_email:{
                required:"Please enter email address"
            },
            user_password: {
                required: "Please enter password",
            },
        }
    });
});

$(document).ready(function () {
    $(".toggle-password").click(function () {
        var input = $($(this).attr("toggle"));
        var icon = $(this);

        if (input.attr("type") === "password") {
            input.attr("type", "text");
            icon.removeClass("fa-eye").addClass("fa-eye-slash");
        } else {
            input.attr("type", "password");
            icon.removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });
});