$(document).on('htmx:afterRequest', function (event) {

    const detail = event.originalEvent.detail;

    console.log('Request Completed');

    console.log('URL:', detail.pathInfo.requestPath);

    console.log('Status:', detail.xhr.status);

    console.log('Response:', detail.xhr.responseText);

});