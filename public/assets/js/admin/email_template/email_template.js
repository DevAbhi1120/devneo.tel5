$(document).ready(function() {
    var editor = CKEDITOR.replace( 'editor', {});

    editor.config.height = 450;
    editor.config.allowedContent = true;

    editor.on('dialogDefinition', function(ev) {
    var dialogName = ev.data.name;
    var dialogDefinition = ev.data.definition;

    if (dialogName === 'link') {
        var infoTab = dialogDefinition.getContents('info');
        infoTab.remove('protocol');

        var url = infoTab.get('url');
        url.onKeyUp = function(){};
        url.setup = function(data) {
            this.allowOnChange = false;
            if (data.url) {
                var value = '';
                if (data.url.protocol) {
                    value += data.url.protocol;
                }
                if (data.url.url) {
                    value += data.url.url;
                }
                this.setValue(value);
            }
            this.allowOnChange = true;
        };
        url.commit = function(data) {
            data.url = { protocol: '', url: this.getValue() };
        };
    }
    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('input[name="_token"]').val()
        }
    });
    setTimeout(function() {
        $('tr.page-title:first').trigger('click');
    }, 500);

    $(document).on("click", ".email-page-detail", function() {

        let url = $(this).data('show_url');
        $.get(url, function(response) {
            if (response.status == 'Success') {
                if (response.data) {
                    $('#edit_page_content #email_template_id').val(response.data.id);
                    if (response.data) {

                        $('#edit_page_content #tags').html(response.data.tags);
                        $('#edit_page_content #subject').val(response.data.subject);
                        editor.setData(response.data.content);

                    } else {
                        $(':input:text').val('');
                        $('textarea').val('');
                    }
                } else {
                    $('textarea').val('');
                    $(':input:text').val('');
                    $('#edit_page_content #page_id').val('');
                }
            }
        });
    });
    $(document).on("click", "#update_email_template", function() {
        let update_url           = $(document).find('.active-page.email-page-detail').data('update_url');
        let active_template_text = $(document).find('.active-page.email-page-detail td.active a').text();        let subject              = $('#edit_page_content #subject').val();
        let content              = CKEDITOR.instances.editor.getData();
        let email_template_id    = $('#edit_page_content #email_template_id').val();
        var data = {
            subject: subject,
            content: content,
            email_template_id: email_template_id
        };

        $.post(update_url, data, function(response) {
            $.toast({
                heading: active_template_text,
                text: 'Email template updated successfully',
                position: 'top-right',
                loaderBg: '#ff6849',
                icon: 'success',
                hideAfter: 3500,
                stack: 6,
             });
        }).fail(function(response) {
            $.toast({
                heading: active_template_text,
                text: 'Oops something went wrong please try again.Please refresh page',
                position: 'top-right',
                loaderBg: '#bb2d3b',
                icon: 'error',
                hideAfter: 3500,
                stack: 6,
             });
        });
    });
    $(document).find('td .text-body.d-block').click(function(){
        $( "td.active" ).each(function( index ) {
            $( this ).removeClass('active');
        });
        $(this).parent().addClass('active');
    });



});
