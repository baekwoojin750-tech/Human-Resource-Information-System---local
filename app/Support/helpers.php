<?php

if (! function_exists('fmIconClass')) {
    function fmIconClass(?string $mime): string
    {
        if (! $mime) return 'misc';
        if (str_contains($mime, 'pdf'))                                          return 'pdf';
        if (str_contains($mime, 'image'))                                        return 'img';
        if (str_contains($mime, 'word')  || str_contains($mime, 'document'))    return 'doc';
        if (str_contains($mime, 'sheet') || str_contains($mime, 'excel'))       return 'xls';
        if (str_contains($mime, 'zip')   || str_contains($mime, 'compress'))    return 'zip';
        return 'misc';
    }
}

if (! function_exists('fmIconEmoji')) {
    function fmIconEmoji(?string $mime): string
    {
        if (! $mime) return '📄';
        if (str_contains($mime, 'pdf'))                                          return '📕';
        if (str_contains($mime, 'image'))                                        return '🖼️';
        if (str_contains($mime, 'word')  || str_contains($mime, 'document'))    return '📝';
        if (str_contains($mime, 'sheet') || str_contains($mime, 'excel'))       return '📊';
        if (str_contains($mime, 'zip')   || str_contains($mime, 'compress'))    return '🗜️';
        if (str_contains($mime, 'video'))                                        return '🎥';
        if (str_contains($mime, 'audio'))                                        return '🎵';
        return '📄';
    }
}

if (! function_exists('fmFormatSize')) {
    function fmFormatSize(int $bytes): string
    {
        if ($bytes >= 1073741824) return number_format($bytes / 1073741824, 2) . ' GB';
        if ($bytes >= 1048576)    return number_format($bytes / 1048576, 2)    . ' MB';
        if ($bytes >= 1024)       return number_format($bytes / 1024, 2)       . ' KB';
        return $bytes . ' B';
    }
}