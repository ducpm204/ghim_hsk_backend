<?php

namespace App\Components;

use Closure;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class CommonComponent
{
    public static function uploadFile($folder, $file, $fileName)
    {
        try {
            // $storage = Storage::disk('public');

            // return $storage->put($folder, $file, $fileName);
            $storage = Storage::disk('public');

            return $storage->putFileAs($folder, $file, $fileName);
        } catch (Exception $exception) {
            return false;
        }

        return true;
    }

    public static function uploadFileName($extension = '')
    {
        return sha1(time().rand(0, 9999999)).'.'.$extension;
    }

    public static function uploadContent($folder, $content, $fileName)
    {
        try {
            $storage = Storage::disk('public');
            $path = $folder.'/'.$fileName;
            if ($storage->put($path, $content)) {
                return $path;
            }

            return false;
        } catch (Exception $exception) {
            return false;
        }
    }

    public static function deleteFile($folder, $nameFile)
    {
        try {
            return Storage::disk('public')->delete($folder.'/'.$nameFile);
        } catch (Exception $exception) {
            return false;
        }

        return true;
    }

    public static function readDocx($fullPath)
    {
        if (! file_exists($fullPath)) {
            return '';
        }
        $zip = new \ZipArchive;
        if ($zip->open($fullPath) === true) {
            if (($index = $zip->locateName('word/document.xml')) !== false) {
                $data = $zip->getFromIndex($index);
                $zip->close();
                $content = strip_tags($data);
                $content = html_entity_decode($content, ENT_QUOTES, 'UTF-8');

                return trim($content);
            }
            $zip->close();
        }

        return '';
    }

    public static function readXlsx($fullPath)
    {
        if (! file_exists($fullPath)) {
            return '';
        }
        $zip = new \ZipArchive;
        if ($zip->open($fullPath) === true) {
            if (($index = $zip->locateName('xl/sharedStrings.xml')) !== false) {
                $data = $zip->getFromIndex($index);
                $zip->close();
                $content = strip_tags($data);
                $content = html_entity_decode($content, ENT_QUOTES, 'UTF-8');

                return trim($content);
            }
            $zip->close();
        }

        return '';
    }

    public static function readPdf($fullPath)
    {
        if (! file_exists($fullPath)) {
            return '';
        }
        $content = @file_get_contents($fullPath);
        if (! $content) {
            return '';
        }
        // Match streams
        preg_match_all("/\s*stream\s*(.*?)\s*endstream/is", $content, $matches);
        $result = '';
        foreach ($matches[1] as $stream) {
            $data = trim($stream);
            $decompressed = @gzuncompress($data);
            if ($decompressed === false) {
                $decompressed = @gzinflate(substr($data, 2, -4));
                if ($decompressed === false) {
                    $decompressed = $data;
                }
            }
            preg_match_all("/\[(.*?)\]\s*TJ/is", $decompressed, $tjMatches);
            foreach ($tjMatches[1] as $match) {
                preg_match_all("/\((.*?)\)/is", $match, $strMatches);
                $result .= implode('', $strMatches[1]).' ';
            }
            preg_match_all("/\((.*?)\)\s*Tj/is", $decompressed, $tjSingleMatches);
            foreach ($tjSingleMatches[1] as $match) {
                $result .= $match.' ';
            }
        }
        $result = str_replace(['\\(', '\\)', '\\\\'], ['(', ')', '\\'], $result);

        return trim($result);
    }

    public static function chunkText(string $text, int $chunkSize = 1000, int $overlap = 200): array
    {
        $chunks = [];
        $length = mb_strlen($text);
        if ($length <= $chunkSize) {
            return [$text];
        }

        $startIndex = 0;
        while ($startIndex < $length) {
            $chunk = mb_substr($text, $startIndex, $chunkSize);
            $chunks[] = $chunk;
            $startIndex += ($chunkSize - $overlap);
        }

        return $chunks;
    }

    public static function extractTextFromFile($fullPath, $extension)
    {
        $extension = strtolower($extension);
        if ($extension === 'docx' || $extension === 'doc') {
            return self::readDocx($fullPath);
        }
        if ($extension === 'xlsx' || $extension === 'xls') {
            return self::readXlsx($fullPath);
        }
        if ($extension === 'pdf') {
            return self::readPdf($fullPath);
        }
        if (in_array($extension, ['txt', 'csv', 'json', 'xml', 'md', 'html'])) {
            return @file_get_contents($fullPath) ?: '';
        }

        return '';
    }

    public static function getFullUrl($blob)
    {
        return Storage::disk('public')->url($blob);
        $_signature = self::getSASForBlob(env('AZURE_STORAGE_NAME'), env('AZURE_STORAGE_CONTAINER'), $blob, 'b', 'r', env('AZURE_STORAGE_KEY'));
        $_blobUrl = self::getBlobUrl(env('AZURE_STORAGE_NAME'), env('AZURE_STORAGE_CONTAINER'), $blob, 'b', 'r', $_signature);

        return $_blobUrl;
    }

    public static function getSASForBlob($accountName, $container, $blob, $resourceType, $permissions, $key)
    {
        $_arraysign = [];
        $_arraysign[] = $permissions;
        $_arraysign[] = '';
        $_arraysign[] = gmdate("Y-m-d\TH:i:s\Z", strtotime('+ 24 hour'));
        $_arraysign[] = '/'.$accountName.'/'.$container.'/'.$blob;
        $_arraysign[] = '';
        $_arraysign[] = '2014-02-14'; // the API version is now required
        $_arraysign[] = '';
        $_arraysign[] = '';
        $_arraysign[] = '';
        $_arraysign[] = '';
        $_arraysign[] = '';

        $_str2sign = implode("\n", $_arraysign);

        return base64_encode(
            hash_hmac('sha256', urldecode(utf8_encode($_str2sign)), base64_decode($key), true)
        );
    }

    public static function getBlobUrl($accountName, $container, $blob, $resourceType, $permissions, $_signature)
    {
        $_parts = [];
        $expiry = gmdate("Y-m-d\TH:i:s\Z", strtotime('+ 24 hour'));
        $_parts[] = (! empty($expiry)) ? 'se='.urlencode($expiry) : '';
        $_parts[] = 'sr='.$resourceType;
        $_parts[] = (! empty($permissions)) ? 'sp='.$permissions : '';
        $_parts[] = 'sig='.urlencode($_signature);
        $_parts[] = 'sv=2014-02-14';

        /* Create the signed blob URL */
        $accountName = 'https://'.$accountName.'.blob.core.windows.net/';
        $finalUrlPath = (env('ASSET_CDN_URL') !== null) ? env('ASSET_CDN_URL') : $accountName;

        $_url = $finalUrlPath
            .$container.'/'
            .$blob.'?'
            .implode('&', $_parts);

        return $_url;
    }

    public static function urlencode($string)
    {
        $encoded = rawurlencode($string);
        $encoded = str_replace('%7E', '~', $encoded);

        return $encoded;
    }

    public static function newListLimit($query)
    {
        $newSizeLimit = 20;
        $arrPageSize = [20, 50, 100];
        if (isset($query['limit_page'])) {
            $newSizeLimit = (($query['limit_page'] === '') || ! in_array($query['limit_page'], $arrPageSize)) ? $newSizeLimit : $query['limit_page'];
        }
        if (((isset($query['limit_page']))) && (! empty($query->query('limit_page')))) {
            $newSizeLimit = (! in_array($query->query('limit_page'), $arrPageSize)) ? $newSizeLimit : $query->query('limit_page');
        }

        return $newSizeLimit;
    }

    public static function newListLimitForUser(array $query): int
    {
        $perPage = filter_var($query['per_page'] ?? 10, FILTER_VALIDATE_INT);

        return in_array($perPage, [10, 20, 50, 100], true) ? $perPage : 10;
    }

    public static function checkPaginatorList($query)
    {
        if ($query->currentPage() > $query->lastPage()) {
            return true;
        }

        return false;
    }

    /**
     * [escapeLikeSentence description]
     *
     * @param  [type]  $str    :search conditions
     * @param  bool  $before  : add % before
     * @param  bool  $after  : add % after
     * @return [type]          [description]
     */
    public static function escapeLikeSentence(string $column, string $str, bool $before = true, bool $after = true): Closure
    {
        $result = str_replace('\\', '\\\\', self::mbTrim($str)); // \ -> \\
        $result = str_replace('%', '\%', $result); // % -> \%
        $result = str_replace('_', '\_', $result); // _ -> \_

        $pattern = (($before) ? '%' : '').$result.(($after) ? '%' : '');

        return static function (Builder $query) use ($column, $pattern): void {
            $column = $query->getQuery()->getGrammar()->wrap($column);
            $query->whereRaw("$column LIKE ? ESCAPE ?", [$pattern, '\\']);
        };
    }

    public static function handleSearchQuery($str, $before = true, $after = true)
    {
        $result = str_replace('\\', '\\\\', self::mbTrim($str)); // \ -> \\
        $result = str_replace('%', '\%', $result); // % -> \%
        $result = str_replace('_', '\_', $result); // _ -> \_

        return (($before) ? '%' : '').$result.(($after) ? '%' : '');
    }

    public static function mbTrim($string)
    {
        $whitespace = '[\s\0\x0b\p{Zs}\p{Zl}\p{Zp}]';
        $ret = preg_replace(sprintf('/(^%s+|%s+$)/u', $whitespace, $whitespace), '', $string);

        return $ret;
    }

    public static function generateRandomString($length = 10)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomString;
    }

    public static function moveFile($path, $from, $to): void
    {
        if (! Storage::disk('public')->exists($from)) {
            return;
        }

        if (! Storage::disk('public')->exists($to)) {

            Storage::disk('public')->makeDirectory($path);

            Storage::disk('public')->move($from, $to);
        }
    }
}
