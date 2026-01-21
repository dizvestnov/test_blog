<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    {* Основные SEO мета-теги *}
    <title>{$seo.title|default:"Blogy - Блог о технологиях и разработке"}</title>
    <meta name="description" content="{$seo.description|default:"Блог о технологиях, разработке и программировании. Полезные статьи и материалы для разработчиков."}">
    {if isset($seo.keywords)}
        <meta name="keywords" content="{$seo.keywords|escape}">
    {/if}
    
    {* Open Graph для соцсетей *}
    <meta property="og:title" content="{$seo.title|default:"Blogy - Блог о технологиях и разработке"}">
    <meta property="og:description" content="{$seo.description|default:"Блог о технологиях, разработке и программировании"}">
    <meta property="og:type" content="{$seo.og_type|default:"website"}">
    <meta property="og:url" content="{$seo.canonical|default:$smarty.server.REQUEST_URI}">
    {if isset($seo.image)}
        <meta property="og:image" content="{$seo.image|escape}">
    {/if}
    
    {* Twitter Card *}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{$seo.title|default:"Blogy - Блог о технологиях и разработке"}">
    <meta name="twitter:description" content="{$seo.description|default:"Блог о технологиях, разработке и программировании"}">
    {if isset($seo.image)}
        <meta name="twitter:image" content="{$seo.image|escape}">
    {/if}
    
    {* Canonical URL *}
    {if isset($seo.canonical)}
        <link rel="canonical" href="{$seo.canonical|escape}">
    {/if}
    
    <link rel="stylesheet" href="/css/main.css">
    
    {* Структурированные данные JSON-LD *}
    {if isset($seo.schema)}
        <script type="application/ld+json">
        {$seo.schema|@json_encode nofilter}
        </script>
    {/if}
</head>
<body>
    {include file="includes/header.tpl"}
    
    <main>
        {block name="content"}{/block}
    </main>
    
    {include file="includes/footer.tpl"}
</body>
</html>
