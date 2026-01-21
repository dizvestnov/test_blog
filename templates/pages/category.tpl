{extends "layouts/main.tpl"}

{block name="content"}
    {include file="includes/category_block.tpl" 
             category=$category 
             posts=$posts
             showViewAll=false
             showDescription=true
             pagination=true
             total=$total
             perPage=$perPage
             currentPage=$currentPage
             sortBy=$sortBy}
{/block}
