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
    --primary-dark: #212529;
    --accent-green: #25D366;
}

/* ===== Body & Background ===== */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
}

/* ===== Container ===== */
.container-auth {
    width: 100%;
    max-width: 450px;
    padding: 15px;
}

/* ===== Card ===== */
.card-auth {
    background: #fff;
    border-radius: 20px;
    padding: 35px 25px;
    box-shadow: 0 15px 50px rgba(0,0,0,0.2);
    opacity: 0;
    transform: translateY(30px);
    animation: fadeUp 0.8s forwards;
}
@keyframes fadeUp {
    to { opacity: 1; transform: translateY(0); }
}

/* ===== Logo ===== */
.logo {
    height: 70px;
    margin-bottom: 15px;
    filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.2));
}

/* ===== Headings & Text ===== */
h3 { font-weight: 700; color: var(--primary-dark); }
p { color: #6c757d; font-weight: 400; }

/* ===== Input Fields ===== */
.form-control {
    border-radius: 12px;
    border: 1px solid #ced4da;
    transition: all 0.3s ease;
}
.form-control:focus {
    border-color: var(--accent-green);
    box-shadow: 0 0 10px rgba(37, 211, 102, 0.3);
}

/* ===== Buttons ===== */
.btn-dark {
    background: var(--primary-dark);
    border: none;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-dark:hover {
    background: linear-gradient(90deg, #343a40, #212529);
    transform: scale(1.03);
}

/* ===== Links ===== */
.text-muted a {
    font-weight: 600;
    color: var(--primary-dark);
    text-decoration: none;
    transition: all 0.3s ease;
}
.text-muted a:hover {
    color: var(--accent-green);
    text-decoration: underline;
}

/* ===== Responsive ===== */
@media (max-width: 576px) {
    .card-auth { padding: 25px 15px; }
    .logo { height: 60px; }
}
</style>
</head>
<body>
<div class="container-auth">
    @yield('content')
</div>
</body>
</html>
