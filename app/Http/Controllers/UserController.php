<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Models\User;
use App\Models\AlumnoDato;
use App\Notifications\NewPasswordByAdminNotification;
use App\Notifications\WelcomeUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class UserController extends Controller
{
    // ===================== [ Administrador ] ========================

    public function index(Request $request)
    {
        $query = User::with(['rol','alumnoDatos']);

        // Filtrar por rol si se proporciona
        if ($request->has('rol')) {
            $query->where('rols_id', $request->query('rol'));
        }

        // Búsqueda por matrícula, nombre o apellido
        if ($request->has('search') && $request->query('search')) {
            $search = $request->query('search');
            $query->where(function($q) use ($search) {
                $q->where('matricula', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('lastname', 'like', "%{$search}%")
                  ->orWhereRaw("CONCAT(name, ' ', lastname) LIKE ?", ["%{$search}%"]);
            });
        }

        $usuarios = $request->query('all') === 'true'
            ? $query->get()
            : $query->paginate(10);

        return response()->json(['usuarios' => $usuarios], 200);
    }

    // ================================================================

    public function store(Request $request)
    {
        // Reglas dinámicas según rol (student id=3)
        $roleIdInput = (int) $request->input('rols_id');
        $passwordRule = $roleIdInput === 3 ? 'nullable|string|min:8' : 'required|string|min:8';

        $validator = Validator::make($request->all(), [
            'name'         => 'required|string|max:100',
            'lastname'     => 'required|string|max:255',
            'age'          => 'required|integer|min:1|max:120',
            'gender'       => 'required|in:M,F',
            'email'        => 'required|email|max:255|unique:users,email',
            'matricula'    => 'required|string|max:20|unique:users,matricula',
            'curp' => [
                'required',
                'string',
                'size:18',
                'unique:users,curp',
            ],
            'password'     => $passwordRule,
            'rols_id'      => 'required|exists:rols,id',
            // Datos académicos para estudiantes
            'ciclo_escolar_id' => 'required_if:rols_id,3|nullable|exists:ciclos_escolares,id',
            'nivel_id' => 'required_if:rols_id,3|nullable|exists:niveles,id',
            'grado' => 'required_if:rols_id,3|nullable|string|max:100',
            'grupo' => 'required_if:rols_id,3|nullable|string|max:100',
            // 'image'        => 'nullable|image|max:2048
        ], [
            'name.required'     => 'El nombre es obligatorio.',
            'name.max'          => 'El nombre no debe exceder los 100 caracteres.',
            'lastname.required' => 'El apellido es obligatorio.',
            'lastname.string'   => 'El apellido debe ser una cadena de texto.',
            'lastname.max'      => 'El apellido no debe exceder 255 caracteres.',
            'email.required'    => 'El correo electrónico es obligatorio.',
            'email.email'       => 'El correo electrónico no tiene un formato válido.',
            'email.max'         => 'El correo electrónico no debe exceder los 255 caracteres.',
            'email.unique'      => 'Ya existe una cuenta con ese correo.',
            'matricula.required'   => 'La matrícula es obligatoria.',
            'matricula.string'     => 'La matrícula debe ser una cadena de texto.',
            'matricula.max'        => 'La matrícula no debe exceder 15 caracteres.',
            'matricula.unique'     => 'Ya existe un usuario con esa matrícula.',
            'curp.required'        => 'La CURP es obligatoria.',
            'curp.string'          => 'La CURP debe ser una cadena de texto.',
            'curp.size'            => 'La CURP debe tener exactamente 18 caracteres.',
            'curp.unique'          => 'Ya existe un usuario con esa CURP.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min'      => 'La contraseña debe tener al menos 8 caracteres.',
            'age.required'      => 'La edad es obligatoria.',
            'age.integer'       => 'La edad debe ser un número entero.',
            'age.min'           => 'La edad mínima permitida es 1.',
            'age.max'           => 'La edad máxima permitida es 120.',
            'gender.required'   => 'El género es obligatorio.',
            'gender.in'         => 'El género debe ser M o F.',
            'rols_id.required'  => 'El rol es obligatorio.',
            // 'image.image'       => 'La imagen debe ser un archivo válido.',
            // 'image.max'         => 'La imagen no debe pesar más de 2MB.'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }


        $roleId = (int) $request->rols_id;
        $passwordHash = $roleId === 3
            ? Hash::make($request->curp)
            : Hash::make($request->password);

        // Campus: asignar el mismo campus del usuario que crea
        $creatorCampusId = Auth::user()->campus_id ?? null;
        if (!$creatorCampusId) {
            return response()->json(['errors' => ['campus_id' => ['El usuario que crea no tiene campus asignado.']]], 422);
        }

        $usuario = User::create([
            'name'              => $request->name,
            'lastname'          => $request->lastname,
            'age'               => $request->age,
            'gender'            => $request->gender,
            'email'             => $request->email,
            'matricula'         => $request->matricula,
            'curp'              => $request->curp,
            'password'          => $passwordHash,
            'rols_id'           => $request->rols_id,
            'campus_id'         => $creatorCampusId,
            // 'image'             => $url,
            // 'public_id'         => $publicId,
            'email_verified_at' => now(),
        ]);

        if ($roleId === 3) {
            AlumnoDato::updateOrCreate(
                ['user_id' => $usuario->id],
                [
                    'nivel_id' => $request->nivel_id,
                    'ciclo_escolar_id' => $request->ciclo_escolar_id,
                    'grado' => $request->grado,
                    'grupo' => $request->grupo,
                    'grado_grupo' => trim(($request->grado ?? '').' '.($request->grupo ?? '')),
                    'becado' => false,
                ]
            );
        }

        return response()->json([
            'message' => 'Usuario creado correctamente.',
            'usuario' => $usuario
        ], 201);
    }

    // ================================================================

    public function show($id)
    {
        $usuario = User::with('rol')->find($id);

        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado.'], 404);
        }

        return response()->json(['usuario' => $usuario], 200);
    }

    // ================================================================

    public function update(Request $request, $id)
    {
        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado.'], 404);
        }

        if ($usuario->rols_id == 1) {
            return response()->json(['message' => 'No puedes editar a un administrador, ponte en contacto con soporte para hacerlo.']);
        }

        $validator = Validator::make($request->all(), [
            'name'         => 'sometimes|required|string|max:100',
            'lastname'     => 'sometimes|required|string|max:255',
            'age'          => 'sometimes|required|integer|min:1|max:120',
            'gender'       => 'sometimes|required|in:M,F',
            'email'        => 'sometimes|required|email|max:255|unique:users,email,' . $id,
            'matricula'    => 'sometimes|required|string|max:15|unique:users,matricula,' . $id,
            'curp'         => [
                'sometimes',
                'required',
                'string',
                'size:18',
                'unique:users,curp,' . $id,
                'regex:/^[A-Z]{4}\d{6}[HM][A-Z]{5}[A-Z0-9]{2}$/'
            ],
            'password'     => 'nullable|string|min:8',
            'rols_id'      => 'sometimes|required|exists:rols,id',
        ], [
            'name.required'         => 'El nombre es obligatorio.',
            'name.string'           => 'El nombre debe ser una cadena de texto.',
            'name.max'              => 'El nombre no debe exceder los 100 caracteres.',
            'lastname.required'     => 'El apellido es obligatorio.',
            'lastname.max'          => 'El apellido no debe exceder 255 caracteres.',
            'email.required'        => 'El correo electrónico es obligatorio.',
            'email.email'           => 'El correo electrónico no tiene un formato válido.',
            'email.max'             => 'El correo electrónico no debe exceder los 255 caracteres.',
            'email.unique'          => 'Ya existe una cuenta con ese correo.',
            'matricula.required'    => 'La matrícula es obligatoria.',
            'matricula.string'      => 'La matrícula debe ser una cadena de texto.',
            'matricula.max'         => 'La matrícula no debe exceder 15 caracteres.',
            'matricula.unique'      => 'Ya existe un usuario con esa matrícula.',
            'curp.required'         => 'La CURP es obligatoria.',
            'curp.string'           => 'La CURP debe ser una cadena de texto.',
            'curp.size'             => 'La CURP debe tener exactamente 18 caracteres.',
            'curp.unique'           => 'Ya existe un usuario con esa CURP.',
            'curp.regex'            => 'El formato de la CURP no es válido.',
            'password.string'       => 'La contraseña debe ser una cadena de texto.',
            'password.min'          => 'La contraseña debe tener al menos 8 caracteres.',
            'age.required'          => 'La edad es obligatoria.',
            'age.integer'           => 'La edad debe ser un número entero.',
            'age.min'               => 'La edad mínima permitida es 1.',
            'age.max'               => 'La edad máxima permitida es 120.',
            'gender.required'       => 'El género es obligatorio.',
            'gender.in'             => 'El género debe ser M o F.',
            'rols_id.required'      => 'El rol es obligatorio.',
            'rols_id.exists'        => 'El rol seleccionado no es válido.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only([
            'name', 'lastname', 'age', 'gender','email', 'matricula', 'curp', 'rols_id'
        ]);

        // Política de contraseña: estudiantes usan CURP
        $targetRoleId = $request->has('rols_id') ? (int) $request->rols_id : (int) $usuario->rols_id;
        if ($targetRoleId === 3) {
            // Si no se envía contraseña explícita, forzar CURP como contraseña
            $curpParaPassword = $request->filled('curp') ? $request->curp : $usuario->curp;
            if ($curpParaPassword) {
                $data['password'] = Hash::make($curpParaPassword);
            }
        } elseif ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $usuario->update($data);

        return response()->json([
            'message' => 'Usuario actualizado correctamente.',
            'usuario' => $usuario
        ]);
    }

    // ================================================================

    public function destroy($id)
    {
        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado.'], 404);
        }

        if ($usuario->rols_id == 1) {
            return response()->json(['message' => 'No puedes eliminar a un administrador, ponte en contacto con soporte para hacerlo.']);
        }

        $usuario->delete();

        return response()->json(['message' => 'Usuario eliminado correctamente.'], 200);
    }

    // ================================================================

    public function indexRoles()
    {
        return response()->json([
            'roles' => Rol::all()
        ], 200);
    }

    // ================================================================

    public function filtrar(Request $request)
    {
        $query = User::with('rol');

        if ($request->has('rols_id')) {
            if ($request->rols_id === 'null') {
                $query->whereNull('rols_id');
            } else {
                $query->where('rols_id', $request->rols_id);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                ->orWhere('email', 'like', "%$search%");
            });
        }

        $usuarios = $request->query('all') === 'true'
            ? $query->get()
            : $query->paginate(20);

        return response()->json([
            'usuarios' => $usuarios
        ]);
    }

    // ================================================================

    public function setPassword(Request $request, $id)
    {

        $user = User::find($id);

        $validator = Validator::make($request->all(), [
            'mode' => 'required|in:manual,random',
            'new_password' => 'required_if:mode,manual|string|min:8|max:72',
            // 'notify_via_email' => 'sometimes|boolean',
        ], [
            'mode.required' => 'El modo es obligatorio.',
            'mode.in' => 'El modo debe ser manual o random.',
            'new_password.required_if' => 'La nueva contraseña es obligatoria cuando el modo es manual.',
            'new_password.string' => 'La contraseña debe ser una cadena de texto.',
            'new_password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'new_password.max' => 'La contraseña no debe exceder 72 caracteres.',
            // 'notify_via_email.boolean' => 'El campo notify_via_email debe ser verdadero o falso.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        $plain = $data['mode'] === 'random'
            ? Str::password(12)
            : $data['new_password'];

        $user->password = $plain;
        $user->password_changed_at = now();
        $user->password_set_by_admin_id = $request->user()->id ?? null;
        $user->save();



        return response()->json([
            'message' => 'Contraseña actualizada por el administrador.'
        ]);

    }

    // ===================== [ Usuario ] ========================

    public function updateUser(Request $request)
    {
        $usuario = $request->user();

        $validator = Validator::make($request->all(), [
            'name'         => 'sometimes|required|string|max:100',
            'lastname'     => 'sometimes|required|string|max:255',
            'age'          => 'sometimes|required|integer|min:1|max:120',
            'gender'       => 'sometimes|required|in:M,F',
            'level'        => 'nullable|integer|min:1|max:10',
            'email'        => 'sometimes|required|email|max:255|unique:users,email,' . $usuario->id,
            'password'     => 'nullable|string|min:8',
        ], [
            'name.required'         => 'El nombre es obligatorio.',
            'name.string'           => 'El nombre debe ser una cadena de texto.',
            'name.max'              => 'El nombre no debe exceder los 100 caracteres.',
            'lastname.required'     => 'El apellido es obligatorio.',
            'lastname.max'          => 'El apellido no debe exceder 255 caracteres.',
            'email.required'        => 'El correo electrónico es obligatorio.',
            'email.email'           => 'El correo electrónico no tiene un formato válido.',
            'email.max'             => 'El correo electrónico no debe exceder los 255 caracteres.',
            'email.unique'          => 'Ya existe una cuenta con ese correo.',
            'password.string'       => 'La contraseña debe ser una cadena de texto.',
            'password.min'          => 'La contraseña debe tener al menos 8 caracteres.',
            'age.required'          => 'La edad es obligatoria.',
            'age.integer'           => 'La edad debe ser un número entero.',
            'age.min'               => 'La edad mínima permitida es 1.',
            'age.max'               => 'La edad máxima permitida es 120.',
            'gender.required'       => 'El género es obligatorio.',
            'gender.in'             => 'El género debe ser M o F.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only([
            'name', 'lastname', 'age', 'gender', 'level', 'email', 'rols_id'
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        $usuario->update($data);

        return response()->json([
            'message' => 'Perfil actualizado correctamente.',
            'usuario' => $usuario
        ]);
    }

    // ================================================================



    // ================================================================

}
