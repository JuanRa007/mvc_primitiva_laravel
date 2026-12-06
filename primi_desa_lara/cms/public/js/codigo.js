// AGREGAR REDES SOCIALES
document.getElementById("agregar_red").addEventListener("click", (evento) => {

  // Evita que se recargue la página si el botón está dentro de un <form>
  evento.preventDefault(); 

  var url = document.getElementById("url_red").value;
  var icono = document.getElementById("icono_red").value.split(",")[0]; // Obtiene solo el nombre del icono antes de la coma
  var color = document.getElementById("icono_red").value.split(",")[1]; // Obtiene solo el color del icono antes de la coma


  // Aquí puedes agregar la lógica para agregar la red social a tu lista o base de datos
  console.log("URL de la red social:", url);
  console.log("Icono de la red social:", icono);
  console.log("Color de la red social:", color);

  // alert("Has pulsado el botón agregar_red");
  // alert("URL: " + url + "\nIcono: " + icono);
  // alert("Red social agregada: " + url + " con icono: " + icono);

  // Añadir nueva entrada
  document.querySelector(".listadoRed")?.insertAdjacentHTML("beforeend", `
    <div class="col-lg-12">
      <div class="input-group mb-3">
        <div class="input-group-append">
          <span class="input-group-text text-white" style="background:`+ color + `;"><i class="`+ icono + `"></i></span>
        </div>
        <input type="text" class="form-control" value="`+ url + `">

        <div class="input-group-prepend">
          <div class="input-group-text" style="cursor: pointer;">
            <span class="bg-danger px-2 rounded-circle eliminarRed" red="`+ icono + `" url=`+ url + `>&times;</span>
          </div>
        </div>

      </div>
    </div>
  `);

  // Actualizamos la variable que se usará para la BBDD (campo "HIDEN" del HTML)
  var listaRed = JSON.parse(document.getElementById("listaRed").value);
  listaRed.push({
    "url": url,
    "icono": icono,
    "background": color
  });


  document.getElementById("listaRed").value = JSON.stringify(listaRed);

});

// ELIMINAR RED SOCIAL (Botón X)
document.addEventListener("click", function(event) {
  // Equivale a la delegación de eventos: $(document).on("click", ".eliminarRed", ...)
  const boton = event.target.closest(".eliminarRed");
  
  console.log(listaRed);

  if (boton) {
      const listaRed = JSON.parse(document.querySelector("#listaRed").value);

      const red = boton.getAttribute("red");
      const url = boton.getAttribute("url");

      for (let i = 0; i < listaRed.length; i++) {
          if (red == listaRed[i]["icono"] && url == listaRed[i]["url"]) {
              // console.log("i", i);

              listaRed.splice(i,1);

              boton.parentElement?.parentElement?.parentElement?.parentElement.remove();

              document.getElementById("listaRed").value = JSON.stringify(listaRed);

          }
      }
  }
});

// PREVISUALIZAR IMAGENES TEMPORALES
document.querySelectorAll("input[type='file']").forEach((input) => {
  input.addEventListener("change", function () {
    const imagen = this.files[0];
    const tipo = this.getAttribute("name");

    /*=============================================
    VALIDAMOS EL FORMATO DE LA IMAGEN SEA JPG O PNG
    =============================================*/
    if (imagen && imagen.type !== "image/jpeg" && imagen.type !== "image/png") {
      this.value = "";
      notie.alert({
        type: 3, // optional, default = 4, enum: [1, 2, 3, 4, 5, 'success', 'warning', 'error', 'info', 'neutral']
        text: 'La imagen debe de estar en formato PNG o JPEG.', // required
        stay: false, // optional, default = false
        time: 7, // optional, default = 3, minimum = 1,
        position: 'bottom' // optional, default = 'top', enum: ['top', 'bottom']
      })
    } else if(imagen.size>2000000){
      this.value = "";
      notie.alert({
        type: 3, // optional, default = 4, enum: [1, 2, 3, 4, 5, 'success', 'warning', 'error', 'info', 'neutral']
        text: 'La imagen no debe de pesar más de 2MB.', // required
        stay: false, // optional, default = false
        time: 7, // optional, default = 3, minimum = 1,
        position: 'bottom' // optional, default = 'top', enum: ['top', 'bottom']
      })
    } else {
      const datosImagen = new FileReader();
      datosImagen.readAsDataURL(imagen);

      datosImagen.addEventListener("load", function (event) {
        const rutaImagen = event.target.result;

        document.querySelectorAll(".previsualizarImg_"+tipo).forEach((img) => {
          img.setAttribute("src", rutaImagen);
        });
      });
    }
  });
});



// SUNEDITOR
const editor_mi = SUNEDITOR.create("#editor_mi", {
  plugins: SUNEDITOR.plugins,
  value: '',
  buttonList: [
    ["undo", "redo"],
    "|",
    ["bold", "italic", "underline"],
    "|",
    ["list", "link", "image"]
  ]
});
const editor_mic = SUNEDITOR.create("#editor_mic", {
  plugins: SUNEDITOR.plugins,
  value: '',
  buttonList: [
    ["undo", "redo"],
    "|",
    ["bold", "italic", "underline"],
    "|",
    ["list", "link", "image"]
  ]
});


