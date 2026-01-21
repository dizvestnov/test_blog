{extends "layouts/main.tpl"}

{block name="content"}
    <section class="post-content">
        <div class="container">
            <h1>{$post->getTitle()|escape}</h1>
            <p class="post-meta">{$post->getCreatedAt()|escape} · {$post->getViewsCount()} views</p>
            {if $post->getImage()}
                {assign var=imageUrl value=$post->getImage()}
                {if $imageUrl|startswith:"http://" || $imageUrl|startswith:"https://"}
                    <img src="{$imageUrl|escape}" alt="{$post->getTitle()|escape}" class="post-image">
                {else}
                    <img src="/{$imageUrl|escape}" alt="{$post->getTitle()|escape}" class="post-image">
                {/if}
            {/if}
            <p class="post-description">{$post->getDescription()|escape}</p>
            <div class="post-body">
                {$post->getContent()|escape}
            </div>
        </div>
    </section>

    {if $similarPosts|count > 0}
        <section class="similar-posts">
            <div class="container">
                <h3>Similar posts</h3>
                <div class="posts-grid">
                    {foreach from=$similarPosts item=similarPost}
                        <article class="post-card">
                            {if $similarPost->getImage()}
                                <a href="/post/{$similarPost->getId()}" class="post-image-link">
                                    {assign var=imageUrl value=$similarPost->getImage()}
                                    {if $imageUrl|startswith:"http://" || $imageUrl|startswith:"https://"}
                                        <img src="{$imageUrl|escape}" alt="{$similarPost->getTitle()|escape}">
                                    {else}
                                        <img src="/{$imageUrl|escape}" alt="{$similarPost->getTitle()|escape}">
                                    {/if}
                                </a>
                            {/if}
                            <h4><a href="/post/{$similarPost->getId()}" class="post-title-link">{$similarPost->getTitle()|escape}</a></h4>
                            <p class="post-meta">{$similarPost->getCreatedAt()|escape}</p>
                            <a href="/post/{$similarPost->getId()}" class="post-read-link">Read more</a>
                        </article>
                    {/foreach}
                </div>
            </div>
        </section>
    {/if}
{/block}
