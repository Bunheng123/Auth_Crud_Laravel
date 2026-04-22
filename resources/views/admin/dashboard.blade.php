@extends('layout.app')

@section('content')

<div class="flex min-h-screen bg-gray-100">

    <!-- Sidebar -->
    <aside class="w-64 bg-black text-white flex flex-col">
        <div class="p-6 text-xl font-bold border-b border-gray-700">
            Admin Panel
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-800">Dashboard</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-800">Users</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-800">Orders</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-800">Vehicles</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-800">Reports</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-800">Settings</a>
        </nav>

        <!-- Logout -->
        <div class="p-4 border-t border-gray-700">
            <form action="{{ route('create_logout') }}" method="POST">
                @csrf
                <button class="w-full bg-white text-black py-2 rounded hover:bg-gray-200">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6">

        <!-- Top Bar -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Dashboard</h1>
            <span class="text-gray-600">
                Admin: {{ auth()->user()->name ?? 'Admin' }}
            </span>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white p-5 rounded shadow">
                <h3 class="text-gray-500">Total Users</h3>
                <p class="text-2xl font-bold">120</p>
            </div>
            <div class="bg-white p-5 rounded shadow">
                <h3 class="text-gray-500">Orders</h3>
                <p class="text-2xl font-bold">75</p>
            </div>
            <div class="bg-white p-5 rounded shadow">
                <h3 class="text-gray-500">Revenue</h3>
                <p class="text-2xl font-bold">$2,500</p>
            </div>
        </div>

        <!-- Table Example -->
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-lg font-semibold mb-4">Recent Orders</h2>

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b">
                        <th class="py-2">ID</th>
                        <th class="py-2">Customer</th>
                        <th class="py-2">Status</th>
                        <th class="py-2">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b">
                        <td class="py-2">#001</td>
                        <td class="py-2">John Doe</td>
                        <td class="py-2 text-green-500">Completed</td>
                        <td class="py-2">2026-04-01</td>
                    </tr>
                    <tr class="border-b">
                        <td class="py-2">#002</td>
                        <td class="py-2">Jane Smith</td>
                        <td class="py-2 text-yellow-500">Pending</td>
                        <td class="py-2">2026-04-02</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </main>
</div>

@endsection