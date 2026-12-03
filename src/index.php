<?php
declare (strict_types=1);

use iutnc\deefy\loader\Psr4ClassLoader;

require_once("classes/loader/Psr4ClassLoader.php");
$loader=new Psr4ClassLoader('iutnc\\deefy',__DIR__ . '/classes');
$loader->register();

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

use \iutnc\deefy\audio\Playlist;
use \iutnc\deefy\dispatcher\Dispatcher;
use \iutnc\deefy\AudioRepository;
use \iutnc\deefy\actions\DefaultAction;
use \iutnc\deefy\actions\CreerPlaylistAction;
use \iutnc\deefy\actions\AjoutPisteAction;
use \iutnc\deefy\actions\PlaylistAction;






$pdo=AudioRepository::setConfig('config.db.ini');
$repository=AudioRepository::getInstance($pdo);

session_start();
if (!isset($_SESSION['id'])) {
    $_SESSION['id'] = 2;
}

$disp=new Dispatcher();
$disp->addDispatch('default',DefaultAction::class);
$disp->addDispatch('ajoutPiste',AjoutPisteAction::class);
$disp->addDispatch('creerPlaylist',CreerPlaylistAction::class);
$disp->addDispatch('playlist',PlaylistAction::class);

echo $disp->run();