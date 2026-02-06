<header class="banner bg-primary text-cream border-b-4 border-secondary">
  {{-- Top Bar with Date and Social --}}
  <div class="top-bar bg-charcoal text-cream py-2">
    <div class="container mx-auto px-4 flex justify-between items-center text-sm">
      <div class="date font-accent uppercase tracking-wider">
        {{ date('l, F j, Y') }}
      </div>
      @if (has_nav_menu('social_navigation'))
        <nav class="social-nav" aria-label="Social Media">
          {!! wp_nav_menu(['theme_location' => 'social_navigation', 'menu_class' => 'flex gap-4', 'echo' => false]) !!}
        </nav>
      @endif
    </div>
  </div>

  {{-- Main Header with Logo/Site Title --}}
  <div class="main-header py-8 text-center border-b border-secondary">
    <div class="container mx-auto px-4">
      <a class="brand block" href="{{ home_url('/') }}">
        @if (has_custom_logo())
          {!! get_custom_logo() !!}
        @else
          <h1 class="site-title font-accent text-4xl md:text-6xl font-bold uppercase tracking-widest text-secondary mb-2">
            {!! $siteName !!}
          </h1>
          @if (get_bloginfo('description'))
            <p class="tagline text-cream text-sm md:text-base tracking-wide font-light italic">
              {{ get_bloginfo('description') }}
            </p>
          @endif
        @endif
      </a>
    </div>
  </div>

  {{-- Navigation Bar --}}
  @if (has_nav_menu('primary_navigation'))
    <nav class="nav-primary bg-primary border-t border-b border-light-gold" aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
      <div class="container mx-auto px-4">
        {!! wp_nav_menu([
          'theme_location' => 'primary_navigation', 
          'menu_class' => 'flex flex-wrap justify-center gap-1 md:gap-2 font-accent text-xs md:text-sm uppercase tracking-wider', 
          'echo' => false,
          'container' => false
        ]) !!}
      </div>
    </nav>
  @endif

  {{-- Decorative Art Deco Border --}}
  <div class="deco-border h-2 bg-gradient-to-r from-secondary via-light-gold to-secondary"></div>
</header>
