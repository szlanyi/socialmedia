<?php

namespace App\Http\Controllers;

use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    public function download() {
        $pdf = Pdf::loadView('pdf/userData', ['user' => Auth::user(),'posts'=>Auth::user()->post]);
        return $pdf->stream();
    }


}
