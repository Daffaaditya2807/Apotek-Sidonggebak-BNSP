<div class="testimony">
    <blockquote>
        <img src="{{ asset('assets/landing/images/testi/' . $testimonial['image']) }}" 
             alt="{{ $testimonial['name'] }}" class="img-fluid w-25 mb-4 rounded-circle">
        <p>&ldquo;{{ $testimonial['content'] }}&rdquo;</p>
    </blockquote>
    <p>&mdash; {{ $testimonial['name'] }}</p>
</div>