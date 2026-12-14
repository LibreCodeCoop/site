<!DOCTYPE html>
<html lang="{{ $page->language ?? 'pt-BR' }}">
<head>
  @php
    $siteName = $page->siteName ?? 'LibreCode';
    $defaultTitle = $page->title ?? 'LibreCode Cooperativa de Software Livre';
    $metaTitle = trim(\Illuminate\Support\Str::limit($defaultTitle, 70, ''));
    $metaDescription = $page->description ?? 'Cooperativa de tecnologia da informação especializada em desenvolvimento de soluções com licença livre.';
    $currentUrl = $page->getUrl();
    $organization = $page->organization ?? [];
    $organizationName = $organization['name'] ?? 'LibreCode';
    $organizationLegalName = $organization['legalName'] ?? $organizationName;
    $organizationUrl = $organization['url'] ?? $currentUrl;
    $organizationLogo = $organization['logo'] ?? 'assets/images/logo/librecode.png';
    $organizationEmail = $organization['email'] ?? 'contato@librecode.coop';
    $organizationTelephone = $organization['telephone'] ?? '+55-21-2042-2073';
    $organizationSameAs = $organization['sameAs'] ?? [];
    $logoUrl = str_starts_with($organizationLogo, 'http')
        ? $organizationLogo
        : rtrim($page->baseUrl, '/') . '/' . ltrim($organizationLogo, '/');
    $ogImage = !empty($og_image) ? $og_image : $logoUrl;
    $isArticle = !empty($page->date);
    $isHomePage = rtrim($currentUrl, '/') === rtrim($page->baseUrl, '/');

    $organizationSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $organizationName,
        'legalName' => $organizationLegalName,
        'url' => $organizationUrl,
        'logo' => $logoUrl,
        'email' => $organizationEmail,
        'telephone' => $organizationTelephone,
        'sameAs' => $organizationSameAs,
    ];

    $webPageSchema = [
        '@context' => 'https://schema.org',
        '@type' => $isArticle ? 'Article' : 'WebPage',
        'name' => $metaTitle,
        'headline' => $page->title ?? $metaTitle,
        'description' => $metaDescription,
        'url' => $currentUrl,
        'isPartOf' => [
            '@type' => 'WebSite',
            'name' => $siteName,
            'url' => $organizationUrl,
        ],
    ];

    if ($isArticle) {
        $webPageSchema['author'] = [
            '@type' => 'Organization',
            'name' => $page->author ?? $siteName,
        ];
        $webPageSchema['publisher'] = [
            '@type' => 'Organization',
            'name' => $organizationName,
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $logoUrl,
            ],
        ];
        $webPageSchema['datePublished'] = date('c', $page->date);
        $webPageSchema['image'] = $page->banner ?? $page->cover_image ?? $ogImage;
        $webPageSchema['mainEntityOfPage'] = $currentUrl;
    }

    $schemas = [$organizationSchema, $webPageSchema];

    if ($isHomePage && !empty($page->homepageFaq)) {
        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(function ($item) {
                return [
                    '@type' => 'Question',
                    'name' => $item['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $item['answer'],
                    ],
                ];
            }, $page->homepageFaq),
        ];
    }
  @endphp
  <meta charset="utf-8">
  <title>{{ $metaTitle }}</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta name="description" content="{{ $metaDescription }}">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <meta property="og:image" content="{{ $ogImage }}"/>
  <meta property="og:url" content="{{ $currentUrl }}">
  <meta property="og:type" content="{{ $isArticle ? 'article' : 'website' }}">
  <meta property="og:site_name" content="{{ $siteName }}">
  <meta property="og:title" content="{{ $metaTitle }}">
  <meta property="og:description" content="{{ $metaDescription }}">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $metaTitle }}">
  <meta name="twitter:description" content="{{ $metaDescription }}">
  <meta name="twitter:image" content="{{ $ogImage }}">

  <link rel="canonical" href="{{ $currentUrl }}">

  <!-- Favicons -->
  <link href="{{ $page->baseUrl }}assets/images/favico.png" rel="icon">
  <link href="{{ $page->baseUrl }}assets/images/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Instrument+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=JetBrains+Mono:wght@400;500;600&family=Open+Sans:wght@300;400;700&family=Montserrat:wght@300;400;500;700&display=swap" rel="stylesheet">

  <!-- Libraries CSS Files -->
  <link href="{{ $page->baseUrl }}assets/lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">

  <script>
    (function () {
      var root = document.documentElement;
      var storageKey = 'lc-theme';
      var storedTheme;

      try { storedTheme = localStorage.getItem(storageKey); } catch (error) {}

      function applyTheme(theme) {
        root.setAttribute('data-theme', theme);
        var toggles = document.querySelectorAll('[data-theme-toggle]');
        for (var index = 0; index < toggles.length; index++) {
          toggles[index].setAttribute('aria-pressed', theme === 'light' ? 'true' : 'false');
        }
      }

      applyTheme(storedTheme === 'light' ? 'light' : 'dark');

      document.addEventListener('DOMContentLoaded', function () {
        applyTheme(root.getAttribute('data-theme'));
      });

      document.addEventListener('click', function (event) {
        if (!event.target || !event.target.closest || !event.target.closest('[data-theme-toggle]')) {
          return;
        }
        var theme = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
        applyTheme(theme);
        try { localStorage.setItem(storageKey, theme); } catch (error) {}
      });
    })();
  </script>

  <!-- Main Stylesheet File -->
  <link rel="stylesheet" href="{{ mix('css/main.css', 'assets/build') }}">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
  <script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>
  <script type="application/ld+json">{!! json_encode($schemas, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>

</head>

<body>
    <a href="#main" class="lc-skip">Pular para o conteúdo</a>
    <div class="lc-progress" aria-hidden="true"></div>
    @include('_layouts.header')
    @yield('body')
    @include('_layouts.footer')

    {{-- Production only, so dev and PR previews don't open real conversations. --}}
    @if ($page->production)
    <!-- Chatwoot widget -->
    <script>
      (function (documentRef, scriptTagName) {
        var chatwootBaseUrl = "https://chatwoot.librecode.coop";
        var chatwootScript = documentRef.createElement(scriptTagName);
        var firstScriptTag = documentRef.getElementsByTagName(scriptTagName)[0];
        chatwootScript.src = chatwootBaseUrl + "/packs/js/sdk.js";
        chatwootScript.async = true;
        firstScriptTag.parentNode.insertBefore(chatwootScript, firstScriptTag);
        chatwootScript.onload = function () {
          window.chatwootSDK.run({
            websiteToken: '{{ $page->chatwoot_token }}',
            baseUrl: chatwootBaseUrl
          });
        };
      })(document, "script");
    </script>
    @endif
</body>
</html>
