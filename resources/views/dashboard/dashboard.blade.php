<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Panel de Administración | Huellitas</title>

  <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

  @php
    $activosEntidades = App\Models\Entidad::where('estatus', true)->count();
    $inactivosEntidades = App\Models\Entidad::where('estatus', false)->count();

    $activosMascotas = App\Models\Mascota::where('estatus', 'activo')->count();
    $inactivosMascotas = App\Models\Mascota::where('estatus', 'inactivo')->count();

    $totalContenido = App\Models\Contenido::count();

    $usuariosPorRol = [
      'usuarios' => App\Models\Usuario::where('rol', 'usuario')->count(),
      'administradores' => App\Models\Usuario::where('rol', 'admin')->count(),
    ];

    $totalMascotas = $activosMascotas + $inactivosMascotas;
    $totalEntidades = $activosEntidades + $inactivosEntidades;
    $totalUsuarios = $usuariosPorRol['usuarios'] + $usuariosPorRol['administradores'];
  @endphp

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
      <a class="tile is-active" href="/dashboard">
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

    <!-- HEADER -->
    <header class="dashboard-header">
      <div class="header-text">
        <h1>Bienvenido, {{ Auth::user()->nombre }}</h1>
        <p>Visualiza el estado general de la plataforma Huellitas.</p>
      </div>

      <div class="header-badge">
        <i class="fa-solid fa-shield-dog"></i>
        <span>Administrador</span>
      </div>
    </header>

    @if(session('success'))
      <div class="alert-success">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    <!-- KPI CARDS -->
    <section class="stats-grid">
      <article class="stat-card">
        <div class="stat-icon mascotas">
          <i class="fa-solid fa-paw"></i>
        </div>
        <div class="stat-info">
          <h3>Total Mascotas</h3>
          <p>{{ $totalMascotas }}</p>
          <span>{{ $activosMascotas }} activas / {{ $inactivosMascotas }} inactivas</span>
        </div>
      </article>

      <article class="stat-card">
        <div class="stat-icon entidades">
          <i class="fa-solid fa-hand-holding-heart"></i>
        </div>
        <div class="stat-info">
          <h3>Total Entidades</h3>
          <p>{{ $totalEntidades }}</p>
          <span>{{ $activosEntidades }} activas / {{ $inactivosEntidades }} inactivas</span>
        </div>
      </article>

      <article class="stat-card">
        <div class="stat-icon usuarios">
          <i class="fa-solid fa-users"></i>
        </div>
        <div class="stat-info">
          <h3>Total Usuarios</h3>
          <p>{{ $totalUsuarios }}</p>
          <span>{{ $usuariosPorRol['usuarios'] }} usuarios / {{ $usuariosPorRol['administradores'] }} admins</span>
        </div>
      </article>

      <article class="stat-card">
        <div class="stat-icon contenido">
          <i class="fa-solid fa-book"></i>
        </div>
        <div class="stat-info">
          <h3>Contenido Educativo</h3>
          <p>{{ $totalContenido }}</p>
          <span>Registros disponibles en la plataforma</span>
        </div>
      </article>
    </section>

    <!-- CHARTS -->
    <section class="charts-grid">
      <div class="chart-card">
        <div class="card-head">
          <h3>Distribución de Mascotas</h3>
          <span>Estatus activo e inactivo</span>
        </div>
        <div class="chart-box">
          <canvas id="estatusMascotasChart"></canvas>
        </div>
      </div>

      <div class="chart-card">
        <div class="card-head">
          <h3>Distribución de Entidades</h3>
          <span>Fundaciones, refugios y clínicas</span>
        </div>
        <div class="chart-box">
          <canvas id="estatusEntidadesChart"></canvas>
        </div>
      </div>

      <div class="chart-card">
        <div class="card-head">
          <h3>Contenido Publicado</h3>
          <span>Total de contenido educativo</span>
        </div>
        <div class="chart-box">
          <canvas id="estatusContenidoChart"></canvas>
        </div>
      </div>

      <div class="chart-card full-width">
        <div class="card-head">
          <h3>Distribución de Usuarios por Rol</h3>
          <span>Comparativa entre usuarios y administradores</span>
        </div>
        <div class="chart-box chart-box-large">
          <canvas id="usuariosPorRolChart"></canvas>
        </div>
      </div>
    </section>

  </main>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const estatusMascotasData = {
        active: {{ $activosMascotas }},
        inactive: {{ $inactivosMascotas }}
      };

      const estatusEntidadesData = {
        active: {{ $activosEntidades }},
        inactive: {{ $inactivosEntidades }}
      };

      const estatusContenidoData = {
        total: {{ $totalContenido }}
      };

      const usuariosPorRolData = {
        usuarios: {{ $usuariosPorRol['usuarios'] }},
        administradores: {{ $usuariosPorRol['administradores'] }}
      };

      const commonLegend = {
        position: 'bottom'
      };

      // Mascotas
      const ctxEstatusMascotas = document.getElementById('estatusMascotasChart').getContext('2d');
      new Chart(ctxEstatusMascotas, {
        type: 'doughnut',
        data: {
          labels: ['Activo', 'Inactivo'],
          datasets: [{
            label: 'Estatus de Mascotas',
            data: [estatusMascotasData.active, estatusMascotasData.inactive],
            backgroundColor: ['#4caf50', '#f44336'],
            borderWidth: 0
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: commonLegend,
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

      // Entidades
      const ctxEstatusEntidades = document.getElementById('estatusEntidadesChart').getContext('2d');
      new Chart(ctxEstatusEntidades, {
        type: 'doughnut',
        data: {
          labels: ['Activo', 'Inactivo'],
          datasets: [{
            label: 'Estatus de Entidades',
            data: [estatusEntidadesData.active, estatusEntidadesData.inactive],
            backgroundColor: ['#4caf50', '#f44336'],
            borderWidth: 0
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: commonLegend,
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

      // Contenido
      const ctxEstatusContenido = document.getElementById('estatusContenidoChart').getContext('2d');
      new Chart(ctxEstatusContenido, {
        type: 'bar',
        data: {
          labels: ['Contenido Total'],
          datasets: [{
            label: 'Cantidad',
            data: [estatusContenidoData.total],
            backgroundColor: ['#ff9800'],
            borderRadius: 8,
            borderWidth: 0
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                stepSize: 1
              },
              grid: {
                color: 'rgba(255,255,255,0.08)'
              }
            },
            x: {
              grid: {
                display: false
              }
            }
          }
        }
      });

      // Usuarios por rol
      const ctxUsuariosPorRol = document.getElementById('usuariosPorRolChart').getContext('2d');
      new Chart(ctxUsuariosPorRol, {
        type: 'bar',
        data: {
          labels: ['Usuarios', 'Administradores'],
          datasets: [{
            label: 'Cantidad',
            data: [usuariosPorRolData.usuarios, usuariosPorRolData.administradores],
            backgroundColor: ['#03a9f4', '#8bc34a'],
            borderRadius: 8,
            borderWidth: 0
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                stepSize: 1
              },
              grid: {
                color: 'rgba(255,255,255,0.08)'
              }
            },
            x: {
              grid: {
                display: false
              }
            }
          }
        }
      });
    });
  </script>

  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #0f172a, #1e293b);
      color: #ffffff;
    }

    /* SIDEBAR */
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
    }

    .tile .t-text h4 {
      margin: 0;
      font-size: 0.98rem;
      font-weight: 700;
      color: #fff;
    }

    .tile .t-text span {
      font-size: 0.82rem;
      color: rgba(255, 255, 255, 0.68);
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

    /* MAIN */
    .dashboard-main {
      margin-left: 270px;
      min-height: 100vh;
      padding: 32px;
    }

    .dashboard-header {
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
    }

    .header-text h1 {
      margin: 0;
      font-size: 2rem;
      color: #ffffff;
      font-weight: 700;
    }

    .header-text p {
      margin: 8px 0 0;
      color: rgba(255, 255, 255, 0.72);
      font-size: 0.97rem;
    }

    .header-badge {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 16px;
      border-radius: 14px;
      background: rgba(0, 180, 216, 0.12);
      border: 1px solid rgba(0, 180, 216, 0.25);
      color: #00b4d8;
      font-weight: 700;
      white-space: nowrap;
    }

    .alert-success {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      background: rgba(76, 175, 80, 0.16);
      color: #d9ffe0;
      padding: 14px 18px;
      margin-bottom: 24px;
      border-radius: 14px;
      font-weight: 600;
      border: 1px solid rgba(76, 175, 80, 0.25);
    }

    /* KPI */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 18px;
      margin-bottom: 26px;
    }

    .stat-card {
      display: flex;
      align-items: center;
      gap: 16px;
      padding: 22px 20px;
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.06);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.08);
      box-shadow: 0 10px 24px rgba(0, 0, 0, 0.18);
      min-height: 120px;
    }

    .stat-icon {
      width: 58px;
      height: 58px;
      border-radius: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.35rem;
      color: #fff;
      flex-shrink: 0;
    }

    .stat-icon.mascotas {
      background: linear-gradient(135deg, #ff9800, #f57c00);
    }

    .stat-icon.entidades {
      background: linear-gradient(135deg, #e91e63, #c2185b);
    }

    .stat-icon.usuarios {
      background: linear-gradient(135deg, #03a9f4, #0288d1);
    }

    .stat-icon.contenido {
      background: linear-gradient(135deg, #8bc34a, #558b2f);
    }

    .stat-info h3 {
      margin: 0;
      font-size: 0.98rem;
      color: rgba(255, 255, 255, 0.75);
      font-weight: 600;
    }

    .stat-info p {
      margin: 8px 0 6px;
      font-size: 1.9rem;
      font-weight: 800;
      color: #fff;
    }

    .stat-info span {
      font-size: 0.84rem;
      color: rgba(255, 255, 255, 0.65);
      line-height: 1.4;
      display: block;
    }

    /* CHARTS */
    .charts-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 20px;
    }

    .chart-card {
      background: rgba(255, 255, 255, 0.06);
      backdrop-filter: blur(12px);
      border-radius: 22px;
      padding: 22px;
      border: 1px solid rgba(255, 255, 255, 0.08);
      box-shadow: 0 10px 24px rgba(0, 0, 0, 0.18);
    }

    .chart-card.full-width {
      grid-column: 1 / -1;
    }

    .card-head {
      margin-bottom: 18px;
    }

    .card-head h3 {
      margin: 0;
      font-size: 1.15rem;
      color: #ffffff;
      font-weight: 700;
    }

    .card-head span {
      display: inline-block;
      margin-top: 6px;
      font-size: 0.88rem;
      color: rgba(255, 255, 255, 0.65);
    }

    .chart-box {
      position: relative;
      width: 100%;
      height: 290px;
    }

    .chart-box-large {
      height: 340px;
    }

    /* RESPONSIVE */
    @media (max-width: 1200px) {
      .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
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
        padding: 22px;
      }

      .charts-grid {
        grid-template-columns: 1fr;
      }

      .chart-card.full-width {
        grid-column: auto;
      }

      .dashboard-header {
        flex-direction: column;
        align-items: flex-start;
      }
    }

    @media (max-width: 768px) {
      .stats-grid {
        grid-template-columns: 1fr;
      }

      .dashboard-main {
        padding: 18px;
      }

      .dashboard-header {
        padding: 20px;
      }

      .header-text h1 {
        font-size: 1.6rem;
      }

      .chart-box,
      .chart-box-large {
        height: 260px;
      }

      .tile {
        padding: 13px 14px;
      }
    }
  </style>

</body>

</html>