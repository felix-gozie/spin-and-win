@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="flex justify-center items-center min-h-[80vh] bg-gradient-to-br from-purple-50 via-white to-pink-50 px-4">
    <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-md border border-purple-100">
        <h2 class="text-2xl font-bold text-center text-purple-600 mb-6">Welcome Back</h2>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <input type="email" name="email" placeholder="Email Address"
                class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-400 outline-none" required>

            <input type="password" name="password" placeholder="Password"
                class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-400 outline-none" required>

            <button
                class="w-full bg-gradient-to-r from-purple-500 to-pink-500 text-white font-bold py-3 rounded-lg hover:opacity-90 transition">
                Login
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-slate-600">Don’t have an account?
            <a href="{{ route('register') }}" class="text-purple-500 font-medium hover:underline">Register</a>
        </p>
    </div>
</div>
@endsection
