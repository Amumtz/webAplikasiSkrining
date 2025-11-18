<x-app-layout>
    <div class="space-y-6">

        <div>
            <h2 class="text-2xl font-semibold text-foreground">Welcome back, {{ Auth::user()->name }}</h2>
            <p class="text-muted-foreground mt-1">Here's what's happening with your students today.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-6 bg-card rounded-xl border border-border shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-muted-foreground">Total Students</h3>
                    <svg class="text-primary" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="text-2xl font-bold text-foreground">32</div>
                <p class="text-xs text-green-600 mt-1">+2 from last semester</p>
            </div>

            <div class="p-6 bg-card rounded-xl border border-border shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-muted-foreground">Active Sessions</h3>
                    <svg class="text-green-500" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <div class="text-2xl font-bold text-foreground">87</div>
                <p class="text-xs text-green-600 mt-1">+8 from last week</p>
            </div>

            <div class="p-6 bg-card rounded-xl border border-border shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-muted-foreground">High-Risk Alerts</h3>
                    <svg class="text-red-500" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div class="text-2xl font-bold text-red-600">4</div>
                <p class="text-xs text-red-600 mt-1">+2 new today</p>
            </div>

            <div class="p-6 bg-card rounded-xl border border-border shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-muted-foreground">Avg Response Time</h3>
                    <svg class="text-yellow-500" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10" /><polyline points="12 6 12 12 16 14" /></svg>
                </div>
                <div class="text-2xl font-bold text-foreground">2.4h</div>
                <p class="text-xs text-green-600 mt-1">15% faster</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 p-6 bg-card rounded-xl border border-border shadow-sm">
                <h3 class="font-semibold text-lg mb-4">Weekly Activity</h3>
                <div class="h-64">
                    {{-- Ini adalah tempat grafiknya akan muncul --}}
                    <canvas id="weeklyActivityChart"></canvas>
                </div>
            </div>

            <div class="p-6 bg-card rounded-xl border border-border shadow-sm">
                <h3 class="font-semibold text-lg mb-4">Mental Health Overview</h3>
                <div class="h-64">
                    {{-- Ini adalah tempat grafik kedua --}}
                    <canvas id="mentalHealthChart"></canvas>
                </div>
            </div>
        </div>

        <div class="bg-card rounded-xl border border-border shadow-sm">
            <div class="p-6 border-b border-border flex justify-between items-center">
                <h3 class="font-semibold text-lg">Recent Student Activity</h3>
                <a href="{{ route('students') }}" class="text-sm text-primary hover:underline">View All</a>
            </div>
            <div class="divide-y divide-border">
                {{-- Kita pakai data statis dulu --}}
                <div class="flex items-center justify-between p-4 hover:bg-accent/50">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-medium">E</div>
                        <div>
                            <p class="font-medium text-foreground">Emma Johnson</p>
                            <p class="text-xs text-muted-foreground">Last session: 2 hours ago</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2 py-1 text-xs font-medium text-red-700">High Risk</span>
                        <a href="#" class="inline-flex items-center justify-center h-8 px-3 text-xs bg-background border border-input rounded-md hover:bg-accent text-primary">View Profile</a>
                    </div>
                </div>
                <div class="flex items-center justify-between p-4 hover:bg-accent/50">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600 font-medium">M</div>
                        <div>
                            <p class="font-medium text-foreground">Michael Chen</p>
                            <p class="text-xs text-muted-foreground">Last session: 1 day ago</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="inline-flex items-center gap-1 rounded-full bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-700">Medium Risk</span>
                        <a href="#" class="inline-flex items-center justify-center h-8 px-3 text-xs bg-background border border-input rounded-md hover:bg-accent text-primary">View Profile</a>
                    </div>
                </div>
                <div class="flex items-center justify-between p-4 hover:bg-accent/50">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-medium">S</div>
                        <div>
                            <p class="font-medium text-foreground">Sophia Martinez</p>
                            <p class="text-xs text-muted-foreground">Last session: 2 days ago</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2 py-1 text-xs font-medium text-green-700">Low Risk</span>
                        <a href="#" class="inline-flex items-center justify-center h-8 px-3 text-xs bg-background border border-input rounded-md hover:bg-accent text-primary">View Profile</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- INI ADALAH KODE JAVASCRIPT UNTUK "MENGGAMBAR" GRAFIK --}}
    <script>
        // Pastikan DOM sudah ter-load
        document.addEventListener('DOMContentLoaded', (event) => {

            // 1. Grafik "Weekly Activity"
            const weeklyCtx = document.getElementById('weeklyActivityChart');
            if (weeklyCtx) {
                new Chart(weeklyCtx, {
                    type: 'line', // Tipe area/line
                    data: {
                        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                        datasets: [{
                            label: 'Sessions',
                            data: [12, 19, 10, 17, 14, 12, 8],
                            fill: true,
                            backgroundColor: 'rgba(59, 130, 246, 0.2)', // Biru muda
                            borderColor: 'rgba(59, 130, 246, 1)', // Biru
                            tension: 0.4, // Bikin melengkung
                            pointRadius: 0
                        },
                        {
                            label: 'Alerts',
                            data: [2, 3, 1, 2, 1, 0, 1],
                            fill: true,
                            backgroundColor: 'rgba(239, 68, 68, 0.2)', // Merah muda
                            borderColor: 'rgba(239, 68, 68, 1)', // Merah
                            tension: 0.4,
                            pointRadius: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        },
                        plugins: {
                            legend: {
                                display: false // Sembunyikan legenda
                            }
                        }
                    }
                });
            }

            // 2. Grafik "Mental Health Overview"
            const mentalHealthCtx = document.getElementById('mentalHealthChart');
            if (mentalHealthCtx) {
                new Chart(mentalHealthCtx, {
                    type: 'bar', // Tipe bar
                    data: {
                        labels: ['Stable', 'Moderate Risk', 'High Risk'],
                        datasets: [{
                            label: '% Students',
                            data: [62, 34, 4],
                            backgroundColor: [
                                'rgba(34, 197, 94, 0.7)',  // Hijau
                                'rgba(234, 179, 8, 0.7)',   // Kuning
                                'rgba(239, 68, 68, 0.7)'    // Merah
                            ],
                            borderColor: [
                                'rgba(34, 197, 94, 1)',
                                'rgba(234, 179, 8, 1)',
                                'rgba(239, 68, 68, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        indexAxis: 'y', // Bikin jadi horizontal
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    callback: function(value) {
                                        return value + '%' // Tambah simbol %
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false // Sembunyikan legenda
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>