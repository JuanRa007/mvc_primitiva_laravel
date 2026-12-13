<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;

class BlogController extends Controller
{
    // Mostrar todos los registros de la tabla "blogs"
    public function index()
    {
        $blog = Blog::all();

        return view('paginas.blog', compact('blog'));
    }

    // Actualizar un registro específico de la tabla "blogs"
    public function update(Request $request, $id)
    {

        // Obtenemos los datos del formulario
        $datos = array(
            'dominio' => $request->input('dominio'),
            'servidor' => $request->input('servidor'),
            'titulo' => $request->input('titulo'),
            'descripcion' => $request->input('descripcion'),
            'palabras_claves' => $request->input('palabras_claves'),
            'redes_sociales' => $request->input('redes_sociales'),
            'logo_actual' => $request->input('logo_actual'),
            'icono_actual' => $request->input('icono_actual'),
            'slider1_actual' => $request->input('slider1_actual'),
            'slider2_actual' => $request->input('slider2_actual'),
            'slider3_actual' => $request->input('slider3_actual'),
            'slider4_actual' => $request->input('slider4_actual'),
            'sobre_mi' => $request->input('sobre_mi'),
        );

        echo "<pre>";
        print_r($datos);
        echo "</pre>"; 
        return; // Detener la ejecución para ver los datos

        // Obtener las imágenes.
        $logo = array(
            'logo_temporal' => $request->file('logo'),
        );
        $icono = array(
            'icono_temporal' => $request->file('icono'),
        );
        // Obtener las imágenes de los sliders
        $slider1 = array(
            'slider1_temporal' => $request->file('slider1'),
        );
        $slider2 = array(
            'slider2_temporal' => $request->file('slider2'),
        );
        $slider3 = array(
            'slider3_temporal' => $request->file('slider3'),
        );
        $slider4 = array(
            'slider4_temporal' => $request->file('slider4'),
        );

        // Validamos los datos del formulario
        $validator = \Validator::make($datos, [
            'dominio' => 'required|string|max:255',
            'servidor' => 'required|string|max:255',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255',
            'palabras_claves' => 'required|string|max:255',
            'redes_sociales' => 'required|string',
            'logo_actual' => 'required|string',
            'icono_actual' => 'required|string',
            'slider1_actual' => 'required|string',
            'slider2_actual' => 'required|string',
            'slider3_actual' => 'required|string',
            'slider4_actual' => 'required|string',
        ]);
        if ($validator->fails()) {
            return redirect("/")->with("no-validacion", "Los datos ingresados no son válidos. Por favor, verifique los campos e intente nuevamente.");
        }

        // Validar las imágenes: LOGO
        if($logo["logo_temporal"] != null){
            $validarLogo= \Validator::make($logo, [
                'logo_temporal' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
            if ( $validarLogo->fails()) {
                return redirect("/")->with("no-validacion", "Los datos ingresados no son válidos. Por favor, verifique los campos e intente nuevamente.");
            }

            // Borrar el logo anterior si existe
            if ($datos['logo_actual'] && file_exists(public_path($datos['logo_actual']))) {
                unlink(public_path($datos['logo_actual']));
            }
            // Renombrar y mover el logo a la carpeta "public/logos"
            $nombreLogo = time() . '_' . $logo["logo_temporal"]->getClientOriginalName();
            $rutaLogo = 'img/blog/' . $nombreLogo.".".$logo["logo_temporal"]->getClientOriginalExtension();
            // move_uploaded_file($logo["logo_temporal"], public_path($rutaLogo));
            // Redimensaionar la imagen antes de moverla
            list($ancho, $alto) = getimagesize($logo["logo_temporal"]);
            $nuevoAncho = 700; // Nuevo ancho deseado
            $nuevoAlto = 200; // Nuevo alto deseado

            if($logo["logo_temporal"]->getClientOriginalExtension() == 'jpeg'){
                $origen=imagecreatefromjpeg($logo["logo_temporal"]);
                $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
                imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto); 
                imagejpeg($destino, public_path($rutaLogo), 90); // Guardar la imagen redimensionada en la ruta deseada
            } 

            if($logo["logo_temporal"]->getClientOriginalExtension() == 'png'){
                $origen=imagecreatefrompng($logo["logo_temporal"]);
                $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
                imagealphaBlending($destino, false);
                imagesavealpha($destino, true);
                imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);
                imagepng($destino, public_path($rutaLogo)); // Guardar la imagen redimensionada en la ruta deseada  
            } 

        } else {
            // $logo["logo"] = null;
            $rutaLogo = $datos['logo_actual'];
        }

        // Validar las imágenes: ICONO
        if($icono["icono_temporal"] != null){
            $validarIcono = \Validator::make($icono, [
                'icono' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
            if ($validarIcono->fails()) {
                return redirect("/")->with("no-validacion", "Los datos ingresados no son válidos. Por favor, verifique los campos e intente nuevamente.");
            }
            // Borrar el icono anterior si existe
            if ($datos['icono_actual'] && file_exists(public_path($datos['icono_actual']))) {
                unlink(public_path($datos['icono_actual']));
            }
            // Renombrar y mover el icono a la carpeta "public/iconos"
            $nombreIcono = time() . '_' . $icono["icono_temporal"]->getClientOriginalName();
            $rutaIcono = 'img/blog/' . $nombreIcono.".".$icono["icono_temporal"]->getClientOriginalExtension();
            // move_uploaded_file($icono["icono_temporal"], public_path($rutaIcono));
            // Redimensaionar la imagen antes de moverla
            list($ancho, $alto) = getimagesize($icono["icono_temporal"]);
            $nuevoAncho = 150; // Nuevo ancho deseado
            $nuevoAlto = 150; // Nuevo alto deseado

            if($icono["icono_temporal"]->getClientOriginalExtension() == 'jpeg'){
                $origen=imagecreatefromjpeg($icono["icono_temporal"]);
                $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
                imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto); 
                imagejpeg($destino, public_path($rutaIcono), 90); // Guardar la imagen redimensionada en la ruta deseada
            } 

            if($icono["icono_temporal"]->getClientOriginalExtension() == 'png'){
                $origen=imagecreatefrompng($icono["icono_temporal"]);
                $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
                imagealphaBlending($destino, false);
                imagesavealpha($destino, true);
                imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);
                imagepng($destino, public_path($rutaIcono)); // Guardar la imagen redimensionada en la ruta deseada  
            } 

            
            // $icono["icono_temporal"]->move(public_path('iconos'), $nombreIcono);



        } else {   
            $rutaIcono = $datos['icono_actual'];
        }



        // Validar las imágenes: SLIDER 1
        if($slider1["slider1_temporal"] != null){
            $validarSlider1 = \Validator::make($slider1, [
                'slider1_temporal' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);
            if ($validarSlider1->fails()) {
                return redirect("/")->with("no-validacion", "Los datos ingresados no son válidos. Por favor, verifique los campos e intente nuevamente.");
            }
            // Borrar el slider anterior si existe
            if ($datos['slider1_actual'] && file_exists(public_path($datos['slider1_actual']))) {
                unlink(public_path($datos['slider1_actual']));
            }
            // Renombrar y mover el slider a la carpeta "public/sliders"
            $nombreSlider = time() . '_' . $slider1["slider1_temporal"]->getClientOriginalName();
            $rutaSlider1 = 'img/blog/' . $nombreSlider.".".$slider1["slider1_temporal"]->getClientOriginalExtension();
            // move_uploaded_file($slider1["slider1_temporal"], public_path($rutaSlider1));
            // Redimensaionar la imagen antes de moverla
            list($ancho, $alto) = getimagesize($slider1["slider1_temporal"]);
            $nuevoAncho = 800; // Nuevo ancho deseado
            $nuevoAlto = 450; // Nuevo alto deseado

            if($slider1["slider1_temporal"]->getClientOriginalExtension() == 'jpeg' || $slider1["slider1_temporal"]->getClientOriginalExtension() == 'jpg'){
                $origen=imagecreatefromjpeg($slider1["slider1_temporal"]);
                $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
                imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto); 
                imagejpeg($destino, public_path($rutaSlider1), 90); // Guardar la imagen redimensionada en la ruta deseada
            } 

            if($slider1["slider1_temporal"]->getClientOriginalExtension() == 'png'){
                $origen=imagecreatefrompng($slider1["slider1_temporal"]);
                $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
                imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);
                imagepng($destino, public_path($rutaSlider1)); // Guardar la imagen redimensionada en la ruta deseada  
            } 
        } else {   
            $rutaSlider1 = $datos['slider1_actual'];
        }

        // Validar las imágenes: SLIDER 2
        if($slider2["slider2_temporal"] != null){
            $validarSlider2 = \Validator::make($slider2, [
                'slider2_temporal' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);
            if ($validarSlider2->fails()) {
                return redirect("/")->with("no-validacion", "Los datos ingresados no son válidos. Por favor, verifique los campos e intente nuevamente.");
            }
            // Borrar el slider anterior si existe
            if ($datos['slider2_actual'] && file_exists(public_path($datos['slider2_actual']))) {
                unlink(public_path($datos['slider2_actual']));
            }
            // Renombrar y mover el slider a la carpeta "public/sliders"
            $nombreSlider = time() . '_' . $slider2["slider2_temporal"]->getClientOriginalName();
            $rutaSlider2 = 'img/blog/' . $nombreSlider.".".$slider2["slider2_temporal"]->getClientOriginalExtension();
            // move_uploaded_file($slider2["slider2_temporal"], public_path($rutaSlider2));
            // Redimensaionar la imagen antes de moverla
            list($ancho, $alto) = getimagesize($slider2["slider2_temporal"]);
            $nuevoAncho = 800; // Nuevo ancho deseado
            $nuevoAlto = 450; // Nuevo alto deseado

            if($slider2["slider2_temporal"]->getClientOriginalExtension() == 'jpeg' || $slider2["slider2_temporal"]->getClientOriginalExtension() == 'jpg'){
                $origen=imagecreatefromjpeg($slider2["slider2_temporal"]);
                $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
                imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto); 
                imagejpeg($destino, public_path($rutaSlider2), 90); // Guardar la imagen redimensionada en la ruta deseada
            } 

            if($slider2["slider2_temporal"]->getClientOriginalExtension() == 'png'){
                $origen=imagecreatefrompng($slider2["slider2_temporal"]);
                $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
                imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);
                imagepng($destino, public_path($rutaSlider2)); // Guardar la imagen redimensionada en la ruta deseada  
            } 
        } else {   
            $rutaSlider2 = $datos['slider2_actual'];
        }

        // Validar las imágenes: SLIDER 3
        if($slider3["slider3_temporal"] != null){
            $validarSlider3 = \Validator::make($slider3, [
                'slider3_temporal' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);
            if ($validarSlider3->fails()) {
                return redirect("/")->with("no-validacion", "Los datos ingresados no son válidos. Por favor, verifique los campos e intente nuevamente.");
            }
            // Borrar el slider anterior si existe
            if ($datos['slider3_actual'] && file_exists(public_path($datos['slider3_actual']))) {
                unlink(public_path($datos['slider3_actual']));
            }
            // Renombrar y mover el slider a la carpeta "public/sliders"
            $nombreSlider = time() . '_' . $slider3["slider3_temporal"]->getClientOriginalName();
            $rutaSlider3 = 'img/blog/' . $nombreSlider.".".$slider3["slider3_temporal"]->getClientOriginalExtension();
            // move_uploaded_file($slider3["slider3_temporal"], public_path($rutaSlider3));
            // Redimensaionar la imagen antes de moverla
            list($ancho, $alto) = getimagesize($slider3["slider3_temporal"]);
            $nuevoAncho = 800; // Nuevo ancho deseado
            $nuevoAlto = 450; // Nuevo alto deseado

            if($slider3["slider3_temporal"]->getClientOriginalExtension() == 'jpeg' || $slider3["slider3_temporal"]->getClientOriginalExtension() == 'jpg'){
                $origen=imagecreatefromjpeg($slider3["slider3_temporal"]);
                $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
                imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto); 
                imagejpeg($destino, public_path($rutaSlider3), 90); // Guardar la imagen redimensionada en la ruta deseada
            } 

            if($slider3["slider3_temporal"]->getClientOriginalExtension() == 'png'){
                $origen=imagecreatefrompng($slider3["slider3_temporal"]);
                $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
                imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);
                imagepng($destino, public_path($rutaSlider3)); // Guardar la imagen redimensionada en la ruta deseada  
            } 
        } else {   
            $rutaSlider3 = $datos['slider3_actual'];
        }

        // Validar las imágenes: SLIDER 4
        if($slider4["slider4_temporal"] != null){
            $validarSlider4 = \Validator::make($slider4, [
                'slider4_temporal' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);
            if ($validarSlider4->fails()) {
                return redirect("/")->with("no-validacion", "Los datos ingresados no son válidos. Por favor, verifique los campos e intente nuevamente.");
            }
            // Borrar el slider anterior si existe
            if ($datos['slider4_actual'] && file_exists(public_path($datos['slider4_actual']))) {
                unlink(public_path($datos['slider4_actual']));
            }
            // Renombrar y mover el slider a la carpeta "public/sliders"
            $nombreSlider = time() . '_' . $slider4["slider4_temporal"]->getClientOriginalName();
            $rutaSlider4 = 'img/blog/' . $nombreSlider.".".$slider4["slider4_temporal"]->getClientOriginalExtension();
            // move_uploaded_file($slider4["slider4_temporal"], public_path($rutaSlider4));
            // Redimensaionar la imagen antes de moverla
            list($ancho, $alto) = getimagesize($slider4["slider4_temporal"]);
            $nuevoAncho = 800; // Nuevo ancho deseado
            $nuevoAlto = 450; // Nuevo alto deseado

            if($slider4["slider4_temporal"]->getClientOriginalExtension() == 'jpeg' || $slider4["slider4_temporal"]->getClientOriginalExtension() == 'jpg'){
                $origen=imagecreatefromjpeg($slider4["slider4_temporal"]);
                $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
                imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto); 
                imagejpeg($destino, public_path($rutaSlider4), 90); // Guardar la imagen redimensionada en la ruta deseada
            } 

            if($slider4["slider4_temporal"]->getClientOriginalExtension() == 'png'){
                $origen=imagecreatefrompng($slider4["slider4_temporal"]);
                $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
                imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);
                imagepng($destino, public_path($rutaSlider4)); // Guardar la imagen redimensionada en la ruta deseada  
            } 
        } else {   
            $rutaSlider4 = $datos['slider4_actual'];
        }

        // Actualizar los datos.
        $actualizar = array(
            'dominio' => $request->input('dominio'),
            'servidor' => $request->input('servidor'),
            'titulo' => $request->input('titulo'),
            'descripcion' => $request->input('descripcion'),
            'palabras_claves' => json_encode(explode(',', $request->input('palabras_claves'))),
            'redes_sociales' => $request->input('redes_sociales'),
            'logo' => $rutaLogo,            // 'logo' => $request->file('logo') ? $request->file('logo')->store('logos', 'public') : null,
            'icono' => $rutaIcono,          // 'icono' => $request->file('icono') ? $request->file('icono')->store('iconos', 'public') : null,
            'slider1' => $rutaSlider1,
            'slider2' => $rutaSlider2,
            'slider3' => $rutaSlider3,
            'slider4' => $rutaSlider4,
        );

        $blog = Blog::where('id', $id)->update($actualizar);

        return redirect("/")->with('ok-editar', 'Registro actualizado correctamente');

    }
}
