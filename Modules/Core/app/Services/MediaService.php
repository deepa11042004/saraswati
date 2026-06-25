<?php

namespace Modules\Core\Services;

use Modules\Core\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class MediaService
{
    /**
     * Store a file directly in the public directory and create a Media record.
     *
     * @param UploadedFile $file The uploaded file.
     * @param Model $model The model to attach the media to (e.g., Doctor, Patient).
     * @param string $collectionName The collection group name (e.g., 'certificates').
     * @return Media The created Media model.
     */
    public function storeMedia(UploadedFile $file, Model $model, string $collectionName = 'default'): Media
    {
        // Determine base upload directory: public/uploads/media/{model_type}/{model_id}/{collection_name}
        $modelBasename = strtolower(class_basename($model));
        $uploadDir = "uploads/media/{$modelBasename}/{$model->id}/{$collectionName}";
        
        $publicUploadPath = public_path($uploadDir);

        // Ensure the directory exists
        if (!File::exists($publicUploadPath)) {
            File::makeDirectory($publicUploadPath, 0755, true);
        }

        // Generate a safe unique filename to prevent overrides
        $originalName = $file->getClientOriginalName();
        $safeName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME));
        $extension = $file->getClientOriginalExtension();
        $fileNameToStore = $safeName . '_' . time() . '.' . $extension;

        // Move the file to the public directory
        $file->move($publicUploadPath, $fileNameToStore);

        // Determine file type category (Image vs PDF vs Other)
        $mimeType = File::mimeType($publicUploadPath . '/' . $fileNameToStore);
        $fileType = 'Other';
        if (Str::startsWith($mimeType, 'image/')) {
            $fileType = 'Image';
        } elseif ($mimeType === 'application/pdf') {
            $fileType = 'PDF';
        }

        // Create the polymorphic record
        return $model->media()->create([
            'file_name'       => $originalName,
            'file_path'       => $uploadDir . '/' . $fileNameToStore, // Relative path from public root
            'file_type'       => $fileType,
            'file_size'       => File::size($publicUploadPath . '/' . $fileNameToStore),
            'collection_name' => $collectionName,
        ]);
    }

    /**
     * Get all media for a model, optionally filtered by collection.
     */
    public function getMedia(Model $model, ?string $collectionName = null)
    {
        $query = $model->media();
        
        if ($collectionName) {
            $query->where('collection_name', $collectionName);
        }

        return $query->get();
    }

    /**
     * Delete a specific media record and its physical file.
     */
    public function deleteMedia(Media $media): bool
    {
        $fullPath = public_path($media->file_path);
        
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }

        return $media->delete();
    }
}
