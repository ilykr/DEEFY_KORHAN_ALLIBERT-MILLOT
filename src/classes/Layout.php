<?php
declare(strict_types=1);

namespace iutnc\deefy;

class Layout
{
    public static function render(string $title, string $content): string
    {
        $title = htmlspecialchars($title);
        return <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$title} - Deefy</title>
    <link rel="stylesheet" href="interface/style.css">
</head>
<body>
    <header>
        <h1>Deefy</h1>
        <nav>
            <a href="?action=default">Accueil</a>
            <a href="?action=ajoutPiste">Ajouter Piste</a>
            <a href="?action=creerPlaylist">Créer une playlist</a>
            <a href="?action=playlist&id={$_SESSION['id']}">Afficher Playlist</a>
        </nav>
    </header>
    <hr>
    <main>
        {$content}
    </main>
</body>
</html>
HTML;
    }
}