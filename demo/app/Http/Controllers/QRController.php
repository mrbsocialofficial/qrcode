<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QRController extends Controller
{
    public function index(Request $request)
    {
        $encrypt = Crypt::encryptString($request->input('data', ''));

        return redirect()->back()->with('encrypt', $encrypt);
    }

    public function image(Request $request)
    {
        $image = QrCode::format('png')->generate($request->query('code', ''));

        return response($image)->header('Content-Type', 'image/png');
    }

    public function fill(Request $request)
    {
        try {
            $decrypt = Crypt::decryptString($request->input('key', ''));
        } catch (\Throwable $exception) {
            return response()->json(['error' => 'Invalid QR payload'], 422);
        }

        return response()->json($decrypt);
    }
}
