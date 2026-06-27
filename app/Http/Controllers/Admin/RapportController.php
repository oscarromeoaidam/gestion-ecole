<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use App\Models\Eleve;
use App\Services\NoteService;
use Illuminate\Http\Request;

class RapportController extends Controller
{
    protected NoteService $noteService;

    public function __construct(NoteService $noteService)
    {
        $this->noteService = $noteService;
    }

    /**
     * Rapports et moyennes par classe.
     */
    public function index(Request $request)
    {
        $classes = Classe::all();
        $selectedClasseId = $request->input('classe_id', $classes->first()?->id);
        $selectedTrimestre = $request->input('trimestre', 1);

        $eleves = [];
        $moyenneDeClasse = 0.0;

        if ($selectedClasseId) {
            $elevesDeLaClasse = Eleve::where('classe_id', $selectedClasseId)->get();
            $sommeMoyennes = 0;
            $nombreEleves = 0;

            foreach ($elevesDeLaClasse as $eleve) {
                $moyenne = $this->noteService->calculerMoyenne($eleve, $selectedTrimestre);
                $rang = $this->noteService->getRangDansClasse($eleve, $selectedTrimestre);
                $mention = $this->noteService->getMentionByMoyenne($moyenne);

                $eleves[] = [
                    'eleve' => $eleve,
                    'moyenne' => $moyenne,
                    'rang' => $rang,
                    'mention' => $mention
                ];

                $sommeMoyennes += $moyenne;
                $nombreEleves++;
            }

            // Trier les élèves par rang
            usort($eleves, function($a, $b) {
                return $a['rang'] <=> $b['rang'];
            });

            $moyenneDeClasse = $nombreEleves > 0 ? round($sommeMoyennes / $nombreEleves, 2) : 0.0;
        }

        return view('admin.rapports.index', compact(
            'classes',
            'selectedClasseId',
            'selectedTrimestre',
            'eleves',
            'moyenneDeClasse'
        ));
    }
}
