/*===== Global Ajax =====*/

async function sendAjax(url, method = "POST", formData) {
  
    try {
        const response = await fetch(url, {
            method: method,
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content, 
                'Accept': "application/json"
            },
            body: method === "GET" ? null : formData
        });

        const data = await response.json();

        if(!response.ok) {
            return {status: 'error', data};
        }

        return {status: 'success', data};

    }catch (error) {
        return {status: 'error', data: error};
    }
}

/*===== Form Submit using Ajax =====*/
function ajaxForm(formId, callback) {
    let form;
    if(typeof formId === 'object'){
        form = formId;
    }else {
        form = document.getElementById(formId);
    }
    
    if(!form) return;

    if(form.getAttribute('ajax-submit') == false) return;
    
    form.setAttribute('ajax-submit', false);
 
    form.addEventListener('submit', async function (e) {
      
        e.preventDefault();
        const formData = new FormData(form);

        const url = form.action;

        let method = form.getAttribute('method')?.toUpperCase() || "POST";

        if(formData.has("_method")) {
            method = formData.get("method").toUpperCase();
        }
        
        const result = await sendAjax(url, method, formData);

        // Clear massege
        form.querySelectorAll('.error-message').forEach(el =>  {
            el.innerText = '';
            if(el.parentElement){
                el.parentElement.classList.remove('has-danger');
            }

        });

        setResultDataMessage(form, result)
        
        callback(result);
    });
}





// document.addEventListener('DOMContentLoaded', function () {
//     window.formJsReady = true;
// });


function setResultDataMessage(form, result) {

     // Add message for errors
    if(result.data.errors) {
    
        const data = result.data;

        for (const key  in data.errors) {
            const el = form.querySelector('#msg-input-'+key);

            if(el.parentElement){
                el.parentElement.classList.add('has-danger');
            }

            if(el) el.innerText = data.errors[key][0];
        }
    }
        // Add message for success
    if(result.data.success) {
        const data = result.data;

        for (const key  in data.success) {
            const el = form.querySelector('#msg-input-'+key);

            if(el.parentElement){
                el.parentElement.classList.add('has-success');
            }

            if(el) el.innerText = data.success[key][0];
        }
    }
}