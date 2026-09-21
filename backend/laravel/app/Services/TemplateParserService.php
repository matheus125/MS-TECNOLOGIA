<?php

namespace App\Services;

class TemplateParserService
{
    public function parse(string $content, array $variables): string
    {
        $replace = [];

        foreach ($variables as $key => $value) {
            $replace['{{'.$key.'}}'] = (string) ($value ?? '');
        }

        return strtr($content, $replace);
    }
}

