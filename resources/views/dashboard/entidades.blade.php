<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Panel Huellitas - Entidades colaboradoras</title>

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
<link href="{{ asset('css/dashboard.css') }}" rel="stylesheet" />
  {{-- Estilos mejorados, listos para pasarse luego a un .css --}}
   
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

      <a class="tile" href="/admin/usuarios">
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

      <!-- Activo -->
      <a class="tile is-active" href="{{ route('admin.entidades.index') }}">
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
      <h1>Entidades colaboradoras</h1>
    </header>

    @if(session('success'))
      <div style="margin-bottom:16px;padding:10px 14px;border-radius:10px;background:rgba(22,163,74,.15);border:1px solid rgba(22,163,74,.7);color:#bbf7d0;font-size:14px;">
        {{ session('success') }}
      </div>
    @endif

    <!-- Botón agregar -->
    <button class="btn-action" id="btnAgregarEntidad">
      <i class="fa-solid fa-plus"></i> Agregar entidad
    </button>

    {{-- Modal crear / editar --}}
    <div class="modal-container" id="entidadModal">
      <div class="modal-content">
        <h3 id="modalTitle">Agregar entidad colaboradora</h3>

        <form id="entidadForm" action="{{ route('admin.entidades.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="_method" id="methodField" disabled>

          <div class="form-group">
            <label for="nombre">Nombre de la entidad</label>
            <input type="text" id="nombre" name="nombre" required>
          </div>

          <div class="form-group">
            <label for="tipo">Tipo</label>
            <select id="tipo" name="tipo" required>
              <option value="">Selecciona una opción</option>
              <option value="Fundación">Fundación</option>
              <option value="Refugio">Refugio</option>
              <option value="Clínica veterinaria">Clínica veterinaria</option>
              <option value="Gobierno">Gobierno</option>
              <option value="Otro">Otro</option>
            </select>
          </div>

          <div class="form-group">
            <label for="telefono">Teléfono</label>
            <input type="text" id="telefono" name="telefono">
          </div>

          <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email">
          </div>

          <div class="form-group">
            <label for="direccion">Dirección</label>
            <textarea id="direccion" name="direccion"></textarea>
          </div>

          <div class="form-group">
            <label for="logo">Logo (opcional)</label>
            <input type="file" id="logo" name="logo" accept="image/*">
          </div>

          <div class="form-group estatus-check">
            <input type="checkbox" id="estatus" name="estatus" value="1" checked>
            <label for="estatus">Entidad activa</label>
          </div>

          <div class="modal-actions">
            <button type="submit" class="btn-primary" id="submitBtn">Crear</button>
            <button type="button" class="btn-secondary" id="btnCerrarModal">Cancelar</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Tabla -->
    <section>
      <table>
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Tipo</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Dirección</th>
            <th>Estatus</th>
            <th>Logo</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
        @forelse($entidades as $entidad)
          <tr>
            <td>{{ $entidad->nombre }}</td>
            <td>{{ $entidad->tipo }}</td>
            <td>{{ $entidad->telefono }}</td>
            <td>{{ $entidad->email }}</td>
            <td>{{ \Illuminate\Support\Str::limit($entidad->direccion, 40) }}</td>
            <td>
              @if($entidad->estatus)
                <span class="badge badge-success">Activa</span>
              @else
                <span class="badge badge-danger">Inactiva</span>
              @endif
            </td>
            <td>
              @if($entidad->logo)
                <img src="{{ $entidad->logo }}"
                     alt="{{ $entidad->nombre }}"
                     width="80"
                     style="border-radius: 10px; object-fit: cover;">
              @else
                <span>Sin logo</span>
              @endif
            </td>
            <td>
              <button
                type="button"
                class="btn-small btn-edit"
                data-id="{{ $entidad->id }}"
                data-nombre="{{ $entidad->nombre }}"
                data-tipo="{{ $entidad->tipo }}"
                data-telefono="{{ $entidad->telefono }}"
                data-email="{{ $entidad->email }}"
                data-direccion="{{ $entidad->direccion }}"
                data-estatus="{{ $entidad->estatus ? 1 : 0 }}"
                data-update-url="{{ route('admin.entidades.update', $entidad->id) }}"
              >
                Editar
              </button>

              <form action="{{ route('admin.entidades.destroy', $entidad->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('¿Eliminar esta entidad?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-small delete">Eliminar</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" style="text-align:center;padding:18px;">Aún no hay entidades registradas.</td>
          </tr>
        @endforelse
        </tbody>
      </table>
    </section>
  </main>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const modal       = document.getElementById('entidadModal');
      const btnAdd      = document.getElementById('btnAgregarEntidad');
      const btnClose    = document.getElementById('btnCerrarModal');
      const form        = document.getElementById('entidadForm');
      const methodField = document.getElementById('methodField');
      const modalTitle  = document.getElementById('modalTitle');
      const submitBtn   = document.getElementById('submitBtn');

      // CREAR
      function openCreateMode() {
        modal.style.display = 'flex'; // se centra por flex

        form.action = "{{ route('admin.entidades.store') }}";
        methodField.disabled = true;
        methodField.value = '';

        modalTitle.textContent = 'Agregar entidad colaboradora';
        submitBtn.textContent  = 'Crear';

        form.reset();
        document.getElementById('estatus').checked = true;
      }

      // EDITAR
      function openEditMode(btn) {
        modal.style.display = 'flex';

        form.action = btn.getAttribute('data-update-url');
        methodField.disabled = false;
        methodField.value = 'PUT';

        modalTitle.textContent = 'Editar entidad colaboradora';
        submitBtn.textContent  = 'Actualizar';

        document.getElementById('nombre').value    = btn.getAttribute('data-nombre');
        document.getElementById('tipo').value      = btn.getAttribute('data-tipo');
        document.getElementById('telefono').value  = btn.getAttribute('data-telefono');
        document.getElementById('email').value     = btn.getAttribute('data-email');
        document.getElementById('direccion').value = btn.getAttribute('data-direccion');
        document.getElementById('logo').value      = '';
        document.getElementById('estatus').checked = btn.getAttribute('data-estatus') === '1';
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
