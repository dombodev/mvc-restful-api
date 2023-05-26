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

        var remainingTimeInSecs = session_jwt_token_expire - currentTimeInSecs;
        remainingTimeInSecs = remainingTimeInSecs < 0 ? 'expired (needs to logout/login)' : remainingTimeInSecs+'s';
        console.log(remainingTimeInSecs);
        $("#counter > strong").text(remainingTimeInSecs);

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

});
