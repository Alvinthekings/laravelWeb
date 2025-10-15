<?php

namespace App\Http\Controllers\Negosyo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Certificate;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        // Fetch the latest 10 certificates
        $certs = Certificate::latest()->take(10)->get();
        return view('negosyo.certificate', compact('certs'));
    }

    public function designer(Request $request)
    {
        $certs = Certificate::latest()->take(10)->get();
        // Get signup_id from session, request, or other logic
        $signup_id = $request->input('signup_id') ?? session('signup_id');
        $signup = null;
        if ($signup_id) {
            $signup = \App\Models\Signup::find($signup_id);
        }
        return view('negosyo.certificate_designer', compact('certs', 'signup'));
    }

    // Helper to store base64 images (logos, signatures) to the public storage
    private function storeDataUrl(?string $dataUrl, string $prefix = 'img'): array
    {
        if (!$dataUrl || !preg_match('#^data:image/(png|jpe?g|gif);base64,#i', $dataUrl, $m)) {
            return [null, null]; // [absPathForPdf, urlForDb]
        }
        $ext = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
        $bin = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $dataUrl));
        if ($bin === false) return [null, null];

        $dir  = 'certificates/assets';
        $name = $prefix.'-'.date('Ymd_His').'-'.Str::random(8).'.'.$ext;
        $path = $dir.'/'.$name; // relative to public disk

        Storage::disk('public')->put($path, $bin);

        // Absolute path for DomPDF <img src="..."> and a URL/path string for DB/UI
        $abs = public_path('storage/'.$path);     // e.g., /var/www/.../public/storage/certificates/assets/....
        $url = 'storage/'.$path;                  // keep short in DB
        return [$abs, $url];
    }

    // Save the certificate as PDF and store it in the database
    public function store(Request $request)
    {
        $data = $request->validate([
            'presented'   => 'nullable|string|max:200',
            'color'       => 'nullable|string|max:20',
            'gold'        => 'nullable|string|max:20',
            'border'      => 'nullable|in:double,solid,dashed',
            'logo_left'   => 'nullable|string',
            'logo_right'  => 'nullable|string',
            'signatories' => 'nullable|string',
            'signup_id'   => 'required|integer', // Always required
        ]);

        // Default values for certificate properties
        $data = array_replace([
            'presented'   => 'This certificate is awarded to',
            'color'       => '#000000',
            'gold'        => '#d4af37',
            'border'      => 'double',
            'logo_left'   => null,
            'logo_right'  => null,
            'signatories' => '[]',
        ], $data);

        // Save logos to disk (if base64 images are provided)
        [$logoLeftAbs,  $logoLeftUrl]  = $this->storeDataUrl($data['logo_left']  ?? null, 'logoL');
        [$logoRightAbs, $logoRightUrl] = $this->storeDataUrl($data['logo_right'] ?? null, 'logoR');

        // If only one logo was provided, use it as both left and center
        $logoCenterAbs = null;
        if (!$logoLeftAbs && !$logoRightAbs && !empty($data['logo_left'])) {
            [$logoCenterAbs, $logoLeftUrl] = $this->storeDataUrl($data['logo_left'], 'logoC');
        }

        // Save signatories' images to disk (if provided)
        $signatoriesRaw = json_decode($data['signatories'] ?? '[]', true) ?: [];
        $signatories = [];
        foreach (array_slice($signatoriesRaw, 0, 8) as $idx => $s) {
            $imgData = $s['img'] ?? null;
            [$sigAbs, $sigUrl] = $this->storeDataUrl($imgData, 'sig'.($idx+1));
            $signatories[] = [
                'img'   => $sigAbs,                 // absolute path for PDF rendering
                'img_url' => $sigUrl,               // keep a URL copy for UI preview
                'name'  => trim($s['name']  ?? ''),
                'title' => trim($s['title'] ?? ''),
            ];
        }

        // View data for PDF generation (use absolute paths for images)
        $viewData = [
            'title_main'   => 'CERTIFICATE',
            'title_sub'    => 'OF PARTICIPATION',
            'presented'    => $data['presented'],
            'color'        => $data['color'],
            'gold'         => $data['gold'],
            'border'       => $data['border'],
            'logo_left'    => $logoLeftAbs,
            'logo_right'   => $logoRightAbs,
            'logo_center'  => $logoCenterAbs,
            'signatories'  => $signatories,
            'date_pretty'  => null,
        ];

        // Generate PDF with adjusted settings for scaling and fitting
        $pdf = Pdf::loadView('negosyo.certificate_print', $viewData)
          ->setPaper([0, 0, 842, 595], 'landscape')  // A4 landscape size
          ->setOptions([
              'isHtml5ParserEnabled' => true,
              'isPhpEnabled' => true,
              'defaultFont' => 'Arial',
              'dpi' => 96,                // Ensure proper resolution
              'zoom' => 1.0,              // Adjust zoom level to 100% (default)
              'margin-top' => 10,         // Set margins for top, bottom, left, right
              'margin-bottom' => 10,
              'margin-left' => 10,
              'margin-right' => 10
          ]);

        $bytes = $pdf->output();

        // Save the PDF to storage
        $fileName = 'certificate-'.now()->format('Ymd_His').'-'.Str::random(6).'.pdf';
        $path     = 'certificates/'.$fileName;
        Storage::disk('public')->put($path, $bytes);

        // Persist certificate data in the database
        $row = Certificate::create([
            'signup_id'        => $data['signup_id'],
            'title_main'       => 'CERTIFICATE',
            'title_sub'        => 'OF PARTICIPATION',
            'presented'        => $data['presented'],
            'issue_date'       => null,
            'color'            => $data['color'],
            'gold'             => $data['gold'],
            'border'           => $data['border'],
            'font'             => 'f-georgia',
            'logo_left'        => $logoLeftUrl,
            'logo_right'       => $logoRightUrl,
            'signatories_json' => json_encode(array_map(function ($s) {
                return [
                    'img'   => $s['img_url'] ?? null, 
                    'name'  => $s['name'] ?? '',
                    'title' => $s['title'] ?? '',
                ];
            }, $signatories)),
            'pdf_path'         => $path, 
        ]);

        return response()->json([
            'ok'      => true,
            'id'      => $row->certificate_id,
            'pdf_url' => asset('storage/'.$path),
            'created' => optional($row->created_at)->toDateTimeString(),
        ]);
    }
}
