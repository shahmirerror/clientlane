<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\ActivityReport;
use App\Models\Contact;
use App\Models\ContactReport;
use App\Models\Deal;
use App\Models\FinancialReport;
use App\Models\SalesReport;
use Carbon\CarbonInterface;
use Illuminate\Support\Str;

class ReportGenerationService
{
    public function generate(CarbonInterface $start, CarbonInterface $end): object
    {
        $period = [$start->copy()->startOfDay(), $end->copy()->endOfDay()];
        $wonTotal = Deal::query()
            ->where('stage', 'closed_won')
            ->whereBetween('created_at', $period)
            ->sum('amount');
        $pipelineTotal = Deal::query()
            ->whereNot('stage', 'closed_lost')
            ->whereBetween('created_at', $period)
            ->sum('amount');
        $contactCount = Contact::query()->whereBetween('created_at', $period)->count();
        $activityCount = Activity::query()->whereBetween('created_at', $period)->count();
        $title = $start->toDateString().' – '.$end->toDateString();

        return (object) [
            'sales' => SalesReport::query()->create([
                'title' => "Sales {$title}",
                'total_sales' => $wonTotal,
                'period_start' => $start,
                'period_end' => $end,
            ]),
            'financial' => FinancialReport::query()->create([
                'title' => "Pipeline {$title}",
                'total' => $pipelineTotal,
                'period_start' => $start,
                'period_end' => $end,
            ]),
            'contacts' => ContactReport::query()->create([
                'title' => "Contacts {$title}",
                'description' => $contactCount.' '.Str::plural('contact', $contactCount).' created.',
                'generated_at' => now(),
            ]),
            'activities' => ActivityReport::query()->create([
                'title' => "Activities {$title}",
                'description' => $activityCount.' '.Str::plural('activity', $activityCount).' recorded.',
                'generated_at' => now(),
            ]),
        ];
    }
}
