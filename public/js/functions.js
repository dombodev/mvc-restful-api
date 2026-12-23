$(document).ready(function () {
    var PREVIEW_ROWS = 10;
    var latestRequest = 0;

    // List data based on the Resource
    $("#rest_form_resource").on('change', function () {
        getAPIRequest($(this).val());
    }).trigger('change');

    $("#api-table-more button").on('click', function () {
        $("#api-table > tbody > tr").prop('hidden', false);
        $("#api-table-more").prop('hidden', true);
        $("#api-table-frame").trigger('focus');
    });

    // Make ajax request to load the home page table based on the resource
    function getAPIRequest(resource)
    {
        // Switching quickly can bring the answers back out of order; only the last one counts
        var request = ++latestRequest;

        $("#api-table-title").text(resource.charAt(0).toUpperCase() + resource.slice(1) + ' in the database');
        showMessage('Loading…');

        $.ajax({
            type: "POST",
            url: "../ApiSimulatedURI/index.php",
            data: {"ajax_rest_form_resource": resource},
            dataType: "json",
            success: function (response) {
                if (request !== latestRequest) {
                    return;
                }

                if (!Array.isArray(response.responseData)) {
                    showMessage("The rows couldn't be loaded. Reload the page to try again.");
                } else if (response.responseData.length === 0) {
                    showMessage('No ' + resource + ' yet. Send a POST request to add one.');
                } else {
                    showRows(response.responseData);
                }
            },
            error: function () {
                if (request === latestRequest) {
                    showMessage("The rows couldn't be loaded. Reload the page to try again.");
                }
            }
        });
    }

    function showMessage(text)
    {
        $("#api-table-message").text(text).prop('hidden', false);
        $("#api-table-frame, #api-table-more").prop('hidden', true);
    }

    function showRows(rows)
    {
        var headers = Object.keys(rows[0]);
        var headerRow = $('<tr>');

        // .text() rather than string building: the values come from the database
        $.each(headers, function (index, header) {
            headerRow.append($('<th scope="col">').text(header));
        });
        $("#api-table > thead").empty().append(headerRow);

        $("#api-table > tbody").empty().append($.map(rows, function (row, index) {
            var tableRow = $('<tr>').prop('hidden', index >= PREVIEW_ROWS);
            $.each(headers, function (position, header) {
                tableRow.append($('<td>').text(row[header] === null ? '' : row[header]));
            });
            return tableRow;
        }));

        $("#api-table-message").prop('hidden', true);
        $("#api-table-frame").prop('hidden', false).scrollLeft(0);
        $("#api-table-more").prop('hidden', rows.length <= PREVIEW_ROWS)
            .find('span').text('First ' + PREVIEW_ROWS + ' of ' + rows.length + ' rows.');
    }
});
