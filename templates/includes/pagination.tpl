{if $total > $perPage}
    {math equation="ceil(x / y)" x=$total y=$perPage assign=totalPages}
    <div class="pagination">
        {section name=page start=1 loop=$totalPages+1 step=1}
            {assign var=pageNum value=$smarty.section.page.index}
            {if $pageNum == $currentPage}
                <span class="page active">{$pageNum}</span>
            {else}
                <a class="page" href="/category/{$categoryId}?page={$pageNum}&sort={$sortBy}">{$pageNum}</a>
            {/if}
        {/section}
    </div>
{/if}
