<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:bg-gray-900 dark:border-gray-700">

            <h2 class="uppercase text-xl font-bold text-gray-800 dark:text-white">
                Actualizar acomulados {{$tipo==0?'directos':'indirectos'}}
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Selecciona el mes que deseas procesar.
            </p>

            @if(session('success'))
                <div class="mt-4 rounded-lg bg-green-100 p-3 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <form id="form-calcular" action="{{ route('actualizar.acomulados',$tipo) }}" method="POST" class="mt-6">

                @csrf

                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Mes
                </label>

                <select name="mes"
                        required
                        class="w-full rounded-lg border-gray-300 dark:bg-gray-800 dark:border-gray-700 dark:text-white">

                    <option value="">Selecciona un mes</option>

                    @foreach([
                        1 => 'Enero',
                        2 => 'Febrero',
                        3 => 'Marzo',
                        4 => 'Abril',
                        5 => 'Mayo',
                        6 => 'Junio',
                        7 => 'Julio',
                        8 => 'Agosto',
                        9 => 'Septiembre',
                        10 => 'Octubre',
                        11 => 'Noviembre',
                        12 => 'Diciembre'
                    ] as $numero => $nombre)

                        <option value="{{ $numero }}" {{ old('mes') == $numero ? 'selected' : '' }}>
                            {{ $nombre }}
                        </option>

                    @endforeach

                </select>

                @error('mes')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror

                <button type="submit"
                        class="mt-5 w-full rounded-lg bg-blue-600 px-4 py-3 font-semibold text-white hover:bg-blue-700">
                        Calcular
                </button>

            </form>

        </div>
    </div>

    <script>
    document.getElementById('form-calcular').addEventListener('submit', function(e) {
        e.preventDefault(); // Detiene el envío automático
        const formulario = this;

        Swal.fire({
            title: '¿Confirmar cálculo?',
            text: 'Se procesarán los datos ingresados.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2563eb', // Equivalente a bg-blue-600
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Sí, calcular',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                formulario.submit(); // Envía el formulario si el usuario acepta
            }
        });
    });
</script>
</x-app-layout>
