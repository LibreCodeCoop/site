---
title: Blog da LibreCode
description: Artigos da LibreCode sobre cooperativismo, software livre, assinatura digital e transformação tecnológica.
---
@extends('_layouts.main')
@section('body')
    <section id="intro-blog">
        <div class="container hight-blog-page">
            <h1 class="text-center font-weight-bold mt-5">Blog da LibreCode</h1>
        </div>
    </section>

    <main id="main">
        <section class="blog-posts">
            <div class="container padding-auto">
                <div class="row gy-4">
                    @foreach ($posts as $post)
                        @if (current_path_locale($post) !== current_path_locale($page))
                            @continue
                        @endif
                        <div class="col-lg-3 mb-3">
                            <article class="article-blog">
                                <div class="post-img">
                                    <a href="{{ $post->getUrl() }}">
                                        <img src="{{ $post->cover_image }}" class="img-fluid" alt="Imagem de capa do artigo {{ $post->title }}">
                                    </a>
                                </div>
                                <p class="post-category">{{ date('F j, Y', $post->date) }}</p>
                                <h2 class="title">
                                    <a href="{{ $post->getUrl() }}">{{ $post->title }}</a>
                                </h2>
                                <p>{{ $post->description }}</p>
                            </article>
                        </div>
                    </div>
                </a>
            @endif

            @if ($remainingPosts->count())
                <div class="lc-journal__head" data-reveal="up">
                    <p class="lc-eyebrow">Todos os artigos</p>
                </div>

                <div class="lc-journal__grid" data-reveal="stagger">
                    @foreach ($remainingPosts as $post)
                        <article class="lc-post-card">
                            <a class="lc-post-card__media" href="{{ $post->getUrl() }}" tabindex="-1" aria-hidden="true">
                                <img src="{{ $post->cover_image }}" alt="" loading="lazy">
                            </a>
                            <div class="lc-post-card__body">
                                <time class="lc-post-card__date" datetime="{{ date('Y-m-d', $post->date) }}">{{ $formatDate($post->date) }}</time>
                                <h3 class="lc-post-card__title">
                                    <a href="{{ $post->getUrl() }}">{{ $post->title }}</a>
                                </h3>
                                <p class="lc-post-card__excerpt">{{ $post->description }}</p>
                                <span class="lc-post-card__read">Ler artigo <span aria-hidden="true">→</span></span>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

        </div>
    </section>
</main>
@endsection
