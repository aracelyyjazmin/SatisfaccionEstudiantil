@extends('layouts.app')

@section('content')
<div class="pt-32 pb-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Panel de Director</h1>
                    <p class="text-gray-600">Institución Educativa: <span class="font-semibold">{{ $director->institucion_educativa }}</span></p>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded-lg transition-colors duration-300">
                        <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
                    </button>
                </form>
            </div>

            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-blue-500 text-white rounded-lg p-6 shadow-md">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-600 rounded-full">
                            <i class="fas fa-chalkboard-teacher text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h2 class="text-lg font-semibold">Total Profesores</h2>
                            <p class="text-3xl font-bold">{{ count($profesores) }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-green-500 text-white rounded-lg p-6 shadow-md">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-600 rounded-full">
                            <i class="fas fa-clipboard-list text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h2 class="text-lg font-semibold">Cuestionarios</h2>
                            <p class="text-3xl font-bold">0</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-purple-500 text-white rounded-lg p-6 shadow-md">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-600 rounded-full">
                            <i class="fas fa-chart-pie text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h2 class="text-lg font-semibold">Reportes</h2>
                            <p class="text-3xl font-bold">0</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-semibold text-gray-800">Gestión de Profesores</h2>
                    <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition-colors duration-300" onclick="toggleModal('createProfesorModal')">
                        <i class="fas fa-plus mr-2"></i> Nuevo Profesor
                    </button>
                </div>

                <div class="bg-white overflow-hidden shadow-md rounded-lg">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">DNI</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Celular</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($profesores as $profesor)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="text-sm font-medium text-gray-900">{{ $profesor->nombre_completo }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="text-sm text-gray-500">{{ $profesor->dni }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="text-sm text-gray-500">{{ $profesor->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="text-sm text-gray-500">{{ $profesor->celular ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <button class="text-blue-600 hover:text-blue-900 mr-3" onclick="editProfesor({{ $profesor->id }})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="text-red-600 hover:text-red-900" onclick="deleteProfesor({{ $profesor->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para crear profesor -->
<div id="createProfesorModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-[450px] shadow-xl rounded-lg bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4 border-b pb-3">
                <h3 class="text-lg leading-6 font-medium text-gray-900 flex items-center">
                    <i class="fas fa-chalkboard-teacher text-blue-600 mr-2"></i>
                    Crear Nuevo Profesor
                </h3>
                <button type="button" class="text-gray-400 hover:text-gray-500 transition-colors duration-200" onclick="toggleModal('createProfesorModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form class="mt-4" action="{{ route('profesores.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="nombre_completo" class="block text-sm font-medium text-gray-700 text-left">Nombre Completo</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                        <input type="text" name="nombre_completo" id="nombre_completo" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" required>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="mb-4">
                        <label for="dni" class="block text-sm font-medium text-gray-700 text-left">DNI</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-id-card text-gray-400"></i>
                            </div>
                            <input type="text" name="dni" id="dni" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" required maxlength="8" oninput="this.value = this.value.replace(/[^0-9]/g, '')" onblur="validateDni(this)">
                        </div>
                        <p id="dni-error" class="mt-1 text-sm text-red-600 hidden">Este DNI ya ha sido registrado.</p>
                    </div>
                    
                    <div class="mb-4">
                        <label for="celular" class="block text-sm font-medium text-gray-700 text-left">Celular</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-mobile-alt text-gray-400"></i>
                            </div>
                            <input type="text" name="celular" id="celular" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" maxlength="9" oninput="this.value = this.value.replace(/[^0-9]/g, '')" onblur="validateCelular(this)">
                        </div>
                        <p id="celular-error" class="mt-1 text-sm text-red-600 hidden">El celular debe tener 9 dígitos numéricos.</p>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 text-left">Correo Electrónico</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input type="email" name="email" id="email" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" required onblur="validateEmail(this)">
                    </div>
                    <p id="email-error" class="mt-1 text-sm text-red-600 hidden">Este correo electrónico ya ha sido registrado.</p>
                </div>
                
                <div class="mb-4">
                    <label for="institucion_educativa" class="block text-sm font-medium text-gray-700 text-left">Institución Educativa</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-school text-gray-400"></i>
                        </div>
                        <input type="text" name="institucion_educativa" id="institucion_educativa" value="{{ $director->institucion_educativa }}" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900 bg-gray-100" readonly>
                        <div class="absolute inset-y-0 right-3 flex items-center">
                            <i class="fas fa-lock text-gray-400 text-sm"></i>
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Este campo está bloqueado con la institución educativa.</p>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="mb-4">
                        <label for="usuario" class="block text-sm font-medium text-gray-700 text-left">Usuario</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user-circle text-gray-400"></i>
                            </div>
                            <input type="text" name="usuario" id="usuario" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" required>
                        </div>
                        <p id="usuario-error" class="mt-1 text-sm text-red-600 hidden">Este usuario ya ha sido registrado.</p>
                    </div>
                    
                    <div class="mb-4">
                        <label for="password" class="block text-sm font-medium text-gray-700 text-left">Contraseña</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" name="password" id="password" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" required>
                        </div>
                        <p id="password-error" class="mt-1 text-sm text-red-600 hidden">La contraseña debe contener al menos una mayúscula, una minúscula, un número y un carácter especial.</p>
                    </div>
                </div>
                
                <!-- El director solo puede crear profesores -->
                <input type="hidden" name="role_id" value="3"> <!-- ID 3 = profesor -->
                
                <div class="flex justify-between mt-6">
                    <button type="button" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2 px-4 rounded-md transition duration-300 ease-in-out flex items-center" onclick="toggleModal('createProfesorModal')">
                        <i class="fas fa-times mr-2"></i> Cancelar
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-300 ease-in-out flex items-center shadow-md">
                        <i class="fas fa-save mr-2"></i> Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleModal(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.toggle('hidden');
        
        // Limpiar mensajes de error al abrir el modal
        if (!modal.classList.contains('hidden')) {
            document.getElementById('dni-error').classList.add('hidden');
            document.getElementById('usuario-error').classList.add('hidden');
            document.getElementById('password-error').classList.add('hidden');
            
            // Limpiar campos del formulario
            document.querySelector('form').reset();
        }
    }
    
    function validateDni(input) {
        const value = input.value.trim();
        const errorElement = document.getElementById('dni-error');
        
        // Validar que tenga 8 dígitos
        if (value.length !== 8 || !/^\d{8}$/.test(value)) {
            errorElement.textContent = 'El DNI debe tener 8 dígitos numéricos.';
            errorElement.classList.remove('hidden');
            return false;
        } else {
            // Si pasa la validación de formato, verificar si ya existe
            fetch(`/analisis/check-dni?dni=${value}`, {
                headers: { 
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.exists) {
                        errorElement.textContent = 'Este DNI ya ha sido registrado.';
                        errorElement.classList.remove('hidden');
                    } else {
                        errorElement.classList.add('hidden');
                    }
                })
                .catch(error => console.error('Error:', error));
        }
    }
    
    function validateCelular(input) {
        const value = input.value.trim();
        const errorElement = document.getElementById('celular-error');
        
        // Validar que tenga 9 dígitos
        if (value.length !== 9 || !/^\d{9}$/.test(value)) {
            errorElement.textContent = 'El celular debe tener 9 dígitos numéricos.';
            errorElement.classList.remove('hidden');
            return false;
        } else {
            errorElement.classList.add('hidden');
            return true;
        }
    }
    
    function validateEmail(input) {
        const value = input.value.trim();
        const errorElement = document.getElementById('email-error');
        
        // Validar que contenga @
        if (!value.includes('@')) {
            errorElement.textContent = 'Ingrese un correo electrónico válido con @.';
            errorElement.classList.remove('hidden');
            return false;
        } else {
            // Si pasa la validación de formato, verificar si ya existe
            fetch(`/analisis/check-email?email=${encodeURIComponent(value)}`, {
                headers: { 
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.exists) {
                        errorElement.textContent = 'Este correo electrónico ya ha sido registrado.';
                        errorElement.classList.remove('hidden');
                    } else {
                        errorElement.classList.add('hidden');
                    }
                })
                .catch(error => console.error('Error:', error));
            return true;
        }
    }
    
    async function editProfesor(profesorId) {
        try {
            // Obtener datos del profesor
            const response = await fetch(`/analisis/get-user/${profesorId}`, {
                headers: { 
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            
            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status}`);
            }
            
            const data = await response.json();
            
            // Llenar el formulario de edición
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_nombre_completo').value = data.nombre_completo;
            document.getElementById('edit_dni').value = data.dni;
            document.getElementById('edit_celular').value = data.celular;
            document.getElementById('edit_email').value = data.email;
            document.getElementById('edit_usuario').value = data.usuario;
            
            // Mostrar el modal de edición
            toggleModal('editProfesorModal');
        } catch (error) {
            console.error('Error al obtener datos del profesor:', error);
            alert('Error al obtener datos del profesor. Por favor, intente nuevamente.');
        }
    }
    
    function deleteProfesor(profesorId) {
        // Implementar eliminación de profesor
        if (confirm('¿Está seguro de eliminar este profesor?')) {
            // Crear un formulario dinámicamente para enviar la solicitud DELETE
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/profesores/${profesorId}`;
            form.style.display = 'none';
            
            // Agregar token CSRF y método DELETE
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            form.appendChild(csrfToken);
            
            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';
            form.appendChild(methodField);
            
            // Agregar el formulario al documento y enviarlo
            document.body.appendChild(form);
            form.submit();
        }
    }
    
    // Validación de DNI único
    document.getElementById('dni').addEventListener('blur', async function() {
        const dniValue = this.value.trim();
        if (dniValue) {
            try {
                const response = await fetch(`/analisis/check-dni?dni=${dniValue}`, {
                    headers: { 
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                
                if (data.exists) {
                    document.getElementById('dni-error').classList.remove('hidden');
                } else {
                    document.getElementById('dni-error').classList.add('hidden');
                }
            } catch (error) {
                console.error('Error al verificar DNI:', error);
            }
        }
    });
    
    // Validación de usuario único
    document.getElementById('usuario').addEventListener('blur', async function() {
        const usuarioValue = this.value.trim();
        if (usuarioValue) {
            try {
                const response = await fetch(`/analisis/check-usuario?usuario=${encodeURIComponent(usuarioValue)}`, {
                    headers: { 
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                
                if (data.exists) {
                    document.getElementById('usuario-error').classList.remove('hidden');
                } else {
                    document.getElementById('usuario-error').classList.add('hidden');
                }
            } catch (error) {
                console.error('Error al verificar usuario:', error);
            }
        }
    });
    
    // Validación de complejidad de contraseña
    document.getElementById('password').addEventListener('input', function() {
        const passwordValue = this.value;
        const passwordError = document.getElementById('password-error');
        
        // Validar que la contraseña tenga al menos una mayúscula, una minúscula, un número y un carácter especial
        const hasUpperCase = /[A-Z]/.test(passwordValue);
        const hasLowerCase = /[a-z]/.test(passwordValue);
        const hasNumber = /[0-9]/.test(passwordValue);
        const hasSpecialChar = /[!@#$%^&*(),.?":{}|<>]/.test(passwordValue);
        
        if (passwordValue && (!hasUpperCase || !hasLowerCase || !hasNumber || !hasSpecialChar)) {
            passwordError.classList.remove('hidden');
        } else {
            passwordError.classList.add('hidden');
        }
    });
    
    // Validación de DNI (solo números y máximo 8 dígitos)
    document.getElementById('dni').addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 8) {
            this.value = this.value.slice(0, 8);
        }
    });
    
    // Validación de celular (solo números y máximo 9 dígitos)
    document.getElementById('celular').addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 9) {
            this.value = this.value.slice(0, 9);
        }
    });
    
    // Validación de DNI (debe tener 8 dígitos)
    document.getElementById('dni').addEventListener('blur', function() {
        const dniValue = this.value.trim();
        if (dniValue.length !== 8 || !/^\d{8}$/.test(dniValue)) {
            document.getElementById('dni-error').textContent = 'El DNI debe tener 8 dígitos numéricos.';
            document.getElementById('dni-error').classList.remove('hidden');
        }
    });
    
    // Validación de celular (debe tener 9 dígitos)
    document.getElementById('celular').addEventListener('blur', function() {
        const celularValue = this.value.trim();
        if (celularValue && (celularValue.length !== 9 || !/^\d{9}$/.test(celularValue))) {
            const errorElement = document.createElement('p');
            errorElement.id = 'celular-error';
            errorElement.className = 'mt-1 text-sm text-red-600';
            errorElement.textContent = 'El celular debe tener 9 dígitos numéricos.';
            
            // Verificar si ya existe el mensaje de error
            if (!document.getElementById('celular-error')) {
                this.parentNode.parentNode.appendChild(errorElement);
            }
        } else {
            const errorElement = document.getElementById('celular-error');
            if (errorElement) {
                errorElement.remove();
            }
        }
    });
    
    // Validación de correo electrónico (debe contener @)
    document.getElementById('email').addEventListener('blur', function() {
        const emailValue = this.value.trim();
        if (emailValue && !emailValue.includes('@')) {
            document.getElementById('email-error').textContent = 'Ingrese un correo electrónico válido con @.';
            document.getElementById('email-error').classList.remove('hidden');
        }
    });
    
    // Validación de correo electrónico único
    document.getElementById('email').addEventListener('blur', async function() {
        const emailValue = this.value.trim();
        if (emailValue) {
            try {
                const response = await fetch(`/analisis/check-email?email=${encodeURIComponent(emailValue)}`, {
                    headers: { 
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                
                if (data.exists) {
                    document.getElementById('email-error').classList.remove('hidden');
                } else {
                    document.getElementById('email-error').classList.add('hidden');
                }
            } catch (error) {
                console.error('Error al verificar correo electrónico:', error);
            }
        }
    });
    
    // Validación del formulario antes de enviar
    document.querySelector('form[action="{{ route('profesores.store') }}"]').addEventListener('submit', function(event) {
        // Validar DNI (8 dígitos)
        const dniValue = document.getElementById('dni').value.trim();
        if (dniValue.length !== 8 || !/^\d{8}$/.test(dniValue)) {
            event.preventDefault();
            document.getElementById('dni-error').textContent = 'El DNI debe tener 8 dígitos numéricos.';
            document.getElementById('dni-error').classList.remove('hidden');
            return;
        }
        
        // Validar celular (9 dígitos)
        const celularValue = document.getElementById('celular').value.trim();
        if (celularValue.length !== 9 || !/^\d{9}$/.test(celularValue)) {
            event.preventDefault();
            
            // Verificar si ya existe el mensaje de error
            let errorElement = document.getElementById('celular-error');
            if (!errorElement) {
                errorElement = document.createElement('p');
                errorElement.id = 'celular-error';
                errorElement.className = 'mt-1 text-sm text-red-600';
                document.getElementById('celular').parentNode.parentNode.appendChild(errorElement);
            }
            
            errorElement.textContent = 'El celular debe tener 9 dígitos numéricos.';
            return;
        }
        
        // Validar email (debe contener @)
        const emailValue = document.getElementById('email').value.trim();
        if (!emailValue.includes('@')) {
            event.preventDefault();
            document.getElementById('email-error').textContent = 'Ingrese un correo electrónico válido con @.';
            document.getElementById('email-error').classList.remove('hidden');
            return;
        }
        
        // Verificar si hay errores visibles
        const dniError = !document.getElementById('dni-error').classList.contains('hidden');
        const usuarioError = !document.getElementById('usuario-error').classList.contains('hidden');
        const passwordError = !document.getElementById('password-error').classList.contains('hidden');
        const emailError = !document.getElementById('email-error').classList.contains('hidden');
        
        if (dniError || usuarioError || passwordError || emailError) {
            event.preventDefault();
            alert('Por favor, corrija los errores en el formulario antes de continuar.');
        }
    });
    
    // Validación del formulario de edición antes de enviar
    document.addEventListener('DOMContentLoaded', function() {
        // Si existe el formulario de edición, agregar validación
        const editForm = document.getElementById('editProfesorForm');
        if (editForm) {
            editForm.addEventListener('submit', function(event) {
                // La validación ya está implementada en la función setFormAction
            });
        }
    });
    // Función para establecer la acción del formulario de edición y validar campos
    function setFormAction(form, event) {
        // Validar campos antes de enviar
        const dniValue = document.getElementById('edit_dni').value.trim();
        const celularValue = document.getElementById('edit_celular').value.trim();
        const emailValue = document.getElementById('edit_email').value.trim();
        
        // Validar DNI (8 dígitos)
        if (dniValue.length !== 8 || !/^\d{8}$/.test(dniValue)) {
            event.preventDefault();
            document.getElementById('edit_dni_error').classList.remove('hidden');
            return;
        } else {
            document.getElementById('edit_dni_error').classList.add('hidden');
        }
        
        // Validar celular (9 dígitos)
        if (celularValue.length !== 9 || !/^\d{9}$/.test(celularValue)) {
            event.preventDefault();
            document.getElementById('edit_celular_error').classList.remove('hidden');
            return;
        } else {
            document.getElementById('edit_celular_error').classList.add('hidden');
        }
        
        // Validar email (debe contener @)
        if (!emailValue.includes('@')) {
            event.preventDefault();
            document.getElementById('edit_email_error').classList.remove('hidden');
            return;
        } else {
            document.getElementById('edit_email_error').classList.add('hidden');
        }
        
        // Verificar si hay errores visibles
        const dniError = !document.getElementById('edit_dni_error').classList.contains('hidden');
        const usuarioError = !document.getElementById('edit_usuario_error').classList.contains('hidden');
        const emailError = !document.getElementById('edit_email_error').classList.contains('hidden');
        const celularError = !document.getElementById('edit_celular_error').classList.contains('hidden');
        
        if (dniError || usuarioError || emailError || celularError) {
            event.preventDefault();
            alert('Por favor, corrija los errores en el formulario antes de continuar.');
            return;
        }
        
        // Si pasa todas las validaciones, establecer la acción del formulario
        const profesorId = document.getElementById('edit_id').value;
        form.action = `/profesores/${profesorId}`;
    }
    
    // Validación del formulario de edición antes de enviar
    document.addEventListener('DOMContentLoaded', function() {
        // Si existe el formulario de edición, agregar validación
        const editForm = document.getElementById('editProfesorForm');
        if (editForm) {
            editForm.addEventListener('submit', function(event) {
                const dniValue = document.getElementById('edit_dni').value.trim();
                const celularValue = document.getElementById('edit_celular').value.trim();
                const emailValue = document.getElementById('edit_email').value.trim();
                
                // Validar DNI (8 dígitos)
                if (dniValue.length !== 8 || !/^\d{8}$/.test(dniValue)) {
                    event.preventDefault();
                    document.getElementById('edit_dni_error').classList.remove('hidden');
                    return;
                } else {
                    document.getElementById('edit_dni_error').classList.add('hidden');
                }
                
                // Validar celular (9 dígitos)
                if (celularValue.length !== 9 || !/^\d{9}$/.test(celularValue)) {
                    event.preventDefault();
                    document.getElementById('edit_celular_error').classList.remove('hidden');
                    return;
                } else {
                    document.getElementById('edit_celular_error').classList.add('hidden');
                }
                
                // Validar email (debe contener @)
                if (!emailValue.includes('@')) {
                    event.preventDefault();
                    document.getElementById('edit_email_error').classList.remove('hidden');
                    return;
                } else {
                    document.getElementById('edit_email_error').classList.add('hidden');
                }
                
                // Verificar si hay errores visibles
                const dniError = !document.getElementById('edit_dni_error').classList.contains('hidden');
                const usuarioError = !document.getElementById('edit_usuario_error').classList.contains('hidden');
                const emailError = !document.getElementById('edit_email_error').classList.contains('hidden');
                const celularError = !document.getElementById('edit_celular_error').classList.contains('hidden');
                
                if (dniError || usuarioError || emailError || celularError) {
                    event.preventDefault();
                    alert('Por favor, corrija los errores en el formulario antes de continuar.');
                }
            });
        }
    });
</script>

<!-- Modal para editar profesor -->
<div id="editProfesorModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-[450px] shadow-xl rounded-lg bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4 border-b pb-3">
                <h3 class="text-lg leading-6 font-medium text-gray-900 flex items-center">
                    <i class="fas fa-chalkboard-teacher text-blue-600 mr-2"></i>
                    Editar Profesor
                </h3>
                <button type="button" class="text-gray-400 hover:text-gray-500 transition-colors duration-200" onclick="toggleModal('editProfesorModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="editProfesorForm" class="mt-4" action="" method="POST" onsubmit="setFormAction(this, event)">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_id" name="id">
                
                <div class="mb-4">
                    <label for="edit_nombre_completo" class="block text-sm font-medium text-gray-700 text-left">Nombre Completo</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                        <input type="text" name="nombre_completo" id="edit_nombre_completo" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" required>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="mb-4">
                        <label for="edit_dni" class="block text-sm font-medium text-gray-700 text-left">DNI</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-id-card text-gray-400"></i>
                            </div>
                            <input type="text" name="dni" id="edit_dni" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" required maxlength="8" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        </div>
                        <p id="edit_dni_error" class="mt-1 text-sm text-red-600 hidden">El DNI debe tener 8 dígitos numéricos.</p>
                    </div>
                    
                    <div class="mb-4">
                        <label for="edit_celular" class="block text-sm font-medium text-gray-700 text-left">Celular</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-mobile-alt text-gray-400"></i>
                            </div>
                            <input type="text" name="celular" id="edit_celular" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" required maxlength="9" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        </div>
                        <p id="edit_celular_error" class="mt-1 text-sm text-red-600 hidden">El celular debe tener 9 dígitos numéricos.</p>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="edit_email" class="block text-sm font-medium text-gray-700 text-left">Correo Electrónico</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input type="email" name="email" id="edit_email" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" required>
                    </div>
                    <p id="edit_email_error" class="mt-1 text-sm text-red-600 hidden">Ingrese un correo electrónico válido con @.</p>
                </div>
                
                <div class="mb-4">
                    <label for="edit_institucion_educativa" class="block text-sm font-medium text-gray-700 text-left">Institución Educativa</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-school text-gray-400"></i>
                        </div>
                        <input type="text" name="institucion_educativa" id="edit_institucion_educativa" value="{{ $director->institucion_educativa }}" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900 bg-gray-100" readonly>
                        <div class="absolute inset-y-0 right-3 flex items-center">
                            <i class="fas fa-lock text-gray-400 text-sm"></i>
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Este campo está bloqueado con la institución educativa.</p>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="mb-4">
                        <label for="edit_usuario" class="block text-sm font-medium text-gray-700 text-left">Usuario</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user-circle text-gray-400"></i>
                            </div>
                            <input type="text" name="usuario" id="edit_usuario" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" required>
                        </div>
                        <p id="edit_usuario_error" class="mt-1 text-sm text-red-600 hidden">Este usuario ya ha sido registrado.</p>
                    </div>
                    
                    <div class="mb-4">
                        <label for="edit_password" class="block text-sm font-medium text-gray-700 text-left">Nueva Contraseña</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" name="password" id="edit_password" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900">
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Dejar en blanco para mantener la actual.</p>
                    </div>
                </div>
                
                <!-- El director solo puede editar profesores -->
                <input type="hidden" name="role_id" value="3"> <!-- ID 3 = profesor -->
                
                <div class="flex justify-between mt-6">
                    <button type="button" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2 px-4 rounded-md transition duration-300 ease-in-out flex items-center" onclick="toggleModal('editProfesorModal')">
                        <i class="fas fa-times mr-2"></i> Cancelar
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-300 ease-in-out flex items-center shadow-md">
                        <i class="fas fa-save mr-2"></i> Actualizar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection