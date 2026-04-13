<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stonks | Enterprise Asset Monitor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-900 antialiased">

    <div class="max-w-5xl mx-auto px-4 py-12">
        <header class="mb-12 text-center md:text-left">
            <h1 class="text-4xl font-extrabold tracking-tight text-slate-900">Stock<span class="text-indigo-600">Metric</span></h1>
            <p class="text-slate-500 mt-2">Real-time market data integration for enterprise analysis.</p>
        </header>

        <div class="bg-white p-2 rounded-2xl shadow-sm border border-slate-200 mb-8 flex flex-col md:flex-row gap-2">
            <form action="{{ route('stock.index') }}" method="GET" class="w-full flex gap-2">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-4 flex items-center text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text" name="ticker" value="{{ request('ticker') }}" placeholder="Search Ticker (e.g. AAPL, TSLA, ^DJI)" 
                           class="w-full pl-12 pr-4 py-4 rounded-xl text-slate-700 bg-transparent focus:outline-none font-semibold uppercase tracking-wider">
                </div>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-4 rounded-xl font-bold transition-all shadow-md shadow-indigo-100">
                    Analyze
                </button>
            </form>
        </div>

        @if($stockData)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-200 relative overflow-hidden">
                    <div class="relative z-10">
                        <p class="text-indigo-100 font-semibold uppercase tracking-widest text-xs">Current Price</p>
                        <h2 class="text-5xl font-extrabold mt-2">${{ number_format($stockData['price'], 2) }}</h2>
                        <p class="mt-4 inline-flex items-center px-3 py-1 rounded-full bg-indigo-500 text-xs font-bold uppercase">
                            <span class="mr-1">●</span> {{ $stockData['ticker'] }}
                        </p>
                    </div>
                    <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-indigo-500 rounded-full opacity-50"></div>
                </div>

                <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-6">
                    <div>
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Trading Volume</p>
                        <p class="text-2xl font-extrabold text-slate-800">{{ number_format($stockData['volume']) }} <span class="text-sm font-normal text-slate-400 italic">shares</span></p>
                    </div>
                    <div class="pt-6 border-t border-slate-100">
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">System Status</p>
                        <div class="flex items-center gap-2">
                            <span class="flex h-3 w-3 relative">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                            </span>
                            <p class="text-sm font-semibold text-slate-600">
                                Last Sync: {{ \Carbon\Carbon::createFromTimestamp($stockData['updated'])->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-xl font-extrabold text-slate-800">Performance Overview</h3>
                    <span class="text-xs font-bold bg-slate-100 text-slate-500 px-3 py-1 rounded-lg uppercase">7D History (Simulated)</span>
                </div>
                <div class="h-[300px]">
                    <canvas id="stockChart"></canvas>
                </div>
            </div>
        </div>

        <script>
            const ctx = document.getElementById('stockChart').getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(79, 70, 229, 0.2)');
            gradient.addColorStop(1, 'rgba(79, 70, 229, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartLabels) !!},
                    datasets: [{
                        label: 'Price (USD)',
                        data: {!! json_encode($chartValues) !!},
                        borderColor: '#4f46e5',
                        borderWidth: 4,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#4f46e5',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8,
                        fill: true,
                        backgroundColor: gradient,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { 
                            grid: { display: false },
                            ticks: { font: { weight: 'bold' }, color: '#94a3b8' }
                        },
                        x: { 
                            grid: { display: false },
                            ticks: { font: { weight: 'bold' }, color: '#94a3b8' }
                        }
                    }
                }
            });
        </script>
        @elseif(request('ticker'))
            <div class="mt-8 p-6 bg-red-50 border border-red-100 rounded-2xl text-center">
                <p class="text-red-600 font-bold italic">⚠️ Ticker "{{ request('ticker') }}" was not found in our global database.</p>
            </div>
        @endif
    </div>

</body>
</html>