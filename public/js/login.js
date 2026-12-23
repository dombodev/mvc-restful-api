$(document).ready(function () {
    updateCounter();
    setInterval(updateCounter, 1000);

    // Show how long the current token is still valid; a refresh changes user.jwt_token_expire
    function updateCounter()
    {
        var seconds = user.jwt_token_expire - Math.round(Date.now() / 1000);
        var isExpired = seconds < 0;

        $("#counter")
            .toggleClass('countdown-expired', isExpired)
            .text(isExpired
                ? 'Expired. Get a new token to keep using the API.'
                : 'Valid for ' + Math.floor(seconds / 60) + ' min ' + (seconds % 60) + ' s');
        $("#jwt_token_copy").prop('disabled', isExpired);
    }

    // Copy jwt token string to clipboard
    $("#jwt_token_copy").on('click', function () {
        // navigator.clipboard needs HTTPS or localhost, so select the text of a hidden field instead
        const textArea = document.createElement("textarea");
        textArea.value = user.jwt_token;
        textArea.style.position = "absolute";
        textArea.style.left = "-999999px";
        document.body.prepend(textArea);
        textArea.select();

        var copied = false;
        try {
            copied = document.execCommand('copy');
        } catch (error) {
            console.error(error);
        } finally {
            textArea.remove();
            this.focus();
        }

        copied
            ? showMessage('Token copied.')
            : showMessage("The browser blocked copying. Select the token above and copy it by hand.", true);
    });

    $('#refresh_token_button').on('click', function () {
        var button = $(this).prop('disabled', true);

        $.ajax({
            type: "POST",
            url: "refresh_token.php",
            dataType: "json",
            success: function (response) {
                if (response.result === 'Signature mismatch') {
                    showMessage("The refresh token isn't valid.", true, logoutButton());
                    return;
                }

                if (response.result === 'Signature expired') {
                    showMessage('The refresh token has expired too.', true, logoutButton());
                    return;
                }

                user.jwt_token = response.result;
                user.jwt_token_expire = response.exp;
                showToken(response.result);
                updateCounter();
                showMessage('This is a new token. The old one still works until it expires.');
            },
            error: function (request) {
                if (request.status === 401) {
                    showMessage('Your session has ended.', true, $('<a href="register.php">').text('Log in again'));
                    return;
                }

                showMessage("The server didn't return a new token. Try again.", true);
            },
            complete: function () {
                button.prop('disabled', false);
            }
        });
    });

    // Only the payload differs between two tokens of the same user, and in it only exp
    function showToken(token)
    {
        var parts = token.split('.');

        $("#jwt_token .token-header").text(parts[0]);
        $("#jwt_token .token-payload").text(parts[1]);
        $("#jwt_token .token-signature").text(parts[2]);
        $("#jwt_payload .json-key").filter(function () {
            return $(this).text() === '"exp"';
        }).next('.json-literal').text(user.jwt_token_expire);
    }

    // Submits the logout form in the page header, which carries the CSRF token
    function logoutButton()
    {
        return $('<button class="btn btn-link" type="submit" form="logout_form">').text('Log out, then log in again');
    }

    function showMessage(text, isError, nextStep)
    {
        var paragraph = $('<p>').text(text + ' ');

        if (nextStep) {
            paragraph.append(nextStep);
        }

        $("#token_message").empty().append(
            $('<div class="note">').toggleClass('note-bad', Boolean(isError)).append(paragraph)
        );
    }
});
