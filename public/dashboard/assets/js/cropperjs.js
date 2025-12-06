const cropperModel = document.createElement('div');
    cropperModel.id = 'cropper-container-model';
    cropperModel.innerHTML = `
        <div id="imageCropperContainer">
            <img id="imageToCrop" src="" alt="Image to Crop">
            <div class="controll-cropper"> 
                <button class="btn btn-primary" id="cropImageButton" type="button">Crop Image</button>
                <button class="btn btn-primary" id="closeImageButton" type="button">Close</button>
            </div>
        </div>
    `;

document.body.appendChild(cropperModel);

const cropImage = document.getElementById('cropImageButton');
const closeModel = document.getElementById('closeImageButton');
const imageToCrop = document.getElementById('imageToCrop');

closeModel.addEventListener('click', () => {
    cropperModel.classList.remove('show');
});

let cropper;

function cropperImageUpload(inputSelect, options = {}) {

    
    
    const imageInput = document.querySelector(inputSelect);
    if(!imageInput) return;

    const settings = {
        inputName: imageInput.getAttribute('name') ? imageInput.getAttribute('name') : 'image',
        width: 300,
        height: 300,
        aspectRatio: 1
    };

    
    const config = {
        ...settings,
        ...options
    };

    imageInput.addEventListener('change', () => {
        const file = imageInput.files[0];
        
        if(file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            
            reader.onload = (e) => {
                const imgResult = e.target.result;
          
                   // Destroy old cropper instance if it exists
                if (cropper) cropper.destroy();
        
        
                showModelCropper(imgResult);
                
                cropper = new Cropper(imageToCrop, {
                    aspectRatio: config.aspectRatio,
                    viewMode: 1,
                    autoCropArea: 1,
                    movable: true,
                    zoomable: true,
                    scalable: true,
                    responsive: true,
                    model: true,
                    center: true,
                    crop(e) {

                    }
                    // movable: true,
                    // zoomable: true,
                    // scalable: true,
                    // rotatable: false,
                });

                const cropButton = document.getElementById('cropImageButton');
                cropButton.onclick = () => uploadImage(cropper, config);
    
    
                // cropper.getCroppedCanvas({
                //     width: 300,
                //     height: 300
                // });
            }
            reader.readAsDataURL(file);
        }
    });
}

function showModelCropper(imgResult) {
    if(!imgResult) return;
    imageToCrop.src = imgResult;
    cropperModel.classList.add('show');
}

function uploadImage(cropper, config) {
    if(!cropper) return;

    cropper.getCroppedCanvas({
        width: config.width,
        height: config.height
    }).toBlob(async function (blob) {

        const MAX_SIZE = 500 * 1024; // 500kb
        const MAX_SIZE_MESSAGE = 'حجم الصور كبير '; 

        if(blob.size > MAX_SIZE){
            showTopMessage(MAX_SIZE_MESSAGE, {
                type: 'error',
            });
            return;
        }

        let formData = new FormData();

        console.log(blob);

        const ext = blob.type.split('/')[1];
        
        formData.append( config.inputName , blob, `cropper.  ${ext}`);
        

        // const result = await sendAjax(config.action, config.method, formData);
        const response = await fetch(config.action, {
            method: "POST",
            body: formData,
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            }
        })  

        

        const data = await response.json();
        
        
        if(!response.ok) {
            showTopMessage(data.message, {
                type: 'error',
            });
            return;
        }

          console.log(data);
          console.log(data.status);
        
        if(data.status === 'success') {
            cropperModel.classList.remove('show');
            showTopMessage(data.message, {
                type: 'success',
                position: 'top center'
            });
            
            let image = document.querySelector(config.previewImage);
            
            if(image && data.image) {
                image.src = data.image;
            }
            return;
        }

    }, 'image/png', 0.8);
}