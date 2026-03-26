<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Panel Huellitas | Contenido Educativo</title>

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
          <span>Fundaciones, refugios y clínicas</span>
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
          <i class="fa-solid fa-right-from-bracket"></i>
          <span>Cerrar sesión</span>
        </button>
      </form>
    </div>
  </aside>

  <!-- Main -->
  <main class="dashboard-main">

    <header class="dashboard-header">
      <div class="header-text">
        <h1>Gestionar Contenido Educativo</h1>
        <p>Administra los recursos informativos disponibles para los usuarios de la plataforma.</p>
      </div>

      <div class="header-badge">
        <i class="fa-solid fa-book-open-reader"></i>
        <span>{{ count($contenidos) }} registros</span>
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
          <h2>Listado de contenidos</h2>
          <p>Consulta, agrega, edita o elimina contenido educativo desde este módulo.</p>
        </div>

        <button class="btn-action" id="btnAgregarContenido" type="button">
          <i class="fa-solid fa-plus"></i>
          <span>Agregar contenido</span>
        </button>
      </div>

      <div class="table-wrapper">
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
            @forelse($contenidos as $contenido)
              <tr>
                <td class="title-cell">
                  <strong>{{ $contenido->titulo }}</strong>
                </td>

                <td class="description-cell">
                  {{ \Illuminate\Support\Str::limit($contenido->informacion, 90) }}
                </td>

                <td>
                  @if($contenido->img)
                    <img
                      src="{{ $contenido->img }}"
                      alt="Imagen de {{ $contenido->titulo }}"
                      class="table-image"
                    >
                  @else
                    <span class="empty-badge">Sin imagen</span>
                  @endif
                </td>

                <td>
                  <div class="actions-group">
                    <button
                      type="button"
                      class="action-btn edit-btn"
                      data-id="{{ $contenido->id }}"
                      data-titulo="{{ $contenido->titulo }}"
                      data-informacion="{{ $contenido->informacion }}"
                      data-update-url="{{ route('admin.contenido.update', $contenido->id) }}"
                    >
                      <i class="fa-solid fa-pen"></i>
                      <span>Editar</span>
                    </button>

                    <form action="{{ route('admin.contenido.destroy', $contenido->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este contenido?')">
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
                <td colspan="4">
                  <div class="empty-state">
                    <i class="fa-solid fa-book-open"></i>
                    <p>No hay contenidos registrados todavía.</p>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </main>

  <!-- Modal (CREAR / EDITAR) -->
  <div class="modal-container" id="formContainer">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h3 id="modalTitle">Agregar Contenido Educativo</h3>
          <p>Completa la información del recurso educativo.</p>
        </div>

        <button type="button" class="modal-close" id="btnCerrarFormulario">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <form id="contentForm" action="{{ route('admin.contenido.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="_method" id="methodField" disabled>

        <div class="form-grid">
          <div class="form-group full-width">
            <label for="titulo">Título</label>
            <input type="text" id="titulo" name="titulo" placeholder="Escribe el título del contenido" required>
          </div>

          <div class="form-group full-width">
            <label for="informacion">Descripción</label>
            <textarea id="informacion" name="informacion" placeholder="Escribe la descripción del contenido" required></textarea>
          </div>

          <div class="form-group full-width">
            <label for="img">Imagen (opcional)</label>
            <input type="file" id="img" name="img">
          </div>
        </div>

        <div class="modal-actions">
          <button type="submit" class="btn-primary" id="submitBtn">
            <i class="fa-solid fa-floppy-disk"></i>
            <span>Crear</span>
          </button>

          <button type="button" class="btn-secondary" id="btnCancelarFormulario">
            <i class="fa-solid fa-ban"></i>
            <span>Cancelar</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const modalContainer = document.getElementById('formContainer');
      const btnAgregar = document.getElementById('btnAgregarContenido');
      const btnCerrar = document.getElementById('btnCerrarFormulario');
      const btnCancelar = document.getElementById('btnCancelarFormulario');
      const contentForm = document.getElementById('contentForm');
      const methodField = document.getElementById('methodField');
      const modalTitle = document.getElementById('modalTitle');
      const submitBtn = document.getElementById('submitBtn');

      function closeModal() {
        modalContainer.classList.remove('show');
      }

      function openCreateMode() {
        modalContainer.classList.add('show');

        contentForm.action = "{{ route('admin.contenido.store') }}";
        methodField.disabled = true;
        methodField.value = '';

        modalTitle.textContent = 'Agregar Contenido Educativo';
        submitBtn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i><span>Crear</span>';

        contentForm.reset();
      }

      function openEditMode(btn) {
        modalContainer.classList.add('show');

        const updateUrl = btn.getAttribute('data-update-url');
        const titulo = btn.getAttribute('data-titulo');
        const informacion = btn.getAttribute('data-informacion');

        contentForm.action = updateUrl;
        methodField.disabled = false;
        methodField.value = 'PUT';

        modalTitle.textContent = 'Editar Contenido Educativo';
        submitBtn.innerHTML = '<i class="fa-solid fa-pen-to-square"></i><span>Actualizar</span>';

        document.getElementById('titulo').value = titulo;
        document.getElementById('informacion').value = informacion;
        document.getElementById('img').value = '';
      }

      btnAgregar.addEventListener('click', openCreateMode);

      document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', () => openEditMode(btn));
      });

      btnCerrar.addEventListener('click', closeModal);
      btnCancelar.addEventListener('click', closeModal);

      modalContainer.addEventListener('click', (e) => {
        if (e.target === modalContainer) {
          closeModal();
        }
      });
    });
  </script>

  <style>
    * {
      box-sizing: border-box;
    }

    html, body {
      width: 100%;
      overflow-x: hidden;
    }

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

    .logout-wrap {
      margin-top: 24px;
    }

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

    .logout-btn:hover {
      background: rgba(244, 67, 54, 0.24);
    }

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
      min-width: 950px;
      border-collapse: collapse;
      background: transparent !important;
      table-layout: auto;
    }

    .data-table thead th {
      padding: 18px 16px;
      text-align: left;
      font-size: 0.94rem;
      font-weight: 700;
      color: #ffffff !important;
      background: rgba(255, 255, 255, 0.08) !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.10);
      white-space: nowrap;
      letter-spacing: 0.3px;
    }

    .data-table tbody,
    .data-table tbody tr,
    .data-table tbody td {
      background: transparent !important;
    }

    .data-table tbody tr {
      transition: background 0.25s ease;
    }

    .data-table tbody tr:nth-child(odd) {
      background: rgba(255, 255, 255, 0.02) !important;
    }

    .data-table tbody tr:nth-child(even) {
      background: rgba(255, 255, 255, 0.04) !important;
    }

    .data-table tbody tr:hover {
      background: rgba(255, 255, 255, 0.07) !important;
    }

    .data-table tbody td {
      padding: 18px 16px;
      color: rgba(255, 255, 255, 0.90) !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.06);
      vertical-align: middle;
      line-height: 1.45;
    }

    .title-cell {
      min-width: 220px;
    }

    .title-cell strong {
      color: #fff;
      font-weight: 700;
      display: inline-block;
      line-height: 1.35;
    }

    .description-cell {
      min-width: 320px;
      max-width: 420px;
      color: rgba(255, 255, 255, 0.78);
      line-height: 1.5;
    }

    .table-image {
      width: 110px;
      height: 72px;
      object-fit: cover;
      border-radius: 12px;
      border: 1px solid rgba(255, 255, 255, 0.12);
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.18);
      display: block;
    }

    .empty-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 8px 12px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.08);
      color: rgba(255, 255, 255, 0.76);
      font-size: 0.84rem;
      font-weight: 600;
      white-space: nowrap;
    }

    .actions-group {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      min-width: 210px;
    }

    .actions-group form {
      margin: 0;
    }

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

    .edit-btn:hover {
      background: rgba(3, 169, 244, 0.24);
    }

    .delete-btn {
      background: rgba(244, 67, 54, 0.16);
      border: 1px solid rgba(244, 67, 54, 0.25);
    }

    .delete-btn:hover {
      background: rgba(244, 67, 54, 0.24);
    }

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

    .modal-container.show {
      display: flex;
    }

    .modal-content {
      width: 100%;
      max-width: 650px;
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

    .modal-close:hover {
      background: rgba(255, 255, 255, 0.14);
    }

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

    .form-group.full-width {
      grid-column: 1 / -1;
    }

    .form-group label {
      margin-bottom: 8px;
      font-size: 0.94rem;
      font-weight: 600;
      color: #fff;
    }

    .form-group input,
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

    .form-group input:focus,
    .form-group textarea:focus {
      border-color: rgba(0, 180, 216, 0.35);
      box-shadow: 0 0 0 3px rgba(0, 180, 216, 0.10);
      background: rgba(255, 255, 255, 0.09);
    }

    .form-group textarea {
      min-height: 130px;
      resize: vertical;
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

    .btn-secondary:hover {
      background: rgba(255, 255, 255, 0.14);
    }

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
      .dashboard-main {
        padding: 18px;
      }

      .dashboard-header {
        padding: 20px;
      }

      .header-text h1 {
        font-size: 1.6rem;
      }

      .panel-card {
        padding: 18px;
      }

      .panel-toolbar {
        align-items: stretch;
      }

      .btn-action {
        justify-content: center;
        width: 100%;
      }

      .form-grid {
        grid-template-columns: 1fr;
      }

      .modal-content {
        padding: 20px;
      }

      .modal-actions {
        flex-direction: column;
      }

      .btn-primary,
      .btn-secondary {
        width: 100%;
        justify-content: center;
      }

      .data-table {
        min-width: 760px;
      }
    }
  </style>

</body>
</html>