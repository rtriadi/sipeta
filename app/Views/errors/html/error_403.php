<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Akses Ditolak - SIPETA</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f8fafc; color: #1e293b; display: grid; place-items: center; min-height: 100vh; margin: 0; padding: 1.5rem; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 0.75rem; max-width: 28rem; padding: 2rem; text-align: center; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06); }
        .code { font-size: 2.5rem; font-weight: 700; color: #0f5132; margin: 0 0 0.5rem; }
        h1 { font-size: 1.25rem; margin: 0 0 0.75rem; }
        p { color: #475569; margin: 0 0 1.5rem; line-height: 1.5; }
        a { display: inline-block; background: #0f5132; color: #fff; text-decoration: none; padding: 0.625rem 1.25rem; border-radius: 0.5rem; font-weight: 600; }
        a:hover { background: #0b3d26; }
    </style>
</head>
<body>
    <main class="card">
        <p class="code">403</p>
        <h1>Akses Ditolak</h1>
        <p><?= esc($message ?? 'Anda tidak memiliki hak akses untuk membuka halaman ini.') ?></p>
        <a href="<?= esc(base_url('/')) ?>">Kembali ke Beranda</a>
    </main>
</body>
</html>
