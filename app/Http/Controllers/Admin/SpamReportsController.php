<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpamReport;
use Illuminate\Support\Facades\View;

class SpamReportsController extends Controller
{
    public function index()
    {
        $spamReportsTmp = SpamReport::selectRaw('image_id, MAX(id) AS last_id')
            ->groupBy('image_id')
            ->orderBy('last_id', 'desc')
            ->paginate(12);
        $spamReports = [];
        foreach ($spamReportsTmp as $report) {
            $spamReports[$report->image_id] = SpamReport::where('image_id', $report->image_id)
                ->get();
        }
        return View::make('admin.spam_reports.index', [
            'spamReports' => $spamReports,
            'paginationLinks' => $spamReportsTmp->links(),
        ]);
    }
}
