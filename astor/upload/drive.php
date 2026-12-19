<?php

include_once __DIR__ . '/vendor/autoload.php';
include_once "templates/base.php";
include_once 'templates/advance.php';

$credentials_file = __DIR__ . '/service-account-credentials.json';

$client = new Google_Client();
$client->setAuthConfig($credentials_file);

$client->setApplicationName("Upload File");
$client->setScopes(['https://www.googleapis.com/auth/drive']);
$service = new Google_Service_Drive($client);

function getFolderId($parentId, $folderName)
{
	global $service;
	global $client;

	$folderId = createFolder($service, $client, $parentId, $folderName);

	return $folderId;
}

function getFilesId($files, $parentId)
{
	global $service;
	global $client;
	$filesId = array();

	for ($i = 0; $i < count($files); $i++) {
		$fileId = uploadFile($service, $client, $parentId, $files[$i]['content'], $files[$i]['name']);
		$filesId[] = $fileId;
	}

	return $filesId;
}
