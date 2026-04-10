<!DOCTYPE html>
<html>
<head>
    <title>Absence Notification</title>
</head>
<body>
    <h2>Notification d'absence</h2>
    
    <p>Bonjour,</p>
    
    <p>Nous vous informons que l'eleve <strong>{{ $eleve->nom }}</strong> a ete absent:</p>
    
    <ul>
        <li><strong>Date:</strong> {{ \Carbon\Carbon::parse($absence->date)->format('d/m/Y') }}</li>
        <li><strong>Duree:</strong> {{ $absence->duree }} heure(s)</li>
    </ul>
    
    <p>Cordialement,<br>L'equipe pedagogique</p>
</body>
</html>