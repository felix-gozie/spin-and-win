@extends('layouts.app')

@section('content')
<section id="leaderboard" class="min-h-screen bg-gradient-to-br from-purple-50 to-pink-50 py-16 px-4">
    <div class="max-w-5xl mx-auto text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold bg-clip-text text-transparent bg-gradient-to-r from-purple-600 to-pink-500 mb-6">
            🏆 Spin & Win Leaderboard
        </h1>
        <p class="text-slate-600 mb-10 max-w-xl mx-auto">
            Check out the top winners and see who’s dominating the Spin & Win challenge! Keep spinning to climb higher on the board.
        </p>

        <div class="bg-white rounded-3xl shadow-lg overflow-hidden border border-purple-100">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-gradient-to-r from-purple-600 to-pink-500 text-white uppercase text-xs tracking-wider">
                        <tr>
                            <th class="py-3 px-6">Rank</th>
                            <th class="py-3 px-6">Player</th>
                            <th class="py-3 px-6 text-right">Total Spins</th>
                            <th class="py-3 px-6 text-right">Total Wins</th>
                            <th class="py-3 px-6 text-right">Earnings</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-purple-50">
                        @foreach ($players as $index => $player)
                            <tr class="hover:bg-purple-50 transition">
                                <td class="py-4 px-6 font-bold text-slate-700">
                                    @if ($index == 0)
                                        🥇
                                    @elseif ($index == 1)
                                        🥈
                                    @elseif ($index == 2)
                                        🥉
                                    @else
                                        #{{ $index + 1 }}
                                    @endif
                                </td>
                                <td class="py-4 px-6 flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($player->name) }}&background=random" 
                                         alt="{{ $player->name }}" 
                                         class="w-10 h-10 rounded-full border-2 border-purple-200">
                                    <span class="font-medium text-slate-700">{{ $player->name }}</span>
                                </td>
                                <td class="py-4 px-6 text-right text-slate-600">{{ $player->total_spins }}</td>
                                <td class="py-4 px-6 text-right text-slate-600">{{ $player->total_wins }}</td>
                                <td class="py-4 px-6 text-right font-semibold text-purple-600">${{ number_format($player->earnings, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-10">
            <a href="{{ route('spin.play') }}" class="inline-block bg-gradient-to-r from-purple-600 to-pink-500 text-white font-medium px-8 py-3 rounded-full hover:shadow-lg transition">
                🎯 Start Spinning & Earn Your Spot!
            </a>
        </div>
    </div>
</section>
@endsection
