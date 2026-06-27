<?php

namespace App\Http\Controllers\Eleve;

use App\Http\Controllers\Controller;
use App\Models\Eleve;
use App\Services\BulletinService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BulletinController extends Controller
{
    protected BulletinService $bulletinService;

    public function __construct(BulletinService $bulletinService)
    {
        $this->bulletinService = $bulletinService;
    }

    /**
     * Voir l'aperçu du bulletin trimestriel.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $eleve = $user->role === 'eleve' ? $user->eleve : $user->enfants()->first();

        if (!$eleve) {
            abort(403, "Profil élève non trouvé.");
        }

        $trimestre = $request->input('trimestre', 1);

        return view('eleve.bulletin', compact('eleve', 'trimestre'));
    }

    /**
     * Télécharger le bulletin au format PDF.
     */
    public function telecharger(Request $request)
    {
        $user = Auth::user();
        $eleve = $user->role === 'eleve' ? $user->eleve : $user->enfants()->first();

        if (!$eleve) {
            abort(403, "Profil élève non trouvé.");
        }

        $trimestre = $request->input('trimestre', 1);

        $pdf = $this->bulletinService->genererPDF($eleve, $trimestre);

        return $pdf->download('bulletin_trimestre_' . $trimestre . '_' . $eleve->matricule . '.pdf');
    }
}
