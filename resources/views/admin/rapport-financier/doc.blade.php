<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="ProgId" content="Word.Document">
    <meta name="Generator" content="Microsoft Word">
    <title>Rapport financier MUDEP</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11pt; }
        h1 { font-size: 16pt; }
        .period { color: #666; margin-bottom: 16pt; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20pt; }
        th, td { border: 1px solid #333; padding: 6pt 8pt; text-align: left; }
        th { background: #eee; }
        .text-right { text-align: right; }
        .total { font-weight: bold; }
        .solde { margin-top: 12pt; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Rapport financier MUDEP</h1>
    <p class="period">Période du {{ $from->format('d/m/Y') }} au {{ $to->format('d/m/Y') }}</p>

    <h2>Cotisations (par famille)</h2>
    <table>
        <thead>
            <tr>
                <th>Famille</th>
                <th class="text-right">Montant (FCFA)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cotisationsParFamille as $row)
                <tr>
                    <td>{{ $row['libelle'] }}</td>
                    <td class="text-right">{{ number_format($row['montant'], 0, ',', ' ') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total">
                <td>Total cotisations</td>
                <td class="text-right">{{ number_format($totalCotisations, 0, ',', ' ') }}</td>
            </tr>
        </tfoot>
    </table>

    <h2>Recettes (hors cotisations)</h2>
    <table>
        <thead>
            <tr>
                <th>Catégorie</th>
                <th class="text-right">Montant (FCFA)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recettesByCategory as $row)
                <tr>
                    <td>{{ $row['libelle'] }}</td>
                    <td class="text-right">{{ number_format($row['montant'], 0, ',', ' ') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total">
                <td>Total recettes</td>
                <td class="text-right">{{ number_format($totalRecettes, 0, ',', ' ') }}</td>
            </tr>
        </tfoot>
    </table>

    <h2>Dépenses</h2>
    <table>
        <thead>
            <tr>
                <th>Catégorie</th>
                <th class="text-right">Montant (FCFA)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($depensesByCategory as $row)
                <tr>
                    <td>{{ $row['libelle'] }}</td>
                    <td class="text-right">{{ number_format($row['montant'], 0, ',', ' ') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total">
                <td>Total dépenses</td>
                <td class="text-right">{{ number_format($totalDepenses, 0, ',', ' ') }}</td>
            </tr>
        </tfoot>
    </table>

    <p class="solde">Solde (cotisations + recettes − dépenses) : {{ number_format($solde, 0, ',', ' ') }} FCFA</p>
</body>
</html>
