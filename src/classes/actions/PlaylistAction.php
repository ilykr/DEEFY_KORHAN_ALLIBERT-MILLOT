<?php

declare (strict_types=1);


namespace iutnc\deefy\actions;

use iutnc\deefy\AudioRepository;
use iutnc\deefy\audio\render\AudioListRenderer;
use iutnc\deefy\audio\lists\Playlist;


class PlaylistAction extends Action
{
    protected string $title = 'Playlist courante';

    public function execute(): string
    {
        if (isset($_GET['id'])) {
            $_SESSION['id'] = (int)$_GET['id'];
        }
        AudioRepository::setConfig('config.db.ini');
        $repository = AudioRepository::getInstance();

        $html = '<h2>Playlists :</h2>';

        $play = $repository->donnerPlaylist((int)$_GET['id']);
        $nbAffiches = count($play->__get("pistes"));
        if ($nbAffiches === 0) {
            $html .= '<p>Aucune pistes.</p>';
        }else{
            $rendered = new AudioListRenderer($play);
            $html.=$rendered->render();    
        }

        return $html;
    }
}