// Reduce la imagen elegida antes de enviarla, porque las fotos del móvil pesan mucho.
// Al volver a dibujarla también se le quita la ubicación donde se hizo
document.querySelectorAll("input[type=file]").forEach(campo => campo.addEventListener("change", async () => {
    const archivo = campo.files[0];
    if (!archivo) return;

    const boton = campo.form.querySelector("input[type=submit]");
    boton.disabled = true;
    try {
        const imagen = await createImageBitmap(archivo);
        const escala = Math.min(1, 300 / Math.max(imagen.width, imagen.height));
        const lienzo = document.createElement("canvas");
        lienzo.width = Math.max(1, Math.round(imagen.width * escala));
        lienzo.height = Math.max(1, Math.round(imagen.height * escala));
        lienzo.getContext("2d").drawImage(imagen, 0, 0, lienzo.width, lienzo.height);

        const reducida = await new Promise(listo => lienzo.toBlob(listo, "image/png"));
        const lista = new DataTransfer();
        lista.items.add(new File([reducida], "imagen.png", {type: "image/png"}));
        campo.files = lista.files;
    } catch {
        // No es una imagen: se envía tal cual y la página avisa de que no vale
    }
    boton.disabled = false;
}));
