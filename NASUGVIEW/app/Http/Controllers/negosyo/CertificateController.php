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
        $certs = Certificate::latest()->take(10)->get();
        return view('negosyo.certificate', compact('certs'));
    }

    public function designer(Request $request)
    {
        $certs = Certificate::latest()->take(10)->get();
        $signup_id = $request->input('signup_id') ?? session('signup_id');
        $signup = $signup_id ? \App\Models\Signup::find($signup_id) : null;
        return view('negosyo.certificate_designer', compact('certs', 'signup'));
    }

    // === Helper: store base64 image ===
    private function storeDataUrl(?string $dataUrl, string $prefix = 'img'): array
    {
        if (!$dataUrl || !preg_match('#^data:image/(png|jpe?g|gif);base64,#i', $dataUrl, $m)) {
            return [null, null];
        }
        $ext = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
        $bin = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $dataUrl));
        if ($bin === false) return [null, null];

        $dir  = 'certificates/assets';
        $name = $prefix.'-'.date('Ymd_His').'-'.Str::random(8).'.'.$ext;
        $path = $dir.'/'.$name;

        Storage::disk('public')->put($path, $bin);
        return [public_path('storage/'.$path), 'storage/'.$path];
    }

    // === Save certificate as PDF (unchanged core) ===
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
            'signup_id'   => 'nullable|integer',
        ]);
        // If signup_id is missing, use the latest signup
        if (empty($data['signup_id'])) {
            $latestSignup = \App\Models\Signup::latest('signup_id')->first();
            $data['signup_id'] = $latestSignup ? $latestSignup->signup_id : null;
        }
        if (empty($data['signup_id'])) {
            return response()->json([
                'ok' => false,
                'message' => 'No signup_id found. Please provide a signup_id.'
            ], 422);
        }

        $data = array_replace([
            'presented'   => 'This certificate is awarded to',
            'color'       => '#000000',
            'gold'        => '#d4af37',
            'border'      => 'double',
            'logo_left'   => null,
            'logo_right'  => null,
            'signatories' => '[]',
        ], $data);

        [$logoLeftAbs,  $logoLeftUrl]  = $this->storeDataUrl($data['logo_left']  ?? null, 'logoL');
        [$logoRightAbs, $logoRightUrl] = $this->storeDataUrl($data['logo_right'] ?? null, 'logoR');
        $logoCenterAbs = null;
        if (!$logoLeftAbs && !$logoRightAbs && !empty($data['logo_left'])) {
            [$logoCenterAbs, $logoLeftUrl] = $this->storeDataUrl($data['logo_left'], 'logoC');
        }

        $signatoriesRaw = json_decode($data['signatories'] ?? '[]', true) ?: [];
        $signatories = [];
        foreach (array_slice($signatoriesRaw, 0, 8) as $idx => $s) {
            [$sigAbs, $sigUrl] = $this->storeDataUrl($s['img'] ?? null, 'sig'.($idx+1));
            $signatories[] = ['img' => $sigAbs, 'img_url' => $sigUrl, 'name' => trim($s['name'] ?? ''), 'title' => trim($s['title'] ?? '')];
        }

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

        $pdf = Pdf::loadView('negosyo.certificate_print', $viewData)
          ->setPaper([0, 0, 842, 595], 'landscape')
          ->setOptions([
            'isHtml5ParserEnabled' => true,
            'isPhpEnabled' => true,
            'defaultFont' => 'Arial',
            'dpi' => 96,
            'zoom' => 1.0,
            'margin-top' => 10, 'margin-bottom' => 10, 'margin-left' => 10, 'margin-right' => 10,
          ]);

        $bytes = $pdf->output();
        $fileName = 'certificate-'.now()->format('Ymd_His').'-'.Str::random(6).'.pdf';
        $path     = 'certificates/'.$fileName;
        Storage::disk('public')->put($path, $bytes);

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
            'signatories_json' => json_encode(array_map(fn($s) => [
                'img' => $s['img_url'] ?? null, 'name' => $s['name'] ?? '', 'title' => $s['title'] ?? '',
            ], $signatories)),
            'pdf_path'         => $path,
        ]);

        return response()->json([
            'ok' => true,
            'id' => $row->certificate_id,
            'pdf_url' => asset('storage/'.$path),
            'created' => optional($row->created_at)->toDateTimeString(),
        ]);
    }

    // === DELETE + success flash (triggers green popup) ===
    public function destroy($certificate_id)
    {
        $cert = Certificate::findOrFail($certificate_id);

        if ($cert->pdf_path && Storage::disk('public')->exists($cert->pdf_path)) {
            Storage::disk('public')->delete($cert->pdf_path);
        }
        $imgPath = 'cert_previews/' . $cert->certificate_id . '.jpg';
        if (Storage::disk('public')->exists($imgPath)) {
            Storage::disk('public')->delete($imgPath);
        }

        $cert->delete();

        // NOTE: Text matches your mockup exactly (including spelling).
        return redirect()
            ->route('negosyo.certificate')
            ->with('success', 'Deleted Sucessfully!');
    }
}
