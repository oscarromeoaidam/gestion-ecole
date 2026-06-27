<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bulletin Trimestriel - {{ $eleve->user->name }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #334155;
            margin: 0;
            padding: 0;
            font-size: 13px;
            line-height: 1.5;
        }
        .header-table {
            width: 100%;
            border-bottom: 3px solid #4f46e5;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo-placeholder {
            font-size: 26px;
            font-weight: bold;
            color: #1e1b4b;
        }
        .logo-subtitle {
            font-size: 11px;
            color: #64748b;
            margin-top: 5px;
        }
        .school-title {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            color: #4f46e5;
        }
        .school-info {
            text-align: right;
            font-size: 11px;
            color: #64748b;
        }
        .bulletin-title {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 30px;
            border-collapse: collapse;
        }
        .info-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 15px;
            border-radius: 8px;
        }
        .info-card-title {
            font-size: 11px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .info-card-text {
            font-size: 13px;
            font-weight: bold;
            color: #1e293b;
            margin-bottom: 4px;
        }
        .grades-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .grades-table th {
            background-color: #0f172a;
            color: #ffffff;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: bold;
            padding: 12px 10px;
            text-align: left;
            border: 1px solid #1e293b;
        }
        .grades-table td {
            padding: 12px 10px;
            border: 1px solid #e2e8f0;
            font-size: 12px;
        }
        .grades-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .average-badge {
            font-weight: bold;
            color: #4f46e5;
        }
        .summary-section {
            width: 100%;
            margin-bottom: 40px;
        }
        .summary-card {
            background-color: #f1f5f9;
            border: 1.5px dashed #cbd5e1;
            padding: 18px;
            border-radius: 8px;
            text-align: center;
        }
        .summary-metric {
            font-size: 11px;
            font-weight: bold;
            color: #475569;
            text-transform: uppercase;
        }
        .summary-value {
            font-size: 26px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 5px;
        }
        .attendance-text {
            font-size: 12px;
            color: #475569;
            margin-top: 15px;
            font-style: italic;
        }
        .footer-signatures {
            width: 100%;
            margin-top: 60px;
        }
        .signature-box {
            width: 45%;
            height: 120px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 15px;
            font-size: 11px;
        }
        .signature-title {
            font-weight: bold;
            color: #475569;
            text-transform: uppercase;
            margin-bottom: 40px;
            text-align: center;
        }
        .signature-line {
            border-top: 1px solid #94a3b8;
            margin-top: 50px;
            text-align: center;
            color: #94a3b8;
            font-size: 10px;
        }
    </style>
</head>
<body>

    <!-- Header / Logo -->
    <table class="header-table">
        <tr>
            <td style="width: 50%;">
                <div class="logo-placeholder">🏫 ÉCOLE ÉCO-MANAGE</div>
                <div class="logo-subtitle">Établissement Privé d'Enseignement Secondaire</div>
            </td>
            <td style="width: 50%;">
                <div class="school-title">BULLETIN SCOLAIRE</div>
                <div class="school-info">Année Scolaire : {{ $anneeScolaire }}</div>
                <div class="school-info">Trimestre : {{ $trimestre }}</div>
            </td>
        </tr>
    </table>

    <!-- Bulletin Title -->
    <div class="bulletin-title">Relevé de Notes Trimestriel</div>

    <!-- Student & Class info -->
    <table class="info-table">
        <tr>
            <td style="width: 48%; padding-right: 2%;">
                <div class="info-card">
                    <div class="info-card-title">Élève</div>
                    <div class="info-card-text">{{ $eleve->user->name }}</div>
                    <div class="info-card-text" style="font-weight: normal; color: #64748b;">Matricule : {{ $eleve->matricule }}</div>
                    <div class="info-card-text" style="font-weight: normal; color: #64748b;">Sexe : {{ $eleve->sexe == 'M' ? 'Masculin' : 'Féminin' }}</div>
                </div>
            </td>
            <td style="width: 48%; padding-left: 2%;">
                <div class="info-card">
                    <div class="info-card-title">Classe & Niveau</div>
                    <div class="info-card-text">Classe : {{ $classe->nom }}</div>
                    <div class="info-card-text" style="font-weight: normal; color: #64748b;">Niveau d'étude : {{ $classe->niveau }}</div>
                    <div class="info-card-text" style="font-weight: normal; color: #64748b;">Date d'édition : {{ $dateGeneration }}</div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Grades Table -->
    <table class="grades-table">
        <thead>
            <tr>
                <th style="width: 30%;">Matière</th>
                <th style="width: 10%;">Coeff.</th>
                <th style="width: 15%;">Moyenne Élève</th>
                <th style="width: 15%;">Moyenne Classe</th>
                <th style="width: 30%;">Appréciation / Commentaire</th>
            </tr>
        </thead>
        <tbody>
            @foreach($detailsMatieres as $row)
                <tr>
                    <td style="font-weight: bold; color: #0f172a;">{{ $row['matiere'] }}</td>
                    <td style="text-align: center; font-weight: bold;">{{ $row['coefficient'] }}</td>
                    <td style="text-align: center; font-weight: bold;" class="average-badge">
                        {{ $row['moyenne_eleve'] !== null ? number_format($row['moyenne_eleve'], 2) . '/20' : '—' }}
                    </td>
                    <td style="text-align: center; color: #64748b;">
                        {{ $row['moyenne_classe'] !== null ? number_format($row['moyenne_classe'], 2) . '/20' : '—' }}
                    </td>
                    <td style="font-style: italic; color: #475569;">{{ $row['appreciation'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- General Summary Metrics -->
    <table class="summary-section">
        <tr>
            <td style="width: 31%; padding-right: 2%;">
                <div class="summary-card">
                    <div class="summary-metric">Moyenne Générale</div>
                    <div class="summary-value" style="color: #4f46e5;">{{ number_format($moyenneGenerale, 2) }}/20</div>
                </div>
            </td>
            <td style="width: 31%; padding-left: 1%; padding-right: 1%;">
                <div class="summary-card">
                    <div class="summary-metric">Rang Trimestriel</div>
                    <div class="summary-value">{{ $rang }}{{ $rang == 1 ? 'er' : 'ème' }}</div>
                </div>
            </td>
            <td style="width: 31%; padding-left: 2%;">
                <div class="summary-card">
                    <div class="summary-metric">Mention Globale</div>
                    <div class="summary-value" style="font-size: 18px; padding-top: 6px;">{{ $mention }}</div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Absences & Attendance Summary -->
    <div style="background-color: #fffbeb; border: 1px solid #fef3c7; padding: 12px 18px; border-radius: 8px; font-size: 12px; color: #b45309; text-align: center;">
        ⚠️ Assiduité : {{ $absencesNonJustifiees }} Heure(s) d'absence non justifiée(s) • {{ $absencesJustifiees }} Heure(s) d'absence justifiée(s)
    </div>

    <!-- Signatures -->
    <table class="footer-signatures">
        <tr>
            <td style="width: 45%;">
                <div class="signature-box" style="float: left;">
                    <div class="signature-title">Signature des Parents</div>
                    <div class="signature-line">Réservé aux parents d'élèves</div>
                </div>
            </td>
            <td style="width: 10%;"></td>
            <td style="width: 45%;">
                <div class="signature-box" style="float: right;">
                    <div class="signature-title">Le Directeur d'Établissement</div>
                    <div class="signature-line">Cachet officiel de l'école</div>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
