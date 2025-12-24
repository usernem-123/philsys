<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 to-slate-200 flex">
    <x-sidebar/>

    <div id="employeeList">
        <main class="flex-1 min-h-screen overflow-y-auto p-8">
            <h2 class="text-3xl font-bold text-slate-800 flex items-center gap-3 mb-6">
                <i class="fa-solid fa-users text-blue-600"></i>
                Employees
            </h2>

            <!-- Add Employee Button -->
            <button onclick="openModal()"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 mb-5">
                Add Employee
            </button>

            <!-- Add Employee Modal -->
            <div id="modal" class="fixed inset-0 bg-black/40 hidden items-center justify-center">
                <form method="POST" action="{{ route('store.employee') }}" class="bg-white p-6 rounded-xl w-96">
                    @csrf

                    <h2 class="text-xl font-bold mb-4">Add Employee</h2>

                    @if ($errors->any())
                        <div class="mb-4 p-2 bg-red-100 border border-red-400 text-red-700 rounded">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <input name="full_name" placeholder="Full Name" class="w-full mb-3 border rounded p-2"
                           value="{{ old('full_name') }}" required>
                    <input name="position" placeholder="Position" class="w-full mb-3 border rounded p-2"
                           value="{{ old('position') }}" required>
                    <input name="email" type="email" placeholder="Email" class="w-full mb-3 border rounded p-2"
                           value="{{ old('email') }}" required>
                    <input name="number" placeholder="Phone Number" class="w-full mb-4 border rounded p-2"
                           value="{{ old('number') }}" required>

                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeModal()" class="px-4 py-2">Cancel</button>
                        <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
                    </div>
                </form>
            </div>

            @if ($errors->any())
            <script>
                openModal();
            </script>
            @endif

            <!-- Employees Table -->
            <div class="bg-white p-6 rounded-xl shadow-md">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2 text-left text-gray-600">Name</th>
                            <th class="px-4 py-2 text-left text-gray-600">Position</th>
                            <th class="px-4 py-2 text-left text-gray-600">Email</th>
                            <th class="px-4 py-2 text-left text-gray-600">Phone</th>
                            <th class="px-4 py-2 text-left text-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $employee->full_name }}</td>
                            <td class="px-4 py-2">{{ $employee->position }}</td>
                            <td class="px-4 py-2">{{ $employee->email }}</td>
                            <td class="px-4 py-2">{{ $employee->number }}</td>
                            <td class="px-4 py-2">
                                <!-- Edit Button -->
                                <button onclick="openEditModal({{ $employee->id }}, '{{ $employee->full_name }}', '{{ $employee->position }}', '{{ $employee->email }}', '{{ $employee->number }}')"
                                    class="text-blue-600 hover:underline mr-2">Edit</button>

                                <!-- Delete Form -->
                                <form method="POST" action="{{ route('delete.employee', $employee->id) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main> 
    </div>

    <!-- Edit Employee Modal -->
    <div id="editModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center">
        <form id="editForm" method="POST" class="bg-white p-6 rounded-xl w-96">
            @csrf
            @method('PUT')
            <h2 class="text-xl font-bold mb-4">Edit Employee</h2>

            <input id="edit_full_name" name="full_name" placeholder="Full Name" class="w-full mb-3 border rounded p-2" required>
            <input id="edit_position" name="position" placeholder="Position" class="w-full mb-3 border rounded p-2" required>
            <input id="edit_email" name="email" type="email" placeholder="Email" class="w-full mb-3 border rounded p-2" required>
            <input id="edit_number" name="number" placeholder="Phone Number" class="w-full mb-4 border rounded p-2" required>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2">Cancel</button>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
            </div>
        </form>
    </div>

</body>

<script>
function openModal() {
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('modal').classList.add('flex');
}
function closeModal() {
    document.getElementById('modal').classList.add('hidden');
}

function openEditModal(id, full_name, position, email, number) {
    document.getElementById('editModal').classList.remove('hidden');
    document.getElementById('editModal').classList.add('flex');

    document.getElementById('editForm').action = '/employees/' + id;
    document.getElementById('edit_full_name').value = full_name;
    document.getElementById('edit_position').value = position;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_number').value = number;
}
function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}
</script>
</html>
