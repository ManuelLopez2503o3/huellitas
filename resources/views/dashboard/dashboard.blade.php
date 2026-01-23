<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Panel Huellitas</title>
  <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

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

  <!-- Main -->
  <main class="dashboard-main">
    <header class="dashboard-header">
      <h1>Bienvenido, Manuel Alejandro</h1>
    </header>

    @if(session('success'))
      <div class="alert-success">
        {{ session('success') }}
      </div>
    @endif

    <!-- Fila con gráficos -->
    <div class="chart-row">

      <!-- Gráfico de Mascotas por Estatus -->
      <div class="chart-container">
        <h3>Distribución de Mascotas (Activo vs Inactivo)</h3>
        <canvas id="estatusMascotasChart"></canvas>
      </div>

      <!-- Gráfico de Entidades por Estatus -->
      <div class="chart-container">
        <h3>Distribución de Entidades (Activo vs Inactivo)</h3>
        <canvas id="estatusEntidadesChart"></canvas>
      </div>

      <!-- Gráfico de Contenido -->
      <div class="chart-container">
        <h3>Distribución de Contenido</h3>
        <canvas id="estatusContenidoChart"></canvas>
      </div>

    </div>

    <!-- Gráfico de Usuarios por Rol -->
    <div class="chart-container usuarios-chart" style="width: 90%; margin: 0 auto;">
      <h3>Distribución de Usuarios por Rol</h3>
      <canvas id="usuariosPorRolChart"></canvas>
    </div>

  </main>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Obtener las entidades activas e inactivas
      @php
        $activosEntidades = App\Models\Entidad::where('estatus', true)->count();
        $inactivosEntidades = App\Models\Entidad::where('estatus', false)->count();
      @endphp

      // Obtener las mascotas activas e inactivas
      @php
        $activosMascotas = App\Models\Mascota::where('estatus', 'activo')->count();
        $inactivosMascotas = App\Models\Mascota::where('estatus', 'inactivo')->count();
      @endphp 

      // Obtener la cantidad de contenidos
      @php
        $totalContenido = App\Models\Contenido::count();
      @endphp

      // Datos para el gráfico de estatus de las mascotas (activo vs inactivo)
      const estatusMascotasData = {
        active: {{ $activosMascotas }},
        inactive: {{ $inactivosMascotas }}
      };

      // Datos para el gráfico de estatus de las entidades (activo vs inactivo)
      const estatusEntidadesData = {
        active: {{ $activosEntidades }},
        inactive: {{ $inactivosEntidades }}
      };

      // Datos para el gráfico de contenidos (total de contenidos)
      const estatusContenidoData = {
        total: {{ $totalContenido }},
      };

      // Datos para el gráfico de usuarios por rol (usuarios vs administradores)
      @php
        $usuariosPorRol = [
          'usuarios' => App\Models\Usuario::where('rol', 'usuario')->count(),
          'administradores' => App\Models\Usuario::where('rol', 'admin')->count(),
        ];
      @endphp

      const usuariosPorRolData = {
        usuarios: {{ $usuariosPorRol['usuarios'] }},
        administradores: {{ $usuariosPorRol['administradores'] }},
      };

      // Gráfico de estatus de mascotas (Activo vs Inactivo)
      const ctxEstatusMascotas = document.getElementById('estatusMascotasChart').getContext('2d');
      new Chart(ctxEstatusMascotas, {
        type: 'pie',
        data: {
          labels: ['Activo', 'Inactivo'],
          datasets: [{
            label: 'Estatus de Mascotas',
            data: [estatusMascotasData.active, estatusMascotasData.inactive],
            backgroundColor: ['#4caf50', '#f44336'],
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: {
              position: 'top',
            },
            tooltip: {
              callbacks: {
                label: function (tooltipItem) {
                  return `${tooltipItem.label}: ${tooltipItem.raw}`;
                }
              }
            }
          }
        }
      });

      // Gráfico de estatus de entidades (Activo vs Inactivo)
      const ctxEstatusEntidades = document.getElementById('estatusEntidadesChart').getContext('2d');
      new Chart(ctxEstatusEntidades, {
        type: 'pie',
        data: {
          labels: ['Activo', 'Inactivo'],
          datasets: [{
            label: 'Estatus de Entidades',
            data: [estatusEntidadesData.active, estatusEntidadesData.inactive],
            backgroundColor: ['#4caf50', '#f44336'],
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: {
              position: 'top',
            },
            tooltip: {
              callbacks: {
                label: function (tooltipItem) {
                  return `${tooltipItem.label}: ${tooltipItem.raw}`;
                }
              }
            }
          }
        }
      });

      // Gráfico de contenidos (total de contenidos)
      const ctxEstatusContenido = document.getElementById('estatusContenidoChart').getContext('2d');
      new Chart(ctxEstatusContenido, {
        type: 'bar',
        data: {
          labels: ['Contenido Total'],
          datasets: [{
            label: 'Cantidad de Contenidos',
            data: [estatusContenidoData.total],
            backgroundColor: ['#ff9800'],
            borderColor: ['#f57c00'],
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          scales: {
            y: {
              beginAtZero: true
            }
          }
        }
      });

      // Gráfico de usuarios por rol (Usuarios vs Administradores)
      const ctxUsuariosPorRol = document.getElementById('usuariosPorRolChart').getContext('2d');
      new Chart(ctxUsuariosPorRol, {
        type: 'bar',
        data: {
          labels: ['Usuarios', 'Administradores'],
          datasets: [{
            label: 'Distribución de Usuarios',
            data: [usuariosPorRolData.usuarios, usuariosPorRolData.administradores],
            backgroundColor: ['#03a9f4', '#8bc34a'],
            borderColor: ['#0288d1', '#558b2f'],
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          scales: {
            y: {
              beginAtZero: true
            }
          }
        }
      });

    });
  </script>

  <style>
    /* Estilos para la sección principal */
    .dashboard-main {
      padding: 30px;
      margin-left: 260px;
      margin-top: 30px;
      border-radius: 10px;
    }

    .dashboard-header h1 {
      color: #34495e;
      font-size: 2em;
      margin-bottom: 20px;
      text-align: center;
      font-weight: bold;
    }

    .alert-success {
      background-color: #4caf50;
      color: white;
      padding: 10px;
      margin-bottom: 20px;
      border-radius: 5px;
      font-weight: bold;
      text-align: center;
    }

    .chart-row {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }

    .chart-container {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border-radius: 12px;
      padding: 15px;
      margin: 10px;
      border: 1px solid rgba(255, 255, 255, 0.3);
      width: 45%; /* Ancho ajustado */
      text-align: center;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .chart-container h3 {
      color: #34495e;
      font-size: 1.3em;
      margin-bottom: 10px;
      font-weight: bold;
    }

    canvas {
      max-width: 100% !important;
      height: 180px !important; /* Ajustado para que no sea tan alto */
    }

    @media (max-width: 768px) {
      .chart-container {
        width: 100%;
        margin-bottom: 20px;
      }

      .chart-row {
        flex-direction: column;
        align-items: center;
      }
    }
  </style>

</body>

</html>
