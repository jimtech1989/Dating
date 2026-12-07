<?php

namespace App\Services\Media;

use App\Models\Media;
use App\Support\Tenancy\TenantContext;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Media pipeline (F-IMG-001…020 / F-HARD-004/005/030): uploads only, stored
 * above webroot in the tenant folder, served via signed URLs — never
 * hardcoded asset paths.
 */
class MediaService
{
    public const MAX_BYTES = 8 * 1024 * 1024; // F-VAL-030
    public const ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp'];

    /**
     * Store an upload with validation and metadata (F-IMG-003).
     * Alt text is required (F-IMG-010).
     */
    public function store(UploadedFile $file, string $altText, array $options = []): Media
    {
        abort_unless(in_array($file->getMimeType(), self::ALLOWED_MIMES, true), 422, 'Unsupported image type.');
        abort_if($file->getSize() > self::MAX_BYTES, 422, 'Image exceeds 8MB.');

        $folder = TenantContext::storageFolder().'/media/'.now()->format('Y/m');
        $path = $file->store($folder, 'local'); // above webroot (F-IMG-005)

        return Media::query()->create([
            'tenant_id' => TenantContext::id(),
            'disk' => 'local',
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getMimeType(),
            'size' => (int) $file->getSize(),
            'width' => @getimagesize($file->getRealPath())[0] ?? null,
            'height' => @getimagesize($file->getRealPath())[1] ?? null,
            'alt_text' => $altText,
            'caption' => $options['caption'] ?? null,
            'credit' => $options['credit'] ?? null,
            'tags' => $options['tags'] ?? [],
        ]);
    }

    /**
     * Signed URL for a media id (F-HARD-030). Callers must use this instead
     * of any hardcoded asset path.
     */
    public function url(?int $mediaId, int $expiresMinutes = 60): ?string
    {
        $media = $mediaId ? Media::query()->find($mediaId) : null;

        if ($media === null) {
            return null;
        }

        return Storage::temporaryUrl($media['path'], now()->addMinutes($expiresMinutes));
    }

    /** Replace an image and keep the revision (F-IMG-007/020). */
    public function replace(Media $media, UploadedFile $file, string $altText): Media
    {
        $new = $this->store($file, $altText, [
            'caption' => $media->caption,
            'credit' => $media->credit,
            'tags' => $media->tags,
        ]);

        $media->delete(); // soft delete keeps the revision trail

        return $new;
    }
}
