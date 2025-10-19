let button = document.querySelector('#buttonLenguaje');
let menuLenguaje = document.querySelector('.continerLenguajeFlex');

button.addEventListener('click', (event) => {
    if (menuLenguaje.style.top === '-400px') {
        menuLenguaje.style.top = '80px';
    } else {
        menuLenguaje.style.top = '-400px';
    }

    window.addEventListener('click', (event) => {
        if (!button.contains(event.target) && !menuLenguaje.contains(event.target)) {
            menuLenguaje.style.top = '-400px';
        }
    });
});
