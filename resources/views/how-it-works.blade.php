@extends('layouts.app')

@section('title', 'How It Works')

@section('content')
<section class="bg-gradient-to-br from-purple-50 via-pink-50 to-yellow-50 py-20 px-6 md:px-12">
    <div class="max-w-5xl mx-auto text-center">

        <h1 class="text-4xl md:text-5xl font-extrabold text-purple-700 mb-4">🎯 How Spin & Win Works</h1>
        <p class="text-slate-600 text-lg md:text-xl mb-12">Follow these simple steps to spin the wheel, win rewards, and have fun!</p>

        <div class="grid md:grid-cols-3 gap-8">

            <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center hover:shadow-2xl transition duration-300">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center text-white text-3xl font-bold mb-4">1</div>
                <h2 class="text-xl font-semibold text-purple-700 mb-2">Create Your Account</h2>
                <p class="text-slate-600 text-sm md:text-base">Sign up or log in with your account. Each user gets daily chances to spin and win exciting prizes!</p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center hover:shadow-2xl transition duration-300">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-pink-500 to-orange-500 flex items-center justify-center text-white text-3xl font-bold mb-4">2</div>
                <h2 class="text-xl font-semibold text-purple-700 mb-2">Click “Spin Now”</h2>
                <p class="text-slate-600 text-sm md:text-base">Head to the Spin page and tap the <strong>Spin Now</strong> button. The wheel will spin to reveal your prize!</p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center hover:shadow-2xl transition duration-300">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-orange-500 to-yellow-400 flex items-center justify-center text-white text-3xl font-bold mb-4">3</div>
                <h2 class="text-xl font-semibold text-purple-700 mb-2">Win Rewards Instantly</h2>
                <p class="text-slate-600 text-sm md:text-base">Every spin gives you a chance to win cash bonuses, free spins, and more. Your prize appears right after the spin!</p>
            </div>
        </div>

        <div class="mt-20 bg-white/80 backdrop-blur-md rounded-3xl shadow-lg p-10 md:p-16">
            <h2 class="text-2xl md:text-3xl font-bold text-purple-700 mb-6">💡 Tips for More Wins</h2>
            <ul class="text-left max-w-2xl mx-auto space-y-4 text-slate-700">
                <li>✅ You can spin up to <strong>3 times per day</strong> for free.</li>
                <li>🎁 Watch out for bonus rounds — they appear randomly!</li>
                <li>📅 Rewards reset daily, so come back often to try again.</li>
                <li>💬 Need help? Click the chat icon on the homepage to contact support.</li>
            </ul>
        </div>

        <div class="mt-16">
            <a href="{{ route('spin.index') }}" class="inline-block px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold rounded-full shadow-md hover:shadow-xl transform hover:scale-105 transition duration-300">
                🎡 Start Spinning Now
            </a>
        </div>
    </div>
</section>
@endsection
