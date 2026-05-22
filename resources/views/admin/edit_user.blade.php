<!DOCTYPE html>
<html lang="es">
<head>
    <title>Editar Usuario</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; padding: 20px; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 500px; margin: 0 auto; }
        h2 { margin-top: 0; color: #2c3e50; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; color: white; }
        .btn-save { background: #27ae60; }
        .btn-back { background: #7f8c8d; display: inline-block; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Editar Usuario: {{ $user->name }}</h2>
        
        <form method="POST" action="{{ route('admin.user.update', $user->id) }}">
            @method('PUT')
            @csrf
            
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="name" value="{{ $user->name }}" required>
            </div>
            
            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" name="email" value="{{ $user->email }}" required>
            </div>
            
            <div class="form-group">
                <label>Rol</label>
                <select name="role_id" required>
                    <option value="">-- Seleccionar Rol --</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" {{ $role->id == $user->role_id ? 'selected' : '' }}>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-save">Guardar Cambios</button>
        </form>
        
        <a href="{{ route('admin.panel') }}" class="btn btn-back">Volver</a>
    </div>
</body>
</html>
