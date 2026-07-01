<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Impression de la licence</title>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <style>
        body { background: #f8f9fa; margin:0; padding:0; font-family: DejaVu Sans, sans-serif; }
        .licence-landscape-container {
            width: 700px;
            height: 320px;
            margin: 0 auto;
            margin-top: 50px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.10);
            display: flex;
            flex-direction: row;
            overflow: hidden;
            position: relative;
        }
        button#download-capture {
            background: #2d9439;
            color: #fff;
            border: 0;
            border-radius: 5px;
            padding: 8px;
            cursor: pointer;
        }

        .licence-band {
            background: linear-gradient(135deg, #f9900b 60%, #009443 100%);
            width: 180px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #fff;
            padding: 0 10px;
        }
        .licence-band img {
            max-width: 90px;
            margin-bottom: 18px;
        }
        .licence-band .licence-type {
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        .licence-band .licence-status {
            font-size: 1rem;
            font-weight: 500;
            margin-top: 10px;
        }
        .licence-content {
            flex: 1;
            padding: 1.2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }
        table.licence-table .badge {
            padding: 1px !important;
        }
        .licence-table {
            width: 100%;
        }
        .licence-table th {
            width: 38%;
            color: #6c757d;
            font-weight: 500;
            text-align: right;
            padding-right: 1rem;
            vertical-align: top;
        }
        .licence-table td {
            font-weight: 500;
            color: #212529;
        }
        .badge {
            display: inline-block;
            border-radius: 8px;
            padding: 4px 14px;
            font-size: 1.02rem;
            font-weight: 600;
        }
        .bg-primary { background: #0d6efd; color: #fff; }
        .bg-success { background: #28a745; color: #fff; }
        .licence-footer {
            position: absolute;
            bottom: 18px;
            right: 30px;
            font-size: 0.95rem;
            color: #0d6efd;
            font-weight: 600;
        }
        .qr-code {
            position: absolute;
            top: 20px;
            right: 30px;
            background: #fff;
            padding: 2px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
            z-index: 2;
        }
        .qr-code img {
            width: 120px;
            height: 120px;
            display: block;
        }
        .logo-filigrane {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.13;
            z-index: 0;
            width: 320px;
            filter: grayscale(1) contrast(1.2);
            pointer-events: none;
            user-select: none;
        }
        .filigrane {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-20deg);
            font-size: 4.2rem;
            color: #0d6efd22;
            font-weight: 900;
            letter-spacing: 0.2em;
            pointer-events: none;
            user-select: none;
            z-index: 0;
            white-space: nowrap;
        }
        .licence-content, .licence-table, .licence-footer, .qr-code { z-index: 1; }
        .bg-primary {
            background: #f9900b;
            color: #fff;
        }
    </style>
</head>
<body>
<button id="download-capture" class="btn btn-primary" style="position:absolute;top:24px;right:32px;z-index:10;">
    <i class="fas fa-download"></i> Télécharger la carte
</button>

<div class="licence-landscape-container mt-5">
    <div class="licence-band">
        <img src="{{ asset('assets/img/aproci.jpeg') }}" alt="Logo" />
        <div class="licence-type">VISA</div>
        <div class="licence-status">
            &#10022; Active
        </div>
    </div>
    <div class="licence-content">
        <div class="filigrane">GEU-CI</div>
        <img src="{{ asset('assets/img/aproci.jpeg') }}" alt="Logo filigrane" class="logo-filigrane" />
        <table class="licence-table mb-3">
            <tr>
                <th>Code :</th>
                <td><span class="badge bg-primary">{{ $visa->numero }}</span></td>
            </tr>
            <tr>
                <th>Date de génération :</th>
                <td>{{ \Carbon\Carbon::parse($visa->date_emission)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Date d'expiration :</th>
                <td>{{ \Carbon\Carbon::parse($visa->date_expiration)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Statut :</th>
                <td><span class="badge bg-success">Active</span></td>
            </tr>
        </table>
        <div class="mb-2" style="font-size:1.05rem;">
            <b>Promoteur :</b>
            @if($visa->promoteur)
                <span>{{ $visa->promoteur->name }}</span><br>
                <span>&#9993; {{ $visa->promoteur->email }}</span><br>
                <span>&#128222; {{ $visa->promoteur->mobile }}</span>
            @else
                <span style="color:#dc3545;">Non renseigné</span>
            @endif
        </div>
        <div class="licence-footer">
            <span style="font-size:0.6rem;color:grey;font-weight:600;">Délivrée par GEU-CI en partenariat avec le Ministère de la Culture</span>
        </div>
        <div class="qr-code">
            {!! $qrCodeSvg !!}
        </div>
    </div>
</div>
<script>
document.getElementById('download-capture').addEventListener('click', function() {
    html2canvas(document.querySelector('.licence-landscape-container')).then(function(canvas) {
        var link = document.createElement('a');
        link.download = 'carte_visa.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    });
});
</script>
</body>
</html>
