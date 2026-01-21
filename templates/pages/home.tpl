{extends "layouts/main.tpl"}

{block name="content"}
    <div class="container">
        <h1 class="page-title">Technology and Development Blog</h1>
    </div>
    
    {foreach from=$categoriesData item=catData}
        {include file="includes/category_block.tpl" 
                 category=$catData.category 
                 posts=$catData.posts
                 showViewAll=true
                 showDescription=false
                 pagination=false}
    {/foreach}
{/block}
