---
title: LibreCode — Cooperativa de Software Livre
description: Cooperativa de tecnologia especializada em soluções corporativas com software livre. Nuvem privada, gestão, CRM, atendimento e automação com hospedagem no Brasil.
---

@extends('_layouts.main')

@section('body')

  {{-- ==========================  HERO  ========================== --}}
  @php
    $mainLogos = ['solucoes/nextcloud.png', 'logo/libresign.png'];
    $toolLogos = [
      'solucoes/mailcow.svg', 'solucoes/matomo.png', 'solucoes/suitecrm.png', 'solucoes/mautic.png',
      'solucoes/akaunting.png', 'solucoes/kimai.png', 'solucoes/limesurvey.png', 'solucoes/yourls.png',
      'solucoes/moodle.png', 'solucoes/ieducar.png', 'solucoes/ojs.png',
    ];
  @endphp
  <section id="intro" class="lc-hero lc-hero--offer">
    <div class="lc-hero__inner">
      <p class="lc-eyebrow lc-hero__eyebrow" data-reveal="up">Cooperativa de tecnologia livre</p>

      <h1 data-hero-title>
        <span class="lc-line"><span><span class="lc-accent">Nuvem privada</span></span></span>
        <span class="lc-line"><span>e <span class="lc-accent">assinatura digital</span></span></span>
        <span class="lc-line"><span>com software livre,</span></span>
        <span class="lc-line"><span>hospedadas no Brasil</span></span>
      </h1>

      <p class="lc-hero__lead" data-reveal="up">
        Implantamos, hospedamos e damos suporte para órgãos públicos, empresas e organizações sociais.
      </p>

      <div class="lc-hero__actions" data-reveal="up">
        <a href="#contact" class="lc-btn">Solicitar diagnóstico <span class="lc-btn__arrow">→</span></a>
        <a href="#why-us" class="lc-btn lc-btn--ghost">Ver soluções</a>
      </div>

      {{-- Decorative: every tool is named in the solutions section. Orbit on wide screens, strip on the others. --}}
      <div class="lc-orbit" data-reveal="up" aria-hidden="true">
        <div class="lc-orbit__core">
          @foreach ($mainLogos as $logo)
            <span class="lc-logo-plate"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/{{ $logo }}" alt=""></span>
          @endforeach
        </div>
        <div class="lc-orbit__ring">
          @foreach ($toolLogos as $index => $logo)
            <div class="lc-orbit__slot" style="--angle: {{ $index * 360 / count($toolLogos) }}deg">
              <span class="lc-logo-plate"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/{{ $logo }}" alt=""></span>
            </div>
          @endforeach
        </div>
      </div>

      <div class="lc-logo-strip lc-marquee" data-reveal="up" aria-hidden="true" tabindex="-1">
        <div class="lc-marquee__track" data-marquee data-speed="30">
          @foreach (array_merge($mainLogos, $toolLogos) as $logo)
            <span class="lc-logo-plate"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/{{ $logo }}" alt=""></span>
          @endforeach
        </div>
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

  <main id="main">

    {{-- ==========================  SOLUÇÕES  ========================== --}}
    <section id="why-us" class="lc-section lc-section--ink">
      <div class="lc-shell">
        <div class="lc-head" data-reveal="up">
          <p class="lc-eyebrow lc-eyebrow--index"><b>01</b> / Soluções</p>
          <h2>Ferramentas livres, prontas para o seu contexto</h2>
          <p>Implantamos, hospedamos e damos suporte a aplicações livres, customizadas e adaptadas às necessidades de cada cliente.</p>
        </div>

        <div class="lc-solutions">

          <article class="lc-solution" data-reveal="up">
            <div class="lc-solution__body">
              <span class="lc-solution__idx">01 — nuvem privada</span>
              <h3>Guarde e edite documentos em equipe</h3>
              <p>Com o <strong>Nextcloud</strong>, sua nuvem privada para armazenamento de documentos e colaboração eficiente para equipes de qualquer tamanho.</p>
              <a href="{{ $page->baseUrl }}nextcloud" class="lc-btn">Conheça o Nextcloud <span class="lc-btn__arrow">→</span></a>
            </div>
            <div class="lc-solution__media">
              <img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/nextcloud.png" alt="Nextcloud — nuvem privada" data-media>
            </div>
          </article>

          <article class="lc-solution lc-solution--dpg" data-reveal="up">
            <div class="lc-solution__body">
              <span class="lc-solution__idx">02 — assinatura digital</span>
              <h3>Assine documentos com validade jurídica</h3>
              <p>Com o <strong>LibreSign</strong>, plataforma completa para assinatura digital de documentos, com praticidade e segurança.</p>

              <a class="lc-dpg" href="https://www.digitalpublicgoods.net/r/libresign" target="_blank" rel="noopener"
                 title="Ver o registro do LibreSign na Digital Public Goods Alliance">
                <img class="lc-dpg__seal" loading="lazy"
                     src="{{ $page->baseUrl }}assets/images/dpg/dpg-badge-w.svg"
                     alt="Selo Digital Public Good (Bem Público Digital)">
                <span class="lc-dpg__text">
                  <b>Reconhecido como Bem Público Digital</b>
                  <span class="lc-dpg__meta">Verificado pela Digital Public Goods Alliance</span>
                </span>
                <span class="lc-dpg__go" aria-hidden="true">↗</span>
              </a>

              <a href="https://libresign.coop/" target="_blank" rel="noopener" class="lc-btn">Conheça o LibreSign <span class="lc-btn__arrow">→</span></a>
            </div>
            <div class="lc-solution__media">
              <img loading="lazy" src="{{ $page->baseUrl }}assets/images/logo/libresign.png" alt="LibreSign — assinatura digital" data-media>
            </div>
          </article>

        </div>

        <div class="lc-tools-head" data-reveal="up">
          <h3>E todo o ecossistema livre que a sua operação precisa</h3>
          <p>Aplicações para e-mail, gestão, análise de dados e educação.</p>
        </div>

        <div class="lc-tools" data-reveal="stagger">
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/mailcow.svg" alt="Logo do mailcow"></div>
            <h4>Tenha e-mail no seu domínio</h4>
            <p>Hospedagem de e-mail com dados sob seu controle, com o mailcow.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/matomo.png" alt="Logo do Matomo"></div>
            <h4>Entenda o público do seu site</h4>
            <p>Analytics web com total privacidade e dados sob seu controle, com o Matomo.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/suitecrm.png" alt="Logo do SuiteCRM"></div>
            <h4>Organize a relação com clientes</h4>
            <p>CRM sem licença por usuário, com o SuiteCRM.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/mautic.png" alt="Logo do Mautic"></div>
            <h4>Automatize seu marketing</h4>
            <p>Campanhas e gestão de leads, com o Mautic.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/akaunting.png" alt="Logo do Akaunting"></div>
            <h4>Controle suas finanças</h4>
            <p>Gestão financeira e contábil online, com o Akaunting.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/kimai.png" alt="Logo do Kimai"></div>
            <h4>Registre horas trabalhadas</h4>
            <p>Controle de tempo e apontamento de horas, com o Kimai.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/limesurvey.png" alt="Logo do LimeSurvey"></div>
            <h4>Faça pesquisas e formulários</h4>
            <p>Questionários avançados com dados soberanos, com o LimeSurvey.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/yourls.png" alt="Logo do Yourls"></div>
            <h4>Encurte links no seu domínio</h4>
            <p>Encurtador de URLs próprio e com métricas, com o Yourls.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/moodle.png" alt="Logo do Moodle"></div>
            <h4>Ofereça cursos online</h4>
            <p>Ambiente completo de ensino a distância, com o Moodle.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/ieducar.png" alt="Logo do iEducar"></div>
            <h4>Administre redes de ensino</h4>
            <p>Gestão escolar pública, da matrícula ao histórico acadêmico, com o iEducar.</p>
          </article>
          <article class="lc-tool">
            <div class="lc-tool__logo"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/solucoes/ojs.png" alt="Logo do OJS"></div>
            <h4>Publique periódicos científicos</h4>
            <p>Publicação e gestão de revistas, com o OJS (Open Journal Systems).</p>
          </article>
        </div>

        <div class="lc-tools-cta" data-reveal="up">
          <p>Precisa de algo específico? Desenhamos a arquitetura sob medida para o seu caso.</p>
          <a href="#contact" class="lc-btn">Solicitar diagnóstico <span class="lc-btn__arrow">→</span></a>
        </div>
      </div>
    </section>

    {{-- ==========================  CLIENTES  ========================== --}}
    <section id="clients" class="lc-section lc-section--paper">
      <div class="lc-shell">
        <div class="lc-head" data-reveal="up">
          <p class="lc-eyebrow lc-eyebrow--index"><b>02</b> / Clientes</p>
          <h2>Reconhecidos do setor público ao terceiro setor</h2>
          <p>Nossa expertise e a singularidade de nosso modelo de negócio são creditadas por diversos atores dos setores público, privado e do terceiro setor.</p>
        </div>
      </div>

      <div class="lc-clients-row lc-marquee" data-reveal="up">
        <div class="lc-marquee__track" data-marquee data-speed="34">
          @php
            $clients = [
              'prefeitura-nikiti.png','client-2.png','client-3.png','client-4.jpg',
              'client-5.png','client-6.png','nicbr.png','amperj.jpg'
            ];
          @endphp
          @foreach (array_merge($clients, $clients) as $c)
            <span class="lc-client"><img loading="lazy" src="{{ $page->baseUrl }}assets/images/clients/{{ $c }}" alt="Cliente LibreCode"></span>
          @endforeach
        </div>
      </div>
    </section>

    {{-- ==========================  DIFERENCIAIS  ========================== --}}
    <section id="diferenciais" class="lc-section lc-section--ink">
      <div class="lc-shell">
        <div class="lc-head" data-reveal="up">
          <p class="lc-eyebrow lc-eyebrow--index"><b>03</b> / Por que a LibreCode</p>
          <h2>Controle, autonomia e <span class="lc-accent">soberania de dados</span></h2>
          <p>Unimos experiência técnica e valores cooperativistas para entregar soluções úteis, seguras e sustentáveis — sem prender a sua operação a um fornecedor.</p>
        </div>

        <div class="lc-diff" data-reveal="stagger">
          <article class="lc-diff__card">
            <div class="lc-diff__icon"><i class="fa fa-server" aria-hidden="true"></i></div>
            <h3>Hospedagem própria</h3>
            <p>Infraestrutura brasileira com controle e privacidade. Seus dados ficam no Brasil.</p>
          </article>
          <article class="lc-diff__card">
            <div class="lc-diff__icon"><i class="fa fa-users" aria-hidden="true"></i></div>
            <h3>Suporte especializado</h3>
            <p>Atendimento direto, ágil e no seu idioma, focado no que a sua operação precisa.</p>
          </article>
          <article class="lc-diff__card">
            <div class="lc-diff__icon"><i class="fa fa-cogs" aria-hidden="true"></i></div>
            <h3>Customização sob demanda</h3>
            <p>Adaptamos cada solução ao que a sua operação realmente precisa.</p>
          </article>
          <article class="lc-diff__card">
            <div class="lc-diff__icon"><i class="fa fa-lock" aria-hidden="true"></i></div>
            <h3>Dados sob seu controle</h3>
            <p>Você decide onde os dados ficam e para onde migrar, sem dependência de fornecedor único.</p>
          </article>
          <article class="lc-diff__card">
            <div class="lc-diff__icon"><i class="fa fa-shield" aria-hidden="true"></i></div>
            <h3>Conformidade com a LGPD</h3>
            <p>Soluções pensadas para privacidade desde o início e alinhadas à LGPD.</p>
          </article>
          <article class="lc-diff__card">
            <div class="lc-diff__icon"><i class="fa fa-unlock-alt" aria-hidden="true"></i></div>
            <h3>Sem dependência de Big Techs</h3>
            <p>Independência tecnológica com software livre e sem surpresas no contrato.</p>
          </article>
        </div>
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

    {{-- ==========================  QUEM SOMOS  ========================== --}}
    <section id="about" class="lc-section lc-section--ink">
      <div class="lc-shell">
        <div class="lc-head" data-reveal="up">
          <p class="lc-eyebrow lc-eyebrow--index"><b>04</b> / Quem somos</p>
          <h2>Duas ideias, um mesmo princípio: <span class="lc-accent">poder distribuído</span></h2>
          <p>Nossa forma de trabalhar e o software que construímos nascem da mesma convicção — decisões e código devem estar à vista de todos.</p>
        </div>

        <div class="lc-why" data-reveal="stagger">
          <article class="lc-why__card">
            <div class="lc-why__idx">01</div>
            <div class="lc-why__icon"><img src="{{ $page->baseUrl }}assets/images/coop.png" alt="Cooperativismo"></div>
            <h3>Por que uma cooperativa?</h3>
            <p>Cooperativas são organizações democráticas, cujas decisões são tomadas de forma coletiva e transparente e onde os cooperados contribuem equitativamente dentro de um princípio de intercooperação e trabalho em conjunto que potencializam a qualidade, produtividade e a economia de escala nos serviços.</p>
            <p>O movimento cooperativista trabalha para o desenvolvimento sustentável da comunidade na qual está inserido.</p>
            <a class="lc-why__link" href="{{ $page->baseUrl }}posts/os-7-principios-do-cooperativismo" target="_blank" rel="noopener">Conheça os 7 princípios do cooperativismo <span aria-hidden="true">→</span></a>
          </article>

          <article class="lc-why__card">
            <div class="lc-why__idx">02</div>
            <div class="lc-why__icon"><img src="{{ $page->baseUrl }}assets/images/gnu.png" alt="Software livre / GNU"></div>
            <h3>Por que software livre?</h3>
            <p>Um projeto de licença livre é construído colaborativamente, de modo que está em constante crescimento e sendo constantemente testado e corrigido em suas atualizações. Por ser aberto, o código de um software livre é 100% auditável, permitindo identificar qualquer erro ou falha de segurança que possa deixar vulnerável os dados trafegados no sistema.</p>
            <p>Por isso, um software livre permite uma política de segurança de dados muito mais transparente do que um software proprietário.</p>
          </article>
        </div>
      </div>
    </section>

    {{-- ==========================  APOIE  ========================== --}}
    <section id="apoie" class="lc-section lc-section--ink">
      <div class="lc-shell">
        <div class="lc-head" data-reveal="up">
          <p class="lc-eyebrow lc-eyebrow--index"><b>05</b> / Apoie</p>
          <h2>Software livre se sustenta com <span class="lc-accent">comunidade</span></h2>
          <p>Se você utiliza ou deseja utilizar nossos produtos e gostaria de contribuir com o desenvolvimento deles, existem diversas formas de nos apoiar.</p>
        </div>

        <div class="lc-support" data-reveal="up">
          <div class="lc-support__main">
            <div class="lc-support__badge"><i class="fa fa-github" aria-hidden="true"></i></div>
            <h3>GitHub Sponsors</h3>
            <p>O GitHub Sponsors permite à comunidade de desenvolvedores apoiar financeiramente as pessoas e organizações que projetam, criam e mantêm os projetos de código aberto dos quais dependem — diretamente no GitHub.</p>
            <a href="https://github.com/sponsors/LibreSign" target="_blank" rel="noopener" class="lc-btn">Ir para o GitHub Sponsors <span class="lc-btn__arrow">→</span></a>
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
