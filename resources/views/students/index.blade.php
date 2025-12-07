<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Students</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Elegant custom styling -->
    <style>
        :root {
            --brand-primary: #4c6fff;
            --brand-primary-soft: #f3f4ff;
            --brand-danger-soft: #fff3f3;
            --brand-body-bg: #f5f7fb;
        }

        body {
            background: radial-gradient(circle at top left, #ffffff 0, #eef1f9 45%, #e3e8f5 100%);
            min-height: 100vh;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #2f3542;
        }

        .page-wrapper {
            max-width: 1120px;
            margin: 3rem auto;
        }

        .page-header {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 1rem;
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
        }

        .card-header {
            background: linear-gradient(135deg, var(--brand-primary), #7f5dff);
            border-bottom: none;
            color: #fff;
            padding: 1rem 1.5rem;
        }

        .card-header h5 {
            margin: 0;
            font-weight: 600;
        }

        .badge-soft {
            background-color: rgba(255, 255, 255, 0.16);
            color: #f9fafb;
            font-size: 0.7rem;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .table-wrapper {
            background-color: #fff;
        }

        .table {
            margin-bottom: 0;
            vertical-align: middle;
            font-size: 0.9rem;
        }

        .table thead th {
            text-transform: uppercase;
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            color: #94a3b8;
            border-bottom-width: 1px;
        }

        .table tbody tr {
            transition: background-color 0.18s ease, transform 0.12s ease;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
            transform: translateY(-1px);
        }

        .table td,
        .table th {
            padding: 0.8rem 1.25rem;
        }

        .table td:first-child,
        .table th:first-child {
            padding-left: 1.5rem;
        }

        .table td:last-child,
        .table th:last-child {
            padding-right: 1.5rem;
        }

        .btn-pill {
            border-radius: 999px;
        }

        .btn-outline-primary {
            border-color: rgba(76, 111, 255, 0.3);
            color: var(--brand-primary);
        }

        .btn-outline-primary:hover {
            background-color: var(--brand-primary-soft);
            border-color: var(--brand-primary);
        }

        .btn-danger-soft {
            background-color: var(--brand-danger-soft);
            color: #e03131;
            border-color: transparent;
        }

        .btn-danger-soft:hover {
            background-color: #ffc9c9;
            color: #c92a2a;
        }

        .btn-create {
            background: linear-gradient(135deg, var(--brand-primary), #7f5dff);
            border: none;
            color: #fff;
            padding-inline: 1.2rem;
            border-radius: 999px;
            box-shadow: 0 10px 20px rgba(76, 111, 255, 0.3);
        }

        .btn-create:hover {
            filter: brightness(1.05);
            box-shadow: 0 12px 24px rgba(76, 111, 255, 0.35);
            color: #fff;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            background-color: #ecfdf5;
            color: #15803d;
            font-size: 0.7rem;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background-color: #22c55e;
        }

        .alert {
            border-radius: 0.75rem;
            border: none;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        }

        @media (max-width: 576px) {
            .page-wrapper {
                margin: 1.5rem auto;
                padding-inline: 0.75rem;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .card-header {
                padding-inline: 1.25rem;
            }

            .table td,
            .table th {
                padding: 0.7rem 1rem;
            }
        }
    </style>
</head>
<body>
<div class="page-wrapper">
    <div class="page-header">
        <div>
            <h1 class="page-title h4 mb-1">Students</h1>
            <p class="page-subtitle">Manage student records, updates, and actions from a single clean interface.</p>
        </div>
        <a href="/students/create" class="btn btn-create btn-sm d-inline-flex align-items-center gap-1">
            <span class="fw-semibold">+ New student</span>
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mb-3">
            <strong class="d-block mb-1">There were some problems with your request.</strong>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success mb-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="card card-elevated">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Student list</h5>
                <small class="opacity-75">All students currently registered in the system.</small>
            </div>
            <span class="badge-soft">
                Records: {{ $students->count() }}
            </span>
        </div>

        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Date of birth</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td class="text-muted">{{ $student->id }}</td>
                            <td class="fw-semibold">{{ $student->name }}</td>
                            <td class="text-muted">{{ $student->email }}</td>
                            <td>{{ $student->date_of_birth }}</td>
                            <td class="text-muted">
                                <span class="status-pill">
                                    <span class="status-dot"></span>
                                    {{ $student->created_at->diffForHumans() }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="/students/{{ $student->id }}/update"
                                   class="btn btn-outline-primary btn-sm btn-pill me-1">
                                    Edit
                                </a>
                                <form action="/students/{{ $student->id }}/delete"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this student?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-danger-soft btn-sm btn-pill">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No students found. Use “New student” to create your first record.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
