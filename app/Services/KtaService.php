<?php

namespace App\Services;

use App\Models\Member;
use App\Models\SiteSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class KtaService
{
    /**
     * Generate KTA Digital persis format KTA resmi GPA SMK CB Pare
     */
    public static function generatePdf(Member $member)
    {
        $settings = SiteSetting::current();

        // 1. Logo Left (SMK)
        $logoSmkPath = $settings->kta_logo_left_path && file_exists(storage_path('app/public/'.$settings->kta_logo_left_path))
            ? storage_path('app/public/'.$settings->kta_logo_left_path)
            : public_path('assets/logo-smkcb.png');
        $logoSmkBase64 = file_exists($logoSmkPath)
            ? 'data:' . mime_content_type($logoSmkPath) . ';base64,' . base64_encode(file_get_contents($logoSmkPath))
            : null;

        // 2. Logo Right (GPA)
        $logoGpaPath = $settings->kta_logo_right_path && file_exists(storage_path('app/public/'.$settings->kta_logo_right_path))
            ? storage_path('app/public/'.$settings->kta_logo_right_path)
            : (file_exists(public_path('assets/logo-gpa.png')) ? public_path('assets/logo-gpa.png') : public_path('assets/logo-gpa.jpg'));
        $logoGpaBase64 = file_exists($logoGpaPath)
            ? 'data:' . mime_content_type($logoGpaPath) . ';base64,' . base64_encode(file_get_contents($logoGpaPath))
            : null;

        // 3. Watermark
        $watermarkPath = $settings->kta_watermark_path && file_exists(storage_path('app/public/'.$settings->kta_watermark_path))
            ? storage_path('app/public/'.$settings->kta_watermark_path)
            : $logoGpaPath;
        $watermarkBase64 = file_exists($watermarkPath)
            ? 'data:' . mime_content_type($watermarkPath) . ';base64,' . base64_encode(file_get_contents($watermarkPath))
            : null;

        // 4. Signature
        $ttdPath = $settings->kta_signature_path && file_exists(storage_path('app/public/'.$settings->kta_signature_path))
            ? storage_path('app/public/'.$settings->kta_signature_path)
            : public_path('assets/ttd-pembina.png');
        $ttdBase64 = file_exists($ttdPath)
            ? 'data:' . mime_content_type($ttdPath) . ';base64,' . base64_encode(file_get_contents($ttdPath))
            : null;

        // 5. Member Photo
        $photoBase64 = null;
        if ($member->foto && file_exists(storage_path('app/public/' . $member->foto))) {
            $photoPath = storage_path('app/public/' . $member->foto);
            $mime = mime_content_type($photoPath);
            $photoBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($photoPath));
        }

        // 6. Canva Background (full card design from Canva)
        $canvaBgBase64 = null;
        if ($settings->isCanvaMode() && $settings->kta_background_path && file_exists(storage_path('app/public/'.$settings->kta_background_path))) {
            $bgPath = storage_path('app/public/'.$settings->kta_background_path);
            $canvaBgBase64 = 'data:' . mime_content_type($bgPath) . ';base64,' . base64_encode(file_get_contents($bgPath));
        }

        $html = view('kta.template', [
            'member' => $member,
            'settings' => $settings,
            'logoGpaBase64' => $logoGpaBase64,
            'logoSmkBase64' => $logoSmkBase64,
            'watermarkBase64' => $watermarkBase64,
            'ttdBase64' => $ttdBase64,
            'photoBase64' => $photoBase64,
            'canvaBgBase64' => $canvaBgBase64,
        ])->render();

        $pdf = Pdf::loadHTML($html);
        // Ukuran kartu ID standar CR80: 85.6mm x 53.98mm → dalam points (1mm = 2.8346pt)
        // 85.6mm = 242.64pt, 53.98mm = 152.99pt
        $pdf->setPaper([0, 0, 242.64, 152.99], 'landscape');

        return $pdf;
    }
}
