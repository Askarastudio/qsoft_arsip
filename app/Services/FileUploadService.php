<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    /**
     * Upload file and return storage path
     * 
     * @param UploadedFile $file
     * @param string $directory Base directory (default: 'arsip')
     * @return string Storage path
     */
    public function upload(UploadedFile $file, string $directory = 'arsip'): string
    {
        $filename = $this->generateUniqueFilename($file);
        $path = $this->getOrganizedPath($directory);
        
        // Store file in organized path
        $fullPath = $file->storeAs($path, $filename, 'public');
        
        return $fullPath;
    }

    /**
     * Delete file from storage
     * 
     * @param string|null $path Storage path
     * @return bool Success status
     */
    public function delete(?string $path): bool
    {
        if (empty($path)) {
            return false;
        }

        try {
            if (Storage::disk('public')->exists($path)) {
                return Storage::disk('public')->delete($path);
            }
            return false;
        } catch (\Exception $e) {
            \Log::error('File deletion failed', [
                'path' => $path,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Generate unique filename
     * 
     * @param UploadedFile $file
     * @return string Unique filename with extension
     */
    protected function generateUniqueFilename(UploadedFile $file): string
    {
        $timestamp = time();
        $randomString = Str::random(6);
        $extension = $file->getClientOriginalExtension();
        
        return "{$timestamp}_{$randomString}.{$extension}";
    }

    /**
     * Get organized path by date (year/month)
     * 
     * @param string $baseDirectory
     * @return string Path with year/month subdirectories
     */
    protected function getOrganizedPath(string $baseDirectory): string
    {
        $year = date('Y');
        $month = date('m');
        
        return "{$baseDirectory}/{$year}/{$month}";
    }

    /**
     * Get file size in human readable format
     * 
     * @param string $path Storage path
     * @return string File size (e.g., "2.5 MB")
     */
    public function getFileSize(string $path): string
    {
        try {
            if (!Storage::disk('public')->exists($path)) {
                return '0 B';
            }

            $bytes = Storage::disk('public')->size($path);
            
            if ($bytes >= 1073741824) {
                return number_format($bytes / 1073741824, 2) . ' GB';
            } elseif ($bytes >= 1048576) {
                return number_format($bytes / 1048576, 2) . ' MB';
            } elseif ($bytes >= 1024) {
                return number_format($bytes / 1024, 2) . ' KB';
            } else {
                return $bytes . ' B';
            }
        } catch (\Exception $e) {
            return '0 B';
        }
    }

    /**
     * Check if file exists in storage
     * 
     * @param string|null $path Storage path
     * @return bool
     */
    public function exists(?string $path): bool
    {
        if (empty($path)) {
            return false;
        }

        return Storage::disk('public')->exists($path);
    }

    /**
     * Get full URL for file
     * 
     * @param string|null $path Storage path
     * @return string|null
     */
    public function getUrl(?string $path): ?string
    {
        if (empty($path) || !$this->exists($path)) {
            return null;
        }

        return Storage::disk('public')->url($path);
    }
}
