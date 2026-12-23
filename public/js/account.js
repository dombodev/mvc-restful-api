$(document).ready(function () {
    // The demo account from the database seed, documented in the README
    $("#fill_demo").on('click', function () {
        $("#login_email").val('demo@example.test');
        $("#login_password").val('demo-password');
        $("form[name=login] button[type=submit]").trigger('focus');
    });
});
