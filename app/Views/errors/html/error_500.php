<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 – Server Error | JongoHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background:#f4f6f9; display:flex; align-items:center; justify-content:center; min-height:100vh; }
        .error-code { font-size:6rem; font-weight:800; color:#C62828; line-height:1; }
        .error-icon { font-size:3rem; color:#1565C0; }
    </style>
</head>
<body>
    <div class="text-center" style="max-width:480px;padding:3rem 2rem">
        <div class="error-code">500</div>
        <div class="error-icon my-3"><i class="bi bi-exclamation-triangle"></i></div>
        <h4 class="fw-bold mb-2">Server Error</h4>
        <p class="text-muted mb-4">Something went wrong on our end. Please try again later.</p>
        <a href="javascript:history.back()" class="btn btn-outline-secondary me-2">
            <i class="bi bi-arrow-left me-1"></i>Go Back
        </a>
        <a href="<?= base_url('/') ?>" class="btn btn-primary">
            <i class="bi bi-house me-1"></i>Home
        </a>
    </div>
</body>
</html>
