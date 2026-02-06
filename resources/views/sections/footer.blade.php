<footer class="content-info bg-primary text-cream border-t-4 border-secondary mt-16">
  {{-- Decorative Art Deco Border --}}
  <div class="deco-border h-2 bg-gradient-to-r from-secondary via-light-gold to-secondary"></div>

  <div class="container mx-auto px-4 py-12">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
      {{-- About Column --}}
      <div class="footer-widget">
        <h3 class="font-heading text-xl text-secondary mb-4 pb-2 border-b border-light-gold">About {!! $siteName !!}</h3>
        @php($has_widget_1 = dynamic_sidebar('sidebar-footer-1'))
        @if(!$has_widget_1)
          <p class="text-cream/80 text-sm leading-relaxed">Your trusted source for news, analysis, and insights across politics, business, technology, sports, and culture.</p>
        @endif
      </div>
      
      {{-- Quick Links --}}
      <div class="footer-widget">
        <h3 class="font-heading text-xl text-secondary mb-4 pb-2 border-b border-light-gold">Quick Links</h3>
        @php($has_widget_2 = dynamic_sidebar('sidebar-footer-2'))
        @if(!$has_widget_2 && has_nav_menu('primary_navigation'))
          {!! wp_nav_menu([
            'theme_location' => 'primary_navigation',
            'menu_class' => 'space-y-2 text-sm',
            'echo' => false,
            'container' => 'nav',
            'container_class' => 'footer-menu',
            'depth' => 1,
            'items_wrap' => '<ul class="%2$s">%3$s</ul>',
          ]) !!}
        @endif
      </div>
      
      {{-- Categories --}}
      <div class="footer-widget">
        <h3 class="font-heading text-xl text-secondary mb-4 pb-2 border-b border-light-gold">Categories</h3>
        @php($has_widget_3 = dynamic_sidebar('sidebar-footer-3'))
        @if(!$has_widget_3)
          <ul class="space-y-2 text-sm">
            @php($categories = get_categories(['hide_empty' => true, 'exclude' => [1]]))
            @foreach($categories as $category)
              <li>
                <a href="{{ get_category_link($category->term_id) }}" class="text-cream/80 hover:text-secondary transition-colors flex items-center">
                  <span class="mr-2 text-secondary">▸</span>
                  {{ $category->name }}
                  <span class="ml-auto text-xs text-cream/60">({{ $category->count }})</span>
                </a>
              </li>
            @endforeach
          </ul>
        @endif
      </div>
      
      {{-- Newsletter / Social --}}
      <div class="footer-widget">
        <h3 class="font-heading text-xl text-secondary mb-4 pb-2 border-b border-light-gold">Stay Connected</h3>
        <p class="text-cream/80 text-sm mb-4">Subscribe to our newsletter for the latest updates.</p>
        <div class="space-y-4">
          @if(has_nav_menu('social_navigation'))
            <nav class="social-menu" aria-label="{{ wp_get_nav_menu_name('social_navigation') }}">
              {!! wp_nav_menu([
                'theme_location' => 'social_navigation',
                'menu_class' => 'flex gap-3',
                'echo' => false,
                'container' => false,
                'depth' => 1,
              ]) !!}
            </nav>
          @else
            <div class="flex gap-3">
              <a href="#" class="w-10 h-10 flex items-center justify-center bg-cream/10 hover:bg-secondary hover:text-primary rounded-full transition-all" aria-label="Facebook">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
              </a>
              <a href="#" class="w-10 h-10 flex items-center justify-center bg-cream/10 hover:bg-secondary hover:text-primary rounded-full transition-all" aria-label="Twitter">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
              </a>
              <a href="#" class="w-10 h-10 flex items-center justify-center bg-cream/10 hover:bg-secondary hover:text-primary rounded-full transition-all" aria-label="LinkedIn">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
              </a>
            </div>
          @endif
        </div>
      </div>
    </div>

    {{-- Footer Bottom --}}
    <div class="footer-bottom border-t border-light-gold pt-8 text-center">
      <div class="site-info text-sm">
        @if (has_nav_menu('footer_navigation'))
          <nav class="footer-nav mb-4" aria-label="{{ wp_get_nav_menu_name('footer_navigation') }}">
            {!! wp_nav_menu([
              'theme_location' => 'footer_navigation', 
              'menu_class' => 'flex flex-wrap justify-center gap-4 font-accent text-xs uppercase tracking-wider', 
              'echo' => false,
              'container' => false
            ]) !!}
          </nav>
        @endif
        
        <p class="copyright font-accent text-cream/80">
          &copy; {{ date('Y') }} <a href="{{ home_url('/') }}" class="hover:text-secondary transition-colors">{!! $siteName !!}</a>. All rights reserved.
        </p>
        
        <p class="credits text-xs text-cream/60 mt-2">
          Powered by <a href="https://wordpress.org" class="hover:text-secondary transition-colors" target="_blank" rel="noopener">WordPress</a> | <a href="https://tomkiernan.co.uk" target="_blank" rel="noopener" class="hover:text-secondary transition-colors">Theme by Tom Kiernan</a>
        </p>
      </div>
    </div>
  </div>
</footer>
