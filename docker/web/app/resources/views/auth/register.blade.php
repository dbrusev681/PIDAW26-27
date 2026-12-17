<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="flex items-center justify-end mt-4 gap-3">
            <!-- Nombre -->
            <div>
                <x-input-label for="nombre" :value="__('Nombre')" />
                <x-text-input id="nombre" class="block mt-1 w-full" type="text" name="nombre" :value="old('nombre')" placeholder="John" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
            </div>

            <!-- Apellidos -->
            <div>
                <x-input-label for="apellidos" :value="__('Apellidos')" />
                <x-text-input id="apellidos" class="block mt-1 w-full" type="text" name="apellidos" :value="old('apellidos')" placeholder="Doe" autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('apellidos')" class="mt-2" />
            </div>
        </div>

        <!-- DNI -->
        <div class="mt-4">
            <x-input-label for="dni" :value="__('DNI / NIE')" />
            <x-text-input id="dni" class="block mt-1 w-full" type="text" name="dni" :value="old('dni')" required minlength="9" maxlength="9" placeholder="12345678A / A1234567B" autofocus autocomplete="off" />
            <x-input-error :messages="$errors->get('dni')" class="mt-2" />
        </div>

        <!-- Nombre -->
        <div class="mt-4">
            <x-input-label for="correo" :value="__('Correo electrónico')" />
            <x-text-input id="correo" class="block mt-1 w-full" type="email" name="correo" :value="old('correo')" placeholder="johndoe@mail.org" required autocomplete="email" />
            <x-input-error :messages="$errors->get('correo')" class="mt-2" />
        </div>

        <!-- Contraseña -->
        <div class="mt-4">
            <x-input-label for="contrasena" :value="__('Contraseña')" />

            <x-text-input id="contrasena" class="block mt-1 w-full"
                type="password"
                name="contrasena"
                required autocomplete="new-password"
                placeholder="********" />

            <x-input-error :messages="$errors->get('contrasena')" class="mt-2" />
        </div>

        <!-- Confirmar contraseña -->
        <div class="mt-4">
            <x-input-label for="contrasena_confirmation" :value="__('Confirmar contraseña')" />

            <x-text-input id="contrasena_confirmation" class="block mt-1 w-full"
                type="password"
                name="contrasena_confirmation" required autocomplete="new-password"
                placeholder="********" />

            <x-input-error :messages="$errors->get('contrasena_confirmation')" class="mt-2" />
        </div>
        
        {{-- Selector de rol --}}
        <x-select
            id="rol"
            name="rol"
            label="Rol"
            :options="[
                'USUARIO' => 'Usuario',
                'GESTOR' => 'Gestor',
                'ADMINISTRADOR' => 'Administrador',
            ]"
            :selected="$registro->rol ?? 'USUARIO'"
        />

        {{-- Selector de taller --}}
        <div id="contenedor-taller" class="mt-4 hidden">
            <x-select-taller
                name="id_taller"
                label="Seleccionar taller"
                {{-- :selected="$usuario->id_taller" --}}
            />
        </div>

        {{-- Botones de inicio de sesión y registro --}}
        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-150 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('¿Ya estás registrado?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Registrarse') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const rol = document.getElementById('rol');
        const contenedor = document.getElementById('contenedor-taller');

        function actualizarTaller() {
            if (rol.value === 'GESTOR') {
                contenedor.classList.remove('hidden');
            } else {
                contenedor.classList.add('hidden');

                // Limpiar el UUID si deja de ser gestor
                document.getElementById('id_taller').value = '';

                document.getElementById('buscar_id_taller').value = '';

                document.getElementById('seleccion_id_taller')
                    .classList.add('hidden');
            }
        }

        rol.addEventListener('change', actualizarTaller);

        actualizarTaller();
    });
</script>