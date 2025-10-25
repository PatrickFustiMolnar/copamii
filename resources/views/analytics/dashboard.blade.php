@extends('layouts.app')

@section('title', 'Analytics - Copamii')

@section('content')
<div class="page-header">
    <h2>📊 Analytics</h2>
    <p>Statistiques et analyses de la plateforme</p>
</div>

<div class="analytics-dashboard">
    <!-- Statistiques générales -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-content">
                <h3>{{ $stats['total_users'] }}</h3>
                <p>Utilisateurs</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🛍️</div>
            <div class="stat-content">
                <h3>{{ $stats['total_products'] }}</h3>
                <p>Produits</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🎯</div>
            <div class="stat-content">
                <h3>{{ $stats['total_services'] }}</h3>
                <p>Services</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🚗</div>
            <div class="stat-content">
                <h3>{{ $stats['total_rides'] }}</h3>
                <p>Trajets</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">💬</div>
            <div class="stat-content">
                <h3>{{ $stats['total_messages'] }}</h3>
                <p>Messages</p>
            </div>
        </div>
    </div>

    <!-- Statistiques utilisateur -->
    <div class="user-stats">
        <h3>Vos statistiques</h3>
        <div class="user-stats-grid">
            <div class="user-stat-item">
                <span class="user-stat-number">{{ $userStats['user_products'] }}</span>
                <span class="user-stat-label">Produits</span>
            </div>
            <div class="user-stat-item">
                <span class="user-stat-number">{{ $userStats['user_services'] }}</span>
                <span class="user-stat-label">Services</span>
            </div>
            <div class="user-stat-item">
                <span class="user-stat-number">{{ $userStats['user_rides'] }}</span>
                <span class="user-stat-label">Trajets</span>
            </div>
            <div class="user-stat-item">
                <span class="user-stat-number">{{ $userStats['user_messages_sent'] }}</span>
                <span class="user-stat-label">Messages envoyés</span>
            </div>
            <div class="user-stat-item">
                <span class="user-stat-number">{{ $userStats['user_messages_received'] }}</span>
                <span class="user-stat-label">Messages reçus</span>
            </div>
        </div>
    </div>

    <!-- Activité récente -->
    <div class="recent-activity">
        <h3>Activité récente (7 derniers jours)</h3>
        <div class="activity-list">
            @foreach($recentActivity as $activity)
                <div class="activity-item">
                    <div class="activity-icon">{{ $activity['icon'] }}</div>
                    <div class="activity-content">
                        <strong>{{ $activity['count'] }}</strong> {{ $activity['label'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Top utilisateurs -->
    <div class="top-users">
        <h3>Utilisateurs les plus actifs</h3>
        <div class="top-users-list">
            @foreach($topUsers as $index => $user)
                <div class="top-user-item">
                    <div class="user-rank">{{ $index + 1 }}</div>
                    <div class="user-info">
                        <h4>{{ $user->name }}</h4>
                        <p>{{ $user->products_count }} produits, {{ $user->services_count }} services, {{ $user->rides_count }} trajets</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Graphiques -->
    <div class="charts-section">
        <h3>Évolution mensuelle</h3>
        <div class="chart-container">
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>
</div>

<style>
.analytics-dashboard {
    max-width: 1200px;
    margin: 0 auto;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    margin-bottom: 3rem;
}

.stat-card {
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
    border: 1px solid #334155;
    border-radius: 15px;
    padding: 2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: transform 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
    border-color: #60a5fa;
}

.stat-icon {
    font-size: 3rem;
    flex-shrink: 0;
}

.stat-content h3 {
    color: #60a5fa;
    font-size: 2.5rem;
    margin: 0;
    font-weight: bold;
}

.stat-content p {
    color: #cbd5e1;
    margin: 0;
    font-size: 1.1rem;
}

.user-stats {
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
    border: 1px solid #334155;
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 3rem;
}

.user-stats h3 {
    color: #e2e8f0;
    margin-bottom: 1.5rem;
    text-align: center;
}

.user-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 1rem;
}

.user-stat-item {
    text-align: center;
    padding: 1rem;
    background: rgba(15, 23, 42, 0.5);
    border-radius: 10px;
    border: 1px solid #334155;
}

.user-stat-number {
    display: block;
    font-size: 2rem;
    font-weight: bold;
    color: #60a5fa;
    margin-bottom: 0.5rem;
}

.user-stat-label {
    color: #94a3b8;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.recent-activity,
.top-users,
.charts-section {
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
    border: 1px solid #334155;
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 3rem;
}

.recent-activity h3,
.top-users h3,
.charts-section h3 {
    color: #e2e8f0;
    margin-bottom: 1.5rem;
    text-align: center;
}

.activity-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(15, 23, 42, 0.5);
    border-radius: 10px;
    border: 1px solid #334155;
}

.activity-icon {
    font-size: 1.5rem;
    flex-shrink: 0;
}

.activity-content {
    color: #cbd5e1;
    font-size: 1.1rem;
}

.top-users-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.top-user-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(15, 23, 42, 0.5);
    border-radius: 10px;
    border: 1px solid #334155;
}

.user-rank {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    flex-shrink: 0;
}

.user-info h4 {
    color: #e2e8f0;
    margin: 0 0 0.25rem 0;
}

.user-info p {
    color: #94a3b8;
    margin: 0;
    font-size: 0.9rem;
}

.chart-container {
    background: rgba(15, 23, 42, 0.5);
    border-radius: 10px;
    padding: 2rem;
    border: 1px solid #334155;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .user-stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .stat-card {
        padding: 1.5rem;
    }
    
    .stat-content h3 {
        font-size: 2rem;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Données pour le graphique mensuel
    const monthlyData = @json($monthlyStats);
    
    const ctx = document.getElementById('monthlyChart').getContext('2d');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: monthlyData.map(item => item.month),
            datasets: [
                {
                    label: 'Utilisateurs',
                    data: monthlyData.map(item => item.users),
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Produits',
                    data: monthlyData.map(item => item.products),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Services',
                    data: monthlyData.map(item => item.services),
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Trajets',
                    data: monthlyData.map(item => item.rides),
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: '#e2e8f0'
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: '#94a3b8'
                    },
                    grid: {
                        color: '#334155'
                    }
                },
                y: {
                    ticks: {
                        color: '#94a3b8'
                    },
                    grid: {
                        color: '#334155'
                    }
                }
            }
        }
    });
});
</script>
@endsection
