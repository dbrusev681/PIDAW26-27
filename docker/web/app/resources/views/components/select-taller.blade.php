@props([
    'name' => 'id_taller',
    'label' => 'Seleccionar taller',
    'selected' => null,
])

<div>
    @if($label)
        <label for="buscar_{{ $name }}"
               class="block text-sm font-medium text-gray-700">
            {{ $label }}
        </label>
    @endif

    {{-- Buscador --}}
    <input
        type="text"
        id="buscar_{{ $name }}"
        placeholder="Buscar taller por nombre..."
        autocomplete="off"
        value=""
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
               focus:border-indigo-500 focus:ring-indigo-500"
    >

    {{-- UUID seleccionado --}}
    <input
        type="hidden"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ $selected }}"
    >

    {{-- Resultados --}}
    <div
        id="resultados_{{ $name }}"
        class="mt-1 border border-gray-300 rounded-md shadow-sm
               hidden bg-white max-h-48 overflow-y-auto"
    ></div>

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<script>
    (function () {
        const nombre = document.getElementById('buscar_{{ $name }}');
        const id = document.getElementById('{{ $name }}');
        const resultados = document.getElementById('resultados_{{ $name }}');

        let peticion = null;

        nombre.addEventListener('input', async function () {
            const texto = this.value.trim();

            // Invalidar selección anterior
            id.value = '';

            if (peticion) {
                peticion.abort();
                peticion = null;
            }

            if (texto.length < 2) {
                resultados.innerHTML = '';
                resultados.classList.add('hidden');
                return;
            }

            peticion = new AbortController();

            try {
                const url = new URL(
                    '{{ route("talleres.buscar") }}',
                    window.location.origin
                );

                url.searchParams.set('nombre', texto);

                const response = await fetch(url, {
                    signal: peticion.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Error HTTP: ' + response.status);
                }

                const talleres = await response.json();

                resultados.innerHTML = '';

                if (!Array.isArray(talleres) || talleres.length === 0) {
                    const mensaje = document.createElement('p');

                    mensaje.className = 'p-3 text-sm text-gray-500';
                    mensaje.textContent = 'No se encontraron talleres.';

                    resultados.appendChild(mensaje);
                } else {
                    talleres.forEach(taller => {
                        const opcion = document.createElement('button');

                        opcion.type = 'button';
                        opcion.className =
                            'block w-full text-left px-3 py-2 text-sm hover:bg-gray-100';
                        opcion.textContent = taller.nombre;
                        opcion.addEventListener('click', function () {
                            nombre.value = taller.nombre;
                            id.value = taller.id;

                            resultados.classList.add('hidden');
                        });

                        resultados.appendChild(opcion);
                    });

                }
                resultados.classList.remove('hidden');

            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error('Error buscando talleres:', error);
                }

            } finally {
                peticion = null;
            }

        });

        document.addEventListener('click', function (event) {
            if (
                !event.target.closest('#buscar_{{ $name }}') &&
                !resultados.contains(event.target)
            ) {
                resultados.classList.add('hidden');
            }
        });
    })();
</script>