<?php

/**
 * Runtime polyfills for minimal PHP WASI builds (e.g. Wasmer Edge php/php 8.3.4)
 * that rely on symfony/polyfill-mbstring without ext-mbstring.
 */
if (! function_exists('mb_split')) {
    /**
     * Split a multibyte string using a regular expression pattern.
     *
     * @return list<string>|false
     */
    function mb_split(string $pattern, string $string, int $limit = -1): array|false
    {
        $delimiter = "\x01";
        $escaped = str_replace($delimiter, '\\' . $delimiter, $pattern);
        $regex = $delimiter . $escaped . $delimiter . 'u';

        $result = @preg_split($regex, $string, $limit);

        return $result === false ? false : $result;
    }
}
