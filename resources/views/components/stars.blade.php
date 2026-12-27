@props(['rating'])
<span class="stars" role="img" aria-label="{{ $rating }} out of 5 stars">{{ str_repeat('★', (int) round($rating)) }}{{ str_repeat('☆', 5 - (int) round($rating)) }}</span>
