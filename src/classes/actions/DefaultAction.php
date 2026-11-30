<?php

declare (strict_types=1);


namespace iutnc\deefy\actions;

use iutnc\deefy\AudioRepository;
use iutnc\deefy\audio\render\PlaylistRenderer;
use iutnc\deefy\audio\lists\Playlist;


class DefaultAction extends Action
{
    protected string $title = 'Accueil';

    public function execute(): string
    {
        AudioRepository::setConfig('config.db.ini');
        $repository = AudioRepository::getInstance();

        $html = '<h2>Playlists :</h2>';

        $play = $repository->donnerAllPlaylist();
        $nbAffiches = count($play);

        // Du plus récent au plus ancien
        

        if ($nbAffiches === 0) {
            $html .= '<p>Aucune playlist.</p>';
        }else{
            foreach($play as $elt){
                $rendered = new PlaylistRenderer($elt);
                $html.=$rendered->render();
            }
            
        }

        return $html;
    }
}