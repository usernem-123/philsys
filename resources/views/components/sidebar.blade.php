<!-- Sidebar Component -->
<div id="sidebar" class="fixed top-0 left-0 h-screen w-64 bg-white text-black p-6 shadow-lg z-50 flex flex-col">
    <img src="{{ asset('logo.png') }}" class="w-40 mb-4">

    <nav class="flex flex-col space-y-4 overflow-y-auto">
        <x-sidebar.link icon="fa-gauge" label="Dashboard" href="{{ route('dashboard') }}" />
        <x-sidebar.link icon="fa-boxes-stacked" label="Inventory" href="{{ route('inventory') }}" />
        <x-sidebar.link icon="fa-users" label="Employees" href="{{ route('employee') }}" />
        <x-sidebar.link icon="fa-chart-line" label="Reports" href="{{ route('reports') }}"/>
        <x-sidebar.link icon="fa-cog" label="Settings" href="{{ route('settings') }}"/>
        <x-sidebar.link icon="fa-right-from-bracket" label="Logout" href="{{ route('logout') }}" danger />
    </nav>
</div>

<div class="flex ml-64">
    {{ $slot }}
</div>
