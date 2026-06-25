<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        // Remove old placeholder rows that pointed to demo assets (not real uploads)
        Gallery::where('image_path', 'like', 'website/assets/images/%')->delete();

        $directory = public_path('uploads/galleries');

        if (!is_dir($directory)) {
            return;
        }

        // Pick up every real image uploaded to public/uploads/galleries
        $files = glob($directory . DIRECTORY_SEPARATOR . '*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);

        if ($files === false) {
            return;
        }

        // Keep a stable display order (oldest filename first)
        sort($files);

        foreach ($files as $file) {
            $fileName = basename($file);
            $imagePath = 'uploads/galleries/' . $fileName;

            Gallery::updateOrCreate(
                ['image_path' => $imagePath],
                [
                    'title' => 'Saraswati Hospital',
                    'is_active' => true,
                ]
            );
        }
    }
}
