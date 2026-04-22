@extends('layout.app')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>

<div class="min-h-screen bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-black text-white px-6 py-4 flex justify-between items-center">
        <h1 class="text-lg font-bold">MyApp</h1>
        <div class="flex gap-4 items-center">
            <span>Welcome, {{ auth()->user()->name ?? 'User' }}</span>
            <form action="{{ route('create_logout') }}" method="POST">
                @csrf
                <button class="bg-white text-black px-3 py-1 rounded hover:bg-gray-200">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="p-6">

        <!-- Welcome Section -->
        <div class="mb-6">
            <h2 class="text-2xl font-bold">Dashboard</h2>
            <p class="text-gray-600">Here’s what you can do:</p>
        </div>

        <!-- Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Profile -->
            <div class="bg-white p-5 rounded shadow">
                <h3 class="text-lg font-semibold mb-2">Profile</h3>
                <p class="text-gray-500 mb-3">View and update your info</p>
                <a href="#" class="text-blue-500 hover:underline">Go to Profile</a>
            </div>

            <!-- Orders / Bookings -->
            <div class="bg-white p-5 rounded shadow">
                <h3 class="text-lg font-semibold mb-2">My Orders</h3>
                <p class="text-gray-500 mb-3">Check your recent activity</p>
                <a href="#" class="text-blue-500 hover:underline">View Orders</a>
            </div>

            <!-- Settings -->
            <div class="bg-white p-5 rounded shadow">
                <h3 class="text-lg font-semibold mb-2">Settings</h3>
                <p class="text-gray-500 mb-3">Manage your account</p>
                <a href="#" class="text-blue-500 hover:underline">Open Settings</a>
            </div>

        </div>
    </div>
</div>
@endsection