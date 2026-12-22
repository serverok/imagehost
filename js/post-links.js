// Links with data-method="post" are sent as a form with the CSRF token.
$(document).on('click', 'a[data-method=post]', function(e){
    e.preventDefault();
    var question = $(this).attr('data-confirm');
    if (question && ! confirm(question)) {
        return;
    }
    $('<form method="post">')
        .attr('action', this.href)
        .append($('<input type="hidden" name="_token">').val($('meta[name=csrf-token]').attr('content')))
        .appendTo('body')
        .submit();
});
