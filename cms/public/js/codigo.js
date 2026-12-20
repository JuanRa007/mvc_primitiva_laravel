// Ruta de mi CMS
const ruta_cms = document.getElementById("ruta")?.value || "";
// console.log('RUTA:',ruta_cms)

// AGREGAR REDES SOCIALES
const btnAgregarRed = document.getElementById("agregar_red");
if (btnAgregarRed) {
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
}

// ELIMINAR RED SOCIAL (Botón X)
document.addEventListener("click", function(event) {
  // Equivale a la delegación de eventos: $(document).on("click", ".eliminarRed", ...)
  const boton = event.target.closest(".eliminarRed");
  
  // console.log(listaRed);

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
const btnEditorMi = document.getElementById("editor_mi");
if (btnEditorMi) {

  document.addEventListener('DOMContentLoaded', function () {
    const editor_mi = SUNEDITOR.create(document.getElementById("editor_mi"), {
      plugins: SUNEDITOR.plugins,
        // lang: es,
        externalLibs: {
          codeMirror: { src: CodeMirror },
          katex: { src: katex },
        },
        theme: "dark",
        minWidth: "300",
        maxWidth: "800",
        toolbar_sticky: 93,
        placeholder: "Mi datos",
        // value: "<p>Hello <strong>SunEditor</strong>!</p><p>Try editing this content.</p>",
        // template: {
        //   items: [{"name":"Greeting","html":"<p>Hello!</p>"}],
        // },
        layout: {
          items: [{"name":"Two Column","html":"<div style=\"display:flex;gap:1em\"><div style=\"flex:1\">Left</div><div style=\"flex:1\">Right</div></div>"}],
        },
        imageGallery: {
          url: "/api/gallery/image",
        },
        videoGallery: {
          url: "/api/gallery/video",
        },
        audioGallery: {
          url: "/api/gallery/audio",
        },
        fileGallery: {
          url: "/api/gallery/file",
        },
        fileBrowser: {
          url: "/api/gallery/browse",
        },
        image: {
          uploadUrl: "/api/upload/image",
        },
        video: {
          uploadUrl: "/api/upload/video",
        },
        audio: {
          uploadUrl: "/api/upload/audio",
        },
        embed: {
          uploadUrl: "/api/upload/file",
        },
        slashCommand: {
          items: ["heading", "list", "blockquote", "pre", "bold", "italic", "image", "table", "link"],
        },
        link: {
          uploadUrl: "/api/upload/file",
        },
        exportPDF: {
          apiUrl: "/api/download/pdf",
        },
        fileUpload: {
          uploadUrl: "/api/upload/file",
        },
        buttonList: [
              ["undo", "redo"],
              "|",
              ["blockStyle", "font", "fontSize"],
              "|",
              ["bold", "italic", "underline", "strike"],
              "|",
              ["fontColor", "backgroundColor", ":Text-default.more_text", "subscript", "superscript", "|", "textStyle", "copyFormat", "removeFormat"],
              "/",
              ["align", "list_bulleted", "list_numbered", ":Paragraph-default.more_paragraph", "outdent", "indent", "|", "lineHeight", "blockquote", "paragraphStyle"],
              "|",
              ["link", "image", "table", "video", ":Insert-default.more_plus", "hr", "codeBlock", "math", "anchor", "|", "audio", "drawing", "embed", "fileUpload", "|", "template", "layout"],
              [":Gallery-default.more_media", "imageGallery", "videoGallery", "audioGallery", "fileGallery", "fileBrowser"],
              // ["-right", ":File-text.File ▾", "newDocument", "save", "|", "selectAll", "copy", "|", "print", "exportPDF"],
              ["-right", "codeView", "fullScreen", ":View-text.View ▾", "markdownView", "showBlocks", "preview"],
              [
                "%992",
                [
                ["undo", "redo"],
                "|",
                ["blockStyle", "font", "fontSize"],
                "|",
                ["bold", "italic", "underline", "strike"],
                "|",
                ["fontColor", "backgroundColor", ":Text-default.more_text", "subscript", "superscript", "|", "textStyle", "copyFormat", "removeFormat"],
                "/",
                ["align", "list_bulleted", "list_numbered", ":Paragraph-default.more_paragraph", "outdent", "indent", "|", "lineHeight", "blockquote", "paragraphStyle"],
                "|",
                ["link", "image", "table", "video", ":Insert-default.more_plus", "hr", "codeBlock", "math", "anchor", "|", "audio", "drawing", "embed", "fileUpload", "|", "template", "layout"],
                [":Gallery-default.more_media", "imageGallery", "videoGallery", "audioGallery", "fileGallery", "fileBrowser"],
                // ["-right", ":File-text.File ▾", "newDocument", "save", "|", "selectAll", "copy", "|", "print", "exportPDF"],
                ["-right", "codeView", "fullScreen", ":View-text.View ▾", "markdownView", "showBlocks", "preview"]
                ]
              ],
              [
                "%768",
                [
                ["undo", "redo"],
                "|",
                ["blockStyle"],
                "|",
                ["bold", "italic", "underline"],
                "|",
                ["fontColor", "backgroundColor", ":Text-default.more_text", "font", "fontSize", "|", "strike", "subscript", "superscript", "|", "textStyle", "copyFormat", "removeFormat"],
                "/",
                ["align", "list_bulleted", "list_numbered", ":Paragraph-default.more_paragraph", "outdent", "indent", "|", "lineHeight", "blockquote", "paragraphStyle"],
                "|",
                ["link", "image", "table", ":Insert-default.more_plus", "hr", "codeBlock", "math", "anchor", "|", "video", "audio", "drawing", "embed", "fileUpload", "|", "template", "layout"],
                [":Gallery-default.more_media", "imageGallery", "videoGallery", "audioGallery", "fileGallery", "fileBrowser"],
                // ["-right", ":File-default.more_file", "newDocument", "save", "|", "selectAll", "copy", "|", "print", "exportPDF"],
                ["-right", "fullScreen", ":View-default.more_view", "codeView", "markdownView", "|", "showBlocks", "preview"]
                ]
              ],
              [
                "%576",
                [
                ["undo", "redo"],
                "|",
                ["bold", "italic", "underline", ":Text-default.more_text", "blockStyle", "font", "fontSize", "|", "strike", "subscript", "superscript", "|", "fontColor", "backgroundColor", "|", "textStyle", "copyFormat", "removeFormat"],
                // ["-right", ":View-default.more_view", "codeView", "markdownView", "|", "showBlocks", "preview", "fullScreen"],
                "/",
                ["list_bulleted", "list_numbered", ":Paragraph-default.more_paragraph", "align", "outdent", "indent", "|", "lineHeight", "blockquote", "paragraphStyle"],
                "|",
                ["link", "image", ":Insert-default.more_plus", "table", "hr", "codeBlock", "math", "anchor", "|", "video", "audio", "drawing", "embed", "fileUpload", "|", "template", "layout"],
                [":Gallery-default.more_media", "imageGallery", "videoGallery", "audioGallery", "fileGallery", "fileBrowser"],
                // ["-right", ":File-default.more_file", "newDocument", "save", "|", "selectAll", "copy", "|", "print", "exportPDF"]
                ]
              ]
            ],
    });

    // 2. Sincronizar el contenido hacia el <textarea name="sobre_mi"> al enviar el formulario
    const textarea = document.getElementById('editor_mi');
    if (textarea && textarea.form) {
      textarea.form.addEventListener('submit', function () {
        editorMi.save(); // Copia el HTML del editor al textarea antes del POST/PUT
      });
    }
  });
}

const btnEditorMic = document.getElementById("editor_mic");
if (btnEditorMic) {

  document.addEventListener('DOMContentLoaded', function () {
    const editor_mic = SUNEDITOR.create(document.getElementById("editor_mic"), {
      plugins: SUNEDITOR.plugins,
        // lang: es,
        externalLibs: {
          codeMirror: { src: CodeMirror },
          katex: { src: katex },
        },
        theme: "dark",
        minWidth: "300",
        maxWidth: "800",
        toolbar_sticky: 93,
        placeholder: "Mi datos",
        // value: "<p>Hello <strong>SunEditor</strong>!</p><p>Try editing this content.</p>",
        // template: {
        //   items: [{"name":"Greeting","html":"<p>Hello!</p>"}],
        // },
        layout: {
          items: [{"name":"Two Column","html":"<div style=\"display:flex;gap:1em\"><div style=\"flex:1\">Left</div><div style=\"flex:1\">Right</div></div>"}],
        },
        imageGallery: {
          url: "/api/gallery/image",
        },
        videoGallery: {
          url: "/api/gallery/video",
        },
        audioGallery: {
          url: "/api/gallery/audio",
        },
        fileGallery: {
          url: "/api/gallery/file",
        },
        fileBrowser: {
          url: "/api/gallery/browse",
        },
        image: {
          uploadUrl: "/api/upload/image",
        },
        video: {
          uploadUrl: "/api/upload/video",
        },
        audio: {
          uploadUrl: "/api/upload/audio",
        },
        embed: {
          uploadUrl: "/api/upload/file",
        },
        slashCommand: {
          items: ["heading", "list", "blockquote", "pre", "bold", "italic", "image", "table", "link"],
        },
        link: {
          uploadUrl: "/api/upload/file",
        },
        exportPDF: {
          apiUrl: "/api/download/pdf",
        },
        fileUpload: {
          uploadUrl: "/api/upload/file",
        },
        buttonList: [
              ["undo", "redo"],
              "|",
              ["blockStyle", "font", "fontSize"],
              "|",
              ["bold", "italic", "underline", "strike"],
              "|",
              ["fontColor", "backgroundColor", ":Text-default.more_text", "subscript", "superscript", "|", "textStyle", "copyFormat", "removeFormat"],
              "/",
              ["align", "list_bulleted", "list_numbered", ":Paragraph-default.more_paragraph", "outdent", "indent", "|", "lineHeight", "blockquote", "paragraphStyle"],
              "|",
              ["link", "image", "table", "video", ":Insert-default.more_plus", "hr", "codeBlock", "math", "anchor", "|", "audio", "drawing", "embed", "fileUpload", "|", "template", "layout"],
              [":Gallery-default.more_media", "imageGallery", "videoGallery", "audioGallery", "fileGallery", "fileBrowser"],
              // ["-right", ":File-text.File ▾", "newDocument", "save", "|", "selectAll", "copy", "|", "print", "exportPDF"],
              ["-right", "codeView", "fullScreen", ":View-text.View ▾", "markdownView", "showBlocks", "preview"],
              [
                "%992",
                [
                ["undo", "redo"],
                "|",
                ["blockStyle", "font", "fontSize"],
                "|",
                ["bold", "italic", "underline", "strike"],
                "|",
                ["fontColor", "backgroundColor", ":Text-default.more_text", "subscript", "superscript", "|", "textStyle", "copyFormat", "removeFormat"],
                "/",
                ["align", "list_bulleted", "list_numbered", ":Paragraph-default.more_paragraph", "outdent", "indent", "|", "lineHeight", "blockquote", "paragraphStyle"],
                "|",
                ["link", "image", "table", "video", ":Insert-default.more_plus", "hr", "codeBlock", "math", "anchor", "|", "audio", "drawing", "embed", "fileUpload", "|", "template", "layout"],
                [":Gallery-default.more_media", "imageGallery", "videoGallery", "audioGallery", "fileGallery", "fileBrowser"],
                // ["-right", ":File-text.File ▾", "newDocument", "save", "|", "selectAll", "copy", "|", "print", "exportPDF"],
                ["-right", "codeView", "fullScreen", ":View-text.View ▾", "markdownView", "showBlocks", "preview"]
                ]
              ],
              [
                "%768",
                [
                ["undo", "redo"],
                "|",
                ["blockStyle"],
                "|",
                ["bold", "italic", "underline"],
                "|",
                ["fontColor", "backgroundColor", ":Text-default.more_text", "font", "fontSize", "|", "strike", "subscript", "superscript", "|", "textStyle", "copyFormat", "removeFormat"],
                "/",
                ["align", "list_bulleted", "list_numbered", ":Paragraph-default.more_paragraph", "outdent", "indent", "|", "lineHeight", "blockquote", "paragraphStyle"],
                "|",
                ["link", "image", "table", ":Insert-default.more_plus", "hr", "codeBlock", "math", "anchor", "|", "video", "audio", "drawing", "embed", "fileUpload", "|", "template", "layout"],
                [":Gallery-default.more_media", "imageGallery", "videoGallery", "audioGallery", "fileGallery", "fileBrowser"],
                // ["-right", ":File-default.more_file", "newDocument", "save", "|", "selectAll", "copy", "|", "print", "exportPDF"],
                ["-right", "fullScreen", ":View-default.more_view", "codeView", "markdownView", "|", "showBlocks", "preview"]
                ]
              ],
              [
                "%576",
                [
                ["undo", "redo"],
                "|",
                ["bold", "italic", "underline", ":Text-default.more_text", "blockStyle", "font", "fontSize", "|", "strike", "subscript", "superscript", "|", "fontColor", "backgroundColor", "|", "textStyle", "copyFormat", "removeFormat"],
                ["-right", ":View-default.more_view", "codeView", "markdownView", "|", "showBlocks", "preview", "fullScreen"],
                "/",
                ["list_bulleted", "list_numbered", ":Paragraph-default.more_paragraph", "align", "outdent", "indent", "|", "lineHeight", "blockquote", "paragraphStyle"],
                "|",
                ["link", "image", ":Insert-default.more_plus", "table", "hr", "codeBlock", "math", "anchor", "|", "video", "audio", "drawing", "embed", "fileUpload", "|", "template", "layout"],
                [":Gallery-default.more_media", "imageGallery", "videoGallery", "audioGallery", "fileGallery", "fileBrowser"],
                // ["-right", ":File-default.more_file", "newDocument", "save", "|", "selectAll", "copy", "|", "print", "exportPDF"]
                ]
              ]
            ],
    });

    // 2. Sincronizar el contenido hacia el <textarea name="sobre_mic"> al enviar el formulario
    const textarea = document.getElementById('editor_mic');
    if (textarea && textarea.form) {
      textarea.form.addEventListener('submit', function () {
        editorMic.save(); // Copia el HTML del editor al textarea antes del POST/PUT
      });
    }
  });
}


// Preguntar antes de Eliminar Registro.
// document.getElementById("eliminarRegistro").addEventListener("click", (evento) => {
document.addEventListener("click", (evento) => {
  
  // Busca si el clic ocurrió dentro de un botón con la clase "eliminarRegistro"
  const boton = evento.target.closest(".eliminarRegistro");

  // Si no se hizo clic en ese botón, salimos de la función
  if (!boton) return;


  console.log('BOTON:',boton)

  // Evita que se recargue la página si el botón está dentro de un <form>
  evento.preventDefault(); 

  // Extraemos los atributos (es recomendable usar prefijo "data-", ej: data-action)
  const action = boton.getAttribute("action");
  const method = boton.getAttribute("method");
  const pagina = boton.getAttribute("pagina");
  // const token = boton.getAttribute("token");
  
  // Buscamos el input oculto dentro del botón y extraemos su value
  const inputToken = boton.querySelector('input[name="_token"]');
  const token = inputToken ? inputToken.value : null;
  // console.log("Token obtenido:", token);

  // Buscamos la fila (<tr>) a la que pertenece este botón
  const fila = boton.closest("tr");

  Swal.fire({
    title: '¿Estás seguro de eliminar este registro?',
    text: 'Si no lo está, pulse en "Cancelar"',
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    cancelButtonText:'Cancelar',
    confirmButtonText: "Sí, eliminar registro"
  }).then((result) => {
    // En versiones actuales de SweetAlert2 se recomienda usar result.isConfirmed
    if (result.isConfirmed) {
      // Aquí puedes agregar la lógica para agregar la red social a tu lista o base de datos
      // console.log("Eliminando registro...", { action, method, token, pagina });

      const datos = new FormData();

      datos.append("_method", method);
      datos.append("_token", token);
      
      fetch(action, {
        method: "POST",
        body: datos
        })
        .then(response => {
          if (!response.ok) throw new Error("Error en la respuesta del servidor");
          return response.text();
        })
        .then(respuesta => {
        // Aquí va tu lógica cuando se elimina correctamente
        if (respuesta.trim() === "ok") {
          
          // 1. Eliminamos visualmente la fila de la tabla
          // if (fila) {
          //  fila.remove();
          // }
          
          // 2. Mostramos alerta de confirmación
          Swal.fire({
            title: "¡Eliminado!",
            text: "El registro ha sido eliminado correctamente.",
            icon: "success",
            timer: 2000,
            showConfirmButton: false
          });

          window.location = ruta_cms + '/' + pagina;

        } else {
            Swal.fire("Error", "No se pudo eliminar el registro.", "error");
          }  
        })
        .catch(error => {
          console.error("Error al eliminar:", error);
          Swal.fire("Error", "Ocurrió un problema de conexión.", "error");
        });
    }
  });

});

// DataTables SERVIDOR de tabla Administradores.
fetch(ruta.value + "/administradores", {
  headers: {
    "X-Requested-With": "XMLHttpRequest"
  }
})
  .then(response => {
    if (!response.ok) {
      throw new Error(response.status + " " + response.statusText);
    }
    return response.json();
  })
  .then(respuesta => {
    console.log("respuesta", respuesta);
  })
  .catch(error => {
    console.error(error.message);
  });


// DataTables control de tabla Administradores.
DataTable.Dom.s(document).on('ready', () => {
  new DataTable('#tablaAdministradores', {

    processing: true,
    serverSide: true,
    ajax: {
      url: ruta.value + "/administradores"
    },columns:[
      {
        data: 'id',
        name: 'id',
      },
      {
        data: 'name',
        name: 'name',
      },
      {
        data: 'email',
        name: 'email',
      },
      {
        data: 'foto',
        name: 'foto',
        render: function(data, type, full, meta){
          if (data == null) {
            return '<img src="'+ruta.value+'/img/administradores/admin.png" class="img-circle" width="50" height="50">'
          }else{
            return '<img src="'+ruta.value+'/'+data+'" class="img-circle" width="50" height="50">'
          }
        },
        orderable:false
      },
      {
        data: 'rol',
        name: 'rol',
        render: function(data, type, full, meta){
          if (data == null) {
            return 'administrador'
          }else{
            return data
          }
        },
        orderable:true,
      },
      {
        data: 'id',
        name: 'id',
      }
    ],

    "language": {

	    "sProcessing": "Procesando...",
	    "sLengthMenu": "Mostrar _MENU_ registros",
	    "sZeroRecords": "No se encontraron resultados",
	    "sEmptyTable": "Ningún dato disponible en esta tabla",
	    "sInfo": "Mostrando registros del _START_ al _END_",
	    "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0",
	    "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
	    "sInfoPostFix": "",
	    "sSearch": "Buscar:",
	    "sUrl": "",
	    "sInfoThousands": ",",
	    "sLoadingRecords": "Cargando...",
	    "oPaginate": {
	      "sFirst": "Primero",
	      "sLast": "Último",
	      "sNext": "Siguiente",
	      "sPrevious": "Anterior"
	    }
    }
  });
});