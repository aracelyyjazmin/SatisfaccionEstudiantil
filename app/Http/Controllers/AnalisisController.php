<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;
use App\Models\Survey;
use App\Models\SurveyResponse;

class AnalisisController extends Controller
{
    /**
     * Mostrar el panel de análisis principal.
     */
    public function index()
    {
        // Verificar el rol del usuario actual
        $user = Auth::user();
        $role = $user->role;
        
        // Lógica específica según el rol del usuario
        switch ($role->nombre) {
            case 'administrador':
                return $this->adminDashboard();
            case 'director':
                return $this->directorDashboard();
            case 'profesor':
                return $this->profesorDashboard();
            default:
                return redirect()->route('home')->with('error', 'No tiene permisos para acceder a esta sección');
        }
    }
    
    /**
     * Panel de administrador.
     */
    private function adminDashboard()
    {
        // Filtrar usuarios para mostrar solo administradores y directores (roles 1 y 2)
        $usuarios = User::with('role')
                      ->whereIn('role_id', [1, 2])
                      ->get();
        $roles = Role::all();
        
        return view('analisis.admin', compact('usuarios', 'roles'));
    }
    
    /**
     * Panel de director.
     */
    private function directorDashboard()
    {
        // Obtener el usuario actual (director)
        $director = Auth::user();
        
        // Obtener profesores que pertenecen a la misma institución educativa que el director
        $profesores = User::where('role_id', 3)
                          ->where('institucion_educativa', $director->institucion_educativa)
                          ->get(); // ID 3 = profesor
        
        return view('analisis.director', compact('profesores', 'director'));
    }
    
    /**
     * Panel de profesor.
     */
    private function profesorDashboard()
    {
        $user = Auth::user();
        $profesor = $user; // Asignar el usuario actual a la variable profesor
        
        // Obtener las encuestas del profesor con el conteo de respuestas
        $surveys = Survey::where('created_by', $user->id)
            ->withCount('responses')
            ->get();
            
        // Contar el número de encuestas
        $surveyCount = $surveys->count();
            
        // Contar respuestas únicas por su response_id en lugar de student_id que no existe
        $responseCount = SurveyResponse::whereIn('survey_id', $surveys->pluck('id'))
            ->count();
            
        // No existe el modelo Analysis, así que establecemos el contador a 0
        $analysisCount = 0;
        // Nota: El modelo Analysis no existe en este proyecto, por lo que no se realiza ninguna consulta
            
        return view('analisis.profesor', compact('surveys', 'surveyCount', 'responseCount', 'analysisCount', 'profesor'));
    }
    
    
    /**
     * Almacenar un nuevo usuario en la base de datos.
     */
    public function storeUser(Request $request)
    {
        $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'dni' => 'required|numeric|digits:8|unique:users',
            'celular' => 'required|numeric|digits:9',
            'email' => 'required|string|email|max:255|unique:users',
            'institucion_educativa' => 'nullable|string|max:255',
            'usuario' => 'required|string|max:255|unique:users',
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',      // al menos una letra minúscula
                'regex:/[A-Z]/',      // al menos una letra mayúscula
                'regex:/[0-9]/',      // al menos un número
                'regex:/[@$!%*#?&]/', // al menos un carácter especial
            ],
            'role_id' => 'required|exists:roles,id',
        ]);
        
        // Si es administrador, la institución debe ser nula
        $institucion = $request->role_id == 1 ? null : $request->institucion_educativa;
        
        $user = User::create([
            'nombre_completo' => $request->nombre_completo,
            'dni' => $request->dni,
            'celular' => $request->celular,
            'email' => $request->email,
            'institucion_educativa' => $institucion,
            'usuario' => $request->usuario,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
        ]);
        
        return redirect()->back()->with('success', 'Usuario creado correctamente');
    }
    
    /**
     * Actualizar un usuario existente.
     */
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'dni' => 'required|numeric|digits:8|unique:users,dni,' . $user->id,
            'celular' => 'required|numeric|digits:9',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'usuario' => 'required|string|max:255|unique:users,usuario,' . $user->id,
            'role_id' => 'required|exists:roles,id',
            'institucion_educativa' => 'nullable|string|max:255',
        ]);
        
        // Si es administrador, la institución debe ser nula
        $institucion = $request->role_id == 1 ? null : $request->institucion_educativa;
        
        $userData = [
            'nombre_completo' => $request->nombre_completo,
            'dni' => $request->dni,
            'celular' => $request->celular,
            'email' => $request->email,
            'usuario' => $request->usuario,
            'role_id' => $request->role_id,
            'institucion_educativa' => $institucion,
        ];
        
        // Actualizar contraseña solo si se proporciona una nueva
        if ($request->filled('password')) {
            // Validar la complejidad de la contraseña
            $request->validate([
                'password' => [
                    'string',
                    'min:8',
                    'regex:/[a-z]/',      // al menos una letra minúscula
                    'regex:/[A-Z]/',      // al menos una letra mayúscula
                    'regex:/[0-9]/',      // al menos un número
                    'regex:/[@$!%*#?&]/', // al menos un carácter especial
                ],
            ]);
            
            $userData['password'] = Hash::make($request->password);
        }
        
        $user->update($userData);
        
        return redirect()->back()->with('success', 'Usuario actualizado correctamente');
    }
    
    /**
     * Eliminar un usuario.
     */
    public function destroyUser(User $user)
    {
        $user->delete();
        return redirect()->back()->with('success', 'Usuario eliminado correctamente');
    }
    
    /**
     * Almacenar un nuevo profesor en la base de datos.
     */
    public function storeProfesor(Request $request)
    {
        $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'dni' => 'required|numeric|digits:8|unique:users',
            'celular' => 'required|numeric|digits:9',
            'email' => 'required|string|email|max:255|unique:users',
            'institucion_educativa' => 'required|string|max:255',
            'usuario' => 'required|string|max:255|unique:users',
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',      // al menos una letra minúscula
                'regex:/[A-Z]/',      // al menos una letra mayúscula
                'regex:/[0-9]/',      // al menos un número
                'regex:/[@$!%*#?&]/', // al menos un carácter especial
            ],
        ]);
        
        // Obtener el usuario actual (director)
        $director = Auth::user();
        
        // Crear usuario con rol de profesor (ID 3)
        $user = User::create([
            'nombre_completo' => $request->nombre_completo,
            'dni' => $request->dni,
            'celular' => $request->celular,
            'email' => $request->email,
            'institucion_educativa' => $director->institucion_educativa, // Usar la institución del director
            'usuario' => $request->usuario,
            'password' => Hash::make($request->password),
            'role_id' => 3, // ID del rol profesor
        ]);
        
        return redirect()->back()->with('success', 'Profesor creado correctamente');
    }
    
    /**
     * Actualizar un profesor existente.
     */
    public function updateProfesor(Request $request, User $user)
    {
        $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'dni' => 'required|numeric|digits:8|unique:users,dni,' . $user->id,
            'celular' => 'required|numeric|digits:9',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'usuario' => 'required|string|max:255|unique:users,usuario,' . $user->id,
            'institucion_educativa' => 'required|string|max:255',
        ]);
        
        // Obtener el usuario actual (director)
        $director = Auth::user();
        
        $userData = [
            'nombre_completo' => $request->nombre_completo,
            'dni' => $request->dni,
            'celular' => $request->celular,
            'email' => $request->email,
            'usuario' => $request->usuario,
            'institucion_educativa' => $director->institucion_educativa, // Mantener la institución del director
        ];
        
        // Actualizar contraseña solo si se proporciona una nueva
        if ($request->filled('password')) {
            // Validar la complejidad de la contraseña
            $request->validate([
                'password' => [
                    'string',
                    'min:8',
                    'regex:/[a-z]/',      // al menos una letra minúscula
                    'regex:/[A-Z]/',      // al menos una letra mayúscula
                    'regex:/[0-9]/',      // al menos un número
                    'regex:/[@$!%*#?&]/', // al menos un carácter especial
                ],
            ]);
            
            $userData['password'] = Hash::make($request->password);
        }
        
        $user->update($userData);
        
        return redirect()->back()->with('success', 'Profesor actualizado correctamente');
    }
    
    /**
     * Eliminar un profesor.
     */
    public function destroyProfesor(User $user)
    {
        $user->delete();
        return redirect()->back()->with('success', 'Profesor eliminado correctamente');
    }
    
    /**
     * Obtiene los datos de un usuario para edición
     *
     * @param User $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUser(User $user)
    {
        return response()->json($user);
    }
    
    /**
     * Verificar si un DNI ya existe en la base de datos.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function checkDni(Request $request): JsonResponse
    {
        $dni = $request->query('dni');
        $exists = User::where('dni', $dni)->exists();
        
        return response()->json([
            'exists' => $exists
        ]);
    }
    
    /**
     * Verificar si un nombre de usuario ya existe en la base de datos.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function checkUsuario(Request $request): JsonResponse
    {
        $usuario = $request->query('usuario');
        $exists = User::where('usuario', $usuario)->exists();
        
        return response()->json([
            'exists' => $exists
        ]);
    }
    
    /**
     * Verificar si un correo electrónico ya existe en la base de datos.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function checkEmail(Request $request): JsonResponse
    {
        $email = $request->query('email');
        $exists = User::where('email', $email)->exists();
        
        return response()->json([
            'exists' => $exists
        ]);
    }
}