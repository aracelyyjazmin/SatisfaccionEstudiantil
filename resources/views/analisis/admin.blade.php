@extends('layouts.app')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="pt-32 pb-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Panel de Administración</h1>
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
                            <i class="fas fa-users text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h2 class="text-lg font-semibold">Total Usuarios</h2>
                            <p class="text-3xl font-bold">{{ count($usuarios) }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-green-500 text-white rounded-lg p-6 shadow-md">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-600 rounded-full">
                            <i class="fas fa-user-tie text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h2 class="text-lg font-semibold">Directores</h2>
                            <p class="text-3xl font-bold">{{ $usuarios->where('role_id', 2)->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-purple-500 text-white rounded-lg p-6 shadow-md">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-600 rounded-full">
                            <i class="fas fa-chalkboard-teacher text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h2 class="text-lg font-semibold">Profesores</h2>
                            <p class="text-3xl font-bold">{{ $usuarios->where('role_id', 3)->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-semibold text-gray-800">Gestión de Usuarios</h2>
                    <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition-colors duration-300" onclick="toggleModal('createUserModal')">
                        <i class="fas fa-plus mr-2"></i> Nuevo Usuario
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
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Rol</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Institución</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($usuarios as $usuario)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="text-sm font-medium text-gray-900">{{ $usuario->nombre_completo }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="text-sm text-gray-500">{{ $usuario->dni }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="text-sm text-gray-500">{{ $usuario->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if($usuario->role->nombre == 'administrador') bg-red-100 text-red-800 
                                            @elseif($usuario->role->nombre == 'director') bg-blue-100 text-blue-800 
                                            @else bg-green-100 text-green-800 @endif">
                                            {{ ucfirst($usuario->role->nombre) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                        {{ $usuario->institucion_educativa ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        @if($usuario->role->nombre != 'administrador')
                                            <button class="text-blue-600 hover:text-blue-900 mr-3" onclick="editUser({{ $usuario->id }})">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="text-red-600 hover:text-red-900" onclick="deleteUser({{ $usuario->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @else
                                            <span class="text-gray-400">No disponible</span>
                                        @endif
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

<!-- Modal para crear usuario -->
<div id="createUserModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-[450px] shadow-xl rounded-lg bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4 border-b pb-3">
                <h3 class="text-lg leading-6 font-medium text-gray-900 flex items-center">
                    <i class="fas fa-user-plus text-blue-600 mr-2"></i>
                    <span id="modalTitle">Crear Nuevo Usuario</span>
                </h3>
                <button type="button" class="text-gray-400 hover:text-gray-500 transition-colors duration-200" onclick="toggleModal('createUserModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form class="mt-4" action="{{ route('users.store') }}" method="POST">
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
                            <input type="text" name="dni" id="dni" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" required>
                        </div>
                        <p id="dni-error" class="mt-1 text-sm text-red-600 hidden">Este DNI ya ha sido registrado.</p>
                    </div>
                    
                    <div class="mb-4">
                        <label for="celular" class="block text-sm font-medium text-gray-700 text-left">Celular</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-mobile-alt text-gray-400"></i>
                            </div>
                            <input type="text" name="celular" id="celular" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" required>
                        </div>
                        <p id="celular-error" class="mt-1 text-sm text-red-600 hidden">El celular debe tener exactamente 9 dígitos.</p>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 text-left">Correo Electrónico</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input type="email" name="email" id="email" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="institucion_educativa" class="block text-sm font-medium text-gray-700 text-left">Institución Educativa</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-school text-gray-400"></i>
                        </div>
                        <input type="text" name="institucion_educativa" id="institucion_educativa" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900">
                    </div>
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
                
                <!-- Selector de rol para el administrador -->
                <div class="mb-4">
                    <label for="role_id" class="block text-sm font-medium text-gray-700 text-left">Rol</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user-tag text-gray-400"></i>
                        </div>
                        <select name="role_id" id="role_id" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" onchange="updateModalTitle()" required>
                            <option value="1">Administrador</option>
                            <option value="2" selected>Director</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex justify-between mt-6">
                    <button type="button" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2 px-4 rounded-md transition duration-300 ease-in-out flex items-center" onclick="toggleModal('createUserModal')">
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
        if (modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
            // Si estamos abriendo el modal de creación de usuario, actualizar el título
            if (modalId === 'createUserModal') {
                updateModalTitle();
                
                // Limpiar mensajes de error al abrir el modal
                document.getElementById('dni-error').classList.add('hidden');
                document.getElementById('usuario-error').classList.add('hidden');
                document.getElementById('password-error').classList.add('hidden');
                document.getElementById('celular-error').classList.add('hidden');
                
                // Limpiar campos del formulario
                document.querySelector('form').reset();
                
                // Verificar el estado del campo institución según el rol seleccionado
                updateInstitucionField();
            }
        } else {
            modal.classList.add('hidden');
            
            // Si estamos cerrando el modal de creación de usuario, restaurar el formulario a su estado original
            if (modalId === 'createUserModal') {
                // Restaurar la acción del formulario para crear un nuevo usuario
                const form = document.querySelector('form');
                form.action = "{{ route('users.store') }}";
                form.method = 'POST';
                
                // Eliminar el campo _method si existe
                const methodField = document.querySelector('input[name="_method"]');
                if (methodField) {
                    methodField.remove();
                }
                
                // Restaurar el atributo required para el campo de contraseña
                document.getElementById('password').setAttribute('required', '');
                
                // Restaurar el texto del botón de guardar
                const saveButton = form.querySelector('button[type="submit"]');
                saveButton.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar';
            }
        }
    }
    
    function updateModalTitle() {
        const roleSelect = document.getElementById('role_id');
        const modalTitle = document.getElementById('modalTitle');
        
        if (roleSelect && modalTitle) {
            const selectedRole = roleSelect.options[roleSelect.selectedIndex].text;
            modalTitle.textContent = 'Crear Nuevo ' + selectedRole;
        }
    }
    
    function updateInstitucionField() {
        const roleSelect = document.getElementById('role_id');
        const institucionField = document.getElementById('institucion_educativa');
        
        if (roleSelect && institucionField) {
            // Si el rol es administrador (ID 1), bloquear y limpiar el campo institución
            if (roleSelect.value === '1') {
                institucionField.value = '';
                institucionField.disabled = true;
                institucionField.placeholder = 'No aplica para administradores';
            } else {
                institucionField.disabled = false;
                institucionField.placeholder = '';
            }
        }
    }
    
    function editUser(userId) {
        // Obtener los datos del usuario para editar
        fetch(`/analisis/get-user/${userId}`)
            .then(response => response.json())
            .then(data => {
                // Llenar el formulario con los datos del usuario
                document.getElementById('edit_nombre_completo').value = data.nombre_completo;
                document.getElementById('edit_dni').value = data.dni;
                document.getElementById('edit_celular').value = data.celular;
                document.getElementById('edit_email').value = data.email;
                document.getElementById('edit_institucion_educativa').value = data.institucion_educativa || '';
                document.getElementById('edit_usuario').value = data.usuario;
                document.getElementById('edit_role_id').value = data.role_id;
                
                // Limpiar el campo de contraseña ya que no es obligatorio al editar
                document.getElementById('edit_password').value = '';
                document.getElementById('edit_password').removeAttribute('required');
                
                // Actualizar el campo de institución según el rol
                updateEditInstitucionField();
                
                // Cambiar la acción del formulario para actualizar
                const form = document.getElementById('editUserForm');
                form.action = `/users/${userId}`;
                
                // Cambiar el título del modal según el rol
                const roleId = document.getElementById('edit_role_id').value;
                if (roleId === '2') {
                    document.getElementById('editModalTitle').textContent = 'Actualizar Director';
                } else {
                    document.getElementById('editModalTitle').textContent = 'Editar Usuario';
                }
                
                // Mostrar el modal
                toggleModal('editUserModal');
            })
            .catch(error => {
                console.error('Error al obtener datos del usuario:', error);
                alert('Error al cargar los datos del usuario. Por favor, inténtelo de nuevo.');
            });
    }
    
    function updateEditInstitucionField() {
        const roleSelect = document.getElementById('edit_role_id');
        const institucionField = document.getElementById('edit_institucion_educativa');
        
        if (roleSelect && institucionField) {
            // Si el rol es administrador (ID 1), bloquear y limpiar el campo institución
            if (roleSelect.value === '1') {
                institucionField.value = '';
                institucionField.disabled = true;
                institucionField.placeholder = 'No aplica para administradores';
            } else {
                institucionField.disabled = false;
                institucionField.placeholder = '';
            }
        }
    }
    
    function deleteUser(userId) {
        if (confirm('¿Está seguro de que desea eliminar este usuario? Esta acción no se puede deshacer.')) {
            // Crear un formulario dinámicamente para enviar la solicitud DELETE
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/users/${userId}`;
            form.style.display = 'none';
            
            // Agregar el token CSRF
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            form.appendChild(csrfToken);
            
            // Agregar el método DELETE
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
                const response = await fetch(`/analisis/check-dni?dni=${dniValue}`);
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
                const response = await fetch(`/analisis/check-usuario?usuario=${usuarioValue}`);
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
    
    // Validación de DNI (solo números y exactamente 8 dígitos)
    document.getElementById('dni').addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 8) {
            this.value = this.value.slice(0, 8);
        }
    });
    
    // Validación adicional para DNI al enviar el formulario
    document.getElementById('dni').addEventListener('blur', function() {
        if (this.value.length > 0 && this.value.length !== 8) {
            document.getElementById('dni-error').textContent = 'El DNI debe tener exactamente 8 dígitos.';
            document.getElementById('dni-error').classList.remove('hidden');
        } else if (document.getElementById('dni-error').textContent === 'El DNI debe tener exactamente 8 dígitos.') {
            document.getElementById('dni-error').classList.add('hidden');
        }
    });
    
    // Validación de celular (solo números y exactamente 9 dígitos)
    document.getElementById('celular').addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 9) {
            this.value = this.value.slice(0, 9);
        }
    });
    
    // Validación adicional para celular al enviar el formulario
    document.getElementById('celular').addEventListener('blur', function() {
        if (this.value.length !== 9) {
            document.getElementById('celular-error').classList.remove('hidden');
        } else {
            document.getElementById('celular-error').classList.add('hidden');
        }
    });
    
    // Actualizar campo de institución cuando cambia el rol
    document.getElementById('role_id').addEventListener('change', function() {
        updateInstitucionField();
        updateModalTitle();
    });
    
    // Validación del formulario antes de enviar
    document.querySelector('form').addEventListener('submit', function(event) {
        const dniError = !document.getElementById('dni-error').classList.contains('hidden');
        const usuarioError = !document.getElementById('usuario-error').classList.contains('hidden');
        const passwordError = !document.getElementById('password-error').classList.contains('hidden');
        const celularError = document.getElementById('celular-error') && !document.getElementById('celular-error').classList.contains('hidden');
        
        // Validar que el DNI tenga exactamente 8 dígitos
        const dniField = document.getElementById('dni');
        if (dniField.value.length !== 8) {
            document.getElementById('dni-error').textContent = 'El DNI debe tener exactamente 8 dígitos.';
            document.getElementById('dni-error').classList.remove('hidden');
            event.preventDefault();
            return;
        }
        
        // Validar que el celular tenga exactamente 9 dígitos
        const celularField = document.getElementById('celular');
        if (celularField.value.length !== 9) {
            document.getElementById('celular-error').classList.remove('hidden');
            event.preventDefault();
            return;
        }
        
        if (dniError || usuarioError || passwordError || celularError) {
            event.preventDefault();
            alert('Por favor, corrija los errores en el formulario antes de continuar.');
        }
    });
    // Actualizar campo de institución cuando cambia el rol en el modal de edición
    document.getElementById('edit_role_id')?.addEventListener('change', function() {
        updateEditInstitucionField();
    });
    
    // Validación de DNI único para el formulario de edición
    document.getElementById('edit_dni')?.addEventListener('blur', async function() {
        const dniValue = this.value.trim();
        if (dniValue) {
            try {
                const response = await fetch(`/analisis/check-dni?dni=${dniValue}`);
                const data = await response.json();
                
                if (data.exists) {
                    document.getElementById('edit-dni-error').classList.remove('hidden');
                } else {
                    document.getElementById('edit-dni-error').classList.add('hidden');
                }
            } catch (error) {
                console.error('Error al verificar DNI:', error);
            }
        }
    });
    
    // Validación de usuario único para el formulario de edición
    document.getElementById('edit_usuario')?.addEventListener('blur', async function() {
        const usuarioValue = this.value.trim();
        if (usuarioValue) {
            try {
                const response = await fetch(`/analisis/check-usuario?usuario=${usuarioValue}`);
                const data = await response.json();
                
                if (data.exists) {
                    document.getElementById('edit-usuario-error').classList.remove('hidden');
                } else {
                    document.getElementById('edit-usuario-error').classList.add('hidden');
                }
            } catch (error) {
                console.error('Error al verificar usuario:', error);
            }
        }
    });
    
    // Validación de complejidad de contraseña para el formulario de edición
    document.getElementById('edit_password')?.addEventListener('input', function() {
        const passwordValue = this.value;
        const passwordError = document.getElementById('edit-password-error');
        
        if (passwordValue) {
            // Validar que la contraseña tenga al menos una mayúscula, una minúscula, un número y un carácter especial
            const hasUpperCase = /[A-Z]/.test(passwordValue);
            const hasLowerCase = /[a-z]/.test(passwordValue);
            const hasNumber = /[0-9]/.test(passwordValue);
            const hasSpecialChar = /[!@#$%^&*(),.?":{}|<>]/.test(passwordValue);
            
            if (!hasUpperCase || !hasLowerCase || !hasNumber || !hasSpecialChar) {
                passwordError.classList.remove('hidden');
            } else {
                passwordError.classList.add('hidden');
            }
        } else {
            passwordError.classList.add('hidden');
        }
    });
    
    // Validación de DNI para el formulario de edición
    document.getElementById('edit_dni')?.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 8) {
            this.value = this.value.slice(0, 8);
        }
    });
    
    // Validación adicional para DNI al enviar el formulario de edición
    document.getElementById('edit_dni')?.addEventListener('blur', function() {
        if (this.value.length > 0 && this.value.length !== 8) {
            document.getElementById('edit-dni-error').textContent = 'El DNI debe tener exactamente 8 dígitos.';
            document.getElementById('edit-dni-error').classList.remove('hidden');
        } else if (document.getElementById('edit-dni-error').textContent === 'El DNI debe tener exactamente 8 dígitos.') {
            document.getElementById('edit-dni-error').classList.add('hidden');
        }
    });
    
    // Validación de celular para el formulario de edición
    document.getElementById('edit_celular')?.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 9) {
            this.value = this.value.slice(0, 9);
        }
    });
    
    // Validación adicional para celular al enviar el formulario de edición
    document.getElementById('edit_celular')?.addEventListener('blur', function() {
        if (this.value.length !== 9) {
            document.getElementById('edit-celular-error').classList.remove('hidden');
        } else {
            document.getElementById('edit-celular-error').classList.add('hidden');
        }
    });
    
    // Validación del formulario de edición antes de enviar
    document.getElementById('editUserForm')?.addEventListener('submit', function(event) {
        const dniError = !document.getElementById('edit-dni-error').classList.contains('hidden');
        const usuarioError = !document.getElementById('edit-usuario-error').classList.contains('hidden');
        const passwordError = !document.getElementById('edit-password-error').classList.contains('hidden');
        const celularError = !document.getElementById('edit-celular-error').classList.contains('hidden');
        
        // Validar que el DNI tenga exactamente 8 dígitos
        const dniField = document.getElementById('edit_dni');
        if (dniField.value.length !== 8) {
            document.getElementById('edit-dni-error').textContent = 'El DNI debe tener exactamente 8 dígitos.';
            document.getElementById('edit-dni-error').classList.remove('hidden');
            event.preventDefault();
            return;
        }
        
        // Validar que el celular tenga exactamente 9 dígitos
        const celularField = document.getElementById('edit_celular');
        if (celularField.value.length !== 9) {
            document.getElementById('edit-celular-error').classList.remove('hidden');
            event.preventDefault();
            return;
        }
        
        if (dniError || usuarioError || passwordError || celularError) {
            event.preventDefault();
            alert('Por favor, corrija los errores en el formulario antes de continuar.');
        }
    });
</script>

<!-- Modal para editar usuario -->
<div id="editUserModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-[450px] shadow-xl rounded-lg bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4 border-b pb-3">
                <h3 class="text-lg leading-6 font-medium text-gray-900 flex items-center">
                    <i class="fas fa-user-edit text-blue-600 mr-2"></i>
                    <span id="editModalTitle">Editar Usuario</span>
                </h3>
                <button type="button" class="text-gray-400 hover:text-gray-500 transition-colors duration-200" onclick="toggleModal('editUserModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="editUserForm" class="mt-4" action="" method="POST">
                @csrf
                @method('PUT')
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
                            <input type="text" name="dni" id="edit_dni" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" required>
                        </div>
                        <p id="edit-dni-error" class="mt-1 text-sm text-red-600 hidden">Este DNI ya ha sido registrado.</p>
                    </div>
                    
                    <div class="mb-4">
                        <label for="edit_celular" class="block text-sm font-medium text-gray-700 text-left">Celular</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-mobile-alt text-gray-400"></i>
                            </div>
                            <input type="text" name="celular" id="edit_celular" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" required>
                        </div>
                        <p id="edit-celular-error" class="mt-1 text-sm text-red-600 hidden">El celular debe tener exactamente 9 dígitos.</p>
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
                </div>
                
                <div class="mb-4">
                    <label for="edit_institucion_educativa" class="block text-sm font-medium text-gray-700 text-left">Institución Educativa</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-school text-gray-400"></i>
                        </div>
                        <input type="text" name="institucion_educativa" id="edit_institucion_educativa" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900">
                    </div>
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
                        <p id="edit-usuario-error" class="mt-1 text-sm text-red-600 hidden">Este usuario ya ha sido registrado.</p>
                    </div>
                    
                    <div class="mb-4">
                        <label for="edit_password" class="block text-sm font-medium text-gray-700 text-left">Contraseña</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" name="password" id="edit_password" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900">
                        </div>
                        <p id="edit-password-error" class="mt-1 text-sm text-red-600 hidden">La contraseña debe contener al menos una mayúscula, una minúscula, un número y un carácter especial.</p>
                    </div>
                </div>
                
                <!-- Selector de rol para el administrador -->
                <div class="mb-4">
                    <label for="edit_role_id" class="block text-sm font-medium text-gray-700 text-left">Rol</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user-tag text-gray-400"></i>
                        </div>
                        <select name="role_id" id="edit_role_id" class="pl-10 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md text-gray-900" required>
                            <option value="1">Administrador</option>
                            <option value="2">Director</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex justify-between mt-6">
                    <button type="button" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2 px-4 rounded-md transition duration-300 ease-in-out flex items-center" onclick="toggleModal('editUserModal')">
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