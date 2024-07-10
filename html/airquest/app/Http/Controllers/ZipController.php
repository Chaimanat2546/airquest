<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use ZipArchive;

class ZipController extends Controller
{
    //
    public function createZip($data, $checkpoint_name, $startDate, $endDate,$excel){
        $zip = new ZipArchive();
        $zipFileName = $checkpoint_name .'.'.$startDate.'-'.$endDate.'.zip';
        if ($zip->open(public_path($zipFileName), ZipArchive::CREATE) === TRUE) {
            $filesToZip = [];
            foreach ($data as $item) {
                $filesToZip[] = public_path($item->ld_image_path);
            }
            $filesToZip[] = storage_path('app').$excel;
            foreach ($filesToZip as $file){
                $zip->addFile($file, basename($file));
            }
            $zip->close();

            return response()->download(public_path($zipFileName))->deleteFileAfterSend(true);
        }else{
            return response()->json(['message' => 'Error creating zip file.'], 500);
        }
    }
    public function createZipOnlyInspect($data, $checkpoint_name,$excel){
        $zip = new ZipArchive();
        $zipFileName = $checkpoint_name .'.zip';
        if ($zip->open(public_path($zipFileName), ZipArchive::CREATE) === TRUE) {
            $filesToZip = [public_path($data)];
            $filesToZip[] = storage_path('app').$excel;
            foreach ($filesToZip as $file){
                $zip->addFile($file, basename($file));
            }
            $zip->close();

            return response()->download(public_path($zipFileName))->deleteFileAfterSend(true);
        }else{
            return response()->json(['message' => 'Error creating zip file.'], 500);
        }
    }
}
