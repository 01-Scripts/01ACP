<?PHP
/* 
	01ACP - Copyright 2008-2014 by Michael Lorer - 01-Scripts.de
	Lizenz: Creative-Commons: Namensnennung-Keine kommerzielle Nutzung-Weitergabe unter gleichen Bedingungen 3.0 Deutschland
	Weitere Lizenzinformationen unter: http://www.01-scripts.de/lizenz.php
	
	Modul:		01ACP
	Dateiinfo:	Dynamisches Generieren von Thumbnails
	#fv.130#
*/

include("../01acp/system/functions.php");
@include("../01acp/cache/thumbwidth.php");
define('ACP_TB_WIDTH', 40);
define('ACP_TB_WIDTH200', 200);
define('FILE_404_THUMB', '404thumb.gif');
define('FILE_GIF_THUMB', 'gifthumb.gif');

if(!isset($settings['thumbwidth'])) $settings['thumbwidth'] = 200;

// Only serve regular image files located directly in this directory.
$imageDirectory = realpath(__DIR__);
$imageName = isset($_GET['img']) && is_string($_GET['img']) ? $_GET['img'] : '';
$imageFile = false;
$imageTypes = array(
	'gif' => IMAGETYPE_GIF,
	'jpg' => IMAGETYPE_JPEG,
	'jpeg' => IMAGETYPE_JPEG,
	'png' => IMAGETYPE_PNG
);
$extension = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));

if($imageDirectory !== false
	&& $imageName !== ''
	&& basename($imageName) === $imageName
	&& strpos($imageName, '/') === false
	&& strpos($imageName, '\\') === false
	&& strpos($imageName, ':') === false
	&& isset($imageTypes[$extension])){
	$resolvedImage = realpath($imageDirectory . DIRECTORY_SEPARATOR . $imageName);
	if($resolvedImage !== false
		&& dirname($resolvedImage) === $imageDirectory
		&& is_file($resolvedImage)){
		$imageInfo = @getimagesize($resolvedImage);
		if($imageInfo !== false && $imageInfo[2] === $imageTypes[$extension])
			$imageFile = $resolvedImage;
	}
}

if($imageFile !== false){
	$isGif = $imageTypes[$extension] === IMAGETYPE_GIF;
	if($isGif && isset($_GET['hidegif']) && is_string($_GET['hidegif']) && $_GET['hidegif'] !== ''){
		$thumbnail = $_GET['hidegif'] === "complete" ? FILE_404_THUMB : FILE_GIF_THUMB;
		header("Content-type: image/gif");
		readfile(__DIR__ . DIRECTORY_SEPARATOR . $thumbnail);
	}
	elseif($isGif){
		header("Content-type: image/gif");
		readfile($imageFile);
	}
	else{
		$resize = isset($_GET['size']) && is_string($_GET['size']) && preg_match('/^[0-9]+$/D', $_GET['size'])
			? (int)$_GET['size']
			: 0;
		if($resize > 0)
			showpic($imageFile, $resize);
		else
			showpic($imageFile);
	}
}
else{
	header("Content-type: image/gif");
	readfile(__DIR__ . DIRECTORY_SEPARATOR . FILE_404_THUMB);
}

?>