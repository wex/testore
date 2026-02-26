<?php

namespace App\Store;

use App\Store;
use App\Models\Category;
use App\Models\Image;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

abstract class Product extends Model
{
    protected $fillable = [
        'state',
        'sku',
        'title',
        'description',
        'slug',
        'price',
        'vat',
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_product', 'product_id', 'category_id');
    }

    public function images()
    {
        return $this->belongsToMany(Image::class, 'product_image', 'product_id', 'image_id');
    }

    public function getPrice($withVat = null): int|float
    {
        if (is_null($withVat)) {
            $withVat = !config('store.show_net_prices', false);
        }

        $value = $this->price / config('store.price_divider', 100);

        if (config('store.use_net_prices', false)) {

            if ($withVat) {

                return $value * (1 + ($this->vat / 100));

            } else {

                return $value;

            }

        } else {

            if ($withVat) {

                return $value;

            } else {

                return $value / (1 + ($this->vat / 100));

            }

        }
    }

    public function getTax(): int|float
    {
        return $this->getPrice(true) - $this->getPrice(false);
    }

    public function getVat(): int|float
    {
        return $this->vat;
    }

    public function image(int $index = 0, ?int $width = null, ?int $height = null): ?string
    {
        $image = $this->images()->offset($index)->first();

        if (is_null($image)) {
            return null;
        }

        return Store::thumbnail(Storage::disk('images')->path($image->getFilename()), $width, $height);
    }
}
