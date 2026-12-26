<?php

namespace App\Models;

use App\Support\Ftp;
use Illuminate\Database\Eloquent\Model;

class Server extends Model
{
    public static $types = array(
        'apache' => 'APACHE',
    );

    public function ftpInfo()
    {
        return [
            'id' => $this->id,
            'ip' => $this->ip,
            'user_name' => $this->username,
            'password' => $this->password,
        ];
    }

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

        $ftp = new Ftp();
        $ftp->serverInfo = $server->ftpInfo();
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
