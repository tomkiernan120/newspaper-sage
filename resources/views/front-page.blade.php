@extends('layouts.app')

@section('content')
    {{-- Hero/Featured Section with Latest Story --}}
    <section class="hero-section bg-cream border-b-2 border-secondary py-8">
        <div class="container mx-auto px-4">
            @php
                $featured_query = new WP_Query([
                    'posts_per_page' => 1,
                    'post_type' => 'post',
                ])
            @endphp

            @if ($featured_query->have_posts())
                @while ($featured_query->have_posts())
                    @php($featured_query->the_post())
                    <article class="featured-post grid md:grid-cols-2 gap-8 items-center">
                        @if (has_post_thumbnail())
                            <div class="featured-image">
                                <a href="{{ get_permalink() }}">
                                    {!! get_the_post_thumbnail(null, 'large', ['class' => 'w-full h-auto border-4 border-primary']) !!}
                                </a>
                            </div>
                        @endif

                        <div class="featured-content">
                            <div class="category-label mb-3">
                                @php($categories = get_the_category())
                                @if ($categories)
                                    <span
                                        class="inline-block bg-secondary text-primary px-4 py-1 font-accent uppercase text-xs tracking-wider font-bold">
                                        {{ $categories[0]->name }}
                                    </span>
                                @endif
                            </div>

                            <h2
                                class="featured-title font-heading text-4xl md:text-5xl font-bold text-primary mb-4 leading-tight">
                                <a href="{{ get_permalink() }}" class="hover:text-secondary transition-colors">
                                    {!! get_the_title() !!}
                                </a>
                            </h2>

                            <div class="excerpt text-lg text-charcoal mb-4 leading-relaxed">
                                {!! get_the_excerpt() !!}
                            </div>

                            <div class="meta text-sm text-charcoal/70 flex gap-4 mb-4">
                                <span class="author font-bold">By {{ get_the_author() }}</span>
                                <span class="date">{{ get_the_date() }}</span>
                            </div>

                            <a href="{{ get_permalink() }}"
                                class="read-more inline-block bg-primary text-cream px-6 py-3 font-accent uppercase text-xs tracking-wider font-bold hover:bg-secondary hover:text-primary transition-colors">
                                Read Full Story
                            </a>
                        </div>
                    </article>
                @endwhile
                @php(wp_reset_postdata())
            @endif
        </div>
    </section>

      {{-- Latest News Grid --}}
  <section class="latest-news py-12">
    <div class="container mx-auto px-4">
      <h2 class="section-title font-accent text-3xl font-bold uppercase tracking-widest text-primary text-center mb-8 pb-4 border-b-2 border-secondary">
        Latest News
      </h2>

      @php($latest_posts = new WP_Query(array( 'posts_per_page' => 6, 'post_type' => 'post', )))

      @if ($latest_posts->have_posts())
        <div class="grid md:grid-cols-3 gap-8">
          @while ($latest_posts->have_posts())
            @php($latest_posts->the_post())
            @php($post_categories = get_the_category())
            <article class="post-card bg-white border border-border hover:shadow-lg transition-shadow">
              @if (has_post_thumbnail())
                <div class="post-thumbnail">
                  <a href="{{ get_permalink() }}">
                    {!! get_the_post_thumbnail(null, 'medium_large', ['class' => 'w-full h-48 object-cover']) !!}
                  </a>
                </div>
              @endif

              <div class="post-content p-6">
                @if ($post_categories)
                  <div class="category-label mb-2">
                    <a href="{{ get_category_link($post_categories[0]) }}" class="inline-block bg-primary text-cream px-3 py-1 font-accent uppercase text-xs tracking-wider font-bold hover:bg-secondary hover:text-primary transition-colors">
                      {{ $post_categories[0]->name }}
                    </a>
                  </div>
                @endif

                <h3 class="post-title font-heading text-xl font-bold text-primary mb-3 leading-tight">
                  <a href="{{ get_permalink() }}" class="hover:text-secondary transition-colors">
                    {!! get_the_title() !!}
                  </a>
                </h3>

                <div class="excerpt text-sm text-charcoal mb-3">
                  {!! wp_trim_words(get_the_excerpt(), 15) !!}
                </div>

                <div class="meta text-xs text-charcoal/70">
                  <span class="author">By {{ get_the_author() }}</span>
                  <span class="separator mx-2">•</span>
                  <span class="date">{{ get_the_date() }}</span>
                </div>
              </div>
            </article>
          @endwhile
          @php(wp_reset_postdata())
        </div>
      @endif
    </div>
  </section>

  {{-- Categories Section --}}
  <section class="categories-section bg-cream py-12 border-t-2 border-secondary">
    <div class="container mx-auto px-4">
      <h2 class="section-title font-accent text-3xl font-bold uppercase tracking-widest text-primary text-center mb-8 pb-4 border-b-2 border-secondary">
        Browse by Category
      </h2>

      @php($all_categories = get_categories(array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 5, 'hide_empty' => true )))

      <div class="grid md:grid-cols-5 gap-4">
        @foreach ($all_categories as $category)
          @php($article_text = ($category->count == 1) ? 'Article' : 'Articles')
          <a href="{{ get_category_link($category) }}" class="category-card bg-primary text-cream p-6 text-center hover:bg-secondary hover:text-primary transition-colors group">
            <h3 class="font-accent text-lg font-bold uppercase tracking-wider mb-2">
              {{ $category->name }}
            </h3>
            <p class="text-sm opacity-80">
              {{ $category->count }} {{ $article_text }}
            </p>
          </a>
        @endforeach
      </div>
    </div>
  </section>
@endsection
