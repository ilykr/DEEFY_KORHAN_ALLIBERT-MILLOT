<?php

declare (strict_types=1);


namespace iutnc\deefy\actions;

use iutnc\deefy\AudioRepository;


class AjoutPisteAction extends Action
{
    protected string $title = 'Ajout piste';

    public function execute(): string
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $audio = $this->enregistrerFichier();

        if (is_array($audio)) {
            return $audio['erreur'];
        }

        return $this->traiterFormulaire($audio);
    }

    return $this->afficherFormulaire();
}

    private function enregistrerFichier(): string|array
    {
        if (!isset($_FILES['fichier']) || $_FILES['fichier']['error'] !== UPLOAD_ERR_OK) {
            return ['erreur' => "Erreur : Vous devez uploader un fichier audio .mp3."];
        }

        $nomOrigine = $_FILES['fichier']['name'];
        $typeMime = $_FILES['fichier']['type'];

        if (substr($nomOrigine, -4) !== '.mp3') {
            return ['erreur' => "Erreur : Seuls les fichiers .mp3 sont autorisés."];
        }

        if ($typeMime !== 'audio/mpeg') {
            return ['erreur' => "Erreur : Type de fichier non autorisé. Seuls les fichiers audio/mpeg sont acceptés."];
        }

        if (stripos($nomOrigine, '.php') !== false) {
            return ['erreur' => "Erreur : Les fichiers .php ne sont pas autorisés."];
        }

        $nouveauNom = uniqid('audio_', true) . '.mp3';

        // Chemin absolu vers le dossier audio (créé s'il n'existe pas)
        $dossierAudio = __DIR__ . '/../../../audio/';
        if (!is_dir($dossierAudio)) {
            mkdir($dossierAudio, 0777, true);
        }

        $destination = $dossierAudio . $nouveauNom;

        if (!move_uploaded_file($_FILES['fichier']['tmp_name'], $destination)) {
            return ['erreur' => "Erreur : Impossible de sauvegarder le fichier audio. Chemin : " . htmlspecialchars($destination)];
        }

        return $nouveauNom;
    }

    private function traiterFormulaire(string $audio): string
{
    AudioRepository::setConfig('config.db.ini');
    $repository = AudioRepository::getInstance();

    $titre = $_POST['titre'];
    $genre = $_POST['genre'];
    $duree = (int)$_POST['duree'];
    $album = $_POST['album'];
    $annee = (int)$_POST['annee'];
    $numero = (int)$_POST['numero'];
    $artiste = $_POST['artiste'];

    $repository->ajouterPiste(
        $titre,
        $genre,
        $duree,
        $audio,
        $album,
        $annee,
        $numero,
        $artiste,
        $_SESSION['id']
    );

    return "Piste ajoutée avec succès";
}


    private function afficherFormulaire(): string
    {
        return <<<HTML
        <h2>Ajouter une piste</h2>

        <form action="?action=ajoutPiste" method="post" enctype="multipart/form-data">

            <p>
                <label for="titre">Titre</label><br>
                <input type="text" id="titre" name="titre" required>
            </p>

            <p>
                <label for="genre">Genre</label><br>
                <input type="text" id="genre" name="genre">
            </p>

            <p>
                <label for="duree">Durée (en secondes)</label><br>
                <input type="number" id="duree" name="duree" min="0" required>
            </p>

            <p>
                <label for="audio">Fichier audio</label><br>
                <input type="file" id="fichier" name="fichier" accept=".mp3,audio/mpeg" required><br><br>
            </p>

            <p>
                <label for="album">Album</label><br>
                <input type="text" id="album" name="album">
            </p>

            <p>
                <label for="annee">Année</label><br>
                <input type="number" id="annee" name="annee" min="1900" max="2100">
            </p>

            <p>
                <label for="numero">Numéro de piste</label><br>
                <input type="number" id="numero" name="numero" min="1">
            </p>

            <p>
                <label for="artiste">Artiste</label><br>
                <input type="text" id="artiste" name="artiste" required>
            </p>

            <p>
                <button type="submit">Ajouter la piste</button>
            </p>

        </form>
        HTML;
    }
}