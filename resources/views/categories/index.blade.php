<div class="container py-4">
    <h4 class="mb-3">Gestión de Categorías</h4>

    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <form wire:submit.prevent="{{ $updateMode ? 'update' : 'store' }}" class="mb-4">
        <div class="row g-2">
            <div class="col-md-3">
                <input type="text" class="form-control" placeholder="Nombre" wire:model="name">
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control" placeholder="Slug" wire:model="slug">
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control" placeholder="Descripción" wire:model="description">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">
                    {{ $updateMode ? 'Actualizar' : 'Crear' }}
                </button>
            </div>
        </div>
    </form>

    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Slug</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $cat)
                <tr>
                    <td>{{ $cat->id }}</td>
                    <td>{{ $cat->name }}</td>
                    <td>{{ $cat->slug }}</td>
                    <td>
                        <button wire:click="edit({{ $cat->id }})" class="btn btn-sm btn-warning">Editar</button>
                        <button wire:click="delete({{ $cat->id }})" class="btn btn-sm btn-danger">Eliminar</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
