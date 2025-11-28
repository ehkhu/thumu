<?php

namespace App\Filament\Widgets;

use App\Models\Ethnic;
use App\Models\Registration;
use App\Models\Village;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

class RegistrationStatsWidget extends StatsOverviewWidget
{
    // Cache duration in seconds (5 minutes)
    protected int $cacheDuration = 300;
    
    protected function getStats(): array
    {
        return [
            $this->getTotalRegistrationsStat(),
            $this->getRecentRegistrationsStat(),
            $this->getRegistrationsByVillageStat(),
            $this->getRegistrationsByEthnicStat(),
        ];
    }
    
    protected function getTotalRegistrationsStat(): Stat
    {
        $count = Cache::remember('widget.registrations.total', $this->cacheDuration, function () {
            return Registration::count();
        });
        
        return Stat::make('Total Registrations', $count)
            ->description('All registered individuals')
            ->descriptionIcon('heroicon-o-users')
            ->color('success');
    }
    
    protected function getRecentRegistrationsStat(): Stat
    {
        $count = Cache::remember('widget.registrations.recent', $this->cacheDuration, function () {
            return Registration::where('created_at', '>=', now()->subDays(30))->count();
        });
        
        return Stat::make('Recent Registrations (30 days)', $count)
            ->description('New registrations in last 30 days')
            ->descriptionIcon('heroicon-o-clock')
            ->color('info');
    }
    
    protected function getRegistrationsByVillageStat(): Stat
    {
        $data = Cache::remember('widget.registrations.by_village', $this->cacheDuration, function () {
            return Registration::select('village_id')
                ->selectRaw('count(*) as count')
                ->with('village')
                ->groupBy('village_id')
                ->orderByDesc('count')
                ->limit(5)
                ->get();
        });
        
        $topVillages = $data->map(function ($item) {
            return ($item->village->name ?? 'Unknown') . ': ' . $item->count;
        })->join(', ');
        
        $totalByVillage = $data->sum('count');
        
        return Stat::make('By Village (Top 5)', $totalByVillage)
            ->description($topVillages ?: 'No data')
            ->descriptionIcon('heroicon-o-home')
            ->color('warning');
    }
    
    protected function getRegistrationsByEthnicStat(): Stat
    {
        $data = Cache::remember('widget.registrations.by_ethnic', $this->cacheDuration, function () {
            return Registration::whereNotNull('ethnic_id')
                ->select('ethnic_id')
                ->selectRaw('count(*) as count')
                ->with('ethnic')
                ->groupBy('ethnic_id')
                ->orderByDesc('count')
                ->limit(5)
                ->get();
        });
        
        $topEthnics = $data->map(function ($item) {
            return ($item->ethnic->name ?? 'Unknown') . ': ' . $item->count;
        })->join(', ');
        
        $totalByEthnic = $data->sum('count');
        
        return Stat::make('By Ethnic (Top 5)', $totalByEthnic)
            ->description($topEthnics ?: 'No data')
            ->descriptionIcon('heroicon-o-user-group')
            ->color('primary');
    }
}
