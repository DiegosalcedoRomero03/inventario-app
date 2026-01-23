<x-app-layout>
    <x-slot name="header">
        <h1>
            {{ __('Marcas')}}
        </h1>
    </x-slot>
    <div class="mb-6">
        <x-primary-button>
            <a href="{{ route('brands.create') }}">Crear Marca</a>
        </x-primary-button>
    </div>
    <div>
        <div>
            <table id="brands-table" class="display text-black dark:text-white">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Usuario actualización</th>
                        <th>Fecha de creación</th>
                        <th>Fecha de actualización</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Cuerpo del datatable --}}
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                new DataTable("#brands-table", {
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('brands.getJsonToIndex')}}",
                    columns: [
                        {
                            data: 'id',
                            render: function(data) {
                                return `<a href="{{ url('brands')}}/${data}/edit">${data}</a>`;
                            },
                            orderable: true,
                            searchable: true
                        },
                        { data: 'name' },
                        { data: 'updated_by' },
                        { data: 'created_at' },
                        { data: 'updated_at' }
                    ]
                });
            });
        </script>
    @endpush
</x-app-layout>