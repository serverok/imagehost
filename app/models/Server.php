<?php

class Server extends Eloquent {

    public static $types = array(
        'apache' => 'APACHE',
    );

    public static function upload($fileId = 0, $debug = 0)
    {
        $image = Image::find($fileId);

        if (! $image) {
            return false;
        }

        $filename = $image->id . '.' . $image->file_extn;

        $source = public_path('uploads/' . $image->folder . '/' . $filename);
        $sourceThumb = public_path('thumb/' . $image->folder . '/' . $filename);
        $sourceThumbMd = public_path('thumb/' . $image->folder . '/' . $image->id . '_md.' . $image->file_extn);

        $server = self::where('status', 'enabled')->first();

        if (! $server) {
            return false;
        }

        $serverInfo = array();
        $serverInfo['id'] = $server->id;
        $serverInfo['url'] = $server->url;
        $serverInfo['ip'] = $server->ip;
        $serverInfo['user_name'] = $server->username;
        $serverInfo['password'] = $server->password;
        $serverInfo['folder'] = $server->folder;
        $serverInfo['status'] = $server->status;

        $ftp = new Ftp();
        $ftp->serverInfo = $serverInfo;
        $ftp->fileId = $fileId;
        $ftp->debug = $debug;

        if (! $ftp->connect()) {
            return false;
        }

        $ftpFolderServer = '';

        if (! empty($server->folder)) {
            $ftpFolderServer = $server->folder . '/';
        }

        if ($server->type == 'apache') {
            $ftpFolder = $ftpFolderServer . $image->folder;
        }

        if ($ftp->upload($filename, $source, $ftpFolder)) {
            if (file_exists($sourceThumb)) {
                if ($server->type == 'apache') {
                    $ftpFolder = $ftpFolderServer . $image->folder . '/thumb';
                }

                $ftp->upload($filename, $sourceThumb, $ftpFolder);
            }

            if (file_exists($sourceThumbMd)) {
                if ($server->type == 'apache') {
                    $ftpFolder = $ftpFolderServer . $image->folder . '/thumb';
                }

                $filename = basename($sourceThumbMd);
                $ftp->upload($filename, $sourceThumbMd, $ftpFolder);
            }

            $image->server_id = $server->id;
            $image->save();
        }

        $ftp->close();

        return true;
    }
}
