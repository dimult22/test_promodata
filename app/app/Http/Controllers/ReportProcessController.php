<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ReportProcess;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportProcessController extends Controller
{
    public function index(): Response
    {
        $processes = ReportProcess::query()
            ->with('status')
            ->orderByDesc('start_datetime')
            ->get();

        return response()->view('processes.index', compact('processes'));
    }

    public function download(ReportProcess $reportProcess): BinaryFileResponse
    {
        abort_unless($reportProcess->isFinished(), 404);
        abort_unless(file_exists($reportProcess->file_save_path), 404);

        return response()->download($reportProcess->file_save_path);
    }
}
