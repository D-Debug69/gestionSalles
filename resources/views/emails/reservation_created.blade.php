<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle réservation</title>
</head>
<body>
    <h1>Nouvelle réservation de salle</h1>

    <p>Une nouvelle demande de réservation a été enregistrée dans le système.</p>

    <ul>
        <li><strong>Salle :</strong> {{ $reservation->nomSalle }}</li>
        <li><strong>Date :</strong> {{ $reservation->reservation_date }}</li>
        <li><strong>Heure :</strong> {{ $reservation->start_time }} - {{ $reservation->end_time }}</li>
        <li><strong>Type :</strong> {{ $reservation->entreprise ? 'Entreprise' : ($reservation->association ? 'Association' : 'Particulier') }}</li>
        <li><strong>Demandeur :</strong> {{ $reservation->nom_demandeur }}</li>
        <li><strong>Téléphone :</strong> {{ $reservation->telephone }}</li>
        @if (!empty($reservation->email))
            <li><strong>Email :</strong> {{ $reservation->email }}</li>
        @endif
        <li><strong>Statut :</strong> {{ $reservation->statut }}</li>
        <li><strong>Prix :</strong> {{ number_format($reservation->prix, 2, ',', ' ') }} FCFA</li>
        <li><strong>OTP :</strong> {{ $reservation->otp }}</li>
    </ul>

    <p>Vous pouvez consulter la réservation dans l’administration pour valider ou refuser.</p>
</body>
</html>
