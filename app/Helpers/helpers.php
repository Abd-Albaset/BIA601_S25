<?php

use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;


if (!function_exists('saveImg')) {
    /**
     * حفظ صورة باسم فريد ومنظّف داخل مجلد محدد في القرص العام (public)
     *
     * @param UploadedFile $file
     * @param string $savePath
     * @return false|string  المسار النهائي (storage/...) أو false عند الفشل
     */
    function saveImg(UploadedFile $file, string $savePath)
    {
        $originalName = $file->getClientOriginalName();
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);

        $baseName = pathinfo($originalName, PATHINFO_FILENAME);
        $baseName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $baseName);

        $timestamp = Carbon::now()->format('YmdHis');
        $newFileName = "{$baseName}_{$timestamp}.{$extension}";

        $stored = $file->storeAs($savePath, $newFileName, 'public');

        return $stored ? "storage/{$savePath}/{$newFileName}" : false;
    }
}

if (!function_exists('deleteImg')) {

    function deleteImg(?string $path): bool
    {
        if (!$path) {
            return false;
        }

        $relativePath = str_replace('storage/', '', $path);

        return Storage::disk('public')->delete($relativePath);
    }
}

