<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator App</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fa;
        }

        .navbar {
            background-color: #0d5ca8;
        }

        .calculator-card,
        .history-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: #fff;
        }

        .section-title {
            font-size: 22px;
            font-weight: 600;
        }

        .result-box {
            background: #e8f5e9;
            color: #198754;
            font-size: 30px;
            font-weight: bold;
            text-align: center;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #c3e6cb;
        }

        .operator-guide {
            background: #fff8e5;
            border: 1px solid #ffe2a3;
            border-radius: 6px;
            padding: 15px;
        }

        .table th,
        .table td {
            padding: 15px 10px;
            vertical-align: middle;
            text-align: center;
        }

        .table thead th {
            background-color: #f1f4f8;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid px-4">

        <a class="navbar-brand fw-bold fs-4" href="#">
            <i class="bi bi-calculator"></i>
            Calculator App
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-4">
                <li class="nav-item">
                    <a href="#" class="nav-link active">
                        <i class="bi bi-house"></i> Home
                    </a>
                </li>
            </ul>

            <div class="ms-auto">
                <a class="btn btn-danger" href="calculator/clear-history">
                    <i class="bi bi-trash"></i>
                    Clear History
                </a>
            </div>

        </div>
    </div>
</nav>


<!-- Main Content -->
<div class="container-fluid px-3 px-lg-4 py-4">

    <div class="row g-4">

        <!-- Calculator Section -->
        <div class="col-lg-5">

            <div class="calculator-card p-3 p-lg-4">

                <h4 class="section-title mb-4">
                    <i class="bi bi-calculator"></i>
                    Calculator
                </h4>

                <div class="alert alert-primary">
                    Enter amount and operator then click Calculate.
                </div>

                {{--@if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif--}}

                <!-- Calculator Form -->
                <form id="calculatorForm" action="/calculator/save" method="post">
                    @csrf

                    <!-- First Amount -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            First Amount
                        </label>

                        <input type="number"
                               step="any"
                               class="form-control form-control-lg"
                               name="first_amount"
                               placeholder="Enter first amount"
                               required>

                        @error('first_amount')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Operator -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Operator
                        </label>

                        <input type="text"
                               class="form-control form-control-lg"
                               name="operator"
                               placeholder="Enter operator (+, -, *, /, %)"
                               required>
                               
                        @error('operator')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Second Amount -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Second Amount
                        </label>

                        <input type="number"
                               step="any"
                               class="form-control form-control-lg"
                               name="second_amount"
                               placeholder="Enter second amount"
                               required>
                    </div>

                    <!-- Buttons -->
                    <div class="row g-2">

                        <div class="col-12">
                            <button type="submit"
                                    class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-calculator"></i>
                                Calculate
                            </button>
                        </div>

                    </div>

                </form>

                <!-- Operator Guide -->
                <div class="operator-guide mt-4">

                    <h6 class="fw-bold">
                        <i class="bi bi-info-circle"></i>
                        Operator Guide
                    </h6>

                    <p class="mb-2">
                        You can use the following operators:
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge text-bg-light border">+ Addition</span>
                        <span class="badge text-bg-light border">- Subtraction</span>
                        <span class="badge text-bg-light border">* Multiplication</span>
                        <span class="badge text-bg-light border">/ Division</span>
                        <span class="badge text-bg-light border">% Percentage</span>
                    </div>

                    <small class="text-muted d-block mt-2">
                        Example: 200 × 10% = 20
                    </small>

                </div>

            </div>
        </div>


        <!-- Calculation History -->
        <div class="col-lg-7" id="history">

            <div class="history-card p-3 p-lg-4">

                <h4 class="section-title mb-4">
                    <i class="bi bi-clock-history"></i>
                    Calculation History
                </h4>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>First Amount</th>
                                <th>Operator</th>
                                <th>Second Amount</th>
                                <th>Result</th>
                                <th>Created At</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody id="historyTable">
                            @php
                                $count = 1;
                            @endphp

                            @foreach ($calculations as $cal)
                                <tr>
                                    <td>{{ $count++ }}</td>
                                    <td>{{ $cal->first_amount }}</td>
                                    <td>{{ $cal->operator }}</td>
                                    <td>{{ $cal->second_amount }}</td>
                                    <td class="text-success fw-bold">{{ $cal->result }}</td>
                                    <td>{{ $cal->created_at }}</td>
                                    <td>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach

                            

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- Footer -->
<footer class="text-center text-muted py-4">
    © 2026 Calculator App. All rights reserved.
</footer>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>