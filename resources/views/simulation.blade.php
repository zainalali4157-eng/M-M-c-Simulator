<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulator Antrian MMC - Parameter Input</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 0.8s ease-out;
        }

        .card-header {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            border-radius: 20px 20px 0 0 !important;
            border: none;
        }

        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #4facfe;
            box-shadow: 0 0 0 0.2rem rgba(79, 172, 254, 0.25);
            transform: translateY(-2px);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }

        .form-text {
            color: #6c757d;
            font-size: 0.875rem;
        }

        .input-group-text {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-right: none;
            color: #495057;
        }

        .input-group .form-control {
            border-left: none;
        }

        .input-group .form-control:focus {
            border-left: none;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>
    <div class="loading-overlay" id="loadingOverlay">
        <div class="text-center text-white">
            <div class="spinner mx-auto mb-3"></div>
            <h4>Menjalankan Simulasi...</h4>
            <p>Sedang memproses data antrian MMC</p>
        </div>
    </div>

    <div class="container mt-5">
        <div class="text-center mb-5">
            <h1 class="text-white mb-3" style="font-weight: 700; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">
                <i class="fas fa-users-cog me-3"></i>Simulator Antrian MMC
            </h1>
            <p class="text-white-50 lead">Simulasi Sistem Antrian Multi-Server dengan Metode Analitik M/M/C (Erlang-C) &
                Simulasi Berbasis Event/Time-Step</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-center">
                        <h5 class="mb-0">
                            <i class="fas fa-sliders-h me-2"></i>Parameter Simulasi
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('simulation.run') }}" id="simulationForm"
                            onsubmit="showLoading()">
                            @csrf

                            <div class="mb-4">
                                <label for="lambda" class="form-label">
                                    <i class="fas fa-user-plus text-primary me-2"></i>Tingkat Kedatangan (λ)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                    <input id="lambda" type="number" step="0.01"
                                        class="form-control @error('lambda') is-invalid @enderror" name="lambda"
                                        value="{{ old('lambda') }}" required autofocus placeholder="contoh: 2.0">
                                </div>
                                <div class="form-text">Tingkat kedatangan pelanggan per unit waktu</div>
                                @error('lambda')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="mu" class="form-label">
                                    <i class="fas fa-user-check text-success me-2"></i>Tingkat Pelayanan (μ)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-cogs"></i></span>
                                    <input id="mu" type="number" step="0.01"
                                        class="form-control @error('mu') is-invalid @enderror" name="mu"
                                        value="{{ old('mu') }}" required placeholder="contoh: 3.0">
                                </div>
                                <div class="form-text">Tingkat penyelesaian pelayanan per unit waktu</div>
                                @error('mu')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="c" class="form-label">
                                    <i class="fas fa-server text-warning me-2"></i>Jumlah Server (c)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-desktop"></i></span>
                                    <input id="c" type="number" class="form-control @error('c') is-invalid @enderror"
                                        name="c" value="{{ old('c', 1) }}" required min="1" placeholder="contoh: 1">
                                </div>
                                <div class="form-text">Jumlah server paralel yang tersedia</div>
                                @error('c')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="duration" class="form-label">
                                    <i class="fas fa-hourglass-half text-info me-2"></i>Durasi Simulasi
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                    <input id="duration" type="number"
                                        class="form-control @error('duration') is-invalid @enderror" name="duration"
                                        value="{{ old('duration', 1000) }}" required min="1" placeholder="contoh: 1000">
                                </div>
                                <div class="form-text">Total unit waktu yang akan disimulasikan</div>
                                @error('duration')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="replications" class="form-label">
                                    <i class="fas fa-redo text-secondary me-2"></i>Replikasi (Opsional)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-sync"></i></span>
                                    <input id="replications" type="number"
                                        class="form-control @error('replications') is-invalid @enderror"
                                        name="replications" value="{{ old('replications') }}" min="1"
                                        placeholder="contoh: 5">
                                </div>
                                <div class="form-text">Jumlah simulasi yang akan dirata-ratakan (opsional)</div>
                                @error('replications')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-play me-2"></i>Jalankan Simulasi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showLoading() {
            document.getElementById('loadingOverlay').style.display = 'flex';
        }

        document.getElementById('simulationForm').addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;

            // Show loading state
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menjalankan Simulasi...';
            button.disabled = true;

            // Let the form submit normally
        });
    </script>
</body>

</html>