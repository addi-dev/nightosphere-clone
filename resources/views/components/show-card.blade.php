{{-- resources/views/components/show-card.blade.php --}}
@props(['id','slug','title','image'])
<article
    class="w-grid-item us_animate_afc size_1x1 custom-link post-21758 us_portfolio type-us_portfolio status-publish has-post-thumbnail hentry us_portfolio_category-all"
    data-id="{{ $id }}" style="animation-delay: 0.1s">
    <div class="w-grid-item-h">
        <a class="w-grid-item-anchor"
            href="{{ $slug }}" target="_blank"
            rel="noopener" aria-label="{{ $title }}"></a>
        <div class="w-post-elm post_image usg_post_image_1 stretched">
            <img width="630" height="630"
                src="{{ $image }}"
                class="attachment-large size-large wp-post-image" alt="" loading="lazy" srcset="
                                  {{ url("images/shows/". $image) }}         630w,
                                  https://web.archive.org/web/20220925083619im_/https://nightosphere.net/storage/2021/11/EEEDD-min-300x300.png 300w,
                                  https://web.archive.org/web/20220925083619im_/https://nightosphere.net/storage/2021/11/EEEDD-min-150x150.png 150w
                                " sizes="(max-width: 630px) 100vw, 630px" />
        </div>
        <div class="w-vwrapper usg_vwrapper_1 align_center valign_top">
            <h4 class="w-post-elm post_title usg_post_title_1 align_center entry-title color_link_inherit">
                <a href="https://web.archive.org/web/20220925083619/https://nightosphere.net/blog/portfolio/eene/">{{ $title }}</a>
            </h4>
        </div>
    </div>
</article>