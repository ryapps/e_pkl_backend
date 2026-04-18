<?php

namespace App\Helpers;

use Illuminate\Pagination\LengthAwarePaginator;

class PaginateHelper
{
    /**
     * 
     * @param LengthAwarePaginator $paginator
     * @return array
     */
    public static function getPaginate(LengthAwarePaginator $paginator): array
    {
        return [
            'path' => self::path($paginator),
            'per_page' => self::perPage($paginator),
            'current_page' => self::currentPage($paginator),
            'total' => self::total($paginator),
            'last_page' => self::lastPage($paginator),
            'next_page_url' => self::nextPageUrl($paginator),
            'prev_page_url' => self::previousPageUrl($paginator),
            'from' => self::from($paginator),
            'to' => self::to($paginator)
        ];
    }

    /**
     * 
     * @param LengthAwarePaginator $paginator
     * @return string
     */
    public static function path(LengthAwarePaginator $paginator): string
    {
        return $paginator->path();
    }

    /**
     * 
     * @param LengthAwarePaginator $paginator
     * @return int
     */
    public static function perPage(LengthAwarePaginator $paginator): int
    {
        return $paginator->perPage();
    }

    /**
     * 
     * @param LengthAwarePaginator $paginator
     * @return int
     */
    public static function currentPage(LengthAwarePaginator $paginator): int
    {
        return $paginator->currentPage();
    }

    /**
     * 
     * @param LengthAwarePaginator $paginator
     * @return int
     */
    public static function total(LengthAwarePaginator $paginator): int
    {
        return $paginator->total();
    }

    /**
     * 
     * @param LengthAwarePaginator $paginator
     * @return int
     */
    public static function lastPage(LengthAwarePaginator $paginator): int
    {
        return $paginator->lastPage();
    }

    /**
     * 
     * @param LengthAwarePaginator $paginator
     * @return string|null
     */
    public static function nextPageUrl(LengthAwarePaginator $paginator): string|null
    {
        return $paginator->nextPageUrl();
    }

    /**
     * 
     * @param LengthAwarePaginator $paginator
     * @return string|null
     */
    public static function previousPageUrl(LengthAwarePaginator $paginator): string|null
    {
        return $paginator->previousPageUrl();
    }
    
    /**
     * 
     * @param LengthAwarePaginator $paginator
     * @return int|null
     */
    public static function from(LengthAwarePaginator $paginator): int|null
    {
        return $paginator->firstItem();
    }
    
    /**
     * 
     * @param LengthAwarePaginator $paginator
     * @return int|null
     */
    public static function to(LengthAwarePaginator $paginator): int|null
    {
        return $paginator->lastItem();
    }
}