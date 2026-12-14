<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Letter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LetterController extends Controller
{
    /** Pemantauan kotak surat. Identitas pengirim sengaja tidak ditampilkan (anonim). */
    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), ['pending', 'dijawab'], true) ? $request->query('status') : null;

        return view('admin.letters', [
            'letters' => Letter::with('answeredBy')->when($status, fn ($q) => $q->where('status', $status))->orderByDesc('id')->paginate(15)->withQueryString(),
            'status' => $status,
        ]);
    }
}
