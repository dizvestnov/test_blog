<section class="category-block">
    <div class="container">
        <div class="category-header">
            {if $showViewAll|default:false}
                <h2>{$category->getName()|escape}</h2>
            {else}
                <h1>{$category->getName()|escape}</h1>
            {/if}
            {if $showViewAll|default:false}
                <a class="category-view-all" href="/category/{$category->getId()}">View All</a>
            {/if}
        </div>
        
        {if $showDescription|default:false}
            <p class="category-description">{$category->getDescription()|escape}</p>
        {/if}
        
        {if isset($sortBy)}
            <div class="sort-tabs">
                <a href="/category/{$category->getId()}?sort=date&page=1" 
                   class="sort-tab {if $sortBy == 'date'}active{/if}">
                    By date
                </a>
                <a href="/category/{$category->getId()}?sort=views&page=1" 
                   class="sort-tab {if $sortBy == 'views'}active{/if}">
                    By views
                </a>
            </div>
        {/if}
        
        <div class="posts-grid">
            {foreach from=$posts item=post}
                {include file="includes/post_card.tpl" post=$post}
            {/foreach}
        </div>
        
        {if $pagination|default:false}
            {include file="includes/pagination.tpl" 
                     categoryId=$category->getId() 
                     total=$total 
                     perPage=$perPage 
                     currentPage=$currentPage
                     sortBy=$sortBy|default:'date'}
        {/if}
    </div>
</section>
