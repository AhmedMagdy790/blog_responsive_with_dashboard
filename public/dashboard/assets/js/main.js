const menuActive = [];

/*===== MENU SHOW =====*/ 
const showMenu = (showId, navId) =>{
    const show = document.getElementById(showId),
    nav = document.getElementById(navId)

    if(show && nav){
        show.addEventListener('click', ()=>{
            // Remove use Menu
            if(menuActive.length > 0){
                menuActive.forEach(data => {
                    oldNav = document.getElementById(data.navId);
                    if(oldNav){
                        oldNav.classList.remove('show'); 
                    }
                    menuActive.pop();
                });
            }
            // Show Menu 
            nav.classList.add('show');
            menuActive.push({
                'navId': navId
            });
        })
    }
}

/*===== MENU CLOSE =====*/ 
const closeMenu = (closeId, navId) =>{
    const close = document.getElementById(closeId),
    nav = document.getElementById(navId)

    if(close && nav){
        close.addEventListener('click', ()=>{
            nav.classList.remove('show');

        })
    }
}
// Nav Menu
showMenu('menu-burger-sidbar','right-sidbar');
closeMenu('close-right-sidbar','right-sidbar');
// // Nav Menu Right
// showMenu('right_header-toggle','header-right');
// closeMenu('header-right_close','header-right');

// 
const dropdowns = document.querySelectorAll('.dropdown');

if(dropdowns){
    Array.from(dropdowns).forEach((item) => {
        const btnToggle = item.querySelector('.btn-toggler');
        const list = item.querySelector('.dropdown-list');
        const listRemove = item.querySelector('.dropdown-list.not-close ')
        if(btnToggle && list){
            list.addEventListener('click', (e) => {
                e.stopPropagation();
            });
            btnToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                item.classList.toggle('show');
            });

        }    
        window.addEventListener('click', () => {
            if(item.classList.contains('show')){
             
                if(!listRemove){
                    item.classList.remove('show');
                }
            }
               
        });
    });
}

const darkmode = document.querySelector('#toggler-dark-mod');

darkmode.addEventListener('click', () => {
    document.body.classList.toggle('dark')
});


// tags input
document.querySelectorAll('.tags').forEach((input) => {


    const div = document.createElement('div');
    div.classList.add('tags-container');
    input.insertAdjacentElement('afterend', div);
    div.appendChild(input);
    
    const container = document.querySelector('div.tags-container');
    const name = input.name;
    input.name = '';

    
    const tags = [];


    if(input.defaultValue){
        tags.push(...JSON.parse(input.defaultValue));
        input.defaultValue = '';
        renderTags();

    }

 

    input.addEventListener('click', () => input.focus());

    input.addEventListener('keydown', e => {
        if(e.key === 'Enter' || e.key === ',') {
            e.preventDefault();

            const value = input.value.trim();
      
            if(value && !tags.includes(value)) {
                tags.push(value);
                renderTags();
            }else {
                addAndRemoveTag(value);
            }

            input.value = '';
        }else if(e.key === 'Backspace' && input.value === '') {
            tags.pop();
            renderTags();
        }

    });

    function renderTags() {
        container.querySelectorAll('.tag').forEach( t => t.remove());
    
        container.querySelectorAll('input[type=hidden]').forEach(h => h.remove());
        tags.forEach(t => {
            const tagEl = document.createElement('div');
          
            tagEl.className = 'tag';
            tagEl.textContent = t;
    
            const remove = document.createElement('span');
            remove.textContent = 'x';
            remove.onclick = () => {
                tags.splice(tags.indexOf(t), 1);
                renderTags();
            };
            tagEl.appendChild(remove);
            container.insertBefore(tagEl, input);
         

            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = name + '[]';
    
            hidden.value = t;
            container.appendChild(hidden);
    
        })
    }

    function addAndRemoveTag(value) {

        const tagEl = document.createElement('div');
      
        tagEl.className = 'tag pull danger';
        tagEl.textContent = value;

        const remove = document.createElement('span');
        remove.textContent = 'x';
        remove.onclick = () => {
            tags.splice(tags.indexOf(t), 1);
            renderTags();
        };
        tagEl.appendChild(remove);
        container.insertBefore(tagEl, input);

              
        container.querySelectorAll('.tag').forEach((t) => {
            console.log(t.textContent)
            if(t.textContent === value + 'x') {
                t.style.background = '#dc3545';

                setTimeout(() => {
                    t.style.background = '';
                }, 1300);
            }
        });
        setTimeout(() => {
            tagEl.remove();
        }, 1300);

    }
});


/*===== Tabs =====*/ 
const tabs = document.querySelectorAll('.tabs');
let idTab = 1;

Array.from(tabs).forEach(function (tab) {
    // Set Attribute 
    tab.setAttribute('tab-id', idTab);

    // Set tab id to Buttons
    const buttonsId = document.querySelectorAll('.tabs[tab-id="'+idTab+'"]  button[tab-name]');
    Array.from(buttonsId).forEach(function (btn) {
        btn.setAttribute('data-tab-id', idTab);
    });

    const buttons = document.querySelectorAll('.tabs button[tab-name]');

    Array.from(buttons).forEach(function (btn) {
        let tabId = btn.getAttribute('data-tab-id');
        
        
        
        btn.addEventListener('click', () => {
            let tabName = btn.getAttribute('tab-name');
            // clear Active in class
            const tabsContent = document.querySelector('.tabs[tab-id="'+tabId+'"] .tabs-content');
            const buttons = document.querySelectorAll('.tabs[tab-id="'+tabId+'"]  button[tab-name]');
            
      
            Array.from(buttons).forEach(function (t) {
                t.classList.remove('active');
            });

            if(tabsContent.querySelectorAll('.tab')) {
                Array.from(tabsContent.querySelectorAll('.tab')).forEach(function (tab) {
                    tab.classList.remove('active');
                });
            }

            let tabContent = tabsContent.querySelector('[tab-details-content=tab-' + tabName + ']');
            
            btn.classList.add('active');
            tabContent.classList.add('active');



            localStorage.setItem('tab-id-'+tabId, tabName);

        });

        if(localStorage.getItem('tab-id-'+tabId)){
            tabName = localStorage.getItem('tab-id-'+tabId);

            const tabsContent = document.querySelector('.tabs[tab-id="'+tabId+'"] .tabs-content');
            const buttons = document.querySelectorAll('.tabs[tab-id="'+tabId+'"]  button[tab-name]');

            // clear Active in class
           Array.from(buttons).forEach(function (t) {
               t.classList.remove('active');
           });

            btnLocal = document.querySelector('.tabs[tab-id="'+tabId+'"] button[tab-name='+ tabName +']');
        
            if(tabsContent){
                let tabContent = tabsContent.querySelector('[tab-details-content=tab-' + tabName + ']');
             
               
               btnLocal.classList.add('active');
               if(tabContent) tabContent.classList.add('active');

            }

        }else {
         
            const tabsContent = document.querySelector('.tabs[tab-id="'+tabId+'"] .tabs-content');
           const buttons = document.querySelectorAll('.tabs[tab-id="'+tabId+'"]  button[tab-name]');

           if(buttons[0]){
               let tabName = buttons[0].getAttribute('tab-name');
             
               let tabContent = tabsContent.querySelector('[tab-details-content=tab-' + tabName + ']');
               buttons[0].classList.add('active');
               tabContent.classList.add('active');
               
           }
           
        }

    });

    idTab++;

});


// show preview image
const previewImage = document.querySelectorAll('.preview-image');

// Container show image
const containerShowImage = document.createElement('div');
const containerImage = document.createElement('img');
const containerImageClose = document.createElement('button');
    containerImageClose.type = 'button';
    containerImageClose.classList.add('show-image');
    containerImageClose.textContent = 'Close';
containerShowImage.appendChild(containerImageClose);
containerShowImage.appendChild(containerImage);

containerShowImage.id = 'container-show-image';
document.body.appendChild(containerShowImage);

containerShowImage.addEventListener('click', () => {
    containerShowImage.classList.remove('show');
});

Array.from(previewImage).forEach((el) => {
    const imageElement = el.querySelector('.image');
    const image = imageElement.querySelector('img');


    // Button show
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.classList.add('show-image');
    btn.textContent = 'show';
    imageElement.appendChild(btn);

    btn.addEventListener('click', () => {
        // let href = image.getAttribute('href');
        containerShowImage.classList.add('show')
        containerImage.src = image.src
    });



        const remove = document.createElement('span');
        remove.textContent = 'x';

});


