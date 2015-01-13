<?php

namespace Admin;
use BaseController;
use View;
use SpamReport;

class SpamReportsController extends BaseController {

    public function index()
    {
        $spamReportsTmp = SpamReport::groupBy('image_id')
            ->orderBy('id', 'desc')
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