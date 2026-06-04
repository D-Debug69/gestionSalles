<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statut de réservation modifié</title>
</head>
<body>
    <h1>Statut de réservation modifié</h1>

    <p>Le statut de votre réservation a été mis à jour :</p>

    <ul>
        <li><strong>Salle :</strong> {{ $reservation->nomSalle }}</li>
        <li><strong>Date :</strong> {{ $reservation->reservation_date }}</li>
        <li><strong>Heure :</strong> {{ $reservation->start_time }} - {{ $reservation->end_time }}</li>
        <li><strong>Type :</strong> {{ $reservation->entreprise ? 'Entreprise' : ($reservation->association ? 'Association' : 'Particulier') }}</li>
        <li><strong>Demandeur :</strong> {{ $reservation->nom_demandeur }}</li>
        
        <li><strong>Prix :</strong> {{ number_format($reservation->prix, 2, ',', ' ') }} FCFA</li>
        <li><strong>OTP :</strong> {{ $reservation->otp }}</li>
    </ul>

    <li><strong>Statut :</strong> {{ ucfirst($reservation->statut) }}</li>
        @if (!empty($reservation->motifRejet))
            <li><strong>Motif du rejet :</strong> {{ $reservation->motifRejet }}</li>
        @endif
    <p>Vous pouvez consulter votre réservation sur le site.</p>
</body>
</html>
