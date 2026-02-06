@extends('layouts.app')

@section('content')
  @while(have_posts()) @php(the_post())
    <article @php(post_class('single-post'))>
      {{-- Article Header --}}
      <header class="article-header bg-cream py-12 border-b-2 border-secondary">
        <div class="container mx-auto px-4 max-w-4xl">
          {{-- Category --}}
          <div class="category-label mb-4">
            @php($categories = get_the_category())
            @if ($categories)
              <a href="{{ get_category_link($categories[0]) }}" class="inline-block bg-secondary text-primary px-4 py-2 font-accent uppercase text-xs tracking-widest font-bold hover:bg-primary hover:text-cream transition-colors">
                {{ $categories[0]->name }}
              </a>
            @endif
          </div>

          {{-- Title --}}
          <h1 class="article-title font-heading text-4xl md:text-5xl font-bold text-primary mb-6 leading-tight">
            {!! get_the_title() !!}
          </h1>

          {{-- Excerpt/Subtitle --}}
          @if (has_excerpt())
            <div class="article-excerpt text-xl text-charcoal/80 font-light leading-relaxed mb-6">
              {!! get_the_excerpt() !!}
            </div>
          @endif

          {{-- Meta Information --}}
          <div class="article-meta flex flex-wrap gap-4 items-center text-sm text-charcoal/70 pb-6 border-b border-border">
            <div class="author flex items-center gap-2">
              {!! get_avatar(get_the_author_meta('ID'), 40, '', '', ['class' => 'rounded-full']) !!}
              <span class="font-bold">By <a href="{{ get_author_posts_url(get_the_author_meta('ID')) }}" class="text-primary hover:text-secondary transition-colors">{{ get_the_author() }}</a></span>
            </div>
            <span class="separator">•</span>
            <time datetime="{{ get_the_date('c') }}" class="date">{{ get_the_date('F j, Y') }}</time>
            @if (get_comments_number() > 0)
              <span class="separator">•</span>
              <a href="#comments" class="comments hover:text-secondary transition-colors">{{ get_comments_number() }} {{ get_comments_number() === 1 ? 'Comment' : 'Comments' }}</a>
            @endif
          </div>
        </div>
      </header>

      {{-- Featured Image --}}
      @if (has_post_thumbnail())
        <div class="featured-image-wrapper py-8 bg-white">
          <div class="container mx-auto px-4 max-w-5xl">
            <figure class="featured-image">
              {!! get_the_post_thumbnail(null, 'full', ['class' => 'w-full h-auto border-4 border-primary']) !!}
              @if (get_the_post_thumbnail_caption())
                <figcaption class="caption mt-3 text-sm text-charcoal/70 italic text-center">
                  {{ get_the_post_thumbnail_caption() }}
                </figcaption>
              @endif
            </figure>
          </div>
        </div>
      @endif

      {{-- Article Content --}}
      <div class="article-content py-12 bg-white">
        <div class="container mx-auto px-4 max-w-4xl">
          <div class="prose prose-lg max-w-none">
            {!! get_the_content() !!}
          </div>

          {{-- Tags --}}
          @if (has_tag())
            <div class="article-tags mt-8 pt-8 border-t border-border">
              <span class="font-accent text-sm uppercase tracking-wider text-charcoal/70 mr-3">Tags:</span>
              <div class="inline-flex flex-wrap gap-2 mt-2">
                @php($tags = get_the_tags())
                @foreach ($tags as $tag)
                  <a href="{{ get_tag_link($tag) }}" class="tag inline-block bg-cream text-charcoal px-3 py-1 text-sm hover:bg-secondary hover:text-primary transition-colors border border-border">
                    #{{ $tag->name }}
                  </a>
                @endforeach
              </div>
            </div>
          @endif
        </div>
      </div>

      {{-- Author Bio --}}
      <div class="author-bio bg-cream py-8 border-t-2 border-secondary">
        <div class="container mx-auto px-4 max-w-4xl">
          <div class="flex gap-6 items-start">
            <div class="author-avatar flex-shrink-0">
              {!! get_avatar(get_the_author_meta('ID'), 80, '', '', ['class' => 'rounded-full border-4 border-secondary']) !!}
            </div>
            <div class="author-info flex-1">
              <h3 class="font-accent text-xl font-bold text-primary mb-2 uppercase tracking-wider">
                About <a href="{{ get_author_posts_url(get_the_author_meta('ID')) }}" class="hover:text-secondary transition-colors">{{ get_the_author() }}</a>
              </h3>
              @if (get_the_author_meta('description'))
                <div class="author-description text-charcoal leading-relaxed mb-3">
                  {{ get_the_author_meta('description') }}
                </div>
              @endif
              <a href="{{ get_author_posts_url(get_the_author_meta('ID')) }}" class="inline-block font-accent text-sm uppercase tracking-wider text-primary hover:text-secondary transition-colors font-bold">
                More from {{ get_the_author() }} →
              </a>
            </div>
          </div>
        </div>
      </div>

      {{-- Related Posts --}}
      @php($related_posts = new WP_Query([ 'posts_per_page' => 3, 'post__not_in' => [get_the_ID()], 'category__in' => wp_get_post_categories(get_the_ID()), 'orderby' => 'rand' ]))

      @if ($related_posts->have_posts())
        <section class="related-posts py-12 bg-white border-t-2 border-secondary">
          <div class="container mx-auto px-4 max-w-6xl">
            <h2 class="section-title font-accent text-2xl font-bold uppercase tracking-widest text-primary mb-8 text-center pb-4 border-b-2 border-secondary">
              Related Articles
            </h2>

            <div class="grid md:grid-cols-3 gap-8">
              @while ($related_posts->have_posts())
                @php($related_posts->the_post())
                <article class="related-post bg-cream border border-border hover:shadow-lg transition-all hover:border-secondary">
                  @if (has_post_thumbnail())
                    <div class="post-thumbnail">
                      <a href="{{ get_permalink() }}">
                        {!! get_the_post_thumbnail(null, 'medium', ['class' => 'w-full h-48 object-cover']) !!}
                      </a>
                    </div>
                  @endif

                  <div class="post-content p-4">
                    <h3 class="post-title font-heading text-lg font-bold text-primary mb-2 leading-tight">
                      <a href="{{ get_permalink() }}" class="hover:text-secondary transition-colors">
                        {!! get_the_title() !!}
                      </a>
                    </h3>

                    <div class="meta text-xs text-charcoal/70">
                      <span class="date">{{ get_the_date('M j, Y') }}</span>
                    </div>
                  </div>
                </article>
              @endwhile
              @php(wp_reset_postdata())
            </div>
          </div>
        </section>
      @endif

      {{-- Comments --}}
      @if (comments_open() || get_comments_number())
        <div id="comments" class="comments-section py-12 bg-cream border-t-2 border-secondary">
          <div class="container mx-auto px-4 max-w-4xl">
            @php(comments_template())
          </div>
        </div>
      @endif
    </article>
  @endwhile
@endsection

