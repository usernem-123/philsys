<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Reports</title>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 to-slate-200 flex">
    <x-sidebar/>

<main class="min-h-screen overflow-y-auto p-8">
    <!-- PAGE TITLE -->
    <h2 class="text-3xl font-bold text-slate-800 flex items-center gap-3 mb-6">
        <i class="fa-solid fa-file-chart-column text-green-600"></i>
        Reports
    </h2>

    <!-- REPORT CARDS SIDE BY SIDE -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- INVENTORY REPORT -->
        <section class="bg-white p-6 rounded-xl shadow-md">
            <h3 class="text-xl font-semibold mb-4 flex items-center gap-2 text-slate-800">
                <i class="fa-solid fa-boxes-stacked text-green-600"></i>
                Inventory Report
            </h3>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto border border-gray-200">
                    <thead class="bg-green-50 text-slate-700">
                        <tr>
                            <th class="px-4 py-2 border">Product Name</th>
                            <th class="px-4 py-2 border">Stock Count</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        @foreach($items as $item)
                            <tr class="hover:bg-green-100">
                                <td class="px-4 py-2 border">{{ $item->product_name }}</td>
                                <td class="px-4 py-2 border text-center">{{ $item->total_items ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- EMPLOYEE REPORT -->
        <section class="bg-white p-6 rounded-xl shadow-md">
            <h3 class="text-xl font-semibold mb-4 flex items-center gap-2 text-slate-800">
                <i class="fa-solid fa-users text-blue-600"></i>
                Employee Report
            </h3>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto border border-gray-200">
                    <thead class="bg-blue-50 text-slate-700">
                        <tr>
                            <th class="px-4 py-2 border">Full Name</th>
                            <th class="px-4 py-2 border">Position</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        @foreach($workers as $worker)
                            <tr class="hover:bg-blue-100">
                                <td class="px-4 py-2 border">{{ $worker->full_name }}</td>
                                <td class="px-4 py-2 border">{{ $worker->position }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>

</body>
</html>
