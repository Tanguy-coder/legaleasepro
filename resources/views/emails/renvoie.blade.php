<!DOCTYPE html>
<html>
<head>
    <title>Alert de Renvois d'audience sur le {{ $renvoi->date_renvoie }}</title>
</head>
<body>
    <p>Vous recevez cet mail en guise de rappel de renvoie du dossier  {{ $renvoi->dossier->libelle }} </p>
    <ul>
        <li>Date : {{ date('d M Y', strtotime($renvoi->date_renvoie)) }} à {{  date('H:i', strtotime($renvoi->heure_renvoie)) }}</li>
        <li>Dossier : {{ $renvoi->dossier->libelle }}</li>
        <li>Client : {{ $renvoi->dossier->client->nom .' '.$renvoi->dossier->client->prenom }}</li>
        <li>Maître en charge : {{ $renvoi->dossier->en_charge }}</li>
        <li>Etape : {{ $renvoi->dossier->etape }}</li>
        <li>Date d'entrée :{{ date('d M Y', strtotime($renvoi->dossier->date_entree)) }}</li>
        <li>Commentaire : {{ $renvoi->commentaire }}</li>
    </ul>
    <h5>Merci et bonne journée</h5>
</body>
</html>
