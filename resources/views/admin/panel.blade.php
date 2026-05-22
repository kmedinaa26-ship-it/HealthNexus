<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Super Administración</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 20px; margin: 0; }
        .container { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 2fr 1fr; gap: 20px; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        
        /* Tabla */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #2c3e50; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; color: #333; }
        
        /* Botones */
        .btn-sm { padding: 5px 10px; font-size: 12px; border-radius: 4px; color: white; text-decoration: none; border: none; cursor: pointer; display: inline-block; margin-right: 5px; }
        .btn-edit { background: #f39c12; } /* Naranja */
        .btn-delete { background: #c0392b; } /* Rojo */
        
        /* Formulario */
        input, select { width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-create { background: #27ae60; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-weight: bold; }
        
        /* Alertas */
        .alert { padding: 10px; background: #d4edda; color: #155724; margin-bottom: 15px; border-radius: 5px; border-left: 5px solid #28a745; }
        
        /* Tarjeta Auditoría */
        .auditoria-card { background: #3498db; color: white; padding: 20px; border-radius: 10px; text-decoration: none; display: block; position: relative; overflow: hidden; }
        .auditoria-title { font-size: 18px; font-weight: bold; margin-bottom: 5px; }
        .auditoria-subtitle { font-size: 14px; opacity: 0.9; }
    </style>
</head>
<body>

<div class="container">
    <!-- IZQUIERDA: TABLA DE USUARIOS -->
    <div class="card">
        <h2>Panel de Super Administración</h2>
        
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
                    <th>Acciones</th> <!-- NUEVA COLUMNA -->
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
                        <!-- BOTONES DE ACCIÓN -->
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
    </div>

    <!-- DERECHA: FORMULARIO Y AUDITORÍA -->
    <div style="display: flex; flex-direction: column; gap: 20px;">
        
        <!-- Formulario de Alta -->
        <div class="card">
            <h3>Agregar Personal</h3>
            <form action="/admin/create-user" method="POST">
                @csrf
                <label>Nombre Completo</label>
                <input type="text" name="name" placeholder="Ej: Dr. Eseno" required>
                
                <label>Correo Electrónico</label>
                <input type="email" name="email" placeholder="usuario@hospital.com" required>
                
                <label>Contraseña Temporal</label>
                <input type="password" name="password" placeholder="Mínimo 6 caracteres" minlength="6" required>

                <label>Rol Asignado</label>
                <select name="role_id" required>
                    <option value="" disabled selected>Seleccionar Rol</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }} - {{ $role->description }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn-create">Registrar Personal</button>
            </form>
        </div>

        <!-- Tarjeta Auditoría -->
        <a href="/auditoria" class="auditoria-card">
            <div>
                <div class="auditoria-title">Auditoría Inmutable</div>
                <div class="auditoria-subtitle">Registro de logs en MongoDB.</div>
            </div>
        </a>
    </div>

</div>

</body>
</html>
