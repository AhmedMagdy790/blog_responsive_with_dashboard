document.addEventListener('DOMContentLoaded', function () {
    window.formJsReady = true;

    document.querySelectorAll("form[ajax-submit='true']").forEach(function (form) {
    
        ajaxForm(form, function (result) {
          // const msg = document.getElementById('msg');

          if(result.data.status === 'success') {
              showTopMessage(result.data.message, {
                  type: 'success',
                  position: 'top center'
              });
          }
          if(result.data.status === 'error') {
              showTopMessage(result.data.message, {
                  type: 'error',
                  position: 'top center'
              });
          }

        });
    });
});
