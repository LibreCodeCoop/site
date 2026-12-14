---
title: LibreCode — Cooperativa de Software Livre
description: Cooperativa de tecnologia especializada em soluções corporativas com software livre. Nuvem privada, gestão, CRM, atendimento e automação com hospedagem no Brasil.
---

@extends('_layouts.main')

@section('body')

  {{-- ==========================  HERO  ========================== --}}
  <section id="intro" class="lc-hero">
    <div class="lc-hero__inner">
      <p class="lc-eyebrow lc-hero__eyebrow" data-reveal="up">Cooperativa de tecnologia livre</p>

      <h1 data-hero-title>
        <span class="lc-line"><span>Tecnologia com</span></span>
        <span class="lc-line"><span class="lc-accent">transparência</span></span>
        <span class="lc-line"><span>e <span class="lc-accent">liberdade</span></span></span>
      </h1>

      <p class="lc-hero__lead" data-reveal="up">
        Somos uma cooperativa digital de especialistas em desenvolvimento de software livre.
      </p>

      <div class="lc-hero__actions" data-reveal="up">
        <a href="#why-us" class="lc-btn">Ver soluções <span class="lc-btn__arrow">→</span></a>
        <a href="{{ $page->baseUrl }}jobs" class="lc-btn lc-btn--ghost">Coopere conosco</a>
      </div>

      <div class="lc-terminal" data-reveal="up" aria-hidden="true">
        <div class="lc-terminal__bar">
          <i></i><i></i><i></i>
          <span>~/librecode</span>
        </div>
        <div class="lc-terminal__body">
          <span data-terminal><span class="p">$</span> whoami</span><span class="lc-caret"></span>
        </div>
      </div>
    </div>

    <div class="lc-scrollcue" aria-hidden="true">
      role para explorar
      <span></span>
    </div>
  </section>

  {{-- ==========================  PRINCÍPIOS (marquee)  ========================== --}}
  <section class="lc-principles" aria-label="Princípios do cooperativismo">
    <div class="lc-marquee">
      <div class="lc-marquee__track" data-marquee data-speed="60">
        <span>Adesão livre</span><span>Gestão democrática</span><span>Participação econômica</span><span>Autonomia</span><span>Educação, formação &amp; informação</span><span>Intercooperação</span><span>Interesse pela comunidade</span>
        <span>Adesão livre</span><span>Gestão democrática</span><span>Participação econômica</span><span>Autonomia</span><span>Educação &amp; formação</span><span>Intercooperação</span><span>Interesse pela comunidade</span>
      </div>
    </div>
  </section>

  <main id="main">
    <!--==========================
      About Us Section
    ============================-->
    <section id="about">
      <div class="container">
        <div class="row about-container">
            <div class="col-lg-6 icon-box wow fadeInUp">
              <div class="icon">
                <img src="{{ $page->baseUrl }}assets/images/coop.png" class="img-fluid" alt="Ilustração sobre cooperativismo e trabalho coletivo">
              </div>
              <h4 class="title"><a href="">Por que uma cooperativa?</a></h4>
              <p class="description">Cooperativas são organizações democráticas, cujas decisões são tomadas de forma coletiva e transparente e onde os cooperados contribuem equitativamente dentro de um princípio de intercooperação e trabalho em conjunto que potencializam a qualidade, produtividade e a economia de escala nos serviços.
                <br>
                O movimento cooperativista trabalha para o desenvolvimento sustentável da comunidade na qual está inserido.</p>
            </div>
            <div class="col-lg-6 icon-box wow fadeInUp" data-wow-delay="0.2s">
              <div class="icon">
                <i>
                  <img src="{{ $page->baseUrl }}assets/images/gnu.png" class="img-fluid" alt="Mascote GNU representando software livre">
                </i>
              </div>
              <h4 class="title"><a href="">Por que software livre (SL)?</a></h4>
              <p class="description">
                Um projeto de licença livre é construído colaborativamente, de modo que está em constante crescimento e sendo constantemente testado e corrigido em suas atualizações.
                Por ser aberto, o código de um SL é 100% auditável, permitindo identificar a existência de qualquer erro ou falha de segurança em seu interior que possa deixar vulnerável os dados trafegados no sistema.
                Por isso, um SL permite uma política de segurança de dados muito mais transparente do que um software proprietário.
              </p>
            </div>
        </div>
      </div>
    </section>
    <!--==========================
      Why Us Section
    ============================-->
    <section id="why-us" class="wow fadeIn">
      <div class="container">
        <header class="section-header">
          <h3>Soluções</h3>
          <p>Todas as nossas soluções podem ser customizadas e adaptadas às necessidades de cada cliente.Confira!</p>
        </header>
        <div class="row row-eq-height justify-content-center">
          <div class="col-lg-6 mb-6">
            <div class="card wow bounceInUp pr-5 pl-5">
              <img class="rounded mx-auto d-block mt-3" src="{{ $page->baseUrl }}assets/images/nextcloud/logo.png" alt="Logo do Nextcloud" width="150px">
              <p class="mb-4 mt-2 h4">Sua nuvem privada para armazenamento de documentos e colaboração eficiente para equipes de qualquer tamanho.</p>
              <div class="card-body">
                <a href="{{ $page->baseUrl }}nextcloud" class="btn btn-secondary btn-lg btn-block">Conheça!</a>
              </div>
            </div>
          </div>
          <div class="col-lg-6 mb-6">
            <div class="card wow bounceInUp pr-5 pl-5">
               <img class="rounded mx-auto d-block mt-3" src="{{ $page->baseUrl }}assets/images/logo/libresign.png" alt="Logo do LibreSign" width="150px">
               <p class="mt-5 mb-4 h4">Plataforma completa para assinatura digital de documentos, com praticidade e segurança e validade jurídica.</p>
              <div class="card-body">
                <a href="https://libresign.coop/" class="btn btn-secondary btn-lg btn-block" target="_blank">Conheça!</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- ==========================  SOLUÇÕES  ========================== --}}
    <section id="why-us" class="lc-section lc-section--ink" style="padding-top:0">
      <div class="lc-shell">
        <div class="lc-head" data-reveal="up">
          <p class="lc-eyebrow lc-eyebrow--index"><b>03</b> / Soluções</p>
          <h2>Ferramentas livres, prontas para o seu contexto</h2>
          <p>Todas as nossas soluções podem ser customizadas e adaptadas às necessidades de cada cliente. Confira!</p>
        </div>
        <div class="row no-gutters clients-wrap clearfix wow fadeInUp">
          <div class="col-lg-3 col-md-4 col-xs-6">
            <div class="client-logo">
              <img src="{{ $page->baseUrl }}assets/images/clients/prefeitura-nikiti.png" class="img-fluid" alt="Logo da Prefeitura de Niterói">
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-xs-6">
            <div class="client-logo">
              <img src="{{ $page->baseUrl }}assets/images/clients/client-2.png" class="img-fluid" alt="Logo do cliente apresentado pela LibreCode">
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-xs-6">
            <div class="client-logo">
              <img src="{{ $page->baseUrl }}assets/images/clients/client-3.png" class="img-fluid" alt="Logo do cliente apresentado pela LibreCode">
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-xs-6">
            <div class="client-logo">
              <img src="{{ $page->baseUrl }}assets/images/clients/client-4.jpg" class="img-fluid" alt="Logo do cliente apresentado pela LibreCode">
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-xs-6">
            <div class="client-logo">
              <img src="{{ $page->baseUrl }}assets/images/clients/client-5.png" class="img-fluid" alt="Logo do cliente apresentado pela LibreCode">
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-xs-6">
            <div class="client-logo">
              <img src="{{ $page->baseUrl }}assets/images/clients/client-6.png" class="img-fluid" alt="Logo do cliente apresentado pela LibreCode">
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-xs-6">
            <div class="client-logo">
              <img src="{{ $page->baseUrl }}assets/images/clients/nicbr.png" class="img-fluid" alt="Logo do NIC.br">
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-xs-6">
            <div class="client-logo">
              <img src="{{ $page->baseUrl }}assets/images/clients/amperj.jpg" class="img-fluid" alt="Logo da AMPERJ">
            </div>
          </article>

        </div>

        <div class="lc-tools-head" data-reveal="up">
          <h3>E todo o ecossistema livre que a sua operação precisa</h3>
          <p>Implantamos, hospedamos e damos suporte a aplicações livres para gestão, análise de dados e educação.</p>
        </div>

        <div class="lc-tools" data-reveal="stagger">
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/matomo.png" alt="Logo do Matomo"></div>
            <h4>Matomo</h4>
            <p>Analytics web com total privacidade e dados sob seu controle.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/suitecrm.png" alt="Logo do SuiteCRM"></div>
            <h4>SuiteCRM</h4>
            <p>Gestão de relacionamento com clientes, sem licença por usuário.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/mautic.png" alt="Logo do Mautic"></div>
            <h4>Mautic</h4>
            <p>Automação de marketing para campanhas e gestão de leads.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/akaunting.png" alt="Logo do Akaunting"></div>
            <h4>Akaunting</h4>
            <p>Gestão financeira e contábil online para a sua organização.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/kimai.png" alt="Logo do Kimai"></div>
            <h4>Kimai</h4>
            <p>Controle de tempo e apontamento de horas trabalhadas.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/limesurvey.png" alt="Logo do LimeSurvey"></div>
            <h4>LimeSurvey</h4>
            <p>Pesquisas e formulários avançados com dados soberanos.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/yourls.png" alt="Logo do Yourls"></div>
            <h4>Yourls</h4>
            <p>Encurtador de URLs próprio, com métricas e sob seu domínio.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/moodle.png" alt="Logo do Moodle"></div>
            <h4>Moodle</h4>
            <p>Ambiente completo de ensino a distância e cursos online.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/ieducar.png" alt="Logo do iEducar"></div>
            <h4>iEducar</h4>
            <p>Gestão escolar pública, da matrícula ao histórico acadêmico.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/ojs.png" alt="Logo do OJS"></div>
            <h4>OJS</h4>
            <p>Publicação e gestão de periódicos científicos (Open Journal Systems).</p>
          </article>
        </div>

        <div class="lc-tools-cta" data-reveal="up">
          <p>Precisa de algo específico? Desenhamos a arquitetura sob medida para o seu caso.</p>
          <a href="#contact" class="lc-btn">Solicitar diagnóstico <span class="lc-btn__arrow">→</span></a>
        </div>
      </div>
    </section>
    <section id="faq" class="section-bg">
      <div class="container">
        <div class="section-header">
          <h3>Perguntas frequentes</h3>
          <p>Respostas objetivas para facilitar a compreensão do trabalho da LibreCode por pessoas e mecanismos de busca baseados em IA.</p>
        </div>
        <div class="row">
          @foreach ($page->homepageFaq as $item)
            <div class="col-lg-6 mb-4">
              <div class="card h-100 p-4">
                <h4 class="h5">{{ $item['question'] }}</h4>
                <p class="mb-0">{{ $item['answer'] }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
    <!--==========================
      Apoie Section
    ============================-->
    <section id="apoie" class="section-bg">
      <div class="container">
        <div class="section-header">
          <h3>Apoie</h3>
          <p>Se você utiliza ou deseja utilizar nossos produtos e gostaria de contribuir com o desenvolvimento deles.
            Existem diversas formas de você nos apoiar:</p>
        </div>
        <div class="row apoie-wrap clearfix wow fadeInUp justify-content-md-center">
          <div class="col-lg-6 col-md-6 col-xs-6">
            <div class="apoie-logo">
              <i class="fa fa-github fa-5x" aria-hidden="true"></i>
            </div>
            <p class="text-justify p-5">
              O GitHub Sponsors permite à comunidade de desenvolvedores apoiar financeiramente as pessoas e organizações que projetam, criam e mantêm projetos de código aberto do qual dependem, diretamente no GitHub.
            </p>
            <a class="pl-5" href="https://github.com/sponsors/LibreSign" target="_blank">
              Ir para Github Sponsor
            </a>
          </div>
          <aside class="lc-support__aside">
            <p># cada contribuição financia<br>&nbsp;&nbsp;correções, novas funcionalidades<br>&nbsp;&nbsp;e a manutenção de código<br>&nbsp;&nbsp;auditável e livre para todos.</p>
          </aside>
        </div>
      </div>
    </section>

  </main>

  @include('_partials.contact_form')

@endsection
