<!-- resources/views/compo/inventory.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css','resources/js/app.js'])
    <title>Inventory</title>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 to-slate-200 flex">

<x-sidebar />

<main class="flex-1 min-h-screen overflow-y-auto p-8">
    <h2 class="text-3xl font-bold text-slate-800 flex items-center gap-3 mb-6">
        <i class="fa-solid fa-warehouse text-green-600"></i>
        Inventory
    </h2>

    <button onclick="document.getElementById('modal').classList.remove('hidden')"
            class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
        Add Item
    </button>

    <table class="w-full mt-4 border-collapse">
        <thead>
        <tr class="bg-green-100">
            <th class="border px-4 py-2 text-left">Product ID</th>
            <th class="border px-4 py-2 text-left">Product Name</th>
            <th class="border px-4 py-2 text-left">Serial Number</th>
            <th class="border px-4 py-2 text-left">Expiry Date</th>
        </tr>
        </thead>
        <tbody>
        @foreach($items as $item)
            <tr class="hover:bg-green-50">
                <td class="border px-4 py-2">{{ $item->product_id }}</td>
                <td class="border px-4 py-2">{{ $item->product_name }}</td>
                <td class="border px-4 py-2">{{ $item->serial_number }}</td>
                <td class="border px-4 py-2">{{ $item->expiry_date }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <!-- Modal -->
    <div id="modal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center">
        <form method="POST" action="{{ route('store.inventory') }}"
              class="bg-white p-6 rounded-lg w-96 space-y-4">
            @csrf

            <input name="product_id" type="number" placeholder="Product ID"
                   class="w-full border rounded p-2" required>

            <input name="product_name" type="text" placeholder="Product Name"
                   class="w-full border rounded p-2" required>

            <input name="serial_number" type="text" placeholder="Serial Number"
                   class="w-full border rounded p-2">

            <label for="expiry_date">Expiry Date</label>
            <input name="expiry_date" type="date" placeholder="Expiry Date"
                   class="w-full border rounded p-2">

            <div class="flex justify-end gap-2">
                <button type="button"
                        onclick="document.getElementById('modal').classList.add('hidden')"
                        class="px-4 py-2 border rounded">
                    Cancel
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded">
                    Save
                </button>
            </div>
        </form>
    </div>
</main>

</body>
</html>
