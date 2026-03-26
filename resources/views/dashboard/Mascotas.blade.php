<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Panel Huellitas | Mascotas</title>

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet" />
</head>
<body>

  @php
    use App\Models\Usuario;
    use Illuminate\Support\Str;

    $usuariosMap = Usuario::select('id_usuario', 'nombre', 'apellidos')->get()->keyBy('id_usuario');
  @endphp

  <!-- Fondo -->
  <div class="bg-shapes">
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
  </div>

  <!-- SIDEBAR -->
  <aside class="dashboard-sidebar">
    <div class="brand">
      <div class="brand-icon">
        <i class="fa-solid fa-paw"></i>
      </div>
      <div class="brand-text">
        <h2>Huellitas</h2>
        <span>Panel administrativo</span>
      </div>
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
          <span>Fundaciones, refugios y clínicas</span>
        </div>
      </a>
    </nav>

    <div class="logout-wrap">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn">
          <i class="fa-solid fa-right-from-bracket"></i>
          <span>Cerrar sesión</span>
        </button>
      </form>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="dashboard-main">
    <header class="dashboard-header">
      <div class="header-text">
        <h1>Mascotas</h1>
        <p>Administra los registros de mascotas disponibles en la plataforma y gestiona su información principal.</p>
      </div>

      <div class="header-badge">
        <i class="fa-solid fa-dog"></i>
        <span>{{ count($mascotas) }} registros</span>
      </div>
    </header>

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

    <section class="panel-card">
      <div class="panel-toolbar">
        <div class="panel-info">
          <h2>Listado de mascotas</h2>
          <p>Consulta, agrega, edita o elimina mascotas registradas desde este módulo.</p>
        </div>

        <button class="btn-action" id="btnAgregarMascota" type="button">
          <i class="fa-solid fa-plus"></i>
          <span>Agregar mascota</span>
        </button>
      </div>

      <div class="table-wrapper">
        <table class="data-table">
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
            @forelse($mascotas as $mascota)
              @php
                $imagenSrc = null;

                if (!empty($mascota->imagen)) {
                    if (Str::startsWith($mascota->imagen, 'data:image')) {
                        $imagenSrc = $mascota->imagen;
                    } elseif (Str::startsWith($mascota->imagen, 'http://') || Str::startsWith($mascota->imagen, 'https://')) {
                        $imagenSrc = $mascota->imagen;
                    } else {
                        $imagenSrc = 'data:image/jpeg;base64,' . $mascota->imagen;
                    }
                }

                $usuarioIdPublicador =
                    $mascota->id_usuario ??
                    $mascota->usuario_id ??
                    $mascota->user_id ??
                    null;

                $publicador = $usuarioIdPublicador && isset($usuariosMap[$usuarioIdPublicador])
                    ? trim(($usuariosMap[$usuarioIdPublicador]->nombre ?? '') . ' ' . ($usuariosMap[$usuarioIdPublicador]->apellidos ?? ''))
                    : 'Sin asignar';
              @endphp

              <tr>
                <td>
                  @if($imagenSrc)
                    <img
                      src="{{ $imagenSrc }}"
                      alt="Imagen de {{ $mascota->nombre }}"
                      class="table-image round-image"
                    >
                  @else
                    <div class="image-placeholder">
                      <i class="fa-solid fa-paw"></i>
                    </div>
                  @endif
                </td>

                <td class="title-cell">
                  <strong>{{ $mascota->nombre }}</strong>
                </td>

                <td class="description-cell">
                  {{ Str::limit($mascota->descripcion, 80) }}
                </td>

                <td>
                  <span class="tag-badge">{{ ucfirst($mascota->tamano) }}</span>
                </td>

                <td>
                  @if($mascota->estatus === 'activo' || $mascota->estatus === 'disponible')
                    <span class="badge badge-success">
                      <i class="fa-solid fa-circle-check"></i>
                      {{ ucfirst($mascota->estatus) }}
                    </span>
                  @else
                    <span class="badge badge-danger">
                      <i class="fa-solid fa-circle-xmark"></i>
                      {{ ucfirst($mascota->estatus) }}
                    </span>
                  @endif
                </td>

                <td>
                  {{ $publicador }}
                </td>

                <td>
                  <div class="actions-group">
                    <button
                      type="button"
                      class="action-btn edit-btn"
                      data-id="{{ $mascota->id }}"
                      data-nombre="{{ $mascota->nombre }}"
                      data-descripcion="{{ $mascota->descripcion }}"
                      data-tamano="{{ $mascota->tamano }}"
                      data-direccion="{{ $mascota->direccion }}"
                      data-estatus="{{ $mascota->estatus }}"
                      data-update-url="{{ route('admin.mascotas.update', $mascota->id) }}"
                    >
                      <i class="fa-solid fa-pen"></i>
                      <span>Editar</span>
                    </button>

                    <form action="{{ route('admin.mascotas.destroy', $mascota->id) }}" method="POST" onsubmit="return confirm('¿Eliminar esta mascota?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="action-btn delete-btn">
                        <i class="fa-solid fa-trash"></i>
                        <span>Eliminar</span>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7">
                  <div class="empty-state">
                    <i class="fa-solid fa-paw"></i>
                    <p>No hay mascotas registradas todavía.</p>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </main>

  <!-- MODAL -->
  <div class="modal-container" id="mascotaModal">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h3 id="modalTitle">Agregar Mascota</h3>
          <p>Completa la información para registrar o actualizar una mascota.</p>
        </div>

        <button type="button" class="modal-close" id="btnCerrarModalIcon">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <form id="mascotaForm" action="{{ route('admin.mascotas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="_method" id="methodField" disabled>

        <div class="form-grid">
          <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" placeholder="Ej. Max" required>
          </div>

          <div class="form-group">
            <label for="tamano">Tamaño</label>
            <select id="tamano" name="tamano" required>
              <option value="pequeño">Pequeño</option>
              <option value="mediano">Mediano</option>
              <option value="grande">Grande</option>
            </select>
          </div>

          <div class="form-group full-width">
            <label for="descripcion">Descripción</label>
            <input type="text" id="descripcion" name="descripcion" placeholder="Describe brevemente a la mascota" required>
          </div>

          <div class="form-group full-width">
            <label for="direccion">Dirección</label>
            <input type="text" id="direccion" name="direccion" placeholder="Ubicación o referencia">
          </div>

          <div class="form-group">
            <label for="estatus">Estatus</label>
            <select id="estatus" name="estatus" required>
              <option value="activo">Activo</option>
              <option value="inactivo">Inactivo</option>
              <option value="disponible">Disponible</option>
            </select>
          </div>

          <div class="form-group">
            <label for="imagen">Imagen (opcional)</label>
            <input type="file" id="imagen" name="imagen" accept="image/*">
          </div>
        </div>

        <div class="modal-actions">
          <button type="submit" class="btn-primary" id="submitBtn">
            <i class="fa-solid fa-floppy-disk"></i>
            <span>Guardar</span>
          </button>

          <button type="button" class="btn-secondary" id="btnCerrarModal">
            <i class="fa-solid fa-ban"></i>
            <span>Cancelar</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const modal = document.getElementById('mascotaModal');
      const btnAdd = document.getElementById('btnAgregarMascota');
      const btnClose = document.getElementById('btnCerrarModal');
      const btnCloseIcon = document.getElementById('btnCerrarModalIcon');
      const form = document.getElementById('mascotaForm');
      const methodField = document.getElementById('methodField');
      const modalTitle = document.getElementById('modalTitle');
      const submitBtn = document.getElementById('submitBtn');

      function closeModal() {
        modal.classList.remove('show');
      }

      function openCreateMode() {
        modal.classList.add('show');
        form.action = "{{ route('admin.mascotas.store') }}";
        methodField.disabled = true;
        methodField.value = '';
        modalTitle.textContent = 'Agregar Mascota';
        submitBtn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i><span>Guardar</span>';
        form.reset();
      }

      function openEditMode(btn) {
        modal.classList.add('show');
        form.action = btn.getAttribute('data-update-url');
        methodField.disabled = false;
        methodField.value = 'PUT';
        modalTitle.textContent = 'Editar Mascota';
        submitBtn.innerHTML = '<i class="fa-solid fa-pen-to-square"></i><span>Actualizar</span>';

        document.getElementById('nombre').value = btn.getAttribute('data-nombre') || '';
        document.getElementById('descripcion').value = btn.getAttribute('data-descripcion') || '';
        document.getElementById('tamano').value = btn.getAttribute('data-tamano') || '';
        document.getElementById('direccion').value = btn.getAttribute('data-direccion') || '';
        document.getElementById('estatus').value = btn.getAttribute('data-estatus') || 'activo';
        document.getElementById('imagen').value = '';
      }

      btnAdd.addEventListener('click', openCreateMode);
      btnClose.addEventListener('click', closeModal);
      btnCloseIcon.addEventListener('click', closeModal);

      modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
      });

      document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', () => openEditMode(btn));
      });
    });
  </script>

  <style>
    * { box-sizing: border-box; }
    html, body { width: 100%; overflow-x: hidden; }

    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #0f172a, #1e293b);
      color: #ffffff;
      min-height: 100vh;
    }

    .dashboard-sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 270px;
      height: 100vh;
      padding: 24px 18px;
      background: rgba(15, 23, 42, 0.92);
      backdrop-filter: blur(12px);
      border-right: 1px solid rgba(255, 255, 255, 0.08);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      z-index: 1000;
      overflow-y: auto;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 14px;
      margin-bottom: 28px;
      padding: 8px 10px;
    }

    .brand-icon {
      width: 52px;
      height: 52px;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #00b4d8, #0077b6);
      font-size: 1.4rem;
      color: #fff;
      box-shadow: 0 8px 20px rgba(0, 180, 216, 0.25);
      flex-shrink: 0;
    }

    .brand-text h2 {
      margin: 0;
      font-size: 1.35rem;
      font-weight: 700;
      color: #fff;
    }

    .brand-text span {
      font-size: 0.85rem;
      color: rgba(255, 255, 255, 0.68);
    }

    .sidebar-tiles {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .tile {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 14px 16px;
      text-decoration: none;
      color: #fff;
      border-radius: 16px;
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid rgba(255, 255, 255, 0.05);
      transition: all 0.25s ease;
    }

    .tile i {
      font-size: 1.1rem;
      min-width: 20px;
      color: #00b4d8;
      flex-shrink: 0;
    }

    .tile .t-text h4 {
      margin: 0;
      font-size: 0.98rem;
      font-weight: 700;
      color: #fff;
      line-height: 1.2;
    }

    .tile .t-text span {
      font-size: 0.82rem;
      color: rgba(255, 255, 255, 0.68);
      line-height: 1.2;
      display: block;
      margin-top: 2px;
    }

    .tile:hover,
    .tile.is-active {
      background: rgba(0, 180, 216, 0.14);
      border-color: rgba(0, 180, 216, 0.28);
      transform: translateX(4px);
    }

    .logout-wrap { margin-top: 24px; }

    .logout-btn {
      width: 100%;
      border: none;
      padding: 14px 16px;
      border-radius: 14px;
      background: rgba(244, 67, 54, 0.16);
      color: #fff;
      cursor: pointer;
      font-size: 0.95rem;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: all 0.25s ease;
      border: 1px solid rgba(244, 67, 54, 0.25);
    }

    .logout-btn:hover { background: rgba(244, 67, 54, 0.24); }

    .dashboard-main {
      margin-left: 270px;
      width: calc(100% - 270px);
      min-height: 100vh;
      padding: 32px;
      position: relative;
      z-index: 2;
      overflow-x: hidden;
    }

    .dashboard-header {
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 20px;
      margin-bottom: 28px;
      padding: 24px 26px;
      border-radius: 22px;
      background: rgba(255, 255, 255, 0.06);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.08);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.18);
      flex-wrap: wrap;
    }

    .header-text {
      flex: 1 1 420px;
      min-width: 0;
    }

    .header-text h1 {
      margin: 0;
      font-size: 2rem;
      color: #ffffff;
      font-weight: 700;
      line-height: 1.2;
    }

    .header-text p {
      margin: 8px 0 0;
      color: rgba(255, 255, 255, 0.72);
      font-size: 0.97rem;
      line-height: 1.5;
      max-width: 900px;
    }

    .header-badge {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 12px 16px;
      border-radius: 14px;
      background: rgba(0, 180, 216, 0.12);
      border: 1px solid rgba(0, 180, 216, 0.25);
      color: #00b4d8;
      font-weight: 700;
      white-space: nowrap;
      flex-shrink: 0;
    }

    .alert {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 14px 18px;
      border-radius: 14px;
      margin-bottom: 20px;
      font-weight: 600;
      border: 1px solid transparent;
    }

    .alert-success {
      background: rgba(76, 175, 80, 0.16);
      color: #d9ffe0;
      border-color: rgba(76, 175, 80, 0.25);
    }

    .alert-error {
      background: rgba(244, 67, 54, 0.16);
      color: #ffd9d6;
      border-color: rgba(244, 67, 54, 0.25);
    }

    .panel-card {
      width: 100%;
      background: rgba(255, 255, 255, 0.06);
      backdrop-filter: blur(12px);
      border-radius: 22px;
      padding: 24px;
      border: 1px solid rgba(255, 255, 255, 0.08);
      box-shadow: 0 10px 24px rgba(0, 0, 0, 0.18);
      overflow: hidden;
    }

    .panel-toolbar {
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      margin-bottom: 22px;
      flex-wrap: wrap;
    }

    .panel-info {
      flex: 1 1 420px;
      min-width: 0;
    }

    .panel-info h2 {
      margin: 0;
      font-size: 1.8rem;
      color: #fff;
      line-height: 1.2;
    }

    .panel-info p {
      margin: 8px 0 0;
      font-size: 1rem;
      color: rgba(255, 255, 255, 0.75);
      line-height: 1.5;
    }

    .btn-action {
      border: none;
      border-radius: 14px;
      padding: 14px 20px;
      background: linear-gradient(135deg, #00b4d8, #0077b6);
      color: #fff;
      font-size: 0.95rem;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      cursor: pointer;
      transition: all 0.25s ease;
      box-shadow: 0 10px 24px rgba(0, 180, 216, 0.20);
      white-space: nowrap;
      flex-shrink: 0;
    }

    .btn-action:hover {
      transform: translateY(-2px);
      opacity: 0.95;
    }

    .table-wrapper {
      width: 100%;
      overflow-x: auto;
      overflow-y: hidden;
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid rgba(255, 255, 255, 0.08);
      -webkit-overflow-scrolling: touch;
    }

    .data-table {
      width: 100%;
      min-width: 1250px;
      border-collapse: collapse;
      background: transparent !important;
      table-layout: auto;
    }

    .data-table thead th {
      padding: 18px 16px;
      text-align: left;
      font-size: 0.92rem;
      font-weight: 700;
      color: #f8fafc !important;
      background: rgba(255, 255, 255, 0.06) !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      white-space: nowrap;
    }

    .data-table tbody,
    .data-table tbody tr,
    .data-table tbody td {
      background: transparent !important;
    }

    .data-table tbody tr:hover {
      background: rgba(255, 255, 255, 0.04) !important;
    }

    .data-table tbody td {
      padding: 18px 16px;
      color: rgba(255, 255, 255, 0.9) !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.06);
      vertical-align: middle;
      line-height: 1.45;
      word-break: break-word;
    }

    .title-cell { min-width: 170px; }

    .title-cell strong {
      color: #fff;
      font-weight: 700;
      line-height: 1.35;
      display: inline-block;
    }

    .description-cell {
      min-width: 280px;
      max-width: 320px;
      color: rgba(255, 255, 255, 0.78);
    }

    .table-image {
      width: 66px;
      height: 66px;
      object-fit: cover;
      border-radius: 14px;
      border: 1px solid rgba(255, 255, 255, 0.12);
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.18);
      display: block;
    }

    .round-image { border-radius: 50%; }

    .image-placeholder {
      width: 66px;
      height: 66px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.12);
      color: #00b4d8;
      font-size: 1.2rem;
    }

    .badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 8px 12px;
      border-radius: 999px;
      font-size: 0.84rem;
      font-weight: 700;
      white-space: nowrap;
    }

    .badge-success {
      background: rgba(34, 197, 94, 0.14);
      color: #bbf7d0;
      border: 1px solid rgba(34, 197, 94, 0.22);
    }

    .badge-danger {
      background: rgba(239, 68, 68, 0.14);
      color: #fecaca;
      border: 1px solid rgba(239, 68, 68, 0.22);
    }

    .tag-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 8px 12px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.08);
      color: rgba(255, 255, 255, 0.86);
      font-size: 0.84rem;
      font-weight: 700;
      white-space: nowrap;
    }

    .actions-group {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      min-width: 210px;
    }

    .actions-group form { margin: 0; }

    .action-btn {
      border: none;
      border-radius: 12px;
      padding: 10px 14px;
      color: #fff;
      font-size: 0.88rem;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      transition: all 0.25s ease;
      white-space: nowrap;
    }

    .edit-btn {
      background: rgba(3, 169, 244, 0.16);
      border: 1px solid rgba(3, 169, 244, 0.25);
    }

    .edit-btn:hover { background: rgba(3, 169, 244, 0.24); }

    .delete-btn {
      background: rgba(244, 67, 54, 0.16);
      border: 1px solid rgba(244, 67, 54, 0.25);
    }

    .delete-btn:hover { background: rgba(244, 67, 54, 0.24); }

    .empty-state {
      padding: 34px 20px;
      text-align: center;
      color: rgba(255, 255, 255, 0.75);
    }

    .empty-state i {
      font-size: 2rem;
      margin-bottom: 12px;
      color: #00b4d8;
      display: block;
    }

    .empty-state p {
      margin: 0;
      font-size: 0.98rem;
    }

    .modal-container {
      position: fixed;
      inset: 0;
      background: rgba(2, 6, 23, 0.70);
      backdrop-filter: blur(6px);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
      z-index: 3000;
    }

    .modal-container.show { display: flex; }

    .modal-content {
      width: 100%;
      max-width: 720px;
      background: rgba(15, 23, 42, 0.96);
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 24px;
      padding: 26px;
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.28);
      max-height: 90vh;
      overflow-y: auto;
    }

    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 16px;
      margin-bottom: 22px;
    }

    .modal-header h3 {
      margin: 0;
      font-size: 1.45rem;
      color: #fff;
    }

    .modal-header p {
      margin: 8px 0 0;
      color: rgba(255, 255, 255, 0.68);
      font-size: 0.93rem;
    }

    .modal-close {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      border: none;
      background: rgba(255, 255, 255, 0.08);
      color: #fff;
      cursor: pointer;
      transition: all 0.25s ease;
      flex-shrink: 0;
    }

    .modal-close:hover { background: rgba(255, 255, 255, 0.14); }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 18px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      min-width: 0;
    }

    .form-group.full-width { grid-column: 1 / -1; }

    .form-group label {
      margin-bottom: 8px;
      font-size: 0.94rem;
      font-weight: 600;
      color: #fff;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 14px 16px;
      border-radius: 14px;
      border: 1px solid rgba(255, 255, 255, 0.12);
      background: rgba(255, 255, 255, 0.07);
      color: #fff;
      font-size: 0.95rem;
      outline: none;
      transition: all 0.25s ease;
    }

    .form-group select option { color: #111827; }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      border-color: rgba(0, 180, 216, 0.35);
      box-shadow: 0 0 0 3px rgba(0, 180, 216, 0.10);
      background: rgba(255, 255, 255, 0.09);
    }

    .form-group input::placeholder,
    .form-group textarea::placeholder {
      color: rgba(255, 255, 255, 0.45);
    }

    .modal-actions {
      display: flex;
      justify-content: flex-end;
      gap: 12px;
      margin-top: 24px;
      flex-wrap: wrap;
    }

    .btn-primary,
    .btn-secondary {
      border: none;
      border-radius: 14px;
      padding: 12px 18px;
      font-size: 0.94rem;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      transition: all 0.25s ease;
    }

    .btn-primary {
      background: linear-gradient(135deg, #00b4d8, #0077b6);
      color: #fff;
      box-shadow: 0 10px 24px rgba(0, 180, 216, 0.20);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      opacity: 0.95;
    }

    .btn-secondary {
      background: rgba(255, 255, 255, 0.08);
      color: #fff;
      border: 1px solid rgba(255, 255, 255, 0.10);
    }

    .btn-secondary:hover { background: rgba(255, 255, 255, 0.14); }

    @media (max-width: 992px) {
      .dashboard-sidebar {
        width: 100%;
        height: auto;
        position: relative;
        border-right: none;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      }

      .dashboard-main {
        margin-left: 0;
        width: 100%;
        padding: 22px;
      }

      .dashboard-header {
        flex-direction: column;
        align-items: flex-start;
      }
    }

    @media (max-width: 768px) {
      .dashboard-main { padding: 18px; }
      .dashboard-header { padding: 20px; }

      .header-text h1 { font-size: 1.6rem; }

      .panel-card { padding: 18px; }

      .panel-toolbar { align-items: stretch; }

      .btn-action { width: 100%; }

      .form-grid { grid-template-columns: 1fr; }

      .modal-content { padding: 20px; }

      .modal-actions { flex-direction: column; }

      .btn-primary,
      .btn-secondary {
        width: 100%;
        justify-content: center;
      }
    }
  </style>

</body>
</html>