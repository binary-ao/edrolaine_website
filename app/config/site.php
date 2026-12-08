<?php

/*
|--------------------------------------------------------------------------
| Informação institucional e configurações geridas no CMS
|--------------------------------------------------------------------------
| Cada secção gera um formulário em /admin/configuracoes/{secção} (a "homepage"
| é editada em /admin/homepage). Os valores ficam na tabela "company_settings".
| "default" é usado enquanto não existir valor gravado.
|
| Tipos: text, textarea, email, url, tel, number, media, boolean.
| "ability": permissão necessária para editar a secção.
| "section": abre um novo grupo de campos no formulário.
*/

return [

    'quotation' => [
        'max_kb' => (int) env('QUOTATION_MAX_KB', 10240),
        'max_files' => (int) env('QUOTATION_MAX_FILES', 3),
    ],

    'settings' => [

        'institucional' => [
            'title' => 'Informação institucional',
            'icon' => 'fa-building',
            'ability' => 'settings.manage',
            'fields' => [
                'company.name' => ['label' => 'Nome da empresa', 'type' => 'text', 'required' => true, 'default' => 'EDROLAINE', 'section' => 'Identificação'],
                'company.legal_name' => ['label' => 'Denominação social', 'type' => 'text', 'default' => 'EDROLAINE – Engenharia & Soluções, Lda.', 'help' => 'Atenção: no registo comercial consta "ENGINHERIA". Confirmar a grafia oficial.'],
                'company.nif' => ['label' => 'NIF', 'type' => 'text', 'default' => '5001685201', 'help' => 'Mostrado no rodapé. Vazio = não é mostrado.'],
                'company.tagline' => ['label' => 'Frase institucional', 'type' => 'text', 'max' => 160, 'default' => 'Fornecimento de bens e serviços com qualidade, eficiência e transparência.'],
                'company.short_description' => ['label' => 'Apresentação resumida (rodapé)', 'type' => 'textarea', 'max' => 300, 'default' => 'Empresa angolana especializada na prestação de serviços essenciais e no fornecimento de bens a organizações públicas e privadas.'],

                'company.about' => ['label' => 'Apresentação institucional (Quem somos)', 'type' => 'textarea', 'max' => 3000, 'section' => 'Apresentação', 'default' => "A EDROLAINE é uma empresa especializada na prestação de serviços essenciais para organizações públicas e privadas, oferecendo soluções integradas em transporte e logística de mercadorias, fornecimento de materiais consumíveis, fornecimento de víveres e géneros alimentícios e fornecimento de equipamentos informáticos.\n\nTrabalhamos com fornecedores seleccionados e acompanhamos cada fornecimento do pedido à entrega, com rigor no cumprimento de prazos e atendimento adaptado às necessidades de cada instituição."],
                'company.quote' => ['label' => 'Citação institucional', 'type' => 'textarea', 'max' => 400, 'default' => 'Na Edrolaine, acreditamos que a eficiência e a qualidade são a base de um serviço de excelência. A nossa missão é fornecer soluções integradas no fornecimento de bens e serviços.'],
                'company.mission' => ['label' => 'Missão', 'type' => 'textarea', 'max' => 600, 'default' => 'Fornecer bens e serviços com qualidade, eficiência e transparência, contribuindo para o desenvolvimento de empresas e instituições públicas e privadas em Angola.'],
                'company.vision' => ['label' => 'Visão', 'type' => 'textarea', 'max' => 600, 'default' => 'Ser referência nacional no fornecimento de bens e serviços.'],
                'company.values_intro' => ['label' => 'Introdução aos valores', 'type' => 'textarea', 'max' => 400, 'help' => 'Os valores propriamente ditos são editados em Conteúdos institucionais › Valores.', 'default' => 'Os nossos valores orientam a forma como trabalhamos com clientes, fornecedores e parceiros.'],

                'branding.logo' => ['label' => 'Logótipo (fundos claros)', 'type' => 'media', 'section' => 'Logótipos', 'help' => 'PNG com fundo transparente, horizontal.'],
                'branding.logo_light' => ['label' => 'Logótipo (fundos escuros)', 'type' => 'media', 'help' => 'Usado no rodapé.'],
                'branding.symbol' => ['label' => 'Símbolo', 'type' => 'media', 'help' => 'Versão quadrada do logótipo (painel e favicon).'],

                'legal.registered_office' => ['label' => 'Sede legal (registo comercial)', 'type' => 'textarea', 'max' => 300, 'section' => 'Dados legais', 'default' => 'Rua Rainha Ginga, Edifício Boa Esperança, R/C, Casa n.º 01, Bairro Ingombota, Luanda', 'help' => 'Não confundir com o endereço de contacto. Por omissão não é mostrada no site.'],
                'legal.show_registered_office' => ['label' => 'Mostrar a sede legal no rodapé', 'type' => 'boolean', 'default' => '0'],
                'legal.internal_notes' => ['label' => 'Notas internas (nunca publicadas)', 'type' => 'textarea', 'max' => 2000, 'default' => "Matrícula: 35970-23/231011 (registo de 11/10/2023)\nAlvará comercial n.º 5000838179 — válido até 03/11/2028 (CAE 82900)\nCertidão de conformidade tributária válida até 23/01/2027\nCertificação SNCP: referida na carta de apresentação; certificado não incluído na documentação — confirmar."],
            ],
        ],

        'contactos' => [
            'title' => 'Contactos',
            'icon' => 'fa-address-book',
            'ability' => 'settings.manage',
            'fields' => [
                'contact.address' => ['label' => 'Endereço público (contacto)', 'type' => 'textarea', 'max' => 300, 'default' => 'Sequele, Bloco 13, Prédio 2A, Apartamento n.º 301, Luanda'],
                'contact.phone' => ['label' => 'Telefone principal', 'type' => 'tel', 'default' => '+244 922 600 637'],
                'contact.phone_secondary' => ['label' => 'Telefone secundário', 'type' => 'tel'],
                'contact.whatsapp' => ['label' => 'WhatsApp', 'type' => 'tel', 'default' => '+244 922 600 637', 'help' => 'Número com indicativo. Vazio = botão de WhatsApp escondido. Confirmar se o número tem WhatsApp.'],
                'contact.email' => ['label' => 'E-mail público', 'type' => 'email', 'default' => 'edrolaine@hotmail.com'],
                'contact.website' => ['label' => 'Website', 'type' => 'text', 'default' => 'edrolaine.ao'],
                'contact.hours' => ['label' => 'Horário de atendimento', 'type' => 'text', 'help' => 'Ex.: Segunda a sexta, 08h00–17h00. Vazio = não é mostrado.'],
                'contact.map_query' => ['label' => 'Localização no mapa', 'type' => 'text', 'default' => 'Centralidade do Sequele, Cacuaco, Luanda, Angola', 'help' => 'Texto pesquisado no Google Maps. Vazio = mapa escondido.'],
                'contact.notify_email' => ['label' => 'E-mail que recebe mensagens e pedidos de proposta', 'type' => 'email', 'help' => 'Requer SMTP configurado no servidor. Vazio = usa o e-mail público.'],
            ],
        ],

        'seo' => [
            'title' => 'SEO global',
            'icon' => 'fa-magnifying-glass',
            'ability' => 'settings.manage',
            'fields' => [
                'seo.default_title' => ['label' => 'Título por omissão', 'type' => 'text', 'max' => 70, 'default' => 'EDROLAINE — Fornecimento de bens, logística e serviços em Angola'],
                'seo.title_suffix' => ['label' => 'Sufixo dos títulos', 'type' => 'text', 'max' => 30, 'default' => ' | EDROLAINE'],
                'seo.default_description' => ['label' => 'Descrição por omissão', 'type' => 'textarea', 'max' => 170, 'default' => 'Transporte e logística de mercadorias, víveres e géneros alimentícios, material de escritório, higiene e limpeza e equipamentos informáticos para instituições em Angola.'],
                'seo.og_image' => ['label' => 'Imagem de partilha (Open Graph)', 'type' => 'media', 'help' => 'Recomendado 1200×630 px.'],
                'seo.robots_index' => ['label' => 'Permitir indexação pelos motores de busca', 'type' => 'boolean', 'default' => '1', 'help' => 'Desligue em ambientes de teste.'],
                'seo.google_verification' => ['label' => 'Código de verificação do Google Search Console', 'type' => 'text'],
            ],
        ],

        'homepage' => [
            'title' => 'Homepage',
            'icon' => 'fa-house',
            'ability' => 'content.manage',
            'intro' => 'A homepage segue a estrutura do template Trucker (Home 1). Cada secção pode ser mostrada ou escondida. Os slides do topo, as etapas, a equipa, as perguntas frequentes, os planos e as notícias editam-se em Conteúdos.',
            'fields' => [
                // 1. Hero
                'home.hero_fallback_eyebrow' => ['label' => 'Texto superior (sem slides publicados)', 'type' => 'text', 'section' => '1. Hero (topo)', 'default' => 'Fornecimento · Logística · Serviços', 'help' => 'Os slides editam-se em Conteúdos › Slides do hero. Estes textos só são usados se não houver slides publicados.'],
                'home.hero_fallback_title' => ['label' => 'Título (sem slides publicados)', 'type' => 'text', 'max' => 120, 'default' => 'Excelência no fornecimento de bens e soluções empresariais.'],
                'home.show_hero_features' => ['label' => 'Mostrar a faixa de áreas de actuação no hero', 'type' => 'boolean', 'default' => '1', 'help' => 'Lista os serviços publicados (ícone e nome), com ligação para cada serviço.'],

                // 2. Quem somos
                'home.show_about' => ['label' => 'Mostrar a secção', 'type' => 'boolean', 'default' => '1', 'section' => '2. Quem somos'],
                'home.about_title' => ['label' => 'Título', 'type' => 'text', 'default' => 'Soluções integradas de fornecimento, logística e serviços'],
                'home.about_text' => ['label' => 'Texto', 'type' => 'textarea', 'max' => 900, 'default' => 'Somos uma empresa especializada na prestação de serviços essenciais para organizações públicas e privadas, com soluções integradas em transporte e logística de mercadorias e no fornecimento de víveres, materiais consumíveis, produtos de higiene e limpeza e equipamentos informáticos.'],
                'home.about_image' => ['label' => 'Imagem', 'type' => 'media'],
                'home.about_highlight_1' => ['label' => 'Destaque 1', 'type' => 'text', 'max' => 60, 'default' => 'Fornecimento institucional'],
                'home.about_highlight_2' => ['label' => 'Destaque 2', 'type' => 'text', 'max' => 60, 'default' => 'Transporte e logística'],
                'home.about_points' => ['label' => 'Pontos de verificação (um por linha)', 'type' => 'textarea', 'max' => 600, 'default' => "Fornecedores seleccionados e controlo de qualidade.\nAcompanhamento de cada fornecimento, do pedido à entrega.\nAtendimento adaptado às necessidades de cada instituição."],
                'home.show_about_signature' => ['label' => 'Mostrar o bloco de assinatura institucional', 'type' => 'boolean', 'default' => '1', 'help' => 'Mostra o símbolo e o nome da empresa (nunca uma assinatura manuscrita).'],
                'home.about_signature_name' => ['label' => 'Assinatura — nome', 'type' => 'text', 'default' => 'EDROLAINE'],
                'home.about_signature_role' => ['label' => 'Assinatura — linha inferior', 'type' => 'text', 'default' => 'Engenharia & Soluções, Lda.'],

                // 3. Faixa de contacto e indicadores
                'home.show_banner' => ['label' => 'Mostrar a faixa de contacto', 'type' => 'boolean', 'default' => '1', 'section' => '3. Faixa de contacto e indicadores'],
                'home.banner_title' => ['label' => 'Título da faixa', 'type' => 'text', 'max' => 80, 'default' => 'Precisa de um fornecimento? Fale connosco.'],
                'home.banner_text' => ['label' => 'Texto da faixa', 'type' => 'textarea', 'max' => 200, 'default' => 'Analisamos a sua necessidade e apresentamos uma proposta à medida da sua instituição.'],
                'home.banner_image' => ['label' => 'Imagem de fundo da faixa', 'type' => 'media'],
                'home.banner_video_url' => ['label' => 'Vídeo institucional (YouTube/Vimeo)', 'type' => 'text', 'help' => 'Vazio = o botão de reprodução não é mostrado.'],
                'home.show_stats' => ['label' => 'Mostrar os indicadores (contadores)', 'type' => 'boolean', 'default' => '0', 'help' => 'Os valores editam-se em Conteúdos › Indicadores. Os valores iniciais são de EXEMPLO: confirme-os antes de activar.'],

                // 4. Áreas (categorias de serviços)
                'home.show_areas' => ['label' => 'Mostrar a secção', 'type' => 'boolean', 'default' => '1', 'section' => '4. Áreas de actuação'],
                'home.areas_eyebrow' => ['label' => 'Texto superior', 'type' => 'text', 'default' => 'Áreas de actuação'],
                'home.areas_title' => ['label' => 'Título', 'type' => 'text', 'default' => 'Soluções integradas para instituições públicas e privadas.'],

                // 5. Pedido de proposta
                'home.show_booking' => ['label' => 'Mostrar a secção', 'type' => 'boolean', 'default' => '1', 'section' => '5. Pedido de proposta (formulário)'],
                'home.booking_eyebrow' => ['label' => 'Texto superior', 'type' => 'text', 'default' => 'Porque escolher a Edrolaine'],
                'home.booking_title' => ['label' => 'Título', 'type' => 'text', 'default' => 'Um único parceiro para o fornecimento da sua instituição.'],
                'home.booking_text' => ['label' => 'Texto', 'type' => 'textarea', 'max' => 400, 'default' => 'Trabalhamos com fornecedores seleccionados e acompanhamos cada pedido até à entrega.'],
                'home.booking_button' => ['label' => 'Texto do botão (abaixo da lista)', 'type' => 'text', 'default' => 'Conheça os nossos serviços'],
                'home.booking_button_url' => ['label' => 'Ligação do botão', 'type' => 'text', 'default' => '/servicos'],

                // 6. Equipa
                'home.show_team' => ['label' => 'Mostrar a secção', 'type' => 'boolean', 'default' => '0', 'section' => '6. Equipa', 'help' => 'Conteúdo inicial de EXEMPLO. Publique pessoas apenas com autorização.'],
                'home.team_eyebrow' => ['label' => 'Texto superior', 'type' => 'text', 'default' => 'A nossa equipa'],
                'home.team_title' => ['label' => 'Título', 'type' => 'text', 'default' => 'Profissionais dedicados a cada fornecimento.'],

                // 7. Carrossel
                'home.show_carousel' => ['label' => 'Mostrar o carrossel', 'type' => 'boolean', 'default' => '1', 'section' => '7. Carrossel de imagens', 'help' => 'Mostra os projectos publicados; enquanto não existirem, mostra os serviços (as imagens são identificadas como ilustrativas quando for o caso).'],

                // 8. Como trabalhamos
                'home.show_process' => ['label' => 'Mostrar a secção', 'type' => 'boolean', 'default' => '1', 'section' => '8. Como trabalhamos'],
                'home.process_eyebrow' => ['label' => 'Texto superior', 'type' => 'text', 'default' => 'Como trabalhamos'],
                'home.process_title' => ['label' => 'Título', 'type' => 'text', 'default' => 'Do pedido à entrega, com acompanhamento em cada etapa.'],

                // 9. Perguntas frequentes
                'home.show_faq' => ['label' => 'Mostrar a secção', 'type' => 'boolean', 'default' => '0', 'section' => '9. Perguntas frequentes', 'help' => 'Conteúdo inicial de EXEMPLO: reveja as respostas antes de activar.'],
                'home.faq_title' => ['label' => 'Título', 'type' => 'text', 'default' => 'Perguntas frequentes dos nossos clientes'],
                'home.faq_image' => ['label' => 'Imagem', 'type' => 'media'],
                'home.faq_box_title' => ['label' => 'Caixa de contacto — texto', 'type' => 'text', 'default' => 'Atendimento ao cliente'],

                // 10. Planos
                'home.show_pricing' => ['label' => 'Mostrar a secção', 'type' => 'boolean', 'default' => '0', 'section' => '10. Planos', 'help' => 'Conteúdo inicial de EXEMPLO (Conteúdos › Planos).'],
                'home.pricing_eyebrow' => ['label' => 'Texto superior', 'type' => 'text', 'default' => 'Modalidades'],
                'home.pricing_title' => ['label' => 'Título', 'type' => 'text', 'default' => 'Escolha a modalidade adequada à sua instituição'],

                // 11. Testemunhos
                'home.show_testimonials' => ['label' => 'Mostrar a secção', 'type' => 'boolean', 'default' => '0', 'section' => '11. Testemunhos', 'help' => 'Os testemunhos iniciais são de EXEMPLO. Publique testemunhos reais apenas com autorização do autor.'],
                'home.testimonials_eyebrow' => ['label' => 'Texto superior', 'type' => 'text', 'default' => 'Testemunhos'],
                'home.testimonials_title' => ['label' => 'Título', 'type' => 'text', 'default' => 'O que dizem os nossos clientes'],

                // 12. Notícias
                'home.show_news' => ['label' => 'Mostrar a secção', 'type' => 'boolean', 'default' => '0', 'section' => '12. Notícias', 'help' => 'Conteúdo inicial de EXEMPLO (Conteúdos › Notícias).'],
                'home.news_eyebrow' => ['label' => 'Texto superior', 'type' => 'text', 'default' => 'Notícias'],
                'home.news_title' => ['label' => 'Título', 'type' => 'text', 'default' => 'Novidades da EDROLAINE'],

                // 13. Mapa e contactos
                'home.show_map' => ['label' => 'Mostrar o mapa e os contactos', 'type' => 'boolean', 'default' => '1', 'section' => '13. Mapa, contactos e marcas', 'help' => 'Usa o endereço público e a localização definidos em Configurações › Contactos.'],
                'home.show_brands' => ['label' => 'Mostrar a faixa de parceiros e clientes', 'type' => 'boolean', 'default' => '1', 'help' => 'Parceiros e clientes marcados como destaque. Sem logótipo, aparece o nome em texto.'],
            ],
        ],

        'sobre' => [
            'title' => 'Página Sobre nós',
            'icon' => 'fa-circle-info',
            'ability' => 'content.manage',
            'intro' => 'A página segue o layout "About" do template Trucker. O texto de apresentação, a missão e a visão editam-se em Informação institucional; os valores em Conteúdos › Valores.',
            'fields' => [
                'about.title' => ['label' => 'Título da apresentação', 'type' => 'text', 'section' => 'Apresentação', 'default' => 'Conheça a EDROLAINE'],
                'about.image' => ['label' => 'Imagem da apresentação', 'type' => 'media'],
                'about.highlight_1' => ['label' => 'Destaque 1', 'type' => 'text', 'max' => 60, 'default' => 'Organizações públicas'],
                'about.highlight_2' => ['label' => 'Destaque 2', 'type' => 'text', 'max' => 60, 'default' => 'Organizações privadas'],
                'about.mission_title' => ['label' => 'Título da secção missão e visão', 'type' => 'text', 'section' => 'Missão e visão', 'default' => 'Qualidade, eficiência e transparência em cada fornecimento.'],
                'about.mission_image' => ['label' => 'Imagem (topo)', 'type' => 'media'],
                'about.mission_image_2' => ['label' => 'Imagem (base)', 'type' => 'media'],
                'about.show_progress' => ['label' => 'Mostrar os indicadores circulares', 'type' => 'boolean', 'default' => '0', 'help' => 'Usa os dois primeiros indicadores de Conteúdos › Indicadores (valores de EXEMPLO até serem confirmados).'],
                'about.show_team' => ['label' => 'Mostrar a equipa', 'type' => 'boolean', 'default' => '0', 'section' => 'Secções adicionais'],
                'about.show_faq' => ['label' => 'Mostrar as perguntas frequentes', 'type' => 'boolean', 'default' => '0'],
                'about.show_testimonials' => ['label' => 'Mostrar os testemunhos', 'type' => 'boolean', 'default' => '0'],
            ],
        ],
    ],
];
