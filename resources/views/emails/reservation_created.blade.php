<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Nouvelle réservation</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    /* styles basiques pour clients mail (préférer inline mais garder quelques règles ici) */
    body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; margin:0; padding:0; background:#f5f7fa; color:#222; }
    .email-wrapper { width:100%; padding:20px 0; }
    .email-body { width:600px; margin:0 auto; background:#ffffff; border-radius:6px; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,0.06); }
    .header { background:#0d6efd; color:#fff; padding:18px 24px; text-align:left; }
    .header h1 { margin:0; font-size:20px; font-weight:600; }
    .content { padding:24px; font-size:15px; line-height:1.5; }
    .details { width:100%; border-collapse:collapse; margin-top:12px; }
    .details td { padding:8px 6px; border-bottom:1px solid #eee; vertical-align:top; }
    .badge { display:inline-block; padding:6px 10px; border-radius:999px; color:#fff; font-weight:600; font-size:13px; }
    .btn { display:inline-block; padding:10px 16px; border-radius:6px; color:#fff; text-decoration:none; font-weight:600; margin-top:12px; }
    .footer { padding:14px 24px; font-size:13px; color:#666; text-align:center; background:#fafafa; }
    @media only screen and (max-width:620px) {
      .email-body { width:94% !important; }
      .header h1 { font-size:18px; }
    }
  </style>
</head>
<body>
  @php
    $status = $reservation->statut ?? 'en attente';
    $statusColor = match($status) {
      'confirmé' => '#198754',
      'en attente' => '#ffc107',
      'refusé' => '#dc3545',
      'annulée' => '#6c757d',
      default => '#6c757d',
    };
    $primary = '#0d6efd';
  @endphp

  <div class="email-wrapper">
    <div class="email-body" role="article" aria-roledescription="email">
      <div class="header" style="background:{{ $primary }};">
        <h1>Gestion Salles — Nouvelle réservation</h1>
      </div>

      <div class="content">
        <p>Bonjour,</p>

        <p>Votre réservation a été enregistrée. Retrouvez-ci dessous les informations principales :</p>

        <table class="details" role="presentation">
          <tr>
            <td style="width:35%"><strong>Salle</strong></td>
            <td>{{ $reservation->nomSalle }}</td>
          </tr>
          <tr>
            <td><strong>Date</strong></td>
            <td>{{ $reservation->reservation_date }}</td>
          </tr>
          <tr>
            <td><strong>Heure</strong></td>
            <td>{{ $reservation->start_time }} — {{ $reservation->end_time }}</td>
          </tr>
          <tr>
            <td><strong>Type</strong></td>
            <td>{{ $reservation->entreprise ? 'Entreprise' : ($reservation->association ? 'Association' : 'Particulier') }}</td>
          </tr>
          <tr>
            <td><strong>Demandeur</strong></td>
            <td>{{ $reservation->nom_demandeur }}</td>
          </tr>
          <tr>
            <td><strong>Téléphone</strong></td>
            <td>{{ $reservation->telephone }}</td>
          </tr>
          @if(!empty($reservation->email))
          <tr>
            <td><strong>Email</strong></td>
            <td>{{ $reservation->email }}</td>
          </tr>
          @endif
          <tr>
            <td><strong>Prix</strong></td>
            <td>{{ number_format($reservation->prix ?? 0, 2, ',', ' ') }} FCFA</td>
          </tr>
          <tr>
            <td><strong>OTP</strong></td>
            <td>{{ $reservation->otp }}</td>
          </tr>
          <tr>
            <td><strong>Statut</strong></td>
            <td><span class="badge" style="background:{{ $statusColor }};">{{ ucfirst($status) }}</span></td>
          </tr>
        </table>

        <p>Vous pouvez consulter la réservation depuis l'espace administration ou demander des détails supplémentaires.</p>

        <a class="btn" href="{{ url('/') }}" style="background:{{ $primary }}; color:#fff;">Aller au site</a>

        <p style="margin-top:14px; color:#666;">Cordialement,<br>L'équipe Gestion Salles</p>
      </div>

      <div class="footer">
        &copy; {{ date('Y') }} Gestion Salles — <small>Tous droits réservés</small>
      </div>
    </div>
  </div>
</body>
</html>