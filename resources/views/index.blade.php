<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Phillsys Inventory & Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 to-slate-200 flex">

    <!-- Sidebar -->
    <x-sidebar />

    <!-- Main Content -->
    <main class="flex-1 min-h-screen overflow-y-auto p-8">
        <h2 class="text-3xl font-bold text-slate-800 flex items-center gap-3 mb-6">
            <i class="fa-solid fa-chart-line text-blue-600"></i>
            Dashboard
        </h2>

        <!-- Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl hover:-translate-y-1 transition flex flex-col items-center">
                <i class="fa-solid fa-users text-3xl text-blue-600 mb-2"></i>
                <h3 class="text-lg font-semibold text-slate-700">Employees</h3>
                <p class="text-4xl font-bold text-blue-600 mt-1">{{ $employees }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl hover:-translate-y-1 transition flex flex-col items-center">
                <i class="fa-solid fa-boxes-stacked text-3xl text-green-600 mb-2"></i>
                <h3 class="text-lg font-semibold text-slate-700">Stock Items</h3>
                <p class="text-4xl font-bold text-green-600 mt-1">{{ $items }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl hover:-translate-y-1 transition flex flex-col items-center">
                <i class="fa-solid fa-user text-3xl text-purple-600 mb-2"></i>
                <h3 class="text-lg font-semibold text-slate-700">Active Users</h3>
                <p class="text-4xl font-bold text-purple-600 mt-1">{{$employees}}</p>
            </div>
        </div>

        <!-- Lower Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-semibold mb-3 flex items-center gap-2 text-slate-800">
                    <i class="fa-solid fa-clock-rotate-left text-orange-500"></i>
                    Recent Inventory Updates
                </h3>
                <ul class="space-y-2 text-gray-700">
                    <li class="flex gap-2"><i class="fa-solid fa-arrow-up text-green-600 mt-1"></i> Item A restocked: +20 units</li>
                    <li class="flex gap-2"><i class="fa-solid fa-arrow-down text-red-600 mt-1"></i> Item B sold: -5 units</li>
                    <li class="flex gap-2"><i class="fa-solid fa-triangle-exclamation text-yellow-500 mt-1"></i> Item C low stock: 3 units left</li>
                </ul>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-semibold mb-3 flex items-center gap-2 text-slate-800">
                    <i class="fa-solid fa-chart-area text-blue-600"></i>
                    Inventory Overview
                </h3>
                <canvas id="inventoryChart"></canvas>
            </div>
        </div>
    </main>

    <script>
        const ctx = document.getElementById('inventoryChart').getContext('2d');
        const inventoryChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Item A', 'Item B', 'Item C', 'Item D'],
                datasets: [{
                    label: 'Stock Quantity',
                    data: [12, 19, 7, 14],
                    backgroundColor: 'rgba(59, 130, 246, 0.15)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: { color: '#334155' }
                    }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { color: '#475569' } },
                    x: { ticks: { color: '#475569' } }
                }
            }
        });
    </script>

</body>
</html>
