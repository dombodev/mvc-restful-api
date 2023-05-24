$(document).ready(function () {   
    // console.log(session_jwt_token_expire);
    // console.log(session);

    

    // var remainingSessionSeconds = 
    // console.log(remainingSessionSeconds);
    // setTimeout(function(){
    //     counter(session_jwt_token_expire, currentTimeInSecs)
    // }, 500);
    counter(session_jwt_token_expire);
    // console.log(remaining);
    // List data based on the Resource
    // $("#rest_form_resource").on('change', function(){
    //     var rest_form_resource = $('#rest_form_resource').find(":selected").val();

    //     getAPIRequest(rest_form_resource);
    //     // console.log(rest_form_resource);
    // });    
    function counter(session_jwt_token_expire){
        var dateInMillisecs = Date.now();
        var currentTimeInSecs = Math.round(dateInMillisecs / 1000);

        setTimeout(function(){
            counter(session_jwt_token_expire)
        }, 1000);

        // console.log(session_jwt_token_expire - currentTimeInSecs);
        var remaining = session_jwt_token_expire - currentTimeInSecs;
        console.log(session_jwt_token_expire - currentTimeInSecs);
        $("#counter > strong").text(remaining);

        // return session_jwt_token_expire - currentTimeInSecs;
    }

});
