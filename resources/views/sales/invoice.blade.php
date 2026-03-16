<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture Royale #{{ $sale->id }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --gold: #D4AF37; --dark: #1a1a2e; --light: #f8f9fa; }
        
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #555; 
            margin: 0; 
            padding: 20px; 
        }
        
        .invoice-card { 
            background: white; 
            max-width: 800px; 
            margin: 0 auto; 
            padding: 40px; 
            border-radius: 8px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            position: relative;
        }

        .invoice-card::before { 
            content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 6px; background: var(--gold); border-radius: 8px 8px 0 0;
        }

        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; border-bottom: 1px solid #eee; padding-bottom: 20px; }
        .logo-area h1 { margin: 0; color: var(--dark); font-size: 28px; }
        .logo-area h1 span { color: var(--gold); }
        .invoice-info { text-align: right; color: #555; }
        .invoice-info h2 { margin: 0; color: var(--gold); font-size: 22px; }

        .details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .detail-box h4 { color: var(--dark); border-bottom: 2px solid var(--gold); display: inline-block; margin-bottom: 8px; font-size: 14px; }
        .detail-box p { margin: 3px 0; font-size: 13px; color: #666; }

        /* TABLEAU CORRIGÉ */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; table-layout: fixed; }
        th { background: var(--dark); color: white; padding: 12px; text-align: left; text-transform: uppercase; font-size: 12px; }
        td { padding: 15px 12px; border-bottom: 1px solid #eee; color: #333; font-size: 14px; vertical-align: middle; }

        /* FIX POUR LA QUANTITÉ */
        .qty-cell { text-align: center; }
        .qty-badge { 
            background: #f1f1f1; 
            padding: 5px 12px; 
            border-radius: 4px; 
            font-weight: bold; 
            color: var(--dark);
            border: 1px solid #ddd;
            display: inline-block;
        }

        .total-wrapper { display: flex; justify-content: flex-end; margin-top: 30px; }
        .total-box { background: var(--dark); color: white; padding: 15px 25px; border-radius: 5px; text-align: right; min-width: 220px; }
        .total-box span { display: block; font-size: 11px; color: var(--gold); text-transform: uppercase; margin-bottom: 5px; }
        .total-box strong { font-size: 22px; }

        .footer { margin-top: 50px; text-align: center; font-size: 11px; color: #999; border-top: 1px solid #eee; padding-top: 20px; }

        .btn-print { 
            position: fixed; bottom: 30px; right: 30px; background: var(--gold); color: white; border: none; 
            padding: 12px 25px; border-radius: 50px; font-weight: bold; cursor: pointer; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.3); z-index: 1000;
        }

        @media print {
            body { background: white; padding: 0; }
            .invoice-card { box-shadow: none; max-width: 100%; border: none; }
            .btn-print { display: none; }
        }
    </style>
</head>
<body>

    <button class="btn-print" onclick="window.print()">
        <i class="fas fa-print"></i> IMPRIMER LE REÇU
    </button>

    <div class="invoice-card">
        <div class="header">
            <div class="logo-area">
                <h1>GREEN <span>MARKET</span></h1>
                <p style="margin:0; font-size:11px; color:#888;">Qualité Fraîcheur & Bio</p>
            </div>
            <div class="invoice-info">
                <h2>FACTURE</h2>
                <p>N° : REC-{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</p>
                <p>Date : {{ $sale->sale_date->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="details-grid">
            <div class="detail-box">
                <h4><i class="fas fa-store"></i> ÉMETTEUR</h4>
                <p><strong>Green Market Douala</strong></p>
                <p>Marché Central, Douala</p>
                <p>Cameroun</p>
            </div>
            <div class="detail-box" style="text-align: right;">
                <h4><i class="fas fa-user"></i> CLIENT</h4>
                <p>Client de passage</p>
                <p>Statut : <strong style="color: #27ae60;">PAYÉ</strong></p>
            </div>
        </div>

        

        <table>
            <thead>
                <tr>
                    <th style="width: 45%;">Description</th>
                    <th style="width: 20%; text-align: center;">Prix Unit.</th>
                    <th style="width: 15%; text-align: center;">Qté</th>
                    <th style="width: 20%; text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>{{ $sale->product->name }}</strong></td>
                    <td style="text-align: center;">{{ number_format($sale->product->price, 0, ',', ' ') }} F</td>
                    <td class="qty-cell">
                        <span class="qty-badge">{{ $sale->quantity }}</span>
                    </td>
                    <td style="text-align: right; font-weight: bold;">
                        {{ number_format($sale->total_price, 0, ',', ' ') }} F
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="total-wrapper">
            <div class="total-box">
                <span>Total Net à Payer</span>
                <strong>{{ number_format($sale->total_price, 0, ',', ' ') }} FCFA</strong>
            </div>
        </div>

        <div class="footer">
            <p>Merci pour votre achat ! Les marchandises vendues ne sont ni reprises ni échangées.</p>
            <p>Généré par <strong>Green Market ERP</strong> le {{ date('d/m/Y à H:i') }}</p>
        </div>
    </div>

</body>
</html>