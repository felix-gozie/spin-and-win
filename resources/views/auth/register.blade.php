@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="flex justify-center items-center min-h-[80vh] bg-gradient-to-br from-yellow-50 via-white to-orange-50 px-4">
    <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-md border border-yellow-100">
        <h2 class="text-2xl font-bold text-center text-orange-500 mb-6">Create an Account</h2>
        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <input type="text" name="name" placeholder="Full Name"
                class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 outline-none" required>

            <input type="email" name="email" placeholder="Email Address"
                class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 outline-none" required>

            <input type="password" name="password" placeholder="Password"
                class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 outline-none" required>

            <input type="password" name="password_confirmation" placeholder="Confirm Password"
                class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 outline-none" required>

            <button
                class="w-full bg-gradient-to-r from-yellow-400 to-orange-500 text-white font-bold py-3 rounded-lg hover:opacity-90 transition">
                Register
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-slate-600">Already have an account?
            <a href="{{ route('login') }}" class="text-orange-500 font-medium hover:underline">Login</a>
        </p>
    </div>
</div>
@endsection
