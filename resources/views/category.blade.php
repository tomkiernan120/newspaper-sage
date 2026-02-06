@extends('layouts.app')

@section('content')
  {{-- Category Hero Header --}}
  <section class="category-hero bg-gradient-to-br from-primary to-charcoal text-cream py-16 border-b-4 border-secondary">
    <div class="container mx-auto px-4">
      <div class="max-w-4xl mx-auto text-center">
        {{-- Decorative Element --}}
        <div class="deco-lines flex justify-center items-center gap-4 mb-6">
          <div class="w-16 h-px bg-secondary"></div>
          <div class="w-2 h-2 bg-secondary rotate-45"></div>
          <div class="w-16 h-px bg-secondary"></div>
        </div>

        <h1 class="category-title font-accent text-5xl md:text-6xl font-bold uppercase tracking-widest mb-6">
          {{ single_cat_title('', false) }}
        </h1>

        @if (category_description())
          <div class="category-description text-lg md:text-xl leading-relaxed text-cream/90 font-light">
            {!! category_description() !!}
          </div>
        @endif

        {{-- Post Count --}}
        @php($category = get_queried_object())
        @php($post_count = $category->count ?? 0)
        <div class="post-count mt-6">
          <span class="inline-block bg-secondary text-primary px-6 py-2 font-accent text-sm uppercase tracking-wider font-bold">
            {{ $post_count }} {{ $post_count === 1 ? 'Article' : 'Articles' }}
          </span>
        </div>

        {{-- Decorative Element --}}
        <div class="deco-lines flex justify-center items-center gap-4 mt-6">
          <div class="w-16 h-px bg-secondary"></div>
          <div class="w-2 h-2 bg-secondary rotate-45"></div>
          <div class="w-16 h-px bg-secondary"></div>
        </div>
      </div>
    </div>
  </section>

  {{-- Featured Post in Category (if any) --}}
  @if (have_posts())
    @php($first_post = true)
    @php(rewind_posts())
    @php(the_post())

    <section class="featured-category-post bg-cream py-12">
      <div class="container mx-auto px-4">
        <article class="featured-article grid md:grid-cols-2 gap-8 items-center max-w-6xl mx-auto">
          @if (has_post_thumbnail())
            <div class="featured-image order-1 md:order-1">
              <a href="{{ get_permalink() }}" class="block">
                {!! get_the_post_thumbnail(null, 'large', ['class' => 'w-full h-auto border-4 border-primary shadow-xl']) !!}
              </a>
            </div>
          @endif

          <div class="featured-content order-2 md:order-2">
            <div class="label mb-4">
              <span class="inline-block bg-secondary text-primary px-4 py-2 font-accent uppercase text-xs tracking-widest font-bold">
                Featured Story
              </span>
            </div>

            <h2 class="post-title font-heading text-3xl md:text-4xl font-bold text-primary mb-4 leading-tight">
              <a href="{{ get_permalink() }}" class="hover:text-secondary transition-colors">
                {!! get_the_title() !!}
              </a>
            </h2>

            <div class="excerpt text-lg text-charcoal mb-4 leading-relaxed">
              {!! get_the_excerpt() !!}
            </div>

            <div class="meta text-sm text-charcoal/70 flex gap-4 mb-6">
              <span class="author font-bold">By {{ get_the_author() }}</span>
              <span class="separator">•</span>
              <span class="date">{{ get_the_date() }}</span>
              @if (get_comments_number() > 0)
                <span class="separator">•</span>
                <span class="comments">{{ get_comments_number() }} {{ get_comments_number() === 1 ? 'Comment' : 'Comments' }}</span>
              @endif
            </div>

            <a href="{{ get_permalink() }}" class="read-more inline-block bg-primary text-cream px-8 py-3 font-accent uppercase text-sm tracking-wider font-bold hover:bg-secondary hover:text-primary transition-colors">
              Continue Reading
            </a>
          </div>
        </article>
      </div>
    </section>
  @endif

  {{-- More Posts in Category --}}
  <section class="category-posts py-12">
    <div class="container mx-auto px-4">
      @if (have_posts())
        <h2 class="section-title font-accent text-2xl font-bold uppercase tracking-widest text-primary mb-8 pb-4 border-b-2 border-secondary">
          More in {{ single_cat_title('', false) }}
        </h2>

        <div class="posts-grid grid md:grid-cols-3 gap-8 mb-12">
          @while (have_posts())
            @php(the_post())
            <article @php(post_class('post-card bg-white border border-border hover:shadow-lg transition-all hover:border-secondary'))>
              @if (has_post_thumbnail())
                <div class="post-thumbnail relative overflow-hidden">
                  <a href="{{ get_permalink() }}" class="block">
                    {!! get_the_post_thumbnail(null, 'medium_large', ['class' => 'w-full h-48 object-cover hover:scale-105 transition-transform duration-300']) !!}
                  </a>
                </div>
              @endif

              <div class="post-content p-6">
                <h3 class="post-title font-heading text-xl font-bold text-primary mb-3 leading-tight">
                  <a href="{{ get_permalink() }}" class="hover:text-secondary transition-colors">
                    {!! get_the_title() !!}
                  </a>
                </h3>

                <div class="excerpt text-sm text-charcoal mb-4 leading-relaxed">
                  {!! wp_trim_words(get_the_excerpt(), 20) !!}
                </div>

                <div class="post-footer flex justify-between items-center pt-4 border-t border-border">
                  <div class="meta text-xs text-charcoal/70">
                    <span class="author font-bold">{{ get_the_author() }}</span>
                    <span class="separator mx-2">•</span>
                    <span class="date">{{ get_the_date('M j') }}</span>
                  </div>
                  
                  <a href="{{ get_permalink() }}" class="read-more-link font-accent uppercase tracking-wider text-xs text-primary hover:text-secondary transition-colors font-bold">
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
            <h2 class="font-heading text-2xl font-bold text-primary mb-4">No Articles Yet</h2>
            <p class="text-charcoal mb-6">This category doesn't have any articles yet. Check back soon!</p>
            <a href="{{ home_url('/') }}" class="inline-block bg-primary text-cream px-6 py-3 font-accent uppercase text-xs tracking-wider font-bold hover:bg-secondary hover:text-primary transition-colors">
              Browse All News
            </a>
          </div>
        </div>
      @endif
    </div>
  </section>

  {{-- Other Categories --}}
  <section class="other-categories bg-cream py-12 border-t-2 border-secondary">
    <div class="container mx-auto px-4">
      <h2 class="section-title font-accent text-2xl font-bold uppercase tracking-widest text-primary text-center mb-8">
        Browse Other Categories
      </h2>

      <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        @php($current_cat = get_queried_object())
        @php($other_cats = get_categories([ 'orderby' => 'count', 'order' => 'DESC', 'number' => 10, 'exclude' => $current_cat->term_id ?? 0, 'hide_empty' => true ]))

        @foreach ($other_cats as $category)
          <a href="{{ get_category_link($category) }}" class="category-box bg-primary text-cream p-4 text-center hover:bg-secondary hover:text-primary transition-all border-2 border-primary hover:border-secondary">
            <h3 class="font-accent text-sm md:text-base font-bold uppercase tracking-wider mb-1">
              {{ $category->name }}
            </h3>
            <p class="text-xs opacity-80">
              {{ $category->count }} {{ $category->count === 1 ? 'Story' : 'Stories' }}
            </p>
          </a>
        @endforeach
      </div>
    </div>
  </section>
@endsection
