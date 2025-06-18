<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .success-icon {
            font-size: 5rem;
            color: #198754;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow text-center">
                    <div class="card-body py-5">
                        <div class="success-icon mb-4">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <h2 class="mb-4">Payment Successful!</h2>
                        <p class="lead mb-4">Your membership has been activated successfully.</p>
                        <div class="alert alert-success mb-4">
                            <h5>Membership Details</h5>
                            <p class="mb-0">
                                Type: {{ ucfirst(Auth::user()->membership->type) }}<br>
                                Status: Active<br>
                                Valid Until: {{ now()->addMonth()->format('F d, Y') }}
                            </p>
                        </div>
                        <div class="d-grid gap-2 col-md-6 mx-auto">
                            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">
                                Go to Dashboard
                            </a>
                            <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary">
                                View Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 