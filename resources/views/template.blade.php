@php
    $gh = 'https://github.com/Alexandre-Schielke';
    $li = 'https://www.linkedin.com/in/alexandre-schielke';
    $mail = 'alexandre@codezeus.com.br';
    $wa = 'https://wa.me/5591981485996';
    $cv = asset('curriculo-alexandre-schielke.pdf');
    $cvName = 'Curriculo-Alexandre-Schielke.pdf';

    $nav = [
        ['about', 'Sobre'],
        ['skill', 'Habilidades'],
        ['ai', 'IA'],
        ['projects', 'Projetos'],
        ['journey', 'Jornada'],
    ];

    $stats = [
        ['10+', 'Anos de carreira'],
        ['1.000+', 'Code reviews'],
        ['3', 'Gateways de pagamento'],
        ['10+', 'Sistemas entregues'],
    ];

    $skills = [
        ['fa-server', 'Back-end', ['PHP 8', 'Laravel', 'MySQL', 'Redis', 'Filas (Horizon)', 'API REST', 'PHPUnit']],
        ['fa-shield-halved', 'Segurança e identidade', ['Limite de tentativas', 'OTP e 2FA', 'Auditoria de login', 'OWASP', 'AWS Rekognition', 'Liveness e face match']],
        ['fa-credit-card', 'Pagamentos e integrações', ['Pix e cartão', 'Webhooks', 'Estorno e chargeback', 'Assinaturas', 'SMS e WhatsApp com fallback']],
        ['fa-chart-line', 'Infra e observabilidade', ['Docker', 'GitHub Actions', 'VPS Linux e Caddy', 'ELK', 'Grafana e Loki', 'Deploy com backup']],
        ['fa-robot', 'IA no desenvolvimento', ['Claude Code', 'Agentes com escopo fechado', 'Skills', 'MCP', 'Regras por projeto', 'Revisão independente', 'Documentação viva']],
        ['fa-palette', 'Front-end (complementar)', ['Blade e Livewire', 'Tailwind CSS', 'Vite', 'JavaScript', 'Vue.js', 'HTML e CSS']],
    ];

    $ai = [
        ['A IA investiga, eu decido', 'Delego investigação, documentação e conferência. Commit, deploy e qualquer ação externa passam sempre por mim.'],
        ['Agentes e skills com escopo fechado', 'Um agente investiga bugs, outro documenta. Cada um só escreve em uma pasta e nenhum altera código sozinho. Skills guardam os procedimentos que se repetem.'],
        ['Skills para o que se repete', 'Procedimentos recorrentes viram skills reutilizáveis: a IA segue o mesmo passo a passo em qualquer projeto, sem eu repetir a instrução.'],
        ['Hipótese não é fato', 'Um sintoma não é um bug. Achado só vira documento depois de confirmado no código.'],
        ['Correção vira regra', 'Quando a IA erra, a correção vira uma regra escrita no projeto e o erro não se repete.'],
    ];

    $projects = [
        ['fa-cart-shopping', 'E-commerce com pagamentos', 'Loja com Pix e cartão via gateway: cobranças, webhooks, estorno, disputas e expiração automática de Pix. Estoque por lote com validade.', ['Laravel', 'Pix', 'Webhooks', 'Docker']],
        ['fa-barcode', 'PDV e gestão de estoque', 'Venda de balcão, estoque por loja, código de barras, comissão de vendedores e dashboard para varejo.', ['Laravel', 'MySQL', 'API', 'Docker']],
        ['fa-window-maximize', 'Portais com painel administrativo', 'CMS próprio com banners, conteúdo, arquivos e permissões. Portal de transparência e SEO técnico, com URL canônica e sitemap.', ['PHP', 'Blade', 'SEO técnico']],
        ['fa-diagram-project', 'Plataforma web de ponta a ponta', 'Autenticação, filas com Horizon, observabilidade com Grafana e Loki, deploy automático em VPS e backup do banco.', ['Laravel', 'Redis', 'Grafana', 'GitHub Actions']],
    ];

    $experience = [
        ['2025-07', 'Jul 2025', 'Engenheiro de Software Back-end Sênior', 'Atlas Technologies · Cadastro e segurança de acesso', 'Segurança de autenticação, verificação de identidade por vídeo com AWS Rekognition, OTP com troca automática de provedor e testes A/B atrás de feature flags.'],
        ['2021-07', 'Jul 2021 a Jul 2025', 'Engenheiro de Software Back-end', 'Atlas Technologies · Painel do anunciante', 'Planos e assinaturas, exclusão de conta com retenção, gamificação e integrações com Movidesk, RD Station e OneSignal.'],
        ['2019-01', 'Jan 2019 até hoje', 'Desenvolvedor Full-stack e responsável técnico', 'Freelance', 'Sistemas web de ponta a ponta para clientes, do levantamento de requisitos ao deploy e ao monitoramento.'],
        ['2021-03', 'Mar a Jul 2021', 'Analista e desenvolvedor', 'SectoTech e TAGSELL', 'Sistema de gestão jurídica em CakePHP e manutenção de um sistema de controle de gastos com publicidade.'],
        ['2019-03', 'Mar a Ago 2019', 'Programador pleno', 'Contabilix Contabilidade Online', 'Novos módulos, correções na emissão de notas fiscais, relatórios e integrações.'],
        ['2016-02', 'Fev 2016 a Mar 2019', 'Desenvolvedor júnior', 'Web-Simples', 'Sites institucionais, e-commerce, portais e dashboards em PHP, inclusive projetos legados em 5.x.'],
    ];

    $studies = [
        ['2020-06', 'Jun 2020', 'Laravel Developer', 'UpInside Treinamentos', 'Certificação de desenvolvimento com Laravel.'],
        ['2016-01', '2013 a 2016', 'Tecnólogo em Análise e Desenvolvimento de Sistemas', 'Universidade da Amazônia (Unama)', 'Graduação tecnológica em desenvolvimento de sistemas.'],
    ];

    $socials = [
        [$gh, 'fa-brands fa-github', 'GitHub', 'hover:bg-neutral-800', 'GitHub de Alexandre Schielke', true],
        [$li, 'fa-brands fa-linkedin-in', 'LinkedIn', 'hover:bg-blue-600', 'LinkedIn de Alexandre Schielke', true],
        ['mailto:' . $mail, 'fa-regular fa-envelope', 'E-mail', 'hover:bg-red-500', 'Enviar e-mail para Alexandre Schielke', false],
        [$wa, 'fa-brands fa-whatsapp', 'WhatsApp', 'hover:bg-green-600', 'WhatsApp de Alexandre Schielke', true],
    ];

    $pageTitle = 'Alexandre Schielke | Engenheiro de Software Back-end Sênior';
    $pageDescription = 'Engenheiro de software back-end sênior em PHP e Laravel. Segurança de autenticação, verificação de identidade, pagamentos e observabilidade. Pelotas, RS, remoto.';
    $typed = 'Segurança, identidade e pagamentos, do código ao deploy.';
@endphp
<!doctype html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    {{-- SEO --}}
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="keywords" content="engenheiro de software, back-end, PHP, Laravel, MySQL, Docker, AWS Rekognition, segurança de aplicações, pagamentos, Pix, observabilidade, freelancer">
    <meta name="author" content="Alexandre Schielke">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ config('app.url') }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ config('app.url') }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:image" content="{{ asset('image/fotopng.png') }}">
    <meta property="og:locale" content="pt_BR">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ asset('image/fotopng.png') }}">

    {{-- Schema.org structured data --}}
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => 'Alexandre Schielke',
        'jobTitle' => 'Engenheiro de Software Back-end Sênior',
        'url' => config('app.url'),
        'image' => asset('image/fotopng.png'),
        'description' => $pageDescription,
        'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Pelotas', 'addressRegion' => 'RS', 'addressCountry' => 'BR'],
        'worksFor' => ['@type' => 'Organization', 'name' => 'Atlas Technologies'],
        'sameAs' => [$gh, $li],
        'knowsAbout' => ['PHP', 'Laravel', 'MySQL', 'Docker', 'AWS Rekognition', 'Segurança de aplicações', 'Integração de pagamentos', 'Observabilidade', 'Claude Code', 'Agentes de IA', 'Skills', 'MCP'],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>

    {{-- Theme --}}
    <meta name="theme-color" content="#171717">

    {{-- Preconnect para recursos externos --}}
    <link rel="preconnect" href="https://kit.fontawesome.com" crossorigin>
    <link rel="preconnect" href="https://ka-f.fontawesome.com" crossorigin>

    {{-- Assets --}}
    @vite('resources/css/app.css')
    <link rel="preload" href="{{ asset('css/style.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('css/style.css') }}"></noscript>
    <script src="https://kit.fontawesome.com/8005c041ac.js" crossorigin="anonymous" defer></script>
    <script src="{{ asset('js/text-animate.js') }}" defer></script>
    <script src="{{ asset('js/animate-scroll.js') }}" defer></script>
    <script src="{{ asset('js/scroll-to-top.js') }}" defer></script>
    <script src="{{ asset('js/menu.js') }}" defer></script>
</head>
<body class="bg-neutral-900">

<a href="#conteudo-principal" class="skip-link">Pular para o conteúdo</a>

<header class="bg-neutral-900/95 backdrop-blur sticky top-0 z-50 border-b border-neutral-800" role="banner">
    <div class="container">
        <nav class="flex items-center justify-between py-4" aria-label="Navegação principal">
            <a href="#introduction" class="text-white text-xl font-bold tracking-wide" aria-label="schielke.dev, início">
                schielke<span class="text-yellow-600">.dev</span>
            </a>

            <ul class="hidden md:flex items-center gap-6 text-sm text-neutral-300">
                @foreach ($nav as [$id, $label])
                    <li><a href="#{{ $id }}" data-nav="{{ $id }}" class="nav-link hover:text-yellow-500 transition-colors">{{ $label }}</a></li>
                @endforeach
                <li>
                    <a href="{{ $cv }}" download="{{ $cvName }}" class="inline-flex items-center gap-2 border border-yellow-600 text-yellow-500 font-semibold px-4 py-2 rounded-lg hover:bg-yellow-600 hover:text-neutral-900 transition-colors">
                        <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i> Currículo
                    </a>
                </li>
                <li>
                    <a href="#contact" data-nav="contact" class="bg-yellow-600 text-neutral-900 font-semibold px-4 py-2 rounded-lg hover:bg-yellow-500 transition-colors">Contato</a>
                </li>
            </ul>

            <button type="button" id="menu-toggle" class="md:hidden text-neutral-200 w-11 h-11 grid place-items-center rounded-lg border border-neutral-700"
                    aria-expanded="false" aria-controls="menu-mobile" aria-label="Abrir menu">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>
        </nav>

        <ul id="menu-mobile" class="hidden md:hidden flex-col gap-1 pb-4 text-neutral-200">
            @foreach ($nav as [$id, $label])
                <li><a href="#{{ $id }}" class="block px-3 py-3 rounded-lg hover:bg-neutral-800">{{ $label }}</a></li>
            @endforeach
            <li><a href="{{ $cv }}" download="{{ $cvName }}" class="block px-3 py-3 rounded-lg border border-yellow-600 text-yellow-500 font-semibold text-center mt-2">Baixar currículo (PDF)</a></li>
            <li><a href="#contact" class="block px-3 py-3 rounded-lg bg-yellow-600 text-neutral-900 font-semibold text-center mt-2">Contato</a></li>
        </ul>
    </div>
</header>

<main id="conteudo-principal">

    <section id="introduction" aria-labelledby="intro-heading" class="relative py-16 md:py-24 bg-neutral-900" style="background-image: url('{{ asset('image/imgbg.png') }}'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="flex justify-between items-center gap-8">
                <div class="w-full sm:w-3/5 md:w-[55%]">
                    <span class="inline-flex items-center gap-2 bg-yellow-600/10 border border-yellow-600/30 text-yellow-500 text-xs font-medium px-3 py-1 rounded-full mb-4">
                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 animate-pulse" aria-hidden="true"></span>
                        Pelotas, RS · Remoto · Disponível para projetos
                    </span>
                    <h1 id="intro-heading" class="text-white text-3xl sm:text-4xl lg:text-6xl font-bold leading-tight">
                        <span class="text-yellow-600">Engenheiro de software</span><br>
                        back-end sênior.
                    </h1>
                    <p class="mt-4 text-neutral-300 text-lg max-w-xl">
                        PHP e Laravel com experiência comprovada em produtos de alto tráfego, com foco em segurança de autenticação, verificação de identidade e pagamentos.
                    </p>
                    <p id="text" class="mt-3 text-yellow-500/90 text-base min-h-[1.75rem]" data-text="{{ $typed }}">{{ $typed }}</p>
                    <div class="flex flex-wrap gap-3 mt-8">
                        <a href="{{ $cv }}" download="{{ $cvName }}" class="inline-flex items-center gap-2 bg-yellow-600 text-neutral-900 font-bold px-6 py-3 rounded-lg shadow-lg shadow-yellow-600/25 hover:bg-yellow-500 transition-colors">
                            <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i>
                            Baixar currículo (PDF)
                        </a>
                        <a href="#projects" class="inline-flex items-center gap-2 border border-neutral-600 text-neutral-200 px-5 py-3 rounded-lg hover:border-yellow-600 hover:text-yellow-500 transition-colors">
                            Ver projetos
                            <i class="fa-solid fa-arrow-right text-sm" aria-hidden="true"></i>
                        </a>
                        <a href="#contact" class="inline-flex items-center gap-2 border border-neutral-600 text-neutral-200 px-5 py-3 rounded-lg hover:border-yellow-600 hover:text-yellow-500 transition-colors">
                            Falar comigo
                        </a>
                    </div>
                    <div class="flex gap-3 mt-6 text-neutral-400">
                        <a href="{{ $gh }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 grid place-items-center rounded-full border border-neutral-700 hover:text-yellow-500 hover:border-yellow-600 transition-colors" aria-label="GitHub">
                            <i class="fa-brands fa-github" aria-hidden="true"></i>
                        </a>
                        <a href="{{ $li }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 grid place-items-center rounded-full border border-neutral-700 hover:text-yellow-500 hover:border-yellow-600 transition-colors" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
                <div class="animate profile hidden relative w-[30rem] h-[30rem] rounded-full sm:block sm:w-40 sm:h-40 md:w-60 md:h-60 lg:w-80 lg:h-80 xl:w-96 xl:h-96" aria-hidden="true">
                    <img class="profile-img w-[90%] rounded-full border-4 border-yellow-600"
                         src="{{ asset('image/fotopng.png') }}"
                         alt="Foto de Alexandre Schielke"
                         width="384" height="384"
                         fetchpriority="high" loading="eager">
                    <span class="span-img absolute top-[45%] left-[45%] w-full h-full rounded-full border-t-4 border-t-neutral-800 border-b-4 border-b-neutral-800 border-l-4 border-l-yellow-600 border-r-4 border-r-yellow-600 transform -translate-y-1/2 -translate-x-1/2 rotate-0"></span>
                </div>
            </div>
        </div>
    </section>

    <section id="about" aria-labelledby="about-heading" class="bg-white py-14 md:py-20 xl:py-28">
        <div class="container">
            <div class="flex justify-center items-center mb-8 sm:hidden" aria-hidden="true">
                <div class="profile-about relative w-48 h-48 rounded-full">
                    <img class="profile-img-about w-[89%] rounded-full border-4 border-yellow-600"
                         src="{{ asset('image/fotopng.png') }}"
                         alt="Foto de Alexandre Schielke"
                         width="192" height="192">
                    <span class="span-img-about absolute top-[45%] left-[45%] w-full h-full rounded-full border-t-4 border-t-white border-b-4 border-b-white border-l-4 border-l-yellow-600 border-r-4 border-r-yellow-600 transform -translate-y-1/2 -translate-x-1/2 rotate-0"></span>
                </div>
            </div>

            <div class="max-w-3xl mx-auto text-center">
                <p class="text-yellow-700 text-sm font-semibold uppercase tracking-widest mb-2">Sobre mim</p>
                <h2 id="about-heading" class="text-neutral-800 text-2xl lg:text-4xl font-bold mb-6">
                    Olá, sou o <span class="text-yellow-700">Alexandre Schielke</span>.
                </h2>
                <p class="text-neutral-600 leading-relaxed lg:text-lg">
                    Sou engenheiro de software back-end, com cerca de 10 anos de carreira, com experiência comprovada em produtos de alto tráfego. Hoje atuo no time de cadastro e segurança de acesso: verificação de identidade por vídeo com AWS Rekognition, autenticação com OTP, limite de tentativas e trilha de auditoria de login, e testes A/B atrás de feature flags.
                </p>
                <p class="text-neutral-600 leading-relaxed lg:text-lg mt-4">
                    Fora da empresa, desenvolvo e opero sistemas de ponta a ponta para clientes: e-commerce com Pix e cartão, PDV com controle de estoque e portais com painel administrativo, do código ao deploy e ao monitoramento.
                </p>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-10 border-t border-neutral-200 pt-10">
                    @foreach ($stats as [$value, $label])
                        <div class="animate">
                            <p class="text-3xl lg:text-4xl font-bold text-yellow-700">{{ $value }}</p>
                            <p class="text-sm text-neutral-600 mt-1">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section id="skill" aria-labelledby="skill-heading" class="bg-neutral-800 py-14 md:py-20 xl:py-28" style="content-visibility:auto">
        <div class="container">
            <div class="text-center mb-14">
                <p class="text-yellow-600 text-sm font-semibold uppercase tracking-widest mb-2">Stack</p>
                <h2 id="skill-heading" class="text-white text-2xl lg:text-4xl font-bold">
                    Minhas <span class="text-yellow-600">habilidades</span>.
                </h2>
                <p class="text-neutral-400 mt-3 max-w-2xl mx-auto">O que uso no dia a dia, em produção.</p>
            </div>

            <ul class="cards-skill grid gap-6 sm:grid-cols-2 lg:grid-cols-3" role="list">
                @foreach ($skills as [$icon, $title, $items])
                    <li class="animate flex flex-col border border-neutral-700 bg-neutral-900/40 rounded-2xl p-6 hover:border-yellow-600/60 transition-colors">
                        <span class="grid place-items-center w-12 h-12 rounded-xl bg-neutral-700 text-yellow-500 mb-4" aria-hidden="true">
                            <i class="fa-solid {{ $icon }} text-xl"></i>
                        </span>
                        <h3 class="text-white font-bold text-lg mb-3">{{ $title }}</h3>
                        <ul class="flex flex-wrap gap-2">
                            @foreach ($items as $item)
                                <li class="text-xs sm:text-sm bg-neutral-700/70 text-neutral-200 px-2.5 py-1 rounded-md">{{ $item }}</li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section id="ai" aria-labelledby="ai-heading" class="bg-white py-14 md:py-20 xl:py-28" style="content-visibility:auto">
        <div class="container">
            <div class="text-center mb-14">
                <p class="text-yellow-700 text-sm font-semibold uppercase tracking-widest mb-2">Método</p>
                <h2 id="ai-heading" class="text-neutral-800 text-2xl lg:text-4xl font-bold">
                    Como trabalho com <span class="text-yellow-700">IA</span>.
                </h2>
                <p class="text-neutral-600 mt-3 max-w-2xl mx-auto">Trato a IA como uma equipe rápida que precisa de regras. Trabalho com Claude Code, agentes, skills e MCP. Ela acelera, mas a responsabilidade pelo código continua sendo de quem faz o merge.</p>
            </div>

            <ol class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($ai as $i => [$title, $text])
                    <li class="animate relative bg-neutral-50 border border-neutral-200 rounded-2xl p-6">
                        <span class="text-yellow-700 font-bold text-sm tabular-nums">0{{ $i + 1 }}</span>
                        <h3 class="text-neutral-800 font-bold text-lg mt-1 mb-2">{{ $title }}</h3>
                        <p class="text-neutral-600 text-sm leading-relaxed">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section id="projects" aria-labelledby="projects-heading" class="bg-neutral-800 py-14 md:py-20 xl:py-28" style="content-visibility:auto">
        <div class="container">
            <div class="text-center mb-14">
                <p class="text-yellow-600 text-sm font-semibold uppercase tracking-widest mb-2">Portfólio</p>
                <h2 id="projects-heading" class="text-white text-2xl lg:text-4xl font-bold">
                    O que já <span class="text-yellow-600">construí</span>.
                </h2>
                <p class="text-neutral-400 mt-3 max-w-2xl mx-auto">Soluções entregues para clientes e empresas para as quais presto serviço. Os projetos não são citados por nome, e posso detalhar cada um em conversa.</p>
            </div>

            <ul class="grid gap-6 md:grid-cols-2" role="list">
                @foreach ($projects as [$icon, $title, $text, $tags])
                    <li class="animate flex gap-5 border border-neutral-700 bg-neutral-900/40 rounded-2xl p-6 hover:-translate-y-1 hover:border-yellow-600/60 transition-all">
                        <span class="grid place-items-center shrink-0 w-14 h-14 rounded-xl bg-yellow-600/15 text-yellow-500" aria-hidden="true">
                            <i class="fa-solid {{ $icon }} text-2xl"></i>
                        </span>
                        <div class="min-w-0">
                            <h3 class="text-white font-bold text-lg">{{ $title }}</h3>
                            <p class="text-neutral-300 text-sm leading-relaxed mt-2">{{ $text }}</p>
                            <ul class="flex flex-wrap gap-2 mt-4">
                                @foreach ($tags as $tag)
                                    <li class="text-xs bg-neutral-700 text-neutral-200 px-2.5 py-1 rounded-md">{{ $tag }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                @endforeach
            </ul>

            <aside class="mt-10 max-w-3xl mx-auto flex gap-4 items-start border border-yellow-600/60 bg-yellow-600/10 rounded-2xl p-5 md:p-6" aria-labelledby="private-heading">
                <span class="grid place-items-center shrink-0 w-11 h-11 rounded-xl bg-yellow-600/20 text-yellow-500" aria-hidden="true">
                    <i class="fa-solid fa-lock text-lg"></i>
                </span>
                <div>
                    <h3 id="private-heading" class="text-white font-bold text-lg">Quase todo o meu trabalho está em repositórios privados</h3>
                    <p class="text-neutral-300 text-sm leading-relaxed mt-1">Os projetos em que atuo são de clientes e empresas para as quais presto serviço, e por isso o código não é público. Meu GitHub tem poucos repositórios abertos e não reflete o volume do que eu entrego. Posso explicar a arquitetura e as decisões de cada projeto em uma conversa.</p>
                </div>
            </aside>

            <p class="text-center mt-8">
                <a href="{{ $gh }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-yellow-500 hover:text-yellow-400 font-semibold transition-colors">
                    Ver os repositórios públicos no GitHub <i class="fa-solid fa-arrow-up-right-from-square text-sm" aria-hidden="true"></i>
                </a>
            </p>
        </div>
    </section>

    <section id="journey" aria-labelledby="journey-heading" class="bg-white py-14 md:py-20 xl:py-28" style="content-visibility:auto">
        <div class="container">
            <div class="text-center mb-14">
                <p class="text-yellow-700 text-sm font-semibold uppercase tracking-widest mb-2">Trajetória</p>
                <h2 id="journey-heading" class="text-neutral-800 text-2xl lg:text-4xl font-bold">
                    Minha <span class="text-yellow-700">jornada</span>.
                </h2>
            </div>

            <div class="grid gap-y-10 gap-x-4 sm:gap-y-20 sm:grid-cols-12 sm:mx-4">
                @foreach ([['Experiências', $experience], ['Estudos', $studies]] as [$heading, $entries])
                    <div class="col-span-12 sm:col-span-3">
                        <div class="text-center before:block before:w-20 before:h-1 before:mb-2 before:rounded-md before:mx-auto before:bg-yellow-600 sm:before:mb-3 sm:before:w-24 sm:before:h-2 sm:text-left sm:before:mx-0">
                            <h3 class="text-xl font-bold text-neutral-800 sm:text-2xl md:text-3xl">{{ $heading }}</h3>
                        </div>
                    </div>

                    <div class="relative col-span-12 space-y-6 sm:col-span-9 sm:px-4">
                        <ol class="space-y-6 relative before:bg-yellow-600 sm:px-4 sm:before:absolute sm:before:top-2 sm:before:bottom-0 sm:before:w-0.5 sm:before:-left-3" aria-label="Histórico de {{ mb_strtolower($heading) }}">
                            @foreach ($entries as [$iso, $period, $role, $place, $text])
                                <li class="animate flex flex-col sm:relative border border-neutral-200 bg-neutral-50 rounded-2xl p-5 sm:before:absolute sm:before:top-1 sm:before:w-4 sm:before:h-4 sm:before:rounded-full sm:before:-left-10 sm:before:z-[1] before:bg-yellow-600">
                                    <h4 class="text-base font-semibold tracking-wide text-neutral-800 sm:text-lg">{{ $role }}</h4>
                                    <p class="text-sm text-neutral-700">{{ $place }}</p>
                                    @php($contract = $heading === 'Experiências' && ! preg_match('/Contabilix|Web-Simples/', $place))
                                    <div class="flex flex-wrap items-center gap-2 mt-1">
                                        <time datetime="{{ $iso }}" class="text-xs text-yellow-700 font-semibold tracking-wide uppercase">{{ $period }}</time>
                                        @if ($contract)
                                            <span class="text-xs font-semibold bg-neutral-800 text-yellow-500 px-2 py-0.5 rounded-md">Contrato</span>
                                        @endif
                                    </div>
                                    <p class="mt-2 text-sm text-neutral-600 leading-relaxed">{{ $text }}</p>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="contact" aria-labelledby="contact-heading" class="bg-neutral-800 py-14 md:py-20 xl:py-28" style="content-visibility:auto">
        <div class="container">
            <div class="max-w-xl mx-auto text-center">
                <p class="text-yellow-600 text-sm font-semibold uppercase tracking-widest mb-2">Vamos conversar</p>
                <h2 id="contact-heading" class="text-white text-2xl lg:text-4xl font-bold mb-3">
                    Tem um <span class="text-yellow-600">projeto</span> em mente?
                </h2>
                <p class="text-neutral-300 mb-10">Escolha o canal de sua preferência. Respondo o mais breve possível.</p>

                <nav aria-label="Contato e redes" class="animate flex justify-center flex-wrap gap-4">
                    @foreach ($socials as [$href, $icon, $label, $hover, $aria, $external])
                        <a href="{{ $href }}" @if ($external) target="_blank" rel="noopener noreferrer" @endif
                           class="group flex items-center gap-2 px-5 py-3 rounded-xl bg-neutral-100 {{ $hover }} transition-colors"
                           aria-label="{{ $aria }}">
                            <i class="{{ $icon }} text-xl text-neutral-700 group-hover:text-white transition-colors" aria-hidden="true"></i>
                            <span class="text-sm font-medium text-neutral-700 group-hover:text-white transition-colors">{{ $label }}</span>
                        </a>
                    @endforeach
                </nav>
                <p class="text-neutral-400 text-sm mt-6">{{ $mail }}</p>
            </div>
        </div>
    </section>

</main>

<button id="progress"
        class="fixed bottom-12 right-1.5 hidden place-items-center rounded-full cursor-pointer h-14 w-14 sm:right-4 sm:bottom-6 md:h-[56px] md:w-[56px]"
        aria-label="Voltar ao topo">
    <span class="progress-value block bg-neutral-900 rounded-full grid place-items-center text-lg text-white" aria-hidden="true">
        <i class="fa-solid fa-arrow-up"></i>
    </span>
</button>

<footer class="py-6 px-4 text-center bg-neutral-900 border-t border-neutral-800 text-neutral-400" role="contentinfo">
    <p class="text-sm">&copy; {{ date('Y') }} Alexandre Schielke · Pelotas, RS ·
        <span class="text-yellow-600 font-medium">schielke<span class="text-yellow-500">.dev</span></span>
    </p>
</footer>
</body>
</html>
