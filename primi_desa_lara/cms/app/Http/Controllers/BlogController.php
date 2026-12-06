<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;

class BlogController extends Controller
{
    // Mostrar todos los registros de la tabla "blogs"
    public function index()
    {
        $blogs = Blog::all();

        return view('paginas.blog', compact('blogs'));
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
            'icono_actual' => $request->input('icono_actual')
        );

        // Obtener las imágenes.
        $logo = array(
            'logo_temporal' => $request->file('logo'),
        );
        $icono = array(
            'icono_temporal' => $request->file('icono'),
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

        // Actualizar los datos.
        $actualizar = array(
            'dominio' => $request->input('dominio'),
            'servidor' => $request->input('servidor'),
            'titulo' => $request->input('titulo'),
            'descripcion' => $request->input('descripcion'),
            'palabras_claves' => json_encode(explode(',', $request->input('palabras_claves'))),
            'redes_sociales' => $request->input('redes_sociales'),
            'logo' => $rutaLogo,
            'icono' => $rutaIcono,
            // 'logo' => $request->file('logo') ? $request->file('logo')->store('logos', 'public') : null,
            // 'icono' => $request->file('icono') ? $request->file('icono')->store('iconos', 'public') : null,
        );

        $blog = Blog::where('id', $id)->update($actualizar);

        return redirect("/")->with('ok-editar', 'Registro actualizado correctamente');

    }
}
