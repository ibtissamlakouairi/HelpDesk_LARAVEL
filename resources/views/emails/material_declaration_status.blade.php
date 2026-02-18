<!DOCTYPE html>
<html>
<head>
    <title>Mise à jour de votre déclaration de matériel</title>
</head>
<body>
<h1>Bonjour,</h1>
<p>Votre déclaration concernant le matériel <strong>{{ $declaration->material_name }}</strong> a été <strong>{{ $declaration->status }}</strong>.</p>
<p>Commentaire : {{ $declaration->comment }}</p>
<p>Merci de vérifier votre espace.</p>
<p>Cordialement,<br>L'équipe IT.</p>
</body>
</html>
