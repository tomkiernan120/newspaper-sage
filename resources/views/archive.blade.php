@extends('layouts.app')

@section('content')
  {{-- Archive Header --}}
  <section class="archive-header bg-cream border-b-2 border-secondary py-12">
    <div class="container mx-auto px-4 text-center">
      <div class="archive-decoration mb-4">
        <div class="inline-block w-24 h-1 bg-secondary"></div>
      </div>

      <h1 class="archive-title font-accent text-4xl md:text-5xl font-bold uppercase tracking-widest text-primary mb-4">
        @if (is_category())
          {{ single_cat_title('', false) }}
        @elseif (is_tag())
          Tag: {{ single_tag_title('', false) }}
        @elseif (is_author())
          Author: {{ get_the_author() }}
        @elseif (is_date())
          Archive: {{ get_the_date() }}
        @else
          News Archive
        @endif
      </h1>

      @if (is_category() && category_description())
        <div class="archive-description text-lg text-charcoal max-w-3xl mx-auto">
          {!! category_description() !!}
        </div>
      @endif

      @if (is_tag() && tag_description())
        <div class="archive-description text-lg text-charcoal max-w-3xl mx-auto">
          {!! tag_description() !!}
        </div>
      @endif

      <div class="archive-decoration mt-4">
        <div class="inline-block w-24 h-1 bg-secondary"></div>
      </div>
    </div>
  </section>

  {{-- Archive Posts Grid --}}
  <section class="archive-posts py-12">
    <div class="container mx-auto px-4">
      @if (have_posts())
        <div class="posts-grid grid md:grid-cols-3 gap-8 mb-12">
          @while (have_posts())
            @php(the_post())
            <article @php(post_class('post-card bg-white border border-border hover:shadow-lg transition-shadow'))>
              @if (has_post_thumbnail())
                <div class="post-thumbnail">
                  <a href="{{ get_permalink() }}">
                    {!! get_the_post_thumbnail(null, 'medium_large', ['class' => 'w-full h-48 object-cover']) !!}
                  </a>
                </div>
              @endif

              <div class="post-content p-6">
                <div class="post-meta mb-3 flex gap-2 flex-wrap">
                  @php($categories = get_the_category())
                  @if ($categories && !is_category())
                    <a href="{{ get_category_link($categories[0]) }}" class="category-badge inline-block bg-primary text-cream px-3 py-1 font-accent uppercase text-xs tracking-wider font-bold hover:bg-secondary hover:text-primary transition-colors">
                      {{ $categories[0]->name }}
                    </a>
                  @endif

                  @if (is_author())
                    <span class="date-badge inline-block bg-charcoal text-cream px-3 py-1 font-accent uppercase text-xs tracking-wider">
                      {{ get_the_date() }}
                    </span>
                  @endif
                </div>

                <h2 class="post-title font-heading text-xl font-bold text-primary mb-3 leading-tight">
                  <a href="{{ get_permalink() }}" class="hover:text-secondary transition-colors">
                    {!! get_the_title() !!}
                  </a>
                </h2>

                <div class="excerpt text-sm text-charcoal mb-4 leading-relaxed">
                  {!! wp_trim_words(get_the_excerpt(), 20) !!}
                </div>

                <div class="post-footer flex justify-between items-center text-xs text-charcoal/70">
                  <div class="author-date">
                    @if (!is_author())
                      <span class="author font-bold">By {{ get_the_author() }}</span>
                      <span class="separator mx-2">•</span>
                    @endif
                    @if (!is_date())
                      <span class="date">{{ get_the_date() }}</span>
                    @endif
                  </div>
                  
                  <a href="{{ get_permalink() }}" class="read-more font-accent uppercase tracking-wider text-primary hover:text-secondary transition-colors font-bold">
                    Read →
                  </a>
                </div>
              </div>
            </article>
          @endwhile
        </div>

        {{-- Pagination --}}
        <div class="pagination-wrapper">
          {!! get_the_posts_pagination([
            'mid_size' => 2,
            'prev_text' => '← Previous',
            'next_text' => 'Next →',
            'class' => 'pagination flex justify-center gap-2 font-accent uppercase text-sm tracking-wider'
          ]) !!}
        </div>
      @else
        <div class="no-posts text-center py-12">
          <div class="bg-cream border-2 border-border p-8 max-w-2xl mx-auto">
            <h2 class="font-heading text-2xl font-bold text-primary mb-4">No Articles Found</h2>
            <p class="text-charcoal mb-6">Sorry, there are no articles in this archive yet. Check back soon for updates!</p>
            <a href="{{ home_url('/') }}" class="inline-block bg-primary text-cream px-6 py-3 font-accent uppercase text-xs tracking-wider font-bold hover:bg-secondary hover:text-primary transition-colors">
              Return to Homepage
            </a>
          </div>
        </div>
      @endif
    </div>
  </section>

  {{-- Related Categories (only shown on category archives) --}}
  @if (is_category() && have_posts())
    <section class="related-categories bg-cream py-12 border-t-2 border-secondary">
      <div class="container mx-auto px-4">
        <h2 class="section-title font-accent text-2xl font-bold uppercase tracking-widest text-primary text-center mb-8">
          More Categories
        </h2>

        <div class="grid md:grid-cols-5 gap-4">
          @php($current_cat = get_queried_object())
          @php($related_cats = get_categories([ 'orderby' => 'count', 'order' => 'DESC', 'number' => 5, 'exclude' => $current_cat->term_id ?? 0, 'hide_empty' => true ]))

          @foreach ($related_cats as $category)
            <a href="{{ get_category_link($category) }}" class="category-card bg-primary text-cream p-4 text-center hover:bg-secondary hover:text-primary transition-colors">
              <h3 class="font-accent text-base font-bold uppercase tracking-wider mb-1">
                {{ $category->name }}
              </h3>
              <p class="text-xs opacity-80">
                {{ $category->count }} {{ $category->count === 1 ? 'Article' : 'Articles' }}
              </p>
            </a>
          @endforeach
        </div>
      </div>
    </section>
  @endif
@endsection
