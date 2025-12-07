<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --brand-primary: #4c6fff;
            --brand-primary-soft: #f3f4ff;
            --brand-body-bg: #f5f7fb;
        }

        body {
            background: radial-gradient(circle at top left, #ffffff 0, #eef1f9 45%, #e3e8f5 100%);
            min-height: 100vh;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #2f3542;
        }

        .page-wrapper {
            max-width: 720px;
            margin: 3rem auto;
            padding-inline: 1rem;
        }

        .page-header {
            margin-bottom: 1.5rem;
        }

        .page-title {
            font-weight: 600;
            letter-spacing: 0.03em;
        }

        .page-subtitle {
            margin: 0;
            color: #6c757d;
            font-size: 0.9rem;
        }

        .card-elevated {
            border: none;
            border-radius: 1rem;
            box-shadow:
                0 14px 30px rgba(15, 23, 42, 0.12),
                0 2px 6px rgba(15, 23, 42, 0.06);
            overflow: hidden;
            background: #fff;
        }

        .card-header {
            background: linear-gradient(135deg, var(--brand-primary), #7f5dff);
            border-bottom: none;
            color: #fff;
            padding: 1.25rem 1.5rem;
        }

        .card-header h5 {
            margin: 0;
            font-weight: 600;
        }

        .card-body {
            padding: 2rem 1.75rem;
        }

        .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 1.5px solid #e2e8f0;
            border-radius: 0.65rem;
            padding: 0.7rem 1rem;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 0.2rem rgba(76, 111, 255, 0.12);
            outline: none;
        }

        .form-control::placeholder {
            color: #cbd5e1;
        }

        .btn-pill {
            border-radius: 999px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .btn-primary-gradient {
            background: linear-gradient(135deg, var(--brand-primary), #7f5dff);
            border: none;
            color: #fff;
            box-shadow: 0 8px 18px rgba(76, 111, 255, 0.28);
        }

        .btn-primary-gradient:hover {
            filter: brightness(1.08);
            box-shadow: 0 10px 22px rgba(76, 111, 255, 0.35);
            color: #fff;
        }

        .btn-outline-secondary {
            border-color: #cbd5e1;
            color: #64748b;
        }

        .btn-outline-secondary:hover {
            background-color: #f1f5f9;
            border-color: #94a3b8;
            color: #475569;
        }

        .alert {
            border-radius: 0.75rem;
            border: none;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        }

        .alert ul {
            margin-bottom: 0;
            padding-left: 1.25rem;
        }

        .badge-info {
            background-color: rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        @media (max-width: 576px) {
            .page-wrapper {
                margin: 1.5rem auto;
            }

            .card-body {
                padding: 1.5rem 1.25rem;
            }
        }
    </style>
</head>
<body>

<div class="page-wrapper">
    <div class="page-header">
        <h1 class="page-title h4 mb-1">Edit student</h1>
        <p class="page-subtitle">Update the student information below and save your changes.</p>
    </div>

    <div class="card card-elevated">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5>Student form</h5>
                <small class="opacity-75">Editing record for {{ $student->name }}</small>
            </div>
            <span class="badge-info">ID: {{ $student->id }}</span>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <strong class="d-block mb-2">Please correct the following errors:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/students/{{ $student->id }}/update" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input 
                            type="text" 
                            class="form-control" 
                            name="name"
                            placeholder="John Doe"
                            value="{{ old('name', $student->name) }}"
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input 
                            type="email" 
                            class="form-control" 
                            name="email"
                            placeholder="name@example.com"
                            value="{{ old('email', $student->email) }}"
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Date of Birth</label>
                        <input 
                            type="date" 
                            class="form-control" 
                            name="date_of_birth"
                            value="{{ old('date_of_birth', $student->date_of_birth) }}"
                        >
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-outline-secondary btn-pill">
                        Reset
                    </button>
                    <button type="submit" class="btn btn-primary-gradient btn-pill">
                        Update student
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
