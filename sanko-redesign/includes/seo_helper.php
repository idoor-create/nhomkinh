<?php
declare(strict_types=1);

function seo_tags(string $title, string $description = '', string $image = ''): string
{
    $title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $description = htmlspecialchars($description, ENT_QUOTES, 'UTF-8');
    $imageTag = $image ? '<meta property="og:image" content="' . htmlspecialchars($image, ENT_QUOTES, 'UTF-8') . '">' : '';
    return "<title>{$title}</title>\n<meta name=\"description\" content=\"{$description}\">\n<meta property=\"og:title\" content=\"{$title}\">\n<meta property=\"og:description\" content=\"{$description}\">\n{$imageTag}";
}
