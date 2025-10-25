<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Service;
use App\Models\Ride;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Tableau de bord principal
     */
    public function dashboard()
    {
        $userId = Auth::id();
        
        // Statistiques générales
        $stats = [
            'total_users' => User::count(),
            'total_products' => Product::count(),
            'total_services' => Service::count(),
            'total_rides' => Ride::count(),
            'total_messages' => Message::count(),
        ];

        // Statistiques utilisateur
        $userStats = [
            'user_products' => Product::where('user_id', $userId)->count(),
            'user_services' => Service::where('user_id', $userId)->count(),
            'user_rides' => Ride::where('user_id', $userId)->count(),
            'user_messages_sent' => Message::where('sender_id', $userId)->count(),
            'user_messages_received' => Message::where('receiver_id', $userId)->count(),
        ];

        // Activité récente (7 derniers jours)
        $recentActivity = $this->getRecentActivity();

        // Top utilisateurs actifs
        $topUsers = $this->getTopActiveUsers();

        // Statistiques par mois
        $monthlyStats = $this->getMonthlyStats();

        return view('analytics.dashboard', compact(
            'stats', 
            'userStats', 
            'recentActivity', 
            'topUsers', 
            'monthlyStats'
        ));
    }

    /**
     * Statistiques détaillées des produits
     */
    public function products()
    {
        $userId = Auth::id();
        
        $productStats = [
            'total' => Product::count(),
            'by_type' => Product::select('type', DB::raw('count(*) as count'))
                ->groupBy('type')
                ->get(),
            'by_category' => Product::select('category', DB::raw('count(*) as count'))
                ->whereNotNull('category')
                ->groupBy('category')
                ->orderBy('count', 'desc')
                ->get(),
            'user_products' => Product::where('user_id', $userId)->get(),
            'recent_products' => Product::with('user')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
        ];

        return view('analytics.products', compact('productStats'));
    }

    /**
     * Statistiques détaillées des services
     */
    public function services()
    {
        $userId = Auth::id();
        
        $serviceStats = [
            'total' => Service::count(),
            'by_type' => Service::select('type', DB::raw('count(*) as count'))
                ->groupBy('type')
                ->get(),
            'by_role' => Service::select('role', DB::raw('count(*) as count'))
                ->groupBy('role')
                ->get(),
            'user_services' => Service::where('user_id', $userId)->get(),
            'recent_services' => Service::with('user')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
        ];

        return view('analytics.services', compact('serviceStats'));
    }

    /**
     * Statistiques détaillées du covoiturage
     */
    public function rides()
    {
        $userId = Auth::id();
        
        $rideStats = [
            'total' => Ride::count(),
            'active' => Ride::active()->count(),
            'with_passengers' => Ride::whereHas('passengers')->count(),
            'user_rides' => Ride::where('user_id', $userId)->get(),
            'recent_rides' => Ride::with(['user', 'passengers'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get(),
            'popular_routes' => $this->getPopularRoutes()
        ];

        return view('analytics.rides', compact('rideStats'));
    }

    /**
     * Statistiques des messages
     */
    public function messages()
    {
        $userId = Auth::id();
        
        $messageStats = [
            'total' => Message::count(),
            'unread' => Message::where('receiver_id', $userId)->where('is_read', false)->count(),
            'sent' => Message::where('sender_id', $userId)->count(),
            'received' => Message::where('receiver_id', $userId)->count(),
            'recent_messages' => Message::with(['sender', 'receiver'])
                ->where(function($query) use ($userId) {
                    $query->where('sender_id', $userId)
                          ->orWhere('receiver_id', $userId);
                })
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get()
        ];

        return view('analytics.messages', compact('messageStats'));
    }

    /**
     * API pour les graphiques
     */
    public function chartData(Request $request)
    {
        $type = $request->input('type', 'users');
        $period = $request->input('period', '30'); // jours

        $endDate = Carbon::now();
        $startDate = $endDate->copy()->subDays($period);

        switch ($type) {
            case 'users':
                $data = $this->getUserChartData($startDate, $endDate);
                break;
            case 'products':
                $data = $this->getProductChartData($startDate, $endDate);
                break;
            case 'services':
                $data = $this->getServiceChartData($startDate, $endDate);
                break;
            case 'rides':
                $data = $this->getRideChartData($startDate, $endDate);
                break;
            case 'messages':
                $data = $this->getMessageChartData($startDate, $endDate);
                break;
            default:
                $data = [];
        }

        return response()->json($data);
    }

    /**
     * Obtenir l'activité récente
     */
    private function getRecentActivity()
    {
        $activities = collect();

        // Nouveaux utilisateurs
        $newUsers = User::where('created_at', '>=', Carbon::now()->subDays(7))->count();
        if ($newUsers > 0) {
            $activities->push([
                'type' => 'users',
                'count' => $newUsers,
                'label' => 'nouveaux utilisateurs',
                'icon' => '👥'
            ]);
        }

        // Nouveaux produits
        $newProducts = Product::where('created_at', '>=', Carbon::now()->subDays(7))->count();
        if ($newProducts > 0) {
            $activities->push([
                'type' => 'products',
                'count' => $newProducts,
                'label' => 'nouveaux produits',
                'icon' => '🛍️'
            ]);
        }

        // Nouveaux services
        $newServices = Service::where('created_at', '>=', Carbon::now()->subDays(7))->count();
        if ($newServices > 0) {
            $activities->push([
                'type' => 'services',
                'count' => $newServices,
                'label' => 'nouveaux services',
                'icon' => '🎯'
            ]);
        }

        // Nouveaux trajets
        $newRides = Ride::where('created_at', '>=', Carbon::now()->subDays(7))->count();
        if ($newRides > 0) {
            $activities->push([
                'type' => 'rides',
                'count' => $newRides,
                'label' => 'nouveaux trajets',
                'icon' => '🚗'
            ]);
        }

        return $activities;
    }

    /**
     * Obtenir les utilisateurs les plus actifs
     */
    private function getTopActiveUsers()
    {
        return User::withCount(['products', 'services', 'rides'])
            ->orderBy('products_count', 'desc')
            ->orderBy('services_count', 'desc')
            ->orderBy('rides_count', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Obtenir les statistiques mensuelles
     */
    private function getMonthlyStats()
    {
        $months = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = [
                'month' => $date->format('M Y'),
                'users' => User::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
                'products' => Product::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
                'services' => Service::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
                'rides' => Ride::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count()
            ];
        }

        return $months;
    }

    /**
     * Obtenir les routes populaires
     */
    private function getPopularRoutes()
    {
        return Ride::select('departure', 'destination', DB::raw('count(*) as count'))
            ->groupBy('departure', 'destination')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Données pour les graphiques utilisateurs
     */
    private function getUserChartData($startDate, $endDate)
    {
        $data = [];
        $current = $startDate->copy();

        while ($current->lte($endDate)) {
            $count = User::whereDate('created_at', $current->toDateString())->count();
            $data[] = [
                'date' => $current->format('Y-m-d'),
                'count' => $count
            ];
            $current->addDay();
        }

        return $data;
    }

    /**
     * Données pour les graphiques produits
     */
    private function getProductChartData($startDate, $endDate)
    {
        $data = [];
        $current = $startDate->copy();

        while ($current->lte($endDate)) {
            $count = Product::whereDate('created_at', $current->toDateString())->count();
            $data[] = [
                'date' => $current->format('Y-m-d'),
                'count' => $count
            ];
            $current->addDay();
        }

        return $data;
    }

    /**
     * Données pour les graphiques services
     */
    private function getServiceChartData($startDate, $endDate)
    {
        $data = [];
        $current = $startDate->copy();

        while ($current->lte($endDate)) {
            $count = Service::whereDate('created_at', $current->toDateString())->count();
            $data[] = [
                'date' => $current->format('Y-m-d'),
                'count' => $count
            ];
            $current->addDay();
        }

        return $data;
    }

    /**
     * Données pour les graphiques trajets
     */
    private function getRideChartData($startDate, $endDate)
    {
        $data = [];
        $current = $startDate->copy();

        while ($current->lte($endDate)) {
            $count = Ride::whereDate('created_at', $current->toDateString())->count();
            $data[] = [
                'date' => $current->format('Y-m-d'),
                'count' => $count
            ];
            $current->addDay();
        }

        return $data;
    }

    /**
     * Données pour les graphiques messages
     */
    private function getMessageChartData($startDate, $endDate)
    {
        $data = [];
        $current = $startDate->copy();

        while ($current->lte($endDate)) {
            $count = Message::whereDate('created_at', $current->toDateString())->count();
            $data[] = [
                'date' => $current->format('Y-m-d'),
                'count' => $count
            ];
            $current->addDay();
        }

        return $data;
    }
}
