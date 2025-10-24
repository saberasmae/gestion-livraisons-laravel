<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Facture de paiement</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #333;
            margin: 20px;
        }
        h1 {
            border-bottom: 2px solid #555;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .field-label {
            font-weight: bold;
            width: 150px;
            display: inline-block;
            vertical-align: top;
        }
        .field-value {
            display: inline-block;
        }
        .row {
            margin-bottom: 10px;
        }
        .footer {
            margin-top: 40px;
            font-size: 0.85em;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    <h1>Facture de paiement</h1>

    <div class="row">
        <span class="field-label">Date :</span>
        <span class="field-value">{{ \Carbon\Carbon::parse($facture->date_fact)->format('d/m/Y') }}</span>
    </div>

    <div class="row">
        <span class="field-label">Titre :</span>
        <span class="field-value">{{ $facture->titre }}</span>
    </div>

    <div class="row">
        <span class="field-label">Total TTC :</span>
        <span class="field-value">{{ number_format($facture->total_ttc, 2, ',', ' ') }} MAD</span>
    </div>

    <div class="row">
        <span class="field-label">Référence :</span>
        <span class="field-value">{{ $facture->reference }}</span>
    </div>

    <div class="row">
        <span class="field-label">Client :</span>
        <span class="field-value">{{ $facture->colier->client->nom_complet ?? '---' }}</span>
    </div>

    <div class="footer">
        Généré le {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
    </div>

</body>
</html>
