<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Panel Huellitas - Usuarios</title>

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet" />
</head>
<body>

  <!-- Burbujas -->
  <div class="bg-shapes">
    <div class="shape"></div><div class="shape"></div><div class="shape"></div>
    <div class="shape"></div><div class="shape"></div><div class="shape"></div>
  </div>

  <!-- SIDEBAR -->
  <aside class="dashboard-sidebar">
    <div class="brand">
      <i class="fa-solid fa-paw"></i>
      <h2>Huellitas</h2>
    </div>

    <nav class="sidebar-tiles">
      <a class="tile" href="/dashboard">
        <i class="fa-solid fa-chart-line"></i>
        <div class="t-text">
          <h4>Dashboard</h4>
          <span>Resumen general</span>
        </div>
      </a>

      <a class="tile" href="/admin/mascotas">
        <i class="fa-solid fa-paw"></i>
        <div class="t-text">
          <h4>Mascotas</h4>
          <span>Gestión y alta</span>
        </div>
      </a>

      <a class="tile is-active" href="/admin/usuarios">
        <i class="fa-solid fa-users"></i>
        <div class="t-text">
          <h4>Usuarios</h4>
          <span>Registros y roles</span>
        </div>
      </a>

      <a class="tile" href="{{ route('admin.contenido.index') }}">
        <i class="fa-solid fa-book"></i>
        <div class="t-text">
          <h4>Contenido educativo</h4>
          <span>Gestionar contenido</span>
        </div>
      </a>

      <a class="tile" href="{{ route('admin.entidades.index') }}">
        <i class="fa-solid fa-hand-holding-heart"></i>
        <div class="t-text">
          <h4>Entidades colaboradoras</h4>
          <span>Fundaciones, refugios, clínicas</span>
        </div>
      </a>
    </nav>

    <div class="logout-wrap">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn">
          <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
        </button>
      </form>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="content-area">
    <header class="section-header">
      <h1>Usuarios</h1>
    </header>

    @if(session('success'))
      <div style="margin-bottom:16px;padding:10px 14px;border-radius:10px;background:rgba(22,163,74,.15);border:1px solid rgba(22,163,74,.7);color:#bbf7d0;font-size:14px;">
        {{ session('success') }}
      </div>
    @endif

     

    {{-- Modal crear / editar --}}
    <div class="modal-container" id="usuarioModal">
      <div class="modal-content">
        <h3 id="modalTitle">Agregar usuario</h3>

        <form id="usuarioForm" action="{{ route('admin.usuarios.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="_method" id="methodField" disabled>

          <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" required>
          </div>

          <div class="form-group">
            <label for="apellidos">Apellidos</label>
            <input type="text" id="apellidos" name="apellidos" required>
          </div>

          <div class="form-group">
            <label for="correo">Correo</label>
            <input type="email" id="correo" name="correo" required>
          </div>

          <div class="form-group">
            <label for="numero_tel">Número de teléfono</label>
            <input type="text" id="numero_tel" name="numero_tel">
          </div>

          <div class="form-group">
            <label for="rol">Rol</label>
            <select id="rol" name="rol" required>
              <option value="usuario">Usuario</option>
              <option value="admin">Admin</option>
            </select>
          </div>

          <div class="form-group">
            <label for="imagen">Imagen (opcional)</label>
            <input type="file" id="imagen" name="imagen" accept="image/*">
          </div>

          <div class="modal-actions">
            <button type="submit" class="btn-primary" id="submitBtn">Crear</button>
            <button type="button" class="btn-secondary" id="btnCerrarModal">Cancelar</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Tabla de usuarios -->
     <section>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Rol</th>
                <th>Imagen</th> <!-- Nueva columna para la imagen -->
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        @foreach($usuarios as $usuario)
            <tr>
                <td>{{ $usuario->nombre }} {{ $usuario->apellidos }}</td>
                <td>{{ $usuario->correo }}</td>
                <td>{{ $usuario->numero_tel }}</td>
                <td>{{ $usuario->rol }}</td>
                <td>
                    @if($usuario->imagen)
                        <img src="{{ $usuario->imagen }}" alt="Imagen de {{ $usuario->nombre }}" width="50" style="border-radius: 50%; object-fit: cover;">
                    @else
                        <span>No imagen</span>
                    @endif
                </td>
                <td>
                    <!-- Editar Usuario -->
                    <button
                        type="button"
                        class="btn-small btn-edit"
                        data-id="{{ $usuario->id_usuario }}"
                        data-nombre="{{ $usuario->nombre }}"
                        data-apellidos="{{ $usuario->apellidos }}"
                        data-correo="{{ $usuario->correo }}"
                        data-numero_tel="{{ $usuario->numero_tel }}"
                        data-rol="{{ $usuario->rol }}"
                        data-update-url="{{ route('admin.usuarios.update', $usuario->id_usuario) }}"
                    >
                        Editar
                    </button>

                    <!-- Eliminar Usuario -->
                    <form action="{{ route('admin.usuarios.destroy', $usuario->id_usuario) }}" method="POST" style="display:inline-block" onsubmit="return confirm('¿Eliminar este usuario?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-small delete">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</section>

  </main>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const modal       = document.getElementById('usuarioModal');
      const btnAdd      = document.getElementById('btnAgregarUsuario');
      const btnClose    = document.getElementById('btnCerrarModal');
      const form        = document.getElementById('usuarioForm');
      const methodField = document.getElementById('methodField');
      const modalTitle  = document.getElementById('modalTitle');
      const submitBtn   = document.getElementById('submitBtn');

      // CREAR
      function openCreateMode() {
        modal.style.display = 'flex'; // se centra por flex

        form.action = "{{ route('admin.usuarios.store') }}";
        methodField.disabled = true;
        methodField.value = '';

        modalTitle.textContent = 'Agregar usuario';
        submitBtn.textContent  = 'Crear';

        form.reset();
      }

      // EDITAR
      function openEditMode(btn) {
        modal.style.display = 'flex';

        form.action = btn.getAttribute('data-update-url');
        methodField.disabled = false;
        methodField.value = 'PUT';

        modalTitle.textContent = 'Editar usuario';
        submitBtn.textContent  = 'Actualizar';

        document.getElementById('nombre').value    = btn.getAttribute('data-nombre');
        document.getElementById('apellidos').value = btn.getAttribute('data-apellidos');
        document.getElementById('correo').value    = btn.getAttribute('data-correo');
        document.getElementById('numero_tel').value= btn.getAttribute('data-numero_tel');
        document.getElementById('rol').value       = btn.getAttribute('data-rol');
      }

      // abrir en modo crear
      btnAdd.addEventListener('click', openCreateMode);

      // cerrar modal con botón
      btnClose.addEventListener('click', () => {
        modal.style.display = 'none';
      });

      // cerrar haciendo clic fuera del cuadro
      modal.addEventListener('click', (e) => {
        if (e.target === modal) {
          modal.style.display = 'none';
        }
      });

      // abrir en modo editar
      document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', () => openEditMode(btn));
      });
    });
  </script>

</body>
</html>
