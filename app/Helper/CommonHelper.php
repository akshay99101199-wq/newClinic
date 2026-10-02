<?php
namespace App\Helper;

use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Throwable;

class CommonHelper
{
    public static function mail($view, $data, $mailto, $name, $mailvia, $namevia, $subject)
    {
        $check = Mail::send($view, $data, function ($message) use ($mailto, $name, $mailvia, $namevia, $subject) {
            $message->to($mailto, $name)->subject($subject);
            $message->from($mailvia, $namevia);
        });
        return "success";
    }

    public static function dateFormatter($date)
    {
        return Carbon::parse($date)->format('Y-m-d');
    }

    public static function setDateFormatter($date)
    {
        return Carbon::parse($date)->format('d-m-Y');
    }

    public static function imageUploadHelper($module,$userId,$folder,$file,$prefix = 'img',$oldFile = null) {
        try {
            if (! $file || ! $file->isValid()) {
                return ['status'  => false,'message' => 'Invalid image file',];
            }

            $extension = $file->guessExtension();
            $filename = $prefix . '_' . $userId . '_' . date('YmdHis') . '_' . random_int(100000, 999999) . '.' . $extension;
            $path = 'uploads/clinic/' . $module . '/' . $folder;
            $destination = public_path($path);
            if (! file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            if (! empty($oldFile)) {
                $oldPath = $destination . DIRECTORY_SEPARATOR . $oldFile;
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $file->move($destination, $filename);

            return [
                'status'   => true,
                'message'  => 'File Successfully Uploaded',
                'filename' => $filename,
                'path'     => $path . '/' . $filename,
                'url'      => url($path . '/' . $filename),
            ];

        } catch (Throwable $e) {
            return [
                'status'  => false,
                'message' => $e->getMessage(),
            ];
        }
    }

}
