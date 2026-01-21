<article class="post-card">
    {if $post->getImage()}
        <a href="/post/{$post->getId()}" class="post-image-link">
            {assign var=imageUrl value=$post->getImage()}
            {if $imageUrl|startswith:"http://" || $imageUrl|startswith:"https://"}
                <img src="{$imageUrl|escape}" alt="{$post->getTitle()|escape}">
            {else}
                <img src="/{$imageUrl|escape}" alt="{$post->getTitle()|escape}">
            {/if}
        </a>
    {/if}
    <h3><a href="/post/{$post->getId()}" class="post-title-link">{$post->getTitle()|escape}</a></h3>
    <p class="post-meta">{$post->getCreatedAt()|escape} · {$post->getViewsCount()} views</p>
    <p>{$post->getDescription()|escape}</p>
    <a href="/post/{$post->getId()}" class="post-read-link">Read more</a>
</article>
