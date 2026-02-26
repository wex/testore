<?php

namespace App;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

abstract class Store
{
    public static $events = [];

    public static $cartHasChanged = false;

    private static ?Category $category = null;
    private static ?Product $product = null;
    private static ?ImageManager $imageManager = null;

    public static function cartUpdated()
    {
        static::$events[] = 'cart.updated';
        static::$cartHasChanged = true;
    }

    public static function formatMoney($value)
    {
        // @todo add support for somekind of currency abstraction
        return number_format($value, 2, ',', ' ') . '&nbsp;&euro;';
    }

    public static function formatPercent($value)
    {
        $rounded = round($value, 1);
        return str_replace('.', ',', "{$rounded}") . '&nbsp;%';
    }

    public static function category(?Category $category = null): ?Category
    {
        if (!is_null($category)) {
            static::$category = $category;
        }

        return static::$category;
    }

    public static function product(?Product $product = null): ?Product
    {
        if (!is_null($product)) {
            static::$product = $product;
        }

        return static::$product;
    }

    public static function cart(): Cart
    {
        return Cart::get();
    }

    public static function imageManager()
    {
        if (is_null(static::$imageManager)) {
            static::$imageManager = new ImageManager(new Driver());
        }

        return static::$imageManager;
    }

    public static function thumbnail(string $image, ?int $width = null, ?int $height = null)
    {
        $wantedWidth = $width ?? 0;
        $wantedHeight = $height ?? 0;

        $hash = sha1($image);
        $path = implode(DIRECTORY_SEPARATOR, [
            'thumbs',
            substr($hash, 0, 2),
            "{$wantedWidth}_{$wantedHeight}_{$hash}",
        ]);

        if (!file_exists($path)) {

            $source = static::imageManager()->read($image);
            $source->scaleDown($width, $height);
            $thumb = $source->toWebp(75, true);
            Storage::disk('images')->put($path, (string) $thumb);

        }

        // @todo make "images/" not to be hardcoded
        return Storage::url("images/{$path}");
    }
}
