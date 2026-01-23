<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Panel Huellitas - Mascotas</title>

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

      <a class="tile is-active" href="/admin/mascotas">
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
      <h1>Mascotas</h1>
    </header>

    @if(session('success'))
      <div style="margin-bottom:16px;padding:10px 14px;border-radius:10px;background:rgba(22,163,74,.15);border:1px solid rgba(22,163,74,.7);color:#bbf7d0;font-size:14px;">
        {{ session('success') }}
      </div>
    @endif

    <!-- Botón Agregar -->
    <button class="btn-action" id="btnAgregarMascota">
      <i class="fa-solid fa-plus"></i> Agregar mascota
    </button>

    <!-- Modal para Agregar / Editar Mascotas -->
    <div class="modal-container" id="mascotaModal">
      <div class="modal-content">
        <h3 id="modalTitle">Agregar Mascota</h3>
        <form id="mascotaForm" action="{{ route('admin.mascotas.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="_method" id="methodField" disabled>

          <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" required>
          </div>

          <div class="form-group">
            <label for="descripcion">Descripción</label>
            <input type="text" id="descripcion" name="descripcion" required>
          </div>

          <div class="form-group">
            <label for="tamano">Tamaño</label>
            <select id="tamano" name="tamano" required>
              <option value="pequeño">Pequeño</option>
              <option value="mediano">Mediano</option>
              <option value="grande">Grande</option>
            </select>
          </div>

          <div class="form-group">
            <label for="direccion">Dirección</label>
            <input type="text" id="direccion" name="direccion">
          </div>

          <div class="form-group">
            <label for="estatus">Estatus</label>
            <select id="estatus" name="estatus" required>
              <option value="activo">Activo</option>
              <option value="inactivo">Inactivo</option>
            </select>
          </div>

          <div class="form-group">
            <label for="imagen">Imagen (opcional)</label>
            <input type="file" id="imagen" name="imagen" accept="image/*">
          </div>

          <div class="modal-actions">
            <button type="submit" class="btn-primary" id="submitBtn">Guardar</button>
            <button type="button" class="btn-secondary" id="btnCerrarModal">Cancelar</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Tabla de Mascotas -->
    <section>
      <table>
        <thead>
          <tr>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Tamaño</th>
            <th>Estatus</th>
            <th>Publicado por</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach($mascotas as $mascota)
            <tr>
              <!-- Columna Imagen -->
              <td>
                @if($mascota->imagen)
                  <img src="data:image/jpeg;base64,{{ $mascota->imagen }}" alt="Imagen de {{ $mascota->nombre }}" width="50" style="border-radius: 50%; object-fit: cover;">
                @else
                  <i class="fa-solid fa-paw"></i>
                @endif
              </td>

              <!-- Columna Nombre -->
              <td>{{ $mascota->nombre }}</td>

              <!-- Columna Descripción -->
              <td>{{ Str::limit($mascota->descripcion, 50) }}</td>

              <!-- Columna Tamaño -->
              <td>{{ ucfirst($mascota->tamano) }}</td>

              <!-- Columna Estatus -->
              <td>{{ ucfirst($mascota->estatus) }}</td>

              <!-- Columna Publicado por -->
              <td>{{ $mascota->usuario?->nombre }} {{ $mascota->usuario?->apellidos ?? '' }}</td>

              <!-- Columna Acciones -->
              <td>
                <div class="acciones">
                  <button class="btn-small btn-edit" data-id="{{ $mascota->id }}" data-nombre="{{ $mascota->nombre }}" data-descripcion="{{ $mascota->descripcion }}" data-tamano="{{ $mascota->tamano }}" data-direccion="{{ $mascota->direccion }}" data-estatus="{{ $mascota->estatus }}" data-update-url="{{ route('admin.mascotas.update', $mascota->id) }}">
                    <i class="fa-solid fa-pen"></i> Editar
                  </button>

                   <form action="{{ route('admin.mascotas.destroy', $mascota->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('¿Eliminar esta mascota?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn-small btn-delete"><i class="fa-solid fa-trash"></i> Eliminar</button>
</form>

                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </section>
  </main>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const modal = document.getElementById('mascotaModal');
      const btnAdd = document.getElementById('btnAgregarMascota');
      const btnClose = document.getElementById('btnCerrarModal');
      const form = document.getElementById('mascotaForm');
      const methodField = document.getElementById('methodField');
      const modalTitle = document.getElementById('modalTitle');
      const submitBtn = document.getElementById('submitBtn');

      // Modo CREAR
      function openCreateMode() {
        modal.style.display = 'flex';
        form.action = "{{ route('admin.mascotas.store') }}";
        methodField.disabled = true;
        methodField.value = '';
        modalTitle.textContent = 'Agregar Mascota';
        submitBtn.textContent = 'Guardar';
        form.reset();
      }

      // Modo EDITAR
      function openEditMode(btn) {
        modal.style.display = 'flex';
        form.action = btn.getAttribute('data-update-url');
        methodField.disabled = false;
        methodField.value = 'PUT';
        modalTitle.textContent = 'Editar Mascota';
        submitBtn.textContent = 'Actualizar';

        document.getElementById('nombre').value = btn.getAttribute('data-nombre');
        document.getElementById('descripcion').value = btn.getAttribute('data-descripcion');
        document.getElementById('tamano').value = btn.getAttribute('data-tamano');
        document.getElementById('direccion').value = btn.getAttribute('data-direccion');
        document.getElementById('estatus').value = btn.getAttribute('data-estatus');
      }

      // Abrir en modo CREAR
      btnAdd.addEventListener('click', openCreateMode);

      // Cerrar el modal con el botón de cancelar
      btnClose.addEventListener('click', () => {
        modal.style.display = 'none';
      });

      // Cerrar el modal al hacer clic fuera del modal
      modal.addEventListener('click', (e) => {
        if (e.target === modal) {
          modal.style.display = 'none';
        }
      });

      // Abrir el modal en modo editar
      document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', () => openEditMode(btn));
      });
    });
  </script>

</body>
</html>
