<!DOCTYPE html>
<html lang="es">
<head>
    <title>Panel de Administración</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #ecf0f1; color: #333; }
        
        .btn-sm { padding: 5px 10px; font-size: 12px; text-decoration: none; color: white; border-radius: 4px; display: inline-block; border: none; cursor: pointer; }
        .btn-edit { background: #f39c12; }
        .btn-delete { background: #e74c3c; }
        .btn-create { background: #27ae60; padding: 10px 20px; border: none; color: white; border-radius: 4px; cursor: pointer; }
        
        input, select { padding: 8px; margin-right: 5px; border: 1px solid #ccc; border-radius: 4px; }
        
        .alert { padding: 10px; background: #d4edda; color: #155724; margin-bottom: 15px; border-radius: 4px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Panel de Administración</h1>
    
    <a href="/admin/create-user" style="text-decoration: none; color: #2c3e50; margin-bottom: 20px; display: inline-block;">&larr; Volver</a>

    <h2>Personal Registrado ({{ count($users) }})</h2>
    
    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Roles</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td><strong>{{ $user->name }}</strong></td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role ? $user->role->name : 'Sin rol' }}</td>
                <td>
                    <a href="{{ route('admin.user.edit', $user->id) }}" class="btn-sm btn-edit">Editar</a>
                    
                    <form action="{{ route('admin.user.delete', $user->id) }}" method="POST" style="display: inline-block;">
                        @csrf
                        <button type="submit" class="btn-sm btn-delete" onclick="return confirm('¿Estás seguro de eliminar a este usuario?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <hr style="margin-top: 30px;">

    <!-- FORMULARIO SECRETO PARA CREAR USUARIOS -->
    <h3>Dar de Alta Nuevo Personal</h3>
    <form method="POST" action="{{ route('admin.store.user') }}">
        @csrf
        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end;">
            <div>
                <input type="text" name="name" placeholder="Nombre del Doctor/Personal" required>
            </div>
            <div>
                <input type="email" name="email" placeholder="Correo del hospital" required>
            </div>
            <div>
                <input type="password" name="password" placeholder="Contraseña temporal" required>
            </div>
            <div>
                <select name="role_id" required>
                    <option value="">-- Seleccionar Rol --</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-create">Crear Usuario</button>
        </div>
    </form>
</div>

</body>
</html>
