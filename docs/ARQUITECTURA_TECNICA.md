# Arquitectura Técnica — EDROLAINE

Fase 2 · Segue a arquitectura do projecto Editreia e acrescenta o que a EDROLAINE precisa: perfis com permissões configuráveis, pedidos de proposta com anexos, menus geríveis, clientes e parceiros em tabelas próprias, e testemunhos.

## 1. Stack

| Camada | Tecnologia | Justificação |
|---|---|---|
| Linguagem | PHP 8.2+ | XAMPP local e alojamentos cPanel |
| Framework | Laravel 12 (MVC) | Autenticação, validação (Form Requests), Gates, rate limiting, CSRF, migrations, mail e cache nativos. Mesma base da Editreia |
| Vistas | Blade + componentes Blade | Renderização no servidor, boa para SEO, sem build JS |
| Base de dados | MySQL 8 / MariaDB 10.4+ | Migrations com chaves estrangeiras, índices e restrições únicas |
| CSS/JS público | Assets do Trucker (Bootstrap 5.3, jQuery, Swiper, WOW, jarallax, Magnific Popup, nice-select) + `edrolaine.css`/`edrolaine.js` | O template é reaproveitado sem Node nem Vite |
| CSS/JS do CMS | Bootstrap 5.3 do template + `admin.css`/`admin.js` | Uma só framework CSS em todo o projecto |
| Imagens | intervention/image 3 (GD) | Redimensiona, gera variantes WebP e remove EXIF |
| HTML rico | symfony/html-sanitizer | Lista branca de tags no conteúdo das páginas |
| E-mail | Mailer Laravel (SMTP no `.env`) | Notificação de mensagens e propostas; recuperação de password |
| Cache | `file` | Configurações e permissões em cache |

**Não utilizados:** React, Vue, SPA, Tailwind, Node/Vite, Filament e spatie/permission. As permissões são tabelas próprias com Gates nativos, sem dependências extra.

## 2. Camadas

```
Browser → public/index.php → Router
            ├─ routes/web.php    → Controllers\Site\*   (só conteúdo publicado)
            └─ routes/admin.php  → Controllers\Admin\*  (auth + active + can:<permissão>)
Controller → FormRequest (validação/autorização) → Model (Eloquent, bindings PDO) → MySQL
          └→ Services: MediaService (uploads), AttachmentService (anexos privados),
                       ActivityLogger, PermissionRegistry
Support:  Settings (company_settings em cache), Seo, HtmlSanitizer
Views:    site/* (layout Trucker) · admin/* (layout CMS) · components/* (Blade)
```

## 3. Estrutura de pastas

```
edrolaine/
├── 01_TEMPLATE_TRUCKER/ 02_IDENTIDADE/ 03_DOCUMENTOS/   originais (não versionados, bloqueados no Apache)
├── _template_extraido/                                 template para consulta (não versionado)
├── docs/                                               documentação
├── index.php, .htaccess                                entrada local em http://localhost/edrolaine/
└── app/                                                aplicação Laravel
    ├── app/Enums                 PublishStatus, QuotationStatus, MenuLocation, ContentBlockGroup
    ├── app/Http/Controllers/Site  Home, About, Service, Project, Client, Partner, Contact, Quotation, Page, Seo
    ├── app/Http/Controllers/Admin Dashboard, Page, ServiceCategory, Service, ProjectCategory, Project,
    │                              Client, Partner, Testimonial, ContentBlock, Media, Message, Quotation,
    │                              Menu, Setting, SocialLink, User, Role, Profile, ActivityLog
    ├── app/Http/Controllers/Auth  Login, PasswordReset
    ├── app/Http/Requests          1 Form Request por formulário (Admin/*, Site/*)
    ├── app/Http/Middleware        EnsureUserIsActive, SecurityHeaders
    ├── app/Models (+Concerns)     HasSeo, HasUniqueSlug, Publishable, Sortable
    ├── app/Services               MediaService, AttachmentService, ActivityLogger
    ├── app/Support                Settings, Seo, HtmlSanitizer, Permissions
    ├── config/site.php            secções de configuração do CMS
    ├── config/permissions.php     catálogo de permissões e perfis iniciais
    ├── database/migrations, seeders (+seeders/assets)
    ├── public/assets/trucker      CSS/JS/fontes/ícones do template (CSS recolorido)
    ├── public/assets/{css,js,img,fonts}  edrolaine.*, admin.*, logótipos, Montserrat/DM Sans
    ├── public/uploads             media pública (PHP bloqueado por .htaccess)
    ├── storage/app/private/quotations   anexos de propostas (fora da raiz pública)
    ├── resources/views/{site,admin,components,errors,mail}
    ├── routes/web.php, routes/admin.php
    └── scripts/build-theme.php    gera o CSS do Trucker com as cores da marca
```

## 4. Rotas públicas

| URL | Página |
|---|---|
| `/` | Início |
| `/sobre-nos` | Sobre nós (quem somos, missão, visão, valores, diferenciais, processo) |
| `/servicos`, `/servicos/{slug}` | Serviços e detalhe |
| `/projectos`, `/projectos/{slug}` | Portfólio (filtro por categoria) e detalhe |
| `/clientes` | Clientes |
| `/parceiros` | Parceiros |
| `/contactos` (GET/POST) | Contactos + formulário |
| `/solicitar-proposta` (GET/POST) | Pedido de proposta com anexos |
| `/p/{slug}` | Páginas criadas no CMS (ex.: política de privacidade) |
| `/sitemap.xml`, `/robots.txt` | SEO |

## 5. Módulos do CMS (`/admin`) e permissões

| Módulo | Permissão |
|---|---|
| Dashboard | (todos os utilizadores activos) |
| Páginas | `pages.manage` |
| Serviços e categorias | `services.manage` |
| Projectos e categorias | `projects.manage` |
| Clientes | `clients.manage` |
| Parceiros | `partners.manage` |
| Testemunhos | `testimonials.manage` |
| Conteúdos institucionais (valores, diferenciais, processo, indicadores) e homepage | `content.manage` |
| Biblioteca de media | `media.manage` |
| Menus | `menus.manage` |
| Mensagens de contacto | `messages.manage` |
| Pedidos de proposta | `quotations.manage` |
| Informação institucional, contactos, redes sociais, SEO | `settings.manage` |
| Utilizadores | `users.manage` |
| Perfis e permissões | `roles.manage` |
| Registo de actividade | `activity.view` |

**Perfis iniciais** (editáveis, excepto o Super Administrador):
- **Super Administrador:** tudo. Ignora a tabela de permissões (`Gate::before`) e não pode ser desactivado se for o último.
- **Administrador:** tudo, excepto `users.manage` e `roles.manage`.
- **Editor de Conteúdos:** páginas, serviços, projectos, clientes, parceiros, testemunhos, conteúdos institucionais e media. Sem acesso a mensagens, propostas, configurações, menus nem utilizadores.

As permissões são verificadas no servidor (middleware `can:` em cada grupo de rotas). A sidebar só esconde o que o servidor já proíbe.

## 6. Fluxos

- **Leitura pública:** os controllers `Site\*` usam scopes `published()` e `ordered()`. O layout recebe as configurações (`setting()`), os menus (`menu('header')`) e as redes sociais por View Composers, com cache.
- **Formulários públicos:** Form Request → honeypot + tempo mínimo de preenchimento + `throttle:forms` → gravação → e-mail ao responsável (se houver SMTP; uma falha de e-mail não perde o registo) → redirect com mensagem (PRG).
- **Anexos de propostas:** disco privado `quotations` (`storage/app/private/quotations`), nome UUID, validação de extensão, MIME real e assinatura binária (PDF/PNG/JPEG/WebP/ZIP-OOXML). São descarregados apenas pelo CMS, com permissão `quotations.manage`.
- **Media pública:** disco `uploads` (`public/uploads/AAAA/MM`). As imagens são re-codificadas (EXIF removido) com variantes WebP de 480 e 1200 px. Os PDF são validados pela assinatura `%PDF`. O `.htaccess` impede a execução de scripts.

## 7. Design system

| Token | Valor | Uso |
|---|---|---|
| `--ed-primary` | `#018EC6` | Azul do logótipo: links, ícones, destaques |
| `--ed-primary-dark` | `#0A6E99` | Hover e botões (contraste AA com texto branco) |
| `--ed-accent` | `#CF0606` | Vermelho do logótipo: CTA principal e marcadores, com uso pontual |
| `--ed-accent-dark` | `#9B0506` | Hover do CTA |
| `--ed-dark` | `#1A1D26` | Grafite: topbar, rodapé, faixas escuras, títulos |
| `--ed-dark-2` | `#232836` | Superfícies escuras secundárias |
| `--ed-body` | `#5A6070` | Texto corrido (contraste 6:1) |
| `--ed-surface` | `#F4F7FA` | Secções alternadas |
| `--ed-border` | `#E2E7EE` | Bordas |
| Fontes | Montserrat (títulos) · DM Sans (texto) | Servidas localmente |

Elemento gráfico próprio: os dentes da engrenagem do logótipo, como friso subtil nos títulos de secção, e a barra bicolor azul/vermelha (a divisão do símbolo) como sublinhado.

## 8. Produção

A estrutura cPanel, o `.htaccess`, o `.env` e o backup estão descritos em [DEPLOY.md](DEPLOY.md) e [INSTALACAO.md](INSTALACAO.md). A base de dados está descrita em [BASE_DE_DADOS.md](BASE_DE_DADOS.md).
