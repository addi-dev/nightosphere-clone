{{-- resources/views/components/show-grid.blade.php --}}
@props(['shows'])
<div>
    @foreach ($shows as $show)
        <x-show-card :id="$show['id']" :slug="$show['slug']" :title="$show['title_original']" :image="$show['cover_image'] "/>
    @endforeach
</div>