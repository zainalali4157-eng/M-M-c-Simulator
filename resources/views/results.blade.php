<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Simulasi Antrian MMC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .card-shadow {
            box-shadow: 0 10px 25px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .chart-container {
            position: relative;
            height: 300px;
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">
    <div class="gradient-bg text-white py-12">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    <i class="fas fa-chart-line mr-4"></i>Hasil Simulasi Antrian MMC
                </h1>
                <p class="text-xl opacity-90">Analisis Kinerja Sistem Antrian Multi-Server dengan Metode Analitik M/M/C
                    (Erlang-C) & Simulasi Berbasis Event/Time-Step</p>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8 -mt-8">
        <!-- Parameters Card -->
        <div class="bg-white rounded-xl card-shadow p-6 mb-8">
            <div class="flex items-center mb-6">
                <i class="fas fa-cogs text-blue-600 text-2xl mr-3"></i>
                <h2 class="text-2xl font-bold text-gray-800">Parameter Simulasi</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-4 rounded-lg border border-blue-200">
                    <div class="text-3xl font-bold text-blue-600 mb-2">{{ $parameters['lambda'] ?? 'N/A' }}</div>
                    <div class="text-sm text-gray-600 font-medium">Tingkat Kedatangan (λ)</div>
                </div>
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-4 rounded-lg border border-purple-200">
                    <div class="text-3xl font-bold text-purple-600 mb-2">{{ $parameters['mu'] ?? 'N/A' }}</div>
                    <div class="text-sm text-gray-600 font-medium">Tingkat Pelayanan (μ)</div>
                </div>
                <div class="bg-gradient-to-br from-cyan-50 to-cyan-100 p-4 rounded-lg border border-cyan-200">
                    <div class="text-3xl font-bold text-cyan-600 mb-2">{{ $parameters['c'] ?? 'N/A' }}</div>
                    <div class="text-sm text-gray-600 font-medium">Jumlah Server (c)</div>
                </div>
                <div class="bg-gradient-to-br from-green-50 to-green-100 p-4 rounded-lg border border-green-200">
                    <div class="text-3xl font-bold text-green-600 mb-2">{{ $parameters['duration'] ?? 'N/A' }}</div>
                    <div class="text-sm text-gray-600 font-medium">Durasi Simulasi</div>
                </div>
            </div>
            @if(isset($parameters['replications']))
            <div class="mt-4">
                <div
                    class="bg-gradient-to-br from-yellow-50 to-yellow-100 p-4 rounded-lg border border-yellow-200 inline-block">
                    <div class="text-2xl font-bold text-yellow-600 mb-1">{{ $parameters['replications'] }}</div>
                    <div class="text-sm text-gray-600 font-medium">Jumlah Replikasi</div>
                </div>
            </div>
            @endif
        </div>

        <!-- Validation Results -->
        @if(isset($validation))
        <div class="bg-white rounded-xl card-shadow p-6 mb-8">
            <div class="flex items-center mb-6">
                <i
                    class="fas fa-check-circle {{ $validation['is_valid'] ? 'text-green-600' : 'text-red-600' }} text-2xl mr-3"></i>
                <h2 class="text-2xl font-bold text-gray-800">Validasi Hasil Simulasi</h2>
            </div>
            <div class="mb-4">
                <div class="flex items-center mb-2">
                    <span class="text-lg font-semibold mr-2">Tingkat Akurasi:</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                        @if($validation['accuracy_level'] == 'Tinggi') bg-green-100 text-green-800
                        @elseif($validation['accuracy_level'] == 'Sedang') bg-yellow-100 text-yellow-800
                        @elseif($validation['accuracy_level'] == 'Rendah') bg-red-100 text-red-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ $validation['accuracy_level'] }}
                    </span>
                </div>
                <p class="text-gray-700">{{ $validation['message'] }}</p>
            </div>

            @if(isset($validation['differences']) && count($validation['differences']) > 0)
            <div class="overflow-x-auto">
                <table class="w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 border-b">Metrik</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 border-b">Simulasi</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 border-b">Erlang-C</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 border-b">Perbedaan (%)
                            </th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 border-b">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($validation['differences'] as $key => $diff)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $diff['label'] }}</td>
                            <td class="px-4 py-3">{{ $diff['simulation'] }}</td>
                            <td class="px-4 py-3">{{ $diff['erlang_c'] }}</td>
                            <td class="px-4 py-3">{{ $diff['percentage'] }}%</td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $diff['within_tolerance'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $diff['within_tolerance'] ? 'OK' : 'Perlu Perhatian' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
        @endif

        <!-- Statistics Table -->
        <div class="bg-white rounded-xl card-shadow p-6 mb-8">
            <div class="flex items-center mb-6">
                <i class="fas fa-chart-bar text-green-600 text-2xl mr-3"></i>
                <h2 class="text-2xl font-bold text-gray-800">Statistik Simulasi</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 border-b">Metrik</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 border-b">Nilai Simulasi
                            </th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 border-b">Nilai Erlang-C
                            </th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 border-b">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <i class="fas fa-users text-blue-500 mr-2"></i>
                                    <span class="font-medium text-gray-900">Panjang Antrian Rata-rata</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ isset($results['average_queue_length']) ?
                                    number_format($results['average_queue_length'], 3) : 'N/A' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    {{ isset($erlangC['average_queue_length']) ? $erlangC['average_queue_length'] :
                                    'N/A' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">Rata-rata jumlah pelanggan yang menunggu dalam
                                antrian</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <i class="fas fa-clock text-green-500 mr-2"></i>
                                    <span class="font-medium text-gray-900">Waktu Tunggu Rata-rata</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    {{ isset($results['average_waiting_time']) ?
                                    number_format($results['average_waiting_time'], 3) : 'N/A' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    {{ isset($erlangC['average_waiting_time']) ? $erlangC['average_waiting_time'] :
                                    'N/A' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">Rata-rata waktu yang dihabiskan pelanggan
                                menunggu dalam antrian</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <i class="fas fa-tachometer-alt text-yellow-500 mr-2"></i>
                                    <span class="font-medium text-gray-900">Utilisasi Server (ρ)</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    {{ isset($results['utilization']) ? number_format($results['utilization'] * 100, 2)
                                    . '%' : 'N/A' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    {{ isset($erlangC['rho']) ? number_format($erlangC['rho'] * 100, 2) . '%' : 'N/A' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">Persentase waktu server sibuk (ρ = λ/(c×μ))</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <i class="fas fa-users text-indigo-500 mr-2"></i>
                                    <span class="font-medium text-gray-900">Rata-rata Sistem (L)</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                    {{ isset($results['average_system_length']) ?
                                    number_format($results['average_system_length'], 3) : 'N/A' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    {{ isset($erlangC['average_system_length']) ? $erlangC['average_system_length'] :
                                    'N/A' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">Rata-rata pelanggan dalam sistem (L = Lq + λ/μ)
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <i class="fas fa-clock text-teal-500 mr-2"></i>
                                    <span class="font-medium text-gray-900">Waktu Sistem (W)</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-teal-100 text-teal-800">
                                    {{ isset($results['average_waiting_time']) && isset($results['utilization']) ?
                                    number_format($results['average_waiting_time'] + (1/$parameters['mu']), 3) : 'N/A'
                                    }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    {{ isset($erlangC['average_system_time']) ? $erlangC['average_system_time'] : 'N/A'
                                    }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">Rata-rata waktu dalam sistem (W = Wq + 1/μ)</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-triangle text-orange-500 mr-2"></i>
                                    <span class="font-medium text-gray-900">Probabilitas Server Sibuk (Pbusy)</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                    N/A
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    {{ isset($erlangC['erlang_c_probability']) ?
                                    number_format($erlangC['erlang_c_probability'] * 100, 3) . '%' : 'N/A' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">Probabilitas semua server sibuk (Erlang-C)</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <i class="fas fa-home text-gray-500 mr-2"></i>
                                    <span class="font-medium text-gray-900">Probabilitas Sistem Kosong (P₀)</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    N/A
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    {{ isset($erlangC['p0']) ? number_format($erlangC['p0'] * 100, 3) . '%' : 'N/A' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">Probabilitas sistem kosong</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <i class="fas fa-chart-line text-red-500 mr-2"></i>
                                    <span class="font-medium text-gray-900">Throughput</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    {{ isset($results['throughput']) ? number_format($results['throughput'], 3) : 'N/A'
                                    }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    {{ $erlangC['throughput'] ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">Jumlah pelanggan yang dilayani per unit waktu
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <i class="fas fa-sign-out-alt text-gray-500 mr-2"></i>
                                    <span class="font-medium text-gray-900">Total Keberangkatan</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    {{ isset($results['total_departures']) ? $results['total_departures'] : 'N/A' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    N/A
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">Total jumlah pelanggan yang menyelesaikan
                                pelayanan</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <i class="fas fa-sign-in-alt text-indigo-500 mr-2"></i>
                                    <span class="font-medium text-gray-900">Total Kedatangan</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                    {{ isset($results['total_arrivals']) ? $results['total_arrivals'] : 'N/A' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    N/A
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">Total jumlah pelanggan yang datang</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Queue Length Over Time Chart -->
            <div class="bg-white rounded-xl card-shadow p-6 lg:col-span-2">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-chart-line text-purple-500 mr-2"></i>
                    Panjang Antrian Over Time
                </h3>
                <div class="chart-container">
                    <canvas id="queueLengthOverTimeChart"></canvas>
                </div>
            </div>

            <!-- Average Queue Length Chart -->
            <div class="bg-white rounded-xl card-shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-users text-blue-500 mr-2"></i>
                    Panjang Antrian Rata-rata
                </h3>
                <div class="chart-container">
                    <canvas id="queueLengthChart"></canvas>
                </div>
            </div>

            <!-- Average Waiting Time Chart -->
            <div class="bg-white rounded-xl card-shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-clock text-green-500 mr-2"></i>
                    Waktu Tunggu Rata-rata
                </h3>
                <div class="chart-container">
                    <canvas id="waitingTimeChart"></canvas>
                </div>
            </div>

            <!-- Server Utilization Chart -->
            <div class="bg-white rounded-xl card-shadow p-6 lg:col-span-2">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-tachometer-alt text-yellow-500 mr-2"></i>
                    Utilisasi Server
                </h3>
                <div class="chart-container">
                    <canvas id="utilizationChart"></canvas>
                </div>
            </div>

            <!-- Waiting Time Distribution Histogram -->
            <div class="bg-white rounded-xl card-shadow p-6 lg:col-span-2">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-chart-bar text-red-500 mr-2"></i>
                    Distribusi Waktu Tunggu
                </h3>
                <div class="chart-container">
                    <canvas id="waitingTimeHistogram"></canvas>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="text-center">
            <a href="{{ route('simulation.form') }}"
                class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition duration-200 mr-4">
                <i class="fas fa-redo mr-2"></i>Jalankan Simulasi Lain
            </a>
            <a href="{{ route('home') }}"
                class="inline-flex items-center px-6 py-3 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition duration-200">
                <i class="fas fa-home mr-2"></i>Kembali ke Beranda
            </a>
        </div>
    </div>

    <script>
        // Average Queue Length Chart
        const queueLengthCtx = document.getElementById('queueLengthChart').getContext('2d');
        new Chart(queueLengthCtx, {
            type: 'bar',
            data: {
                labels: ['Panjang Antrian Rata-rata'],
                datasets: [{
                    label: 'Simulasi',
                    data: [{{ $results['average_queue_length'] ?? 0 }}],
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderColor: '#3B82F6',
                    borderWidth: 1,
                    borderRadius: 4
                }, {
                    label: 'Erlang-C',
                    data: [{{ $erlangC['average_queue_length'] ?? 0 }}],
                    backgroundColor: 'rgba(139, 92, 246, 0.8)',
                    borderColor: '#8B5CF6',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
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

        // Average Waiting Time Chart
        const waitingTimeCtx = document.getElementById('waitingTimeChart').getContext('2d');
        new Chart(waitingTimeCtx, {
            type: 'bar',
            data: {
                labels: ['Waktu Tunggu Rata-rata'],
                datasets: [{
                    label: 'Simulasi',
                    data: [{{ $results['average_waiting_time'] ?? 0 }}],
                    backgroundColor: 'rgba(34, 197, 94, 0.8)',
                    borderColor: '#22C55E',
                    borderWidth: 1,
                    borderRadius: 4
                }, {
                    label: 'Erlang-C',
                    data: [{{ $erlangC['average_waiting_time'] ?? 0 }}],
                    backgroundColor: 'rgba(139, 92, 246, 0.8)',
                    borderColor: '#8B5CF6',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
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

        // Server Utilization Chart
        const utilizationCtx = document.getElementById('utilizationChart').getContext('2d');
        new Chart(utilizationCtx, {
            type: 'bar',
            data: {
                labels: ['Utilisasi Server (%)'],
                datasets: [{
                    label: 'Simulasi',
                    data: [{{ $results['utilization'] * 100 }}],
                    backgroundColor: 'rgba(6, 182, 212, 0.8)',
                    borderColor: '#06B6D4',
                    borderWidth: 1,
                    borderRadius: 4
                }, {
                    label: 'Erlang-C',
                    data: [{{ isset($erlangC['utilization']) ? $erlangC['utilization'] * 100 : 0 }}],
                    backgroundColor: 'rgba(139, 92, 246, 0.8)',
                    borderColor: '#8B5CF6',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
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

        // Queue Length Over Time Chart
        const queueLengthOverTime = @json($queueLengthOverTime ?? []);
        if (queueLengthOverTime.length > 0) {
            const times = queueLengthOverTime.map(point => point.time);
            const lengths = queueLengthOverTime.map(point => point.queueLength);

            const queueOverTimeCtx = document.getElementById('queueLengthOverTimeChart').getContext('2d');
            new Chart(queueOverTimeCtx, {
                type: 'line',
                data: { 
                    labels: times,
                    datasets: [{
                        label: 'Panjang Antrian',
                        data: lengths,
                        backgroundColor: 'rgba(147, 51, 234, 0.1)',
                        borderColor: 'rgba(147, 51, 234, 1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.1,
                        pointRadius: 0,
                        pointHoverRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Panjang Antrian'
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Waktu (detik)'
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        } else {
            // No queue length over time data
            const queueOverTimeCtx = document.getElementById('queueLengthOverTimeChart').getContext('2d');
            queueOverTimeCtx.font = '16px Arial';
            queueOverTimeCtx.fillStyle = '#666';
            queueOverTimeCtx.textAlign = 'center';
            queueOverTimeCtx.fillText('Tidak ada data panjang antrian over time', queueOverTimeCtx.canvas.width / 2, queueOverTimeCtx.canvas.height / 2);
        }

        // Waiting Time Distribution Histogram
        const waitingTimes = @json($waiting_times ?? []);
        if (waitingTimes.length > 0) {
            // Create bins for histogram
            const min = Math.min(...waitingTimes);
            const max = Math.max(...waitingTimes);
            const binCount = Math.min(20, Math.ceil(Math.sqrt(waitingTimes.length))); // Sturges' rule approximation
            const binWidth = (max - min) / binCount;

            const bins = [];
            const labels = [];
            for (let i = 0; i < binCount; i++) {
                const binStart = min + i * binWidth;
                const binEnd = min + (i + 1) * binWidth;
                const count = waitingTimes.filter(wt => wt >= binStart && wt < binEnd).length;
                bins.push(count);
                labels.push(`${binStart.toFixed(2)}-${binEnd.toFixed(2)}`);
            }

            // Calculate mean for annotation
            const mean = waitingTimes.reduce((sum, wt) => sum + wt, 0) / waitingTimes.length;

            const histogramCtx = document.getElementById('waitingTimeHistogram').getContext('2d');
            new Chart(histogramCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Frekuensi',
                        data: bins,
                        backgroundColor: 'rgba(239, 68, 68, 0.8)',
                        borderColor: '#EF4444',
                        borderWidth: 1,
                        borderRadius: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top'
                        },
                        annotation: {
                            annotations: {
                                meanLine: {
                                    type: 'line',
                                    yMin: mean,
                                    yMax: mean,
                                    borderColor: 'rgba(34, 197, 94, 0.8)',
                                    borderWidth: 2,
                                    borderDash: [5, 5],
                                    label: {
                                        content: `Mean: ${mean.toFixed(3)}`,
                                        enabled: true,
                                        position: 'end'
                                    }
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Frekuensi'
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Waktu Tunggu (detik)'
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        } else {
            // No waiting times data
            const histogramCtx = document.getElementById('waitingTimeHistogram').getContext('2d');
            histogramCtx.font = '16px Arial';
            histogramCtx.fillStyle = '#666';
            histogramCtx.textAlign = 'center';
            histogramCtx.fillText('Tidak ada data waktu tunggu', histogramCtx.canvas.width / 2, histogramCtx.canvas.height / 2);
        }
    </script>
</body>

</html>