<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Panel Huellitas - Contenido Educativo</title>
<link href="{{ asset('css/dashboard.css') }}" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>

 

</head>
<body>

  <!-- Background bubbles -->
  <div class="bg-shapes">
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
  </div>

  <!-- Sidebar -->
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

      <a class="tile is-active" href="/admin/contenido">
        <i class="fa-solid fa-book"></i>
        <div class="t-text">
          <h4>Contenido Educativo</h4>
          <span>Gestionar contenido</span>
        </div>
      </a>

      <a class="tile" href="/admin/entidades">
        <i class="fa-solid fa-hand-holding-heart"></i>
        <div class="t-text">
          <h4>Entidades colaboradoras</h4>
          <span>Fundaciones, refugios, clínicas</span>
        </div>
      </a>

      <a class="tile" href="/chatbot">
        <i class="fa-solid fa-comments"></i>
        <div class="t-text">
          <h4>Chat & Soporte</h4>
          <span>Atención</span>
        </div>
      </a>

      <a class="tile" href="/admin/reportes">
        <i class="fa-solid fa-chart-pie"></i>
        <div class="t-text">
          <h4>Estadísticas</h4>
          <span>Reportes</span>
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

  <!-- Main -->
  <main class="content-area">
    <header class="section-header">
      <h1>Gestionar Contenidos Educativos</h1>
    </header>

    {{-- Mensajes de éxito / error --}}
    @if(session('success'))
      <div class="alert alert-success">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    @if(session('error'))
      <div class="alert alert-error">
        <i class="fa-solid fa-triangle-exclamation"></i>
        <span>{{ session('error') }}</span>
      </div>
    @endif

    <!-- Botón para agregar contenido -->
    <button class="btn-action" id="btnAgregarContenido">
      <i class="fa-solid fa-plus"></i> Agregar Contenido
    </button>

    <!-- Modal (CREAR / EDITAR) -->
    <div class="modal-container" id="formContainer">
      <div class="modal-content">
        <h3 id="modalTitle">Agregar Contenido Educativo</h3>

        <form id="contentForm" action="{{ route('admin.contenido.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="_method" id="methodField" disabled>

          <div class="form-group">
            <label for="titulo">Título</label>
            <input type="text" id="titulo" name="titulo" placeholder="Título del contenido" required>
          </div>

          <div class="form-group">
            <label for="informacion">Descripción</label>
            <textarea id="informacion" name="informacion" placeholder="Descripción del contenido" required></textarea>
          </div>

          <div class="form-group">
            <label for="img">Imagen (opcional)</label>
            <input type="file" id="img" name="img">
          </div>

          <div class="modal-actions">
            <button type="submit" class="btn-primary" id="submitBtn">Crear</button>
            <button type="button" class="btn-secondary" id="btnCerrarFormulario">Cancelar</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Tabla con contenidos -->
    <section class="table-section">
      <table class="data-table">
        <thead>
          <tr>
            <th>Título</th>
            <th>Descripción</th>
            <th>Imagen</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach($contenidos as $contenido)
            <tr>
              <td>{{ $contenido->titulo }}</td>
              <td>{{ \Illuminate\Support\Str::limit($contenido->informacion, 50) }}</td>
              <td>
                @if($contenido->img)
                  <img src="{{ $contenido->img }}" width="100" alt="Imagen de {{ $contenido->titulo }}">
                @else
                  No imagen
                @endif
              </td>
              <td>
                <!-- EDITAR -->
                <button
                  type="button"
                  class="action-btn edit-btn"
                  data-id="{{ $contenido->id }}"
                  data-titulo="{{ $contenido->titulo }}"
                  data-informacion="{{ $contenido->informacion }}"
                  data-update-url="{{ route('admin.contenido.update', $contenido->id) }}"
                >
                  <i class="fa-solid fa-pen"></i> Editar
                </button>

                <!-- ELIMINAR -->
                <form action="{{ route('admin.contenido.destroy', $contenido->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar este contenido?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="action-btn delete">
                    <i class="fa-solid fa-trash"></i> Eliminar
                  </button>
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
      const modalContainer = document.getElementById('formContainer');
      const btnAgregar     = document.getElementById('btnAgregarContenido');
      const btnCerrar      = document.getElementById('btnCerrarFormulario');
      const contentForm    = document.getElementById('contentForm');
      const methodField    = document.getElementById('methodField');
      const modalTitle     = document.getElementById('modalTitle');
      const submitBtn      = document.getElementById('submitBtn');

      // MODO CREAR
      function openCreateMode(){
        modalContainer.style.display = 'flex';

        contentForm.action   = "{{ route('admin.contenido.store') }}";
        methodField.disabled = true;
        methodField.value    = '';

        modalTitle.textContent = 'Agregar Contenido Educativo';
        submitBtn.textContent  = 'Crear';

        contentForm.reset();
      }

      // MODO EDITAR
      function openEditMode(btn){
        modalContainer.style.display = 'flex';

        const updateUrl    = btn.getAttribute('data-update-url');
        const titulo       = btn.getAttribute('data-titulo');
        const informacion  = btn.getAttribute('data-informacion');

        contentForm.action   = updateUrl;
        methodField.disabled = false;
        methodField.value    = 'PUT';

        modalTitle.textContent = 'Editar Contenido Educativo';
        submitBtn.textContent  = 'Actualizar';

        document.getElementById('titulo').value      = titulo;
        document.getElementById('informacion').value = informacion;
        document.getElementById('img').value         = '';
      }

      btnAgregar.addEventListener('click', openCreateMode);

      document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', () => openEditMode(btn));
      });

      // Cerrar modal con botón
      btnCerrar.addEventListener('click', () => {
        modalContainer.style.display = 'none';
      });

      // Cerrar haciendo click fuera del cuadro
      modalContainer.addEventListener('click', (e) => {
        if (e.target === modalContainer) {
          modalContainer.style.display = 'none';
        }
      });
    });
  </script>

</body>
</html>
