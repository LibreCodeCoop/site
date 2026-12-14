---
title: Nextcloud para Empresas
description: Solução Nextcloud da LibreCode para nuvem privada, colaboração e gestão segura de documentos.
---
@extends('_layouts.main')

@section('body')

{{-- ==========================  HERO  ========================== --}}
<section id="intro" class="lc-hero nc-hero">
  <div class="lc-hero__inner">
    <p class="lc-eyebrow lc-hero__eyebrow" data-reveal="up">Nuvem privada · hub de aplicações</p>

    <h1 data-hero-title>
      <span class="lc-line"><span>Gestão em</span></span>
      <span class="lc-line"><span class="lc-accent">nuvem exclusiva</span></span>
    </h1>

    <p class="lc-hero__lead" data-reveal="up">
      O <b>Nextcloud</b> é muito mais do que uma nuvem: um hub de aplicações com tudo o que a sua
      operação precisa para trabalhar em conjunto — com os dados sob o seu controle.
    </p>

    <div class="lc-hero__actions" data-reveal="up">
      <a href="#nc-showcase" class="lc-btn">Conheça o hub <span class="lc-btn__arrow">→</span></a>
      <a href="https://t.me/LibreCodeCoop" target="_blank" rel="noopener" class="lc-btn lc-btn--ghost">Agendar demonstração</a>
    </div>
  </div>

  <div class="lc-scrollcue nc-scrollcue" aria-hidden="true">
    role para explorar
    <span></span>
  </div>
</section>

<main id="main">
  <section id="about" class="products">
    <div class="container">
      <div class="row about-container">
        <div class="col-lg-3 icon-box wow fadeInUp" style="text-align: center;">
          <h4>Gestão de arquivos</h4>
          <p>Organize seus arquivos e pastas de forma segura e colaborativa.<p>
        </div>
        <div class="col-lg-9 icon-box wow fadeInUp" data-wow-delay="0.2s" style="text-align: left;">
          <a href="../assets/images/nextcloud/arquivos.png" class="glightbox" >
            <img src="../assets/images/nextcloud/arquivos.png" alt="Tela do Nextcloud para gestão de arquivos" />
          </a>
        </div>
      </div>
      <div class="row about-container">
        <div class="col-lg-9 icon-box wow fadeInUp" data-wow-delay="0.2s" style="text-align: right;">
          <a href="../assets/images/nextcloud/logs.png" class="glightbox" >
            <img src="../assets/images/nextcloud/logs.png" alt="Tela do Nextcloud com histórico e logs de alterações" />
          </a>
        </div>
        <div class="col-lg-3 icon-box wow fadeInUp" style="text-align: center;">
          <h4>Log de alterações</h4>
          <p>Acompanhe o histórico de alterações dos arquivos e seus responsáveis</p>
        </div>
      </div>
      <div class="row about-container">
        <div class="col-lg-3 icon-box wow fadeInUp" style="text-align: center;">
          <h4>Gestão de usuários</h4>
          <p>Crie grupos com diferentes permissões de acesso e gerencie as permissões de usuários</p>
        </div>
        <div class="col-lg-9 icon-box wow fadeInUp" data-wow-delay="0.2s" style="text-align: left;">
          <a href="../assets/images/nextcloud/usuarios.png" class="glightbox" >
            <img src="../assets/images/nextcloud/usuarios.png" alt="Tela do Nextcloud para gestão de usuários e permissões" />
          </a>
        </div>
      </div>
      <div class="row about-container">
        <div class="col-lg-9 icon-box wow fadeInUp" data-wow-delay="0.2s" style="text-align: right;">
          <a href="../assets/images/nextcloud/agenda.png" class="glightbox" >
            <img src="../assets/images/nextcloud/agenda.png" alt="Tela do Nextcloud com agenda e calendário compartilhado" />
          </a>
        </div>
        <div class="col-lg-3 icon-box wow fadeInUp" style="text-align: center;">
          <h4>Agenda</h4>
          <p>Crie agendas para cada necessidade e associe participantes a elas.<p>
        </div>
      </div>
      <div class="row about-container">
        <div class="col-lg-3 icon-box wow fadeInUp" style="text-align: center;">
          <h4>Edição de <br>documentos on-line</h4>
          <p>Edite documentos on-line de forma colaborativa.<p>
        </div>
        <div class="col-lg-9 icon-box wow fadeInUp" data-wow-delay="0.2s" style="text-align: left;">
          <a href="../assets/images/nextcloud/onlyoffice.png" class="glightbox" >
            <img src="../assets/images/nextcloud/onlyoffice.png" alt="Tela do Nextcloud com edição colaborativa de documentos" />
          </a>
        </div>
      </div>
    </div>
  </section>
  <section id="why-us" class="wow fadeIn">
    <div class="container">
      <header class="section-header">
        <h3>E muito mais...</h3>
        <br>
      </header>
      <div class="row row-eq-height justify-content-center">
        <div class="col-lg-3 mb-3">
          <div class="card wow bounceInUp">
            <i>
              <ion-icon name="phone-portrait-outline"></ion-icon>
              <br>
              Aplicativo para celular
              <p>Tenha seus dados na palma de sua mão, a qualquer momento e em qualquer lugar!</p>
            </i>
          </div>
        </div>
        <div class="col-lg-3 mb-3">
          <div class="card wow bounceInUp">
              <i>
                <ion-icon name="chatbubbles"></ion-icon>
                <br>
                Chat
                <p>Realize chat pessoais <br> ou diretamente em documentos.</p>
              </i>
          </div>
        </div>
        <div class="col-lg-3 mb-3">
          <div class="card wow bounceInUp">
              <i>
                <ion-icon name="videocam"></ion-icon>
                <br>
                Chamada de <br> vídeo
                <p>Realize videoconferências <br>com a equipe</P>
              </i>
          </div>
        </div>
        <div class="col-lg-3 mb-3">
          <div class="card wow bounceInUp">
              <i>
                <ion-icon name="key"></ion-icon>
                <br>
                Criptografia
                <p>Dados criptografados e invioláveis</p>
              </i>
          </div>
          <figure class="nc-window" data-nc-media>
            <span class="nc-window__bar" aria-hidden="true"><i></i><i></i><i></i><em>Arquivos — Nextcloud</em></span>
            <a class="nc-window__frame glightbox" href="{{ $page->baseUrl }}assets/images/nextcloud/arquivos.png" data-gallery="nc-showcase" aria-label="Ampliar imagem: Gestão de arquivos">
              <img loading="lazy" draggable="false" src="{{ $page->baseUrl }}assets/images/nextcloud/arquivos.png" alt="Tela de gestão de arquivos do Nextcloud">
              <span class="nc-window__zoom" aria-hidden="true"><ion-icon name="expand-outline"></ion-icon></span>
            </a>
          </figure>
        </div>
      </article>

      <article class="nc-panel" data-nc-panel tabindex="0">
        <div class="nc-panel__inner">
          <div class="nc-panel__text">
            <span class="nc-panel__idx" data-nc-text>02 · histórico</span>
            <h2 data-nc-text>Log de alterações</h2>
            <p data-nc-text>Acompanhe o histórico completo de cada arquivo — o que mudou, quando e por quem — com total rastreabilidade e transparência.</p>
          </div>
          <figure class="nc-window" data-nc-media>
            <span class="nc-window__bar" aria-hidden="true"><i></i><i></i><i></i><em>Atividades — Nextcloud</em></span>
            <a class="nc-window__frame glightbox" href="{{ $page->baseUrl }}assets/images/nextcloud/logs.png" data-gallery="nc-showcase" aria-label="Ampliar imagem: Log de alterações">
              <img loading="lazy" draggable="false" src="{{ $page->baseUrl }}assets/images/nextcloud/logs.png" alt="Tela de log de alterações do Nextcloud">
              <span class="nc-window__zoom" aria-hidden="true"><ion-icon name="expand-outline"></ion-icon></span>
            </a>
          </figure>
        </div>
      </article>

      <article class="nc-panel" data-nc-panel tabindex="0">
        <div class="nc-panel__inner">
          <div class="nc-panel__text">
            <span class="nc-panel__idx" data-nc-text>03 · usuários</span>
            <h2 data-nc-text>Grupos e permissões</h2>
            <p data-nc-text>Crie grupos, defina papéis e ajuste permissões de acesso com granularidade — cada pessoa vê exatamente o que precisa.</p>
          </div>
          <figure class="nc-window" data-nc-media>
            <span class="nc-window__bar" aria-hidden="true"><i></i><i></i><i></i><em>Usuários — Nextcloud</em></span>
            <a class="nc-window__frame glightbox" href="{{ $page->baseUrl }}assets/images/nextcloud/usuarios.png" data-gallery="nc-showcase" aria-label="Ampliar imagem: Grupos e permissões">
              <img loading="lazy" draggable="false" src="{{ $page->baseUrl }}assets/images/nextcloud/usuarios.png" alt="Tela de gestão de usuários do Nextcloud">
              <span class="nc-window__zoom" aria-hidden="true"><ion-icon name="expand-outline"></ion-icon></span>
            </a>
          </figure>
        </div>
      </article>

      <article class="nc-panel" data-nc-panel tabindex="0">
        <div class="nc-panel__inner">
          <div class="nc-panel__text">
            <span class="nc-panel__idx" data-nc-text>04 · agenda</span>
            <h2 data-nc-text>Calendários e agenda</h2>
            <p data-nc-text>Monte agendas para cada necessidade, associe participantes e mantenha a equipe sincronizada — tudo integrado ao restante do hub.</p>
          </div>
          <figure class="nc-window" data-nc-media>
            <span class="nc-window__bar" aria-hidden="true"><i></i><i></i><i></i><em>Agenda — Nextcloud</em></span>
            <a class="nc-window__frame glightbox" href="{{ $page->baseUrl }}assets/images/nextcloud/agenda.png" data-gallery="nc-showcase" aria-label="Ampliar imagem: Calendários e agenda">
              <img loading="lazy" draggable="false" src="{{ $page->baseUrl }}assets/images/nextcloud/agenda.png" alt="Tela de agenda do Nextcloud">
              <span class="nc-window__zoom" aria-hidden="true"><ion-icon name="expand-outline"></ion-icon></span>
            </a>
          </figure>
        </div>
      </article>

      <article class="nc-panel" data-nc-panel tabindex="0">
        <div class="nc-panel__inner">
          <div class="nc-panel__text">
            <span class="nc-panel__idx" data-nc-text>05 · documentos</span>
            <h2 data-nc-text>Edição online colaborativa</h2>
            <p data-nc-text>Edite textos, planilhas e apresentações direto no navegador, em tempo real e a várias mãos — sem instalar nada, sem perder o controle dos dados.</p>
          </div>
          <figure class="nc-window" data-nc-media>
            <span class="nc-window__bar" aria-hidden="true"><i></i><i></i><i></i><em>Documentos — Nextcloud</em></span>
            <a class="nc-window__frame glightbox" href="{{ $page->baseUrl }}assets/images/nextcloud/onlyoffice.png" data-gallery="nc-showcase" aria-label="Ampliar imagem: Edição online colaborativa">
              <img loading="lazy" draggable="false" src="{{ $page->baseUrl }}assets/images/nextcloud/onlyoffice.png" alt="Tela de edição de documentos online do Nextcloud">
              <span class="nc-window__zoom" aria-hidden="true"><ion-icon name="expand-outline"></ion-icon></span>
            </a>
          </figure>
        </div>
      </article>

      <article class="nc-panel nc-panel--outro" data-nc-panel tabindex="0">
        <div class="nc-panel__inner nc-outro">
          <p class="lc-eyebrow" data-nc-text>Fim do tour</p>
          <h2 data-nc-text>Pronto para ter o seu <span class="lc-accent">próprio hub</span>?</h2>
          <p data-nc-text>Infraestrutura dedicada, suporte humano e dados sob o seu controle.</p>
          <a href="https://t.me/LibreCodeCoop" target="_blank" rel="noopener" class="lc-btn" data-nc-text>Agende uma demonstração <span class="lc-btn__arrow">→</span></a>
        </div>
      </article>

    </div>

    <div class="nc-rail" data-nc-rail aria-hidden="true">
      <span class="nc-rail__label" data-nc-rail-label>o tour</span>
      <span class="nc-rail__dots">
        <b class="is-active"></b><b></b><b></b><b></b><b></b><b></b><b></b>
      </span>
    </div>
  </section>

  {{-- ==========================  E MUITO MAIS  ========================== --}}
  <section id="nc-more" class="lc-section lc-section--ink nc-more-section">
    <div class="lc-shell">
      <div class="lc-head" data-reveal="up">
        <p class="lc-eyebrow lc-eyebrow--index"><b>+</b> / E muito mais</p>
        <h2>Um app para cada frente da sua operação</h2>
        <p>Além dos módulos essenciais, o Nextcloud reúne um ecossistema de aplicações prontas para o dia a dia da equipe.</p>
      </div>

      <div class="nc-more" data-reveal="stagger">
        <article class="nc-more__card">
          <span class="nc-more__icon"><ion-icon name="phone-portrait-outline"></ion-icon></span>
          <h3>App para celular</h3>
          <p>Seus dados na palma da mão, a qualquer hora e em qualquer lugar.</p>
        </article>
        <article class="nc-more__card">
          <span class="nc-more__icon"><ion-icon name="chatbubbles-outline"></ion-icon></span>
          <h3>Chat</h3>
          <p>Conversas pessoais ou direto dentro dos documentos.</p>
        </article>
        <article class="nc-more__card">
          <span class="nc-more__icon"><ion-icon name="videocam-outline"></ion-icon></span>
          <h3>Chamada de vídeo</h3>
          <p>Videoconferências com a equipe, sem depender de terceiros.</p>
        </article>
        <article class="nc-more__card">
          <span class="nc-more__icon"><ion-icon name="key-outline"></ion-icon></span>
          <h3>Criptografia</h3>
          <p>Dados criptografados e invioláveis de ponta a ponta.</p>
        </article>
        <article class="nc-more__card">
          <span class="nc-more__icon"><ion-icon name="grid-outline"></ion-icon></span>
          <h3>Gestão de atividades</h3>
          <p>Quadros Kanban para controlar fluxos de produção.</p>
        </article>
        <article class="nc-more__card">
          <span class="nc-more__icon"><ion-icon name="list-outline"></ion-icon></span>
          <h3>Enquetes</h3>
          <p>Crie e compartilhe enquetes para consulta interna ou externa.</p>
        </article>
        <article class="nc-more__card">
          <span class="nc-more__icon"><ion-icon name="clipboard-outline"></ion-icon></span>
          <h3>Formulários</h3>
          <p>Formulários para a equipe responder ou compartilhar com clientes.</p>
        </article>
        <article class="nc-more__card">
          <span class="nc-more__icon"><ion-icon name="finger-print-outline"></ion-icon></span>
          <h3>Gestor de senhas</h3>
          <p>Guarde e organize suas senhas de forma segura.</p>
        </article>
      </div>
    </div>
  </section>

  {{-- ==========================  CTA FINAL  ========================== --}}
  <section id="nc-cta" class="lc-section lc-section--paper nc-cta">
    <div class="lc-shell">
      <div class="nc-cta__box" data-reveal="up">
        <h2>Gostou? Agende uma demonstração conosco</h2>
        <p>Mostramos o Nextcloud rodando e desenhamos a implantação sob medida para a sua operação.</p>
        <a href="https://t.me/LibreCodeCoop" target="_blank" rel="noopener" class="lc-btn">Falar no Telegram <span class="lc-btn__arrow">→</span></a>
      </div>
      <p class="nc-trademark">Nextcloud é uma marca registrada de Nextcloud GmbH.</p>
    </div>
  </section>

</main>
@endsection
