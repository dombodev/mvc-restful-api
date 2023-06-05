$(document).ready(function () {   
    // Trigger counter function
    counter(session_jwt_token_expire);

    /**
     * Return the current time in seconds, embed into DOM element
     * @param {string} session_jwt_token_expire passed from the login page on active session
     */
    function counter(session_jwt_token_expire){
        var dateInMillisecs = Date.now();
        var currentTimeInSecs = Math.round(dateInMillisecs / 1000);

        // Keep track of time pased
        var remainingTimeInSecs = session_jwt_token_expire - currentTimeInSecs;
        remainingTimeInSecs = remainingTimeInSecs < 0 ? 'expired (generate a new one)' : remainingTimeInSecs+'s';
        console.log(remainingTimeInSecs);

        // Change the text for valid time
        $("#counter > strong").text(remainingTimeInSecs);

        // Show the Refresh access token button and hide the Copy button
        (session_jwt_token_expire - currentTimeInSecs) < 0 ? $("#refresh_token_button").css("display", "block") : $("#refresh_token_button").css("display", "none");
        (session_jwt_token_expire - currentTimeInSecs) < 0 ? $("#jwt_token_copy").css("display", "none") : $("#jwt_token_copy").css("display", "block");

        setTimeout(function(){
            counter(session_jwt_token_expire)
        }, 1000);
    }

    // Copy jwt token string to clipboard
    $("#jwt_token_copy").on('click', function(){
        var copyText = document.getElementById("jwt_token");
        var copyText = $("#jwt_token").text();

        // Text placeholder with the token value
        const textArea = document.createElement("textarea");
        textArea.value = copyText;
        // Move textarea out of the viewport so it's not visible
        textArea.style.position = "absolute";
        textArea.style.left = "-999999px";            
        document.body.prepend(textArea);
        textArea.select();        

        try {
            document.execCommand('copy');
        } catch (error) {
            console.error(error);
        } finally {
            textArea.remove();
        }
    });

    $('#refresh_token_button').on('click', function(e) {
        var refreshToken = $('#refresh_token').val();
        var id = user_id;
        var email = user_email;
        // console.log(refreshToken);
        // TODO: handle the empty Resource <select>
        $.ajax({
            type: "POST",
            url: "http://training.local/api2/public/refresh_token.php",
            data: {
                "refreshToken": refreshToken,
                "id": id,
                "email": email
            },
            dataType: "json",
            success: function (response) {
                if (response.result === 'Signature mismatch') {
                    $('#jwt_token').text('There is an issue with the token.');
                    return;
                }
                if (response.result === 'Signature expired') {
                    $('#jwt_token').text('Refresh token has expired - Logout/Login again');
                    return;
                    // header to logout
                    // window.location.href("http://training.local/api2/public/logout.php/");
                }

                // All good with token, place the access token in the DOM 
                $('#jwt_token').text(response.result);
                $("#counter > strong").text(response.exp);
                console.log(response);
            },
            error: function(response){
                console.log(response);
            }
        });
    });

});
