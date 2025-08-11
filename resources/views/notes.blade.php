<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Liste des Étudiants</title>
    <style>
        /* Ajoutez ici vos styles personnalisés pour le PDF */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        *{
            text-align : center;
        }

        h1, h2, h4{
            color : rgba(161, 75, 17, 0.684);
        }
    </style>
</head>
<body>
    <h1>FPDu</h1>
    <h4>Nom et Prenom :{{$eleve -> Nom_Prenom }}</h4>
    <h4>Niveau d'etude : {{$eleve -> Annee_d_etude }}</h4>
    <h2>Notes</h2>
    <table>
        <thead>
            <tr>
                <th>Modules</th>
                <th>Notes</th>
                <th>Type</th>
                <!-- Ajouter d'autres colonnes selon votre besoin -->
            </tr>
        </thead>
        <tbody>
            @foreach($notes as $note)
                <tr>
                    <td>{{ $note -> module_nom }}</td>
                    <td>{{ $note -> Note }}</td>
                    <td>{{ $note -> Type }}</td>
                    <!-- Ajouter d'autres champs selon votre besoin -->
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>