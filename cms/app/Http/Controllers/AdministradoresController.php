<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Auth\Events\Registered;


use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse; 
use App\Models\Administradores;
use App\Models\Blog;


class AdministradoresController extends Controller
{
    // Mostrar todos los registros de administradores.
    public function index()
    {
        // $administradores = Administradores::all();
        // $blog = Blog::all();
        
        // return view('paginas.administradores', compact('administradores', 'blog'));


        // Tras incluir DATATABLES con AJAX.
        if(request()->ajax()){
            
            return datatables()->of(Administradores::all())->make(true);

        }
        $blog = Blog::all();
        return view('paginas.administradores', compact('blog'));
    }

    // Mostrar un sólo registro de administrador.
    public function show($id)
    {
        // $administrador = Administradores::findOrFail($id);
        // return view('paginas.administrador', compact('administrador'));
        $administradores = Administradores::where('id', $id)->get();
        $blog = Blog::all();
        
        if (!$administradores->isEmpty()) {
            return view('paginas.administradores', array('status'=>200, 'administradores' => $administradores, 'blog' => $blog));
        } else {
            return view('paginas.administradores', array('status'=>404, 'message' => 'Administrador no encontrado', 'blog' => $blog));
        }
    }

    // Editar un registro de administrador.
    public function update(Request $request, $id)
    {
        // Recoger los datos del formulario y validarlos
        $datos = array(
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password_actual' => $request->input('password_actual'),
            'rol' => $request->input('rol'),
            'image_actual' => $request->input('image_actual'),
        );

        $password = array(
            'password' => $request->input('password'),
        );

        $foto = array(
            'foto' => $request->file('foto'),
        );
        
        // Validar datos principales.
        if(!empty($datos)) {

            $validar = \Validator::make($datos, [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
            ]);

        

            // Vallidar contraseña actual.
            if(!empty($password['password'])) {
                $validarPassword = \Validator::make($password, [
                    'password' => ['required', 'string', 'min:8'],
                ]);

                if ($validarPassword->fails()) {
                    return redirect('/administradores')->with("no-validacion","");
                }else {
                    $nuevaPassword = Hash::make($password['password']);

                }

            }else{
                $nuevaPassword = $datos["password_actual"];
            }

            // Validar foto.
            if(!empty($foto['foto'])) {
                $validarFoto = \Validator::make($foto, [
                    'foto' => ['required', 'image', 'mimes:jpeg,png,jpg,', 'max:2048'],
                ]);

                if ($validarFoto->fails()) {
                    return redirect('/administradores')->with("no-validacion","");
                }
            }   

            // ¿Se han validado los datos recibidos?
            if ($validar->fails()) {
                return redirect('/administradores')->with("no-validacion","");
            } else{

                if($foto['foto'] != null) {

                    if(!empty($datos['image_actual'])){

                        if($datos['image_actual'] != "img/administradores/admin.png"){
                           
                           unlink($datos['image_actual']);

                        }
                        
                    }

                    $ruta = 'img/administradores/'.time().'.'.$foto['foto']->getClientOriginalExtension();

                    move_uploaded_file($foto['foto'], $ruta);
                    
                } else {
                    $ruta = $datos['image_actual'];
                }

                $datos = array(
                    'name' => $datos['name'],
                    'email' => $datos['email'],
                    'password' => $nuevaPassword,
                    'rol' => $datos['rol'],
                    'foto' => $ruta,
                );

                $administrador = Administradores::where('id', $id)->update($datos);

                return redirect("/administradores")->with("ok-editar","");

            }

        }else{

            return redirect("/administradores")->with("error","");

        }

    }


    // Eliminar un registro de administrador.
    public function destroy(Request $request, $id){

        // Existe?
        $validar = Administradores::where('id', $id)->get();
        // echo '<pre>'; print_r($validar[0]["foto"]); echo '</pre>';
        // return;

        if(!empty($validar) && $id != 1 ){

            unlink($validar[0]["foto"]);

            $administrador = Administradores::where('id', $validar[0]["id"])->delete();

            // return redirect("/administradores")->with("ok-eliminar","");

            // Responder al AJAX de JS
            return "ok";

        }else{
            
            return redirect("/administradores")->with("no-borrar","");
        }

    }


    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }

}
