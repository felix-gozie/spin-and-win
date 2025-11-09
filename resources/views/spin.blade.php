@extends('layouts.app')

@section('content')
<section class="max-w-6xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-2 gap-10 overflow-hidden">

    <div class="flex flex-col items-center justify-center text-center bg-gradient-to-b from-yellow-50 via-white to-orange-50 rounded-3xl p-8 shadow-lg border border-yellow-100 
                opacity-0 translate-y-6 transition-all duration-700 ease-out animate-fadeIn">
        <h2 class="text-3xl md:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-500 mb-4 animate-pulse">
            Spin & Win
        </h2>
        <p class="text-slate-600 mb-6 text-sm md:text-base animate-fadeInSlow">
            Try your luck and win exciting rewards instantly!
        </p>

        @auth
            <a href="{{ route('spin.play') }}"
                class="inline-flex items-center gap-3 bg-gradient-to-r from-yellow-400 to-orange-500 hover:from-yellow-500 hover:to-orange-600 
                    text-slate-900 font-bold px-8 py-4 rounded-full shadow-2xl transform active:scale-95 transition duration-300 
                    hover:scale-105 animate-float">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 animate-spin-slow" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10 2a8 8 0 100 16 8 8 0 000-16zm1 11H9V9h2v4z" />
                    </svg>
                    Spin Now
            </a>
        @else
            <a href="{{ route('register') }}"
                class="inline-flex items-center gap-3 bg-gradient-to-r from-yellow-400 to-orange-500 hover:from-yellow-500 hover:to-orange-600 
                    text-slate-900 font-bold px-8 py-4 rounded-full shadow-2xl transform active:scale-95 transition duration-300 
                    hover:scale-105 animate-float">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 animate-spin-slow" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10 2a8 8 0 100 16 8 8 0 000-16zm1 11H9V9h2v4z" />
                    </svg>
                    Register to Spin
            </a>
        @endauth

        <div id="resultBox" class="mt-6 text-lg font-semibold text-slate-700"></div>

        <div class="mt-6 text-xs text-slate-500">
            🎁 Free spins: <span id="freeSpins" class="font-bold text-orange-500">1</span> <br>
            <span class="italic">Watch an ad for +1 spin (coming soon)</span>
        </div>
    </div>

    <div class="space-y-6 opacity-0 translate-y-6 transition-all duration-700 ease-out animate-fadeInSlow">

        <div class="bg-white/80 backdrop-blur rounded-2xl shadow-lg p-6 border border-slate-100">
            <h3 class="text-xl font-semibold mb-3 text-slate-800 flex items-center gap-2">
                <span class="w-2 h-2 bg-yellow-400 rounded-full"></span> How to Play
            </h3>
            <ol class="list-decimal list-inside text-slate-600 space-y-2">
                <li>Click  to rotate the wheel.</li>
                <li>When the wheel stops, you get the prize shown.</li>
                <li>Your wins appear on the recent winners list below.</li>
            </ol>
        </div>

        <div id="leaderboard" class="bg-white/80 backdrop-blur rounded-2xl shadow-lg p-6 border border-slate-100">
            <h3 class="text-xl font-semibold mb-4 text-slate-800 flex items-center gap-2">
                <span class="w-2 h-2 bg-pink-500 rounded-full"></span> Recent Winners
            </h3>
                @foreach($recent as $r)
                    <li class="flex items-center justify-between bg-gradient-to-r from-indigo-50 to-pink-50 rounded-xl p-3 shadow-sm opacity-0 translate-y-4 transition-all duration-700 ease-out fade-in-on-scroll">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-pink-500 text-white flex items-center justify-center text-sm font-bold shadow-md">W</div>
                            <div>
                                <div class="text-sm font-medium text-slate-800">{{ $r->reward }}</div>
                                <div class="text-xs text-slate-400">{{ $r->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                        <div class="text-sm font-semibold text-slate-600">
                            +{{ $r->value ? '₦'.number_format($r->value/100,2) : $r->reward }}
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="bg-white/80 backdrop-blur rounded-2xl shadow-lg p-6 border border-slate-100">
            <p class="font-semibold text-slate-800 mb-2 flex items-center gap-2">
                <span class="w-2 h-2 bg-green-400 rounded-full"></span> Tips to Increase Retention
            </p>
            <ul class="list-disc list-inside text-slate-600 space-y-1">
                <li>Offer daily login free spin.</li>
                <li>Allow referral bonus spins.</li>
                <li>Show a social share card when a user wins big.</li>
            </ul>
        </div>
    </div>

<div x-data="{ open: false }" class="fixed bottom-6 right-6 z-50">
    <button 
        @click="open = !open" 
        class="bg-gradient-to-r from-purple-500 to-pink-500 text-white w-14 h-14 rounded-full shadow-lg hover:scale-110 transition flex items-center justify-center"
        title="Chat with Support"
    >
        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 10h8m-8 4h5m9 0a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
    </button>
    <div 
        x-show="open" 
        x-transition 
        @click.away="open = false"
        class="absolute bottom-20 right-0 w-72 bg-white rounded-2xl shadow-2xl overflow-hidden border border-purple-100"
    >
        <div class="bg-gradient-to-r from-purple-500 to-pink-500 text-white p-4 flex justify-between items-center">
            <h2 class="font-semibold text-lg">Support Helpdesk</h2>
            <button @click="open = false" class="text-white hover:text-yellow-200 transition">&times;</button>
        </div>

        <div class="p-4 text-center">
            <p class="text-gray-600 mb-3 text-sm">Need assistance? Tap below to chat directly with our support team on WhatsApp.</p>
            
            <a 
                href="https://wa.me/2347042060282?text=Hello%20Support%2C%20I%20need%20help%20with..." 
                target="_blank"
                class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-medium px-4 py-2 rounded-xl transition"
            >
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-5 h-5">
                    <path d="M16.65 14.47c-.27-.13-1.58-.78-1.83-.86-.25-.09-.43-.13-.62.13s-.71.86-.87 1.04c-.16.18-.32.2-.6.07-.27-.13-1.15-.42-2.2-1.34-.81-.72-1.36-1.61-1.52-1.88-.16-.27-.02-.42.12-.55.12-.12.27-.32.41-.48.13-.16.18-.27.27-.46.09-.18.04-.34-.02-.48-.06-.13-.61-1.48-.83-2.03-.22-.53-.44-.46-.62-.47-.16-.01-.34-.01-.52-.01-.18 0-.48.07-.73.34s-.96.94-.96 2.29.98 2.65 1.12 2.83c.13.18 1.93 2.95 4.66 4.14.65.28 1.15.45 1.54.57.65.21 1.23.18 1.69.11.52-.08 1.58-.65 1.81-1.28.22-.63.22-1.18.15-1.29-.07-.11-.25-.18-.52-.31z"/>
                    <path d="M12 2C6.48 2 2 6.27 2 11.77c0 1.97.64 3.8 1.71 5.29L2 22l5.13-1.68A9.95 9.95 0 0012 21.54c5.52 0 10-4.27 10-9.77S17.52 2 12 2zm0 17.93c-1.67 0-3.23-.51-4.54-1.38l-.33-.22-3.04 1L5.3 16.9l-.22-.32A8.06 8.06 0 014 11.77c0-4.25 3.58-7.72 8-7.72s8 3.47 8 7.72-3.58 7.72-8 7.72z"/>
                </svg>
                Chat on WhatsApp
            </a>
        </div>
    </div>
</div>

</section>

<div id="winModal" class="fixed inset-0 hidden items-center justify-center bg-black/50 z-50">
    <div class="bg-white rounded-3xl shadow-2xl p-8 w-11/12 max-w-md text-center animate-scaleIn">
        <h2 class="text-3xl font-extrabold mb-3 text-green-600 animate-bounce">🎉 Congratulations!</h2>
        <p id="winText" class="text-lg text-slate-700 mb-6">You just won something amazing!</p>
        <button id="closeModal" class="px-6 py-3 bg-gradient-to-r from-green-400 to-teal-500 rounded-full font-semibold text-white hover:from-green-500 hover:to-teal-600 transition">
            Awesome!
        </button>
    </div>
</div>

<script>

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.remove('opacity-0', 'translate-y-4');
                entry.target.classList.add('opacity-100', 'translate-y-0');
            }
        });
    }, { threshold: 0.2 });

    document.querySelectorAll('.fade-in-on-scroll').forEach(el => observer.observe(el));

    document.head.insertAdjacentHTML('beforeend', `
        <style>
            @keyframes float {0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
            @keyframes fadeIn {from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
            @keyframes scaleIn {from{transform:scale(0.9);opacity:0}to{transform:scale(1);opacity:1}}
            .animate-float {animation: float 3s ease-in-out infinite;}
            .animate-fadeIn {animation: fadeIn 0.8s ease-out forwards;}
            .animate-fadeInSlow {animation: fadeIn 1.2s ease-out forwards;}
            .animate-scaleIn {animation: scaleIn 0.4s ease-out forwards;}
            .animate-spin-slow {animation: spin 6s linear infinite;}
        </style>
    `);

    document.addEventListener("DOMContentLoaded", () => {
        const spinBtn = document.getElementById("spinBtn");
        const resultBox = document.getElementById("resultBox");
        const winModal = document.getElementById("winModal");
        const winText = document.getElementById("winText");
        const closeModal = document.getElementById("closeModal");

        const prizes = [
            { name: "₦100", value: 10000 },
            { name: "₦500", value: 50000 },
            { name: "₦1000", value: 100000 },
            { name: "Free Spin", value: 0 },
            { name: "Try Again", value: 0 },
            { name: "₦200", value: 20000 },
        ];

        spinBtn.addEventListener("click", async () => {
            spinBtn.disabled = true;
            spinBtn.classList.add("opacity-70", "cursor-not-allowed");
            resultBox.textContent = "Spinning... 🎯";
            spinBtn.querySelector("svg").classList.add("animate-spin");

            await new Promise(r => setTimeout(r, 3000));

            const prize = prizes[Math.floor(Math.random() * prizes.length)];

            spinBtn.querySelector("svg").classList.remove("animate-spin");

            if (prize.name === "Try Again") {
                resultBox.innerHTML = `<span class="text-red-500 font-semibold">😢 ${prize.name}! Better luck next time.</span>`;
            } else {
                resultBox.innerHTML = `<span class="text-green-600 font-bold">🎉 You won ${prize.name}!</span>`;
                winText.textContent = `You just won ${prize.name}! 🎁`;
                winModal.classList.remove("hidden");
                winModal.classList.add("flex");
            }

            try {
                const response = await fetch("{{ route('spin.store') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        reward: prize.name,
                        value: prize.value
                    })
                });

                const data = await response.json();
                console.log("Spin saved:", data);
            } catch (error) {
                console.error("Error saving spin:", error);
            }

            spinBtn.disabled = false;
            spinBtn.classList.remove("opacity-70", "cursor-not-allowed");
        });

        closeModal.addEventListener("click", () => {
            winModal.classList.add("hidden");
            winModal.classList.remove("flex");
        });
    });

    function supportChat(){
        return {
            open: false,
            messages: [],
            newMessage: '',
            conversation_id: null,
            polling: null,

            init(){

                const userId = @json(optional(auth()->user())->id);
                this.conversation_id = userId ? 'user_'+userId : null;

                this.fetchMessages();

                this.polling = setInterval(() => this.fetchMessages(), 2500);
            },

            toggle(){
                this.open = !this.open;
                if (this.open) {
                    this.$nextTick(() => {
                        const box = document.getElementById('chatMessages');
                        box.scrollTop = box.scrollHeight;
                    });
                }
            },

            async fetchMessages(){
                const url = this.conversation_id ? `/support/messages?conversation_id=${this.conversation_id}` : '/support/messages';
                try {
                    const res = await fetch(url);
                    const json = await res.json();
                    if (json && json.messages) {
                        this.messages = json.messages;
                        if (!this.conversation_id && json.conversation_id) {
                            this.conversation_id = json.conversation_id;
                        }
                    }
                } catch (e){
                    console.error(e);
                }
            },

            formatTime(ts){
                try {
                    return new Date(ts).toLocaleString();
                } catch (e){ return '';}
            },

            async send(){
                const text = (this.newMessage || '').trim();
                if (!text) return;
                const payload = { message: text, conversation_id: this.conversation_id };
                try {
                    const res = await fetch('/support/message', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(payload)
                    });
                    const json = await res.json();
                    if (json && json.status === 'ok') {
                        this.newMessage = '';
                        await this.fetchMessages();
                        this.$nextTick(() => {
                            const box = document.getElementById('chatMessages');
                            box.scrollTop = box.scrollHeight;
                        });
                    }
                } catch (e) {
                    console.error(e);
                }
            }
        }
    }

</script>

@endsection
