<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --primary-dark: #1f1f2e;
    --primary-light: #2e2e3f;
    --accent-green: #25D366;
    --accent-light: #f8f9fa;
    --card-gradient: linear-gradient(135deg, #6c757d, #212529);
}

/* ===== Body ===== */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: var(--accent-light);
    color: #212529;
}

/* ===== Sidebar ===== */
.sidebar {
    width: 260px;
    background: var(--primary-dark);
    color: #fff;
    height: 100vh;
    padding-top: 20px;
    position: fixed;
    left: 0;
    top: 0;
    overflow-y: auto;
    transition: all 0.3s ease;
    z-index: 1000;
}
.sidebar a {
    display: flex;
    align-items: center;
    padding: 14px 22px;
    color: #fff;
    text-decoration: none;
    border-radius: 12px;
    margin-bottom: 10px;
    font-weight: 500;
    transition: all 0.3s ease;
}
.sidebar a i {
    width: 25px;
    text-align: center;
}
.sidebar a:hover {
    background: var(--accent-green);
    color: #fff;
    transform: translateX(5px);
}
.sidebar h3 {
    font-size: 1.6rem;
    letter-spacing: 1px;
    color: var(--accent-green);
}

/* ===== Toggle Sidebar Button ===== */
.sidebar-toggle {
    display: none;
    position: absolute;
    top: 15px;
    right: -50px;
    background: var(--primary-dark);
    border-radius: 50%;
    width: 40px;
    height: 40px;
    color: #fff;
    justify-content: center;
    align-items: center;
    cursor: pointer;
}
.sidebar-toggle:hover {
    background: var(--accent-green);
}

/* ===== Main Content ===== */
.main-content {
    margin-left: 260px;
    padding: 30px;
    transition: margin-left 0.3s;
}

/* ===== Cards ===== */
.card {
    border-radius: 15px;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
    background: #fff;
}
.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}
.card .card-body {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.card .card-icon {
    font-size: 2.5rem;
    color: var(--accent-green);
}

/* ===== Buttons ===== */
.btn-primary {
    background-color: var(--primary-dark);
    border: none;
    font-weight: 500;
    transition: 0.3s;
}
.btn-primary:hover { background-color: #12121b; }
.btn-success { background-color: #198754; border: none; font-weight: 500; }
.btn-success:hover { background-color: #157347; }
.btn-danger { font-weight: 500; transition: 0.3s; }
.btn-danger:hover { background-color: #c82333; }

/* ===== Table ===== */
.table thead {
    background: var(--primary-dark);
    color: #fff;
}
.table tbody tr:hover {
    background: rgba(37, 211, 102, 0.1);
    cursor: pointer;
}

/* ===== Header ===== */
h1, h5 { color: var(--primary-dark); }
.text-muted { color: #6c757d !important; }

/* ===== Cards Layout ===== */
.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

/* ===== Footer ===== */
.footer {
    text-align: center;
    padding: 15px;
    color: #6c757d;
    border-top: 1px solid #dee2e6;
}

/* ===== Responsive ===== */
@media(max-width: 992px) {
    .main-content { margin-left: 0; padding: 15px; }
    .sidebar { width: 100%; height: auto; position: relative; }
    .sidebar-toggle { display: flex; }
}
</style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <h3 class="text-center mb-4 fw-bold">Sinar Jaya</h3>
        <a href="{{ route('admin.dashboard') }}"><i class="fa fa-home me-2"></i> Dashboard</a>
        <a href="{{ route('admin.page.index') }}"><i class="fa fa-file-alt me-2"></i> Pages</a>
        <a href="{{ route('admin.service.index') }}"><i class="fa fa-cogs me-2"></i> Services</a>
        <a href="{{ route('admin.visitor.index') }}"><i class="fa fa-users me-2"></i> Pengunjung</a>

        <!-- Logout Form -->
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fa fa-sign-out-alt me-2"></i> Logout
        </a>
        <div class="sidebar-toggle" id="sidebarToggle"><i class="fa fa-bars"></i></div>
    </div>

    <!-- Main Content -->
    <div class="main-content flex-grow-1">
        <!-- Example Cards -->
        <div class="dashboard-cards mb-4">
            <div class="card p-3">
                <div class="card-body">
                    <div>
                        <h5>Pages</h5>
                        <h3>12</h3>
                    </div>
                    <i class="fa fa-file-alt card-icon"></i>
                </div>
            </div>
            <div class="card p-3">
                <div class="card-body">
                    <div>
                        <h5>Services</h5>
                        <h3>8</h3>
                    </div>
                    <i class="fa fa-cogs card-icon"></i>
                </div>
            </div>
            <div class="card p-3">
                <div class="card-body">
                    <div>
                        <h5>Pengunjung</h5>
                        <h3>1,245</h3>
                    </div>
                    <i class="fa fa-users card-icon"></i>
                </div>
            </div>
            <div class="card p-3">
                <div class="card-body">
                    <div>
                        <h5>Admin</h5>
                        <h3>3</h3>
                    </div>
                    <i class="fa fa-user-shield card-icon"></i>
                </div>
            </div>
        </div>

        @yield('content')
        <div class="footer mt-5">© 2025 Sinar Jaya Teknik. All Rights Reserved.</div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Sidebar toggle for mobile
document.getElementById('sidebarToggle').addEventListener('click', function() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('active');
});
</script>
</body>
</html>
