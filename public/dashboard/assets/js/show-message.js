/*===== Show Top Message =====*/
function showTopMessage(text, options = {}) {
    const messageSettings = {
        position: 'top',
        type: 'info',
        duration: 5000,
        background: {
            success: '#4caf50',
            error: '#f44336',
            warning: '#ff9800',
            info: '#2196f3',
        },
        textColor: '#fff',
        maxWidth: '350px',
        fontSize: '16px',
        zIndex: 999999
    };

    const config = {
        ...messageSettings,
        ...options
    };

    initializeBoxsMessage();

    const div = document.createElement('div');
    const id = 'topMessage-' + Math.random().toString(36).substring(2, 9);
    div.id = id
    div.classList.add('show-message');

    document.querySelector('#messageBoxs').appendChild(div);

    const box = document.getElementById(id);

    box.innerText = text;
    box.style.display = 'block';
    box.style.opacity = '1';

    const [vertical, horizontal] = config.position.toUpperCase().split(" ");
    const messageBoxs = document.querySelector('#messageBoxs');
    
    if(vertical === 'TOP') {
        messageBoxs.style.top = '20px';
    }else if(vertical === 'BOTTOM') {
        messageBoxs.style.bottom = '20px';
    }else if(vertical === 'CENTER') {
        messageBoxs.style.top = '50%';
    }

    if(horizontal === 'LEFT') {
        messageBoxs.style.left = '20px';
    }else if(horizontal === 'RIGHT') {
        messageBoxs.style.right = '20px';
    }else if(horizontal === 'CENTER') {
        messageBoxs.style.left = '50%';
        messageBoxs.style.transform = 'translate(-50%, 0%)';
    }

    box.style.textColor = config.textColor;
    box.style.maxWidth = config.maxWidth;
    box.style.zIndex = config.zIndex;
    box.style.background = config.background[config.type];

    setTimeout(() => {
        let box = document.querySelector('#'+id);
        if(box) {
            box.style.opacity = '0';
            setTimeout(() => {
                box.remove();
            }, 700);
        }
    }, config.duration);
}

function initializeBoxsMessage() {
    if(!document.querySelector('#messageBoxs')){
        const div = document.createElement('div');
        div.id = 'messageBoxs'
        div.classList.add('message_boxs');
    
        document.querySelector('body').appendChild(div);
    }
}