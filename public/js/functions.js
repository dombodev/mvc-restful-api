$(document).ready(function () {
    // List data based on the Resource
    $("#rest_form_resource").on('change', function () {
        var rest_form_resource = $('#rest_form_resource').find(":selected").val();

        getAPIRequest(rest_form_resource);
        // console.log(rest_form_resource);
    });
});

// Make ajax request to load the home page table based on the resource
function getAPIRequest(rest_form_resource)
{
    // TODO: handle the empty Resource <select>
    $.ajax({
        type: "POST",
        url: "http://training.local/api2/ApiSimulatedURI/index.php",
        data: {"ajax_rest_form_resource": rest_form_resource},
        dataType: "json",
        success: function (response) {
            console.log(response);
            var data = response.responseData;
            var rows = data.length;
            var headers = Object.keys(data[0]);
            var cols = Object.keys(data[0]).length;
            // console.log(rows, cols, headers);

            // Empty the data from the table
            var table = $('#api-table');
            $('#api-table > thead').empty();
            $('#api-table > thead > tr').remove();
            $('#api-table > tbody').empty();
            $('#api-table > tbody > tr').remove();

            // Table header
            $.each(headers, function (indexInArray, valueOfElement) {
                $('#api-table > thead').append('<th scope="col">' + valueOfElement + '</th>');
            });
            // Table body
            $.each(data, function (indexInArray, object) {
                // console.log(indexInArray, valueOfElement);
                $('#api-table > tbody').append('<tr>');
                    $.each(object, function (key, value) {
                        $('#api-table > tbody').append('<td>' + value + '</td>');
                    });
                $('#api-table > tbody').append('</tr>');
            });
        },
        error: function (response) {
            console.log(response);
        }
    });
}
