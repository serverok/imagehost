<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;

class Ftp
{
    public $serverInfo = array();
    public $fileId = 0;
    public $connId = false;
    public $debug = 0;
    public $logFile = 'log';

    public function connect()
    {
        $logText = 'FTP start. Server id = ' . $this->serverInfo['id'] . ' | File id = ' . $this->fileId;
        $this->log($logText);

        if (! function_exists('ftp_connect')) {
            $this->log('The PHP FTP extension is not installed.');
            return false;
        }

        $this->connId = @ftp_connect($this->serverInfo['ip']);

        if (! $this->connId) {
            $logText = "Unable to connect to IP: " . $this->serverInfo['ip'];
            $this->log($logText);
            return false;
        }

        $logText = "Connected to FTP SERVER : " . $this->serverInfo['ip'];
        $this->log($logText);

        $login = @ftp_login($this->connId, $this->serverInfo['user_name'], $this->serverInfo['password']);

        if(! $login) {
            $logText = "FTP ERROR: authentication failed. Check FTP username and password.";
            $this->log($logText);
            return false;
        }

        @ftp_pasv($this->connId, true);

        $logText = "FTP authentication OK";
        $this->log($logText);
        return true;
    }

    public function changeDirectory($folder = '/')
    {
        $folderArr = explode('/', $folder);

        foreach ($folderArr as $folder) {
            if (empty($folder)) continue;

            if (! $this->chdir($folder)) {
                $logText = "Changing to folder failed: $folder";
                $this->log($logText);
                return false;
            }
        }

        $logText = "Current directory is now: " . @ftp_pwd($this->connId);
        $this->log($logText);

        return true;
    }

    public function chdir($folder)
    {
        $logText = "Changing to folder: $folder";
        $this->log($logText);

        if (! @ftp_chdir($this->connId, $folder)) {
            if (! $this->makeDirectory($folder)) {
                return false;
            }
        }

        @ftp_chdir($this->connId, $folder);
        return true;
    }

    public function makeDirectory($folder = '/')
    {
        if(@ftp_mkdir($this->connId, $folder)) {
            $logText = 'Folder created: ' . $folder;
            $this->log($logText);
            return true;
        } else {
            $logText = 'FTP ERROR: There was a problem while creating folder: ' . $folder;
            $this->log($logText);
            return false;
        }
    }

    public function upload($fileName, $source, $folder, $delete = true)
    {
        $this->chdir('/');
        $this->changeDirectory($folder);

        if(! @ftp_put($this->connId, $fileName, $source, FTP_BINARY)) {
            $logText = 'FTP ERROR: failed uploading: ' . $source;
            $this->log($logText);
            return false;
        } else {
            $logText = 'Uploading the file: ' . $fileName . ' to FTP server ' . $this->serverInfo['ip'];
            $this->log($logText);

            if ($delete) {
                @unlink($source);
                $logText = 'Deleting local file: ' . $source;
                $this->log($logText);
            }
            return true;
        }
    }

    public function delete($fileName, $folder)
    {
        $this->chdir('/');

        $fileExtn = strtolower(strrchr($fileName, '.'));
        $extnImages = array('.gif','.jpeg','.jpg','.png','.bmp');

        if (in_array($fileExtn, $extnImages)) {
            $sourcePublic =  '/public/' . $folder . '/' . $fileName;
            @ftp_delete($this->connId, $sourcePublic);

            $logText = 'Deleting public file: ' . $sourcePublic;
            $this->log($logText);
        }

        $source = 'private/' . $folder . '/' . $fileName;

        if(! @ftp_delete($this->connId, $source)) {
            $logText = 'Deleting private file failed: ' . $source;
            $this->log($logText);
            return false;
        }

        $logText = 'Deleting private file: ' . $source;
        $this->log($logText);
        return true;
    }

    public function deleteDirectory($folder)
    {
        $this->chdir('/');

        $folderPublic = 'public/' . $folder;

        if (! @ftp_rmdir($this->connId, $folderPublic)) {
            $logText = 'ERROR: Failed to delete folder: ' . $folderPublic;
            $this->log($logText);
            return false;
        } else {
            $logText = 'Deleting folder: ' . $folderPublic;
            $this->log($logText);
        }

        $folderPrivate = 'private/' . $folder;

        if (! @ftp_rmdir($this->connId, $folderPrivate)) {
            $logText = 'ERROR: Failed to delete folder: ' . $folderPrivate;
            $this->log($logText);
            return false;
        }

        $logText = 'Deleting folder: ' . $folderPrivate;
        $this->log($logText);
        return true;
    }

    public function close()
    {
        if (! $this->connId) {
            return;
        }

        @ftp_close($this->connId);
        $logText = 'FTP Connection closed';
        $this->log($logText);
    }

    public function log($msg)
    {
        Log::debug($msg);

        if ($this->debug == 1) {
            echo '<p>' . e($msg) . '</p>';
        }
    }
}
