<?php

declare (strict_types=1);


namespace iutnc\deefy\actions;

use iutnc\deefy\AudioRepository;

class CreerPlaylistAction extends Action
{
    protected string $title = 'Créer Playlist';

    public function execute(): string {
        AudioRepository::setConfig('config.db.ini');
        $repository = AudioRepository::getInstance();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $t = $this->traiterFormulaire();
            $id=$repository->creerPlaylist($t);
            $_SESSION['id']=$id;
        }
        return $this->afficherFormulaire();
    }

    private function traiterFormulaire(): string
    {
        // Nettoyage des entrées
        $nom = $_POST['nom'];

        if ($nom === '') {
            
            return [];
        }

        return $nom;
    }

    private function afficherFormulaire(): string
    {
        return <<<HTML
        <h2>Créer une playlist vide</h2>
        <form action="?action=creerPlaylist" method="post">
            <label for="nom">nom de la playlist</label>
            <input type="text" id="nom" name="nom" required>

            <p><button type="submit">Valider</button></p>
        </form>
        HTML;
    }
}