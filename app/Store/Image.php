<?php

namespace App\Store;

use App\Store;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

abstract class Image extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'type',
        'size',
        'width',
        'height',
    ];

    public static function booted()
    {
        static::creating(function ($model) {
            $model->id = (string) Str::uuid();
        });
    }

    public function getFilename()
    {
        return implode(DIRECTORY_SEPARATOR, [
            substr($this->id, 0, 2),
            $this->id,
        ]);
    }

    public function getUrl()
    {
        return Storage::url(Storage::disk('images')->path($this->getFilename()));
    }

    public static function upload(string $filename): static
    {
        if (!file_exists($filename)) {
            throw new \RuntimeException("File '{$filename}' does not exist");
        }

        if (!is_readable($filename)) {
            throw new \RuntimeException("File '{$filename}' is not readable");
        }

        $image = Store::imageManager()->read($filename);

        $instance = static::create([
            'type' => mime_content_type($filename),
            'size' => filesize($filename),
            'width' => $image->width(),
            'height' => $image->height(),
        ]);

        try {

            Storage::disk('images')->put($instance->getFilename(), (string) $image->encode());

        } catch (\Exception $e) {

            $instance->delete();

            throw $e;

        }

        return $instance;
    }

}
