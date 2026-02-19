@extends('layouts.dashboard')

@section('title', 'Dashboard Kelompok')

@section('content')
<div class="p-6" x-data="kelompokDashboard()">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Dashboard Kelompok</h1>
                <p class="text-gray-600 mt-2">Selamat datang, <span x-text="stats.nama_kelompok"></span> - <span x-text="stats.shift"></span></p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-sm text-gray-500">
                    <i data-lucide="clock" class="w-4 h-4 inline mr-1"></i>
                    <span x-text="currentTime"></span>
                </div>
                <button @click="refreshData()" 
                        class="flex items-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    <i data-lucide="refresh-cw" class="w-4 h-4 mr-2"></i>
                    Refresh
                </button>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Anggota -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i data-lucide="users" class="w-6 h-6 text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Anggota</p>
                    <p class="text-2xl font-bold text-gray-900" x-text="stats.total_anggota"></p>
                </div>
            </div>
        </div>

        <!-- Laporan Hari Ini -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i data-lucide="file-text" class="w-6 h-6 text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Laporan Hari Ini</p>
                    <p class="text-2xl font-bold text-gray-900" x-text="stats.laporan_hari_ini"></p>
                </div>
            </div>
        </div>

        <!-- Laporan Bulan Ini -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <i data-lucide="calendar" class="w-6 h-6 text-purple-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Laporan Bulan Ini</p>
                    <p class="text-2xl font-bold text-gray-900" x-text="stats.laporan_bulan_ini"></p>
                </div>
            </div>
        </div>

        <!-- Rata-rata Waktu -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-orange-100 rounded-lg">
                    <i data-lucide="clock" class="w-6 h-6 text-orange-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Rata-rata Waktu</p>
                    <p class="text-2xl font-bold text-gray-900" x-text="(stats.avg_waktu_penyelesaian || 0).toFixed(1) + ' hari'"></p>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('kelompokDashboard', () => ({
        stats: {},
        currentTime: '',
        loading: false,
        
        async init() {
            await this.loadStats();
            this.updateTime();
            setInterval(() => this.updateTime(), 1000);
            
            
            // Auto refresh every 5 minutes
            setInterval(() => {
                this.refreshData();
            }, 300000);
        },
        
        async loadStats() {
            try {
                const response = await fetch('/api/kelompok/dashboard-stats', {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const result = await response.json();
                this.stats = result.stats;
                console.log('Stats loaded:', this.stats);
                
                // Reinitialize lucide icons
                this.$nextTick(() => {
                    if (typeof lucide !== 'undefined') {
                        lucide.createIcons();
                    }
                    
                });
            } catch (error) {
                console.error('Error loading stats:', error);
                this.stats = {
                    nama_kelompok: 'Error',
                    shift: 'Error',
                    total_anggota: 0,
                    laporan_hari_ini: 0,
                    laporan_bulan_ini: 0,
                    avg_waktu_penyelesaian: 0
                };
            }
        },
        
        
        async refreshData() {
            this.loading = true;
            await this.loadStats();
            this.loading = false;
        },
        
        updateTime() {
            const now = new Date();
            this.currentTime = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        }
    }));
});
</script>
@endsection
