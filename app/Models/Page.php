<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Carbon\Carbon;

class Page extends Model
{
    protected $fillable = ['slug', 'title', 'title_ar', 'content', 'content_ar', 'status'];

    public static function getPagesLocale(){
        $pages = self::all();
        if (App::isLocale('ar')) {
            return $pages->map(function($page){
                $page->title = $page->title_ar;
                $page->content = $page->content_ar;
                return $page;
            });
        }
        return $pages;
    }

    public static function getActivePagesLocale(){
        $pages = self::where('status', true)->get();
        if (App::isLocale('ar')) {
            return $pages->map(function($page){
                $page->title = $page->title_ar;
                $page->content = $page->content_ar;
                return $page;
            });
        }
        return $pages;
    }

    public function getCreatedAtLocalAttribute()
    {
        return Carbon::parse($this->attributes['created_at'])
            ->timezone(config('app.timezone_name'))
            ->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtLocalAttribute()
    {
        return Carbon::parse($this->attributes['updated_at'])
            ->timezone(config('app.timezone_name'))
            ->format('Y-m-d H:i:s');
    }
    
}
