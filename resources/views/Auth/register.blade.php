@extends('layout.app')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>

<form method="POST" action="{{ route('create_register')}}" class="w-80 mx-auto mt-20 bg-white p-6 shadow rounded-xl">
    @csrf

    <h2 class="text-xl mb-4 font-bold text-center">Register</h2>

    @if(session('msg'))
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
        {{ session('msg') }}
    </div>
    @endif

    @if($errors->any())
    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
        @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
        @endforeach
    </div>
    @endif

    <input name="name" placeholder="Name" class="w-full mb-3 p-2 border rounded">
    <input name="email" placeholder="Email" class="w-full mb-3 p-2 border rounded">
    <input type="password" name="password" placeholder="Password" class="w-full mb-3 p-2 border rounded">
    <button class="w-full bg-black text-white p-2 rounded">Register</button>
    <a href="{{ route('login') }}" class="block text-center text-blue-500 hover:underline mt-4">Already have an account? Login</a>
</form>
@endsection