<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\Eleve;
use App\Models\Professeur;
use App\Models\ProfesseurMatiere;
use App\Models\Note;
use App\Models\Absence;
use App\Models\EmploiDuTemps;
use App\Models\Annonce;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with demo data.
     */
    public function run(): void
    {
        // -------------------------------------------------------------
        // 1. ADMIN USER
        // -------------------------------------------------------------
        $admin = User::create([
            'name' => 'Directeur Principal',
            'email' => 'admin@ecole.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+33 6 11 22 33 44',
            'adresse' => '1 Rue du Lycée, Paris'
        ]);

        // -------------------------------------------------------------
        // 2. PROFESSEURS
        // -------------------------------------------------------------
        $profsData = [
            ['name' => 'Prof. Jean Dupont', 'email' => 'prof1@ecole.com', 'specialite' => 'Mathématiques / Sciences'],
            ['name' => 'Prof. Sophie Martin', 'email' => 'prof2@ecole.com', 'specialite' => 'Français / Histoire-Géo'],
            ['name' => 'Prof. Alice Bernard', 'email' => 'prof3@ecole.com', 'specialite' => 'Anglais / Langues'],
        ];

        $profModels = [];
        foreach ($profsData as $index => $pData) {
            $user = User::create([
                'name' => $pData['name'],
                'email' => $pData['email'],
                'password' => Hash::make('password'),
                'role' => 'professeur',
                'phone' => '+33 6 88 77 66 ' . str_pad($index, 2, '0', STR_PAD_LEFT),
                'adresse' => 'Avenue des Enseignants, Paris'
            ]);

            $profModels[] = Professeur::create([
                'user_id' => $user->id,
                'specialite' => $pData['specialite'],
                'date_embauche' => now()->subYears(3)->format('Y-m-d')
            ]);
        }

        // -------------------------------------------------------------
        // 3. CLASSES
        // -------------------------------------------------------------
        $classeA = Classe::create([
            'nom' => '3ème A',
            'niveau' => '3ème',
            'annee_scolaire' => '2025-2026'
        ]);

        $classeB = Classe::create([
            'nom' => '3ème B',
            'niveau' => '3ème',
            'annee_scolaire' => '2025-2026'
        ]);

        // -------------------------------------------------------------
        // 4. MATIERES
        // -------------------------------------------------------------
        $matMaths = Matiere::create(['nom' => 'Mathématiques', 'coefficient' => 4, 'description' => 'Algèbre, géométrie et raisonnement logique']);
        $matFrancais = Matiere::create(['nom' => 'Français', 'coefficient' => 4, 'description' => 'Littérature, orthographe et grammaire']);
        $matPhysique = Matiere::create(['nom' => 'Physique-Chimie', 'coefficient' => 3, 'description' => 'Mécanique, électricité et réactions chimiques']);
        $matHistoire = Matiere::create(['nom' => 'Histoire-Géographie', 'coefficient' => 2, 'description' => 'Histoire contemporaine et cartographie']);
        $matAnglais = Matiere::create(['nom' => 'Anglais', 'coefficient' => 2, 'description' => 'Compréhension écrite et expression orale']);

        $matieres = [$matMaths, $matFrancais, $matPhysique, $matHistoire, $matAnglais];

        // -------------------------------------------------------------
        // 5. ENSEIGNEMENT ASSIGNATION (PIVOTS)
        // -------------------------------------------------------------
        // Prof 1 enseigne Maths (coeff 4) & Physique (coeff 3) à 3ème A et 3ème B
        ProfesseurMatiere::create(['professeur_id' => $profModels[0]->id, 'matiere_id' => $matMaths->id, 'classe_id' => $classeA->id]);
        ProfesseurMatiere::create(['professeur_id' => $profModels[0]->id, 'matiere_id' => $matPhysique->id, 'classe_id' => $classeA->id]);
        ProfesseurMatiere::create(['professeur_id' => $profModels[0]->id, 'matiere_id' => $matMaths->id, 'classe_id' => $classeB->id]);

        // Prof 2 enseigne Français & Histoire-Géo
        ProfesseurMatiere::create(['professeur_id' => $profModels[1]->id, 'matiere_id' => $matFrancais->id, 'classe_id' => $classeA->id]);
        ProfesseurMatiere::create(['professeur_id' => $profModels[1]->id, 'matiere_id' => $matHistoire->id, 'classe_id' => $classeA->id]);
        ProfesseurMatiere::create(['professeur_id' => $profModels[1]->id, 'matiere_id' => $matFrancais->id, 'classe_id' => $classeB->id]);

        // Prof 3 enseigne Anglais
        ProfesseurMatiere::create(['professeur_id' => $profModels[2]->id, 'matiere_id' => $matAnglais->id, 'classe_id' => $classeA->id]);
        ProfesseurMatiere::create(['professeur_id' => $profModels[2]->id, 'matiere_id' => $matAnglais->id, 'classe_id' => $classeB->id]);

        // -------------------------------------------------------------
        // 6. PARENTS
        // -------------------------------------------------------------
        $parentModels = [];
        for ($i = 1; $i <= 5; $i++) {
            $parentModels[] = User::create([
                'name' => 'Parent Enfant ' . $i,
                'email' => 'parent' . $i . '@ecole.com',
                'password' => Hash::make('password'),
                'role' => 'parent',
                'phone' => '+33 6 00 00 00 0' . $i,
                'adresse' => $i . ' Place de la Famille, Paris'
            ]);
        }

        // -------------------------------------------------------------
        // 7. ÉLÈVES (10 élèves répartis dans les 2 classes)
        // -------------------------------------------------------------
        $elevesNames = [
            'Lucas Petit', 'Emma Durand', 'Louis Lefebvre', 'Chloé Moreau', 'Hugo Laurent',
            'Léa Roux', 'Nathan Girard', 'Manon Michel', 'Enzo Garcia', 'Jade David'
        ];

        $eleveModels = [];
        foreach ($elevesNames as $index => $name) {
            $user = User::create([
                'name' => $name,
                'email' => 'eleve' . ($index + 1) . '@ecole.com',
                'password' => Hash::make('password'),
                'role' => 'eleve',
                'phone' => '+33 6 44 44 44 ' . str_pad($index, 2, '0', STR_PAD_LEFT),
                'adresse' => 'Rue des Écoliers, Paris'
            ]);

            // Répartir alternativement entre 3ème A (id 1) et 3ème B (id 2)
            $classeSelected = ($index % 2 === 0) ? $classeA : $classeB;
            // Attribuer un tuteur (1 parent pour 2 élèves)
            $parentSelected = $parentModels[$index % 5];

            $eleveModels[] = Eleve::create([
                'user_id' => $user->id,
                'classe_id' => $classeSelected->id,
                'matricule' => 'ELV2026-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
                'date_naissance' => now()->subYears(14)->subDays($index * 20)->format('Y-m-d'),
                'sexe' => ($index % 3 === 0) ? 'F' : 'M',
                'parent_id' => $parentSelected->id
            ]);
        }

        // -------------------------------------------------------------
        // 8. NOTES DE DÉMO (Trimestre 1)
        // -------------------------------------------------------------
        // Générons des notes réalistes pour tous les élèves dans chaque matière
        foreach ($eleveModels as $eleve) {
            foreach ($matieres as $matiere) {
                // Trouver le prof enseignant cette matière dans cette classe (par défaut Prof 1 ou Prof 2 ou Prof 3)
                $profMatiere = ProfesseurMatiere::where('matiere_id', $matiere->id)
                    ->where('classe_id', $eleve->classe_id)
                    ->first();

                $profId = $profMatiere ? $profMatiere->professeur_id : $profModels[0]->id;

                // Devoir (Coeff 1)
                $noteValeur1 = mt_rand(1000, 2000) / 100; // Note aléatoire entre 10 et 20
                Note::create([
                    'eleve_id' => $eleve->id,
                    'matiere_id' => $matiere->id,
                    'professeur_id' => $profId,
                    'valeur' => $noteValeur1,
                    'type' => 'devoir',
                    'trimestre' => '1',
                    'commentaire' => 'Bon travail d\'ensemble.',
                    'date_evaluation' => now()->subDays(30)->format('Y-m-d')
                ]);

                // Examen (Coeff 2)
                $noteValeur2 = mt_rand(800, 1900) / 100; // Note aléatoire entre 8 et 19
                Note::create([
                    'eleve_id' => $eleve->id,
                    'matiere_id' => $matiere->id,
                    'professeur_id' => $profId,
                    'valeur' => $noteValeur2,
                    'type' => 'examen',
                    'trimestre' => '1',
                    'commentaire' => 'Résultats réguliers et encourageants.',
                    'date_evaluation' => now()->subDays(15)->format('Y-m-d')
                ]);
            }
        }

        // -------------------------------------------------------------
        // 9. ABSENCES DE DÉMO
        // -------------------------------------------------------------
        // Signalons quelques absences pour les élèves Lucas (id 1) et Emma (id 2)
        Absence::create([
            'eleve_id' => $eleveModels[0]->id,
            'professeur_id' => $profModels[0]->id,
            'date_absence' => now()->subDays(12)->format('Y-m-d'),
            'heure_debut' => '08:00',
            'heure_fin' => '10:00',
            'motif' => 'Rendez-vous médical dentaire',
            'justifiee' => true
        ]);

        Absence::create([
            'eleve_id' => $eleveModels[0]->id,
            'professeur_id' => $profModels[1]->id,
            'date_absence' => now()->subDays(5)->format('Y-m-d'),
            'heure_debut' => '14:00',
            'heure_fin' => '15:00',
            'motif' => 'Panne de réveil',
            'justifiee' => false
        ]);

        Absence::create([
            'eleve_id' => $eleveModels[1]->id,
            'professeur_id' => $profModels[0]->id,
            'date_absence' => now()->subDays(2)->format('Y-m-d'),
            'heure_debut' => '10:00',
            'heure_fin' => '12:00',
            'motif' => 'Grippe saisonnière',
            'justifiee' => true
        ]);

        // -------------------------------------------------------------
        // 10. ANNONCES DE DÉMO
        // -------------------------------------------------------------
        Annonce::create([
            'user_id' => $admin->id,
            'titre' => '🚨 Réunion Parents-Professeurs du 1er Trimestre',
            'contenu' => 'Nous vous convions à la traditionnelle réunion parents-professeurs afin de dresser le bilan de ce premier trimestre. La rencontre se déroulera le vendredi 12 juin à partir de 17h00 dans les salles de classe respectives.',
            'destinataire' => 'tous'
        ]);

        Annonce::create([
            'user_id' => $admin->id,
            'titre' => '📚 Ouverture des inscriptions aux cours de soutien scolaires',
            'contenu' => 'Les fiches d\'inscription pour les ateliers d\'aide aux devoirs et de soutien en mathématiques et français sont disponibles auprès du secrétariat. Les cours débuteront la semaine prochaine.',
            'destinataire' => 'eleves'
        ]);

        // -------------------------------------------------------------
        // 11. CRÉNEAUX D\'EMPLOI DU TEMPS DE DÉMO (Classe 3ème A)
        // -------------------------------------------------------------
        $joursSemaine = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi'];
        foreach ($joursSemaine as $jIndex => $jour) {
            // Lundi : Maths le matin, Français l'après-midi
            if ($jour === 'Lundi') {
                EmploiDuTemps::create(['classe_id' => $classeA->id, 'matiere_id' => $matMaths->id, 'professeur_id' => $profModels[0]->id, 'jour' => 'Lundi', 'heure_debut' => '08:00', 'heure_fin' => '10:00', 'salle' => 'Salle A1']);
                EmploiDuTemps::create(['classe_id' => $classeA->id, 'matiere_id' => $matFrancais->id, 'professeur_id' => $profModels[1]->id, 'jour' => 'Lundi', 'heure_debut' => '10:00', 'heure_fin' => '12:00', 'salle' => 'Salle A1']);
            }
            // Mardi : Physique le matin, Anglais l'après-midi
            if ($jour === 'Mardi') {
                EmploiDuTemps::create(['classe_id' => $classeA->id, 'matiere_id' => $matPhysique->id, 'professeur_id' => $profModels[0]->id, 'jour' => 'Mardi', 'heure_debut' => '08:00', 'heure_fin' => '10:00', 'salle' => 'Laboratoire']);
                EmploiDuTemps::create(['classe_id' => $classeA->id, 'matiere_id' => $matAnglais->id, 'professeur_id' => $profModels[2]->id, 'jour' => 'Mardi', 'heure_debut' => '14:00', 'heure_fin' => '16:00', 'salle' => 'Salle A2']);
            }
            // Mercredi : Histoire-Géo le matin
            if ($jour === 'Mercredi') {
                EmploiDuTemps::create(['classe_id' => $classeA->id, 'matiere_id' => $matHistoire->id, 'professeur_id' => $profModels[1]->id, 'jour' => 'Mercredi', 'heure_debut' => '09:00', 'heure_fin' => '11:00', 'salle' => 'Salle A1']);
            }
            // Jeudi : Maths et Français
            if ($jour === 'Jeudi') {
                EmploiDuTemps::create(['classe_id' => $classeA->id, 'matiere_id' => $matMaths->id, 'professeur_id' => $profModels[0]->id, 'jour' => 'Jeudi', 'heure_debut' => '10:00', 'heure_fin' => '12:00', 'salle' => 'Salle A1']);
                EmploiDuTemps::create(['classe_id' => $classeA->id, 'matiere_id' => $matFrancais->id, 'professeur_id' => $profModels[1]->id, 'jour' => 'Jeudi', 'heure_debut' => '14:00', 'heure_fin' => '16:00', 'salle' => 'Salle A1']);
            }
            // Vendredi : Physique et Anglais
            if ($jour === 'Vendredi') {
                EmploiDuTemps::create(['classe_id' => $classeA->id, 'matiere_id' => $matPhysique->id, 'professeur_id' => $profModels[0]->id, 'jour' => 'Vendredi', 'heure_debut' => '08:00', 'heure_fin' => '10:00', 'salle' => 'Laboratoire']);
                EmploiDuTemps::create(['classe_id' => $classeA->id, 'matiere_id' => $matAnglais->id, 'professeur_id' => $profModels[2]->id, 'jour' => 'Vendredi', 'heure_debut' => '10:00', 'heure_fin' => '12:00', 'salle' => 'Salle A2']);
            }
        }
    }
}
