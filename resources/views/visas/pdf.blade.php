<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Visa N°{{ $visa->numero }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 14px; }
        .header { text-align: center; margin-bottom: 30px; }
        .section { margin-bottom: 20px; }
        .label { font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        td, th { border: 1px solid #333; padding: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Visa N°{{ $visa->numero }}</h2>
        <p>Délivré le {{ \Carbon\Carbon::parse($visa->date_emission)->format('d/m/Y') }}</p>
    </div>
    <div class="section">
        <span class="label">Événement :</span> {{ $visa->evenement->titre ?? '-' }}<br>
        <span class="label">Promoteur :</span> {{ $visa->promoteur->nom ?? '-' }}<br>
        <span class="label">Préfecture de police :</span> {{ $visa->prefecture->name ?? '-' }}<br>
        <span class="label">Date d'expiration :</span> {{ $visa->date_expiration ? \Carbon\Carbon::parse($visa->date_expiration)->format('d/m/Y') : '-' }}
    </div>
    <table>
        <tr>
            <th>APROCI</th>
            <th>Police</th>
        </tr>
        <tr>
            <td>{{ $visa->aproci->nom ?? '-' }}</td>
            <td>{{ $visa->police->nom ?? '-' }}</td>
        </tr>
    </table>
</body>
</html>
