let image = document.querySelector('#profileImage');
let input = document.querySelector('#inputForImage');

input.addEventListener('change', function (event) {
    let file = event.target.files[0];
    if (file) {
        let reader = new FileReader();
        reader.onload = function (file) {
            image.src = file.target.result;
            image.style.display = 'block'; // Asegúrate de que esta línea esté bien escrita
        }
        reader.readAsDataURL(file);

        // Aquí se envía la imagen al servidor
        let sendData = new FormData();
        sendData.append('imgUSer', file); // Usa 'file' directamente

        $.ajax({
            url: '../includes/userData.php',
            method: 'POST',
            data: sendData,
            dataType: 'json',
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response);
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.error(textStatus, errorThrown);
                console.log('sida');
            }
        });
    } else {
        image.src = '';
        image.style.display = 'none';
    }
});
// no hace falta escribir el document.ready para que se utilice la escritura de ajax jquery 