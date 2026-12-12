<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function show(Request $request, Certificate $certificate): View
    {
        abort_unless(
            $certificate->user_id === $request->user()->id || $request->user()->isAdmin(),
            403
        );

        $certificate->load(['user', 'course.teacher']);

        return view('certificates.show', compact('certificate'));
    }

    public function download(Request $request, Certificate $certificate): Response
    {
        abort_unless(
            $certificate->user_id === $request->user()->id || $request->user()->isAdmin(),
            403
        );

        $certificate->load(['user', 'course.teacher']);

        $pdf = Pdf::loadView('certificates.pdf', compact('certificate'))
            ->setPaper('a4', 'landscape');

        return $pdf->download("AlterEgo-Certificate-{$certificate->certificate_code}.pdf");
    }
}
