<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($staticUrls as $url)
    <url>
        <loc>{{ $url }}</loc>
        <changefreq>weekly</changefreq>
    </url>
@endforeach
@foreach ($categories as $category)
    <url>
        <loc>{{ url('/kategori/'.$category->slug) }}</loc>
        <lastmod>{{ $category->updated_at?->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
    </url>
@endforeach
@foreach ($vendors as $vendor)
    <url>
        <loc>{{ url('/mitra/'.$vendor->slug) }}</loc>
        <lastmod>{{ $vendor->updated_at?->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
    </url>
@endforeach
</urlset>
