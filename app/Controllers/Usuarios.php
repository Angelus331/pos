<?php

namespace App\Controllers;

use App\Models\UsuariosModel;
use App\Models\CajasModel;
use App\Models\RolesModel;

class Usuarios extends BaseController
{
    protected $usuarios, $cajas, $roles;
    protected $reglaslogin, $reglascambio;

    public function __construct()
    {
        $this->usuarios = new UsuariosModel();
        $this->cajas = new CajasModel();
        $this->roles = new RolesModel();

        $this->reglaslogin = [
        'usuario'=>[
            'rules' => 'required',
            'errors'=> [
                'required'=> 'El campo {field} es obligatorio. '
            ]
            ],
        'password'=>[
            'rules' => 'required',
            'errors'=> [
                'required'=> 'El campo {field} es obligatorio. '
            ]
            ]
        ];
        $this->reglascambio = [ 
        'password_actual' => 'required',
        'password'=>[
            'rules' => 'required',
            'errors'=> [
                'required'=> 'El campo {field} es obligatorio. '
            ]
            ],
        'repassword'=>[
            'rules' => 'required|matches[password]',
            'errors'=> [
                'required'=> 'El campo {field} es obligatorio. ',
                'matches' => 'Las contraseñas no coinciden. '
            ]
            ]
        ];
    }

    public function index($activo = 1)
    {
        $usuarios = $this->usuarios
            ->where('activo', $activo)
            ->findAll();

        $data = [
            'titulo' => 'Usuarios',
            'datos'  => $usuarios
        ];

        echo view('cuerpo');
        echo view('usuarios/usuarios', $data);
        echo view('abajito');
    }

         public function eliminados($activo = 0)
    {
        $usuarios = $this->usuarios
            ->where('activo', $activo)
            ->findAll();

        $data = [
            'titulo' => 'Usuarios Eliminadas',
            'datos'  => $usuarios
        ];

        echo view('cuerpo');
        echo view('usuarios/eliminados', $data);
        echo view('abajito');
    }

    public function nuevo()
    {
        $cajas = $this->cajas->where('activo', 1)->findAll(); 
        $roles = $this->roles->where('activo', 1)->findAll(); 
        $data = ['titulo' => 'Agregar Usuario', 'cajas' => $cajas, 'roles' =>$roles];

        echo view('cuerpo');
        echo view('usuarios/nuevo', $data);
        echo view('abajito');
    }

    public function insertar()
    {
        if ($this->request->getMethod() === 'POST' && $this->validate(['usuario'=>'required', 'nombre'=>'required','password'=>'required','repassword'=>'required|matches[password]','id_caja'=>'required','id_rol'=>'required',])
    ){
        
        $hash = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        
        $this->usuarios->insert([
            'usuario' => $this->request->getPost('usuario'),
            'password' => $hash,
            'nombre' => $this->request->getPost('nombre'),
            'id_caja' => $this->request->getPost('id_caja'),
            'id_rol' => $this->request->getPost('id_rol'),
            'activo' => 1,
            ]);
        return redirect()->to(base_url().'/usuarios');
        }else{

            $cajas = $this->cajas->where('activo', 1)->findAll();
            $roles = $this->roles->where('activo', 1)->findAll(); 
            $data = ['titulo' => 'Agregar Usuario',  'cajas' => $cajas, 'roles' =>$roles, 'validation'=> $this->validator];

            echo view('cuerpo');
            echo view('usuarios/nuevo', $data);
            echo view('abajito');
        }
    }

    public function editar($id)
    {
        $usuario = $this->usuarios->where('id', $id)->first(); 
        $cajas = $this->cajas->where('activo', 1)->findAll(); 
        $roles = $this->roles->where('activo', 1)->findAll(); 
        $data = ['titulo' => 'Editar Usuario', 'cajas' => $cajas, 'roles' =>$roles, 'usuario'=>$usuario];

        echo view('cuerpo');
        echo view('usuarios/editar', $data);
        echo view('abajito');
    }

    public function actualizar()
    {
        $id = $this->request->getPost('id');

        if (!$id) {
            dd('NO LLEGÓ EL ID');
        }

        $data = [
            'usuario' => $this->request->getPost('usuario'),
            'nombre'  => $this->request->getPost('nombre'),
            'id_caja' => $this->request->getPost('id_caja'),
            'id_rol'  => $this->request->getPost('id_rol'),
        ];

        $this->usuarios->update($id, $data);

        return redirect()->to(base_url('/usuarios'));
    }


     public function eliminar($id)
    {
        $this->usuarios->update($id, ['activo'=> 0]);
        return redirect()->to(base_url().'/usuarios');
    }
         public function reingresar($id)
    {
        $this->usuarios->update($id, ['activo'=> 1]);
        return redirect()->to(base_url().'/usuarios');
    }

    public function login()
    {
        echo view('login');
    }

    public function valida()
    {
        if ($this->request->getMethod() === 'POST' && $this->validate($this->reglaslogin)) {
            $usuario  = $this->request->getPost('usuario');
            $password = $this->request->getPost('password');

            $datosUsuario = $this->usuarios
                ->where('usuario', $usuario)
                ->first();

            if ($datosUsuario !== null) {

                 if (password_verify($password, $datosUsuario['password'])) {

                        $datosSesion = [
                            'id_usuario' => $datosUsuario['id'],
                            'nombre'     => $datosUsuario['nombre'],
                            'id_caja'    => $datosUsuario['id_caja'],
                            'id_rol'     => $datosUsuario['id_rol'],
                            'logged_in'  => true
                        ];
                        session()->set($datosSesion);
                        return redirect()->to(base_url('configuracion'));

                } else {
                    $data['error'] = 'No fredy no entrasra a mic as esta noche uwu';
                }

            } else {
                $data['error'] = 'No fredy no entrasra a mic as esta noche uwu';
                echo view('login', $data);
            }
        } else {
            $data = ['validation' => $this->validator];
            echo view('login', $data);
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy(); //session_destroy
        return redirect()->to(base_url());
    }

    public function cambia_password()
    {
        $idUsuario = session()->get('id_usuario');

        if (!$idUsuario) {
            return redirect()->to(base_url('usuarios/login'));
        }

        $usuario = $this->usuarios
            ->where('id', $idUsuario)
            ->first();

        if (!$usuario) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Usuario no encontrado');
        }

        $data = [
            'titulo'  => 'Cambiar contraseña',
            'usuario' => $usuario
        ];

        echo view('cuerpo');
        echo view('usuarios/cambia_password', $data);
        echo view('abajito');
    }

    public function actualizar_password()
    {
        if ($this->request->getMethod() === 'POST' && $this->validate($this->reglascambio)) {

            $session = session();
            $idUsuario = $session->get('id_usuario');

            // Obtener usuario actual
            $usuario = $this->usuarios->find($idUsuario);

            if (!$usuario) {
                session()->setFlashdata('error', 'Usuario no encontrado');
                return redirect()->back();
            }

            // Verificar contraseña actual
            if (!password_verify(
                $this->request->getPost('password_actual'),
                $usuario['password']
            )) {
                session()->setFlashdata('error', 'La contraseña actual es incorrecta');
                return redirect()->back();
            }

            // Verificar coincidencia de nuevas contraseñas
            if (
                $this->request->getPost('password') !==
                $this->request->getPost('repassword')
            ) {
                session()->setFlashdata('error', 'Las contraseñas no coinciden');
                return redirect()->back();
            }

            // Encriptar y actualizar
            $hash = password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            );

            $this->usuarios->update($idUsuario, [
                'password' => $hash
            ]);

            session()->setFlashdata('success', 'Contraseña actualizada correctamente');
            return redirect()->to(base_url('usuarios/cambia_password'));

        } else {

            session()->setFlashdata('error', 'Formulario inválido');
            return redirect()->back()->withInput();
        }
    }

}
