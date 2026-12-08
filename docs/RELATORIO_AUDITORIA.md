# Relatório de Auditoria Técnica — EDROLAINE

Fase 1 · Data: 04/12/2026

Este relatório regista o que foi encontrado nos materiais entregues, o que vai ser aproveitado e as informações que a EDROLAINE tem de confirmar antes da publicação.

---

## 1. Inventário dos materiais

| Ficheiro original | Nova localização | Conteúdo |
|---|---|---|
| `logo official edrolaine.jpeg` | `02_IDENTIDADE/logo-oficial-edrolaine.jpeg` | Logótipo vertical: símbolo (engrenagem + "e" + lâmpada), "EDROLAINE" e "ENGENHARIA & SOLUÇÕES LDA". JPEG 1280×792, fundo branco, sem transparência |
| `logo direito edrolaine.jpg.jpeg` | `02_IDENTIDADE/logo-horizontal-edrolaine.jpeg` | Logótipo horizontal: os "E" estilizados a vermelho e "DROLAIN" a azul. JPEG 1280×418, fundo branco |
| `CARTA DE APRESENTAÇÃO E DOCUMENTAÇÃO LEGAL EDROLAINE 2026.pdf` | `03_DOCUMENTOS/` | 25 páginas: carta de apresentação (pp. 1–13) e documentação legal (pp. 14–25) |
| `Template Trucker.zip` | `01_TEMPLATE_TRUCKER/` (extraído em `_template_extraido/`) | Template HTML "Trucker – Transport Courier & Logistics" (Website_Stock, 2025) com documentação |

Também se analisou o projecto **Editreia** (`htdocs/editreia`), que serve de referência de arquitectura. A EDITREIA EMPREENDIMENTOS LDA é sócia da EDROLAINE (registo comercial).

---

## 2. Análise do logótipo

### 2.1 Cores (amostradas nos ficheiros originais)

| Cor | Valor | Onde aparece |
|---|---|---|
| Azul institucional | `#018EC6` | "e" central, lâmpada, metade inferior da engrenagem, "DROLAIN" |
| Vermelho (topo do gradiente) | `#F00808` | Engrenagem, "EDROLAINE" |
| Vermelho (meio) | `#CF0606` | — |
| Vermelho (base do gradiente) | `#9B0506` | Base da engrenagem e das letras |
| Grafite | `#1A1D26` | "ENGENHARIA & SOLUÇÕES LDA" |
| Branco | `#FFFFFF` | Fundo |

Os valores de referência do pedido (`#078FBD` e `#C60012`) estão próximos, mas foram ajustados aos valores reais do logótipo.

### 2.2 Tipografia

- "EDROLAINE" (vertical): sans-serif geométrica, muito pesada e com letras largas.
- "ENGENHARIA & SOLUÇÕES LDA": sans-serif geométrica com espaçamento largo, muito próxima da **Montserrat**.
- Logótipo horizontal: sans-serif condensada e técnica.

**Decisão:** os títulos do site usam **Montserrat** (700/800), coerente com o logótipo. O texto corrido mantém a **DM Sans**, que é a fonte do template. As duas fontes são servidas localmente, sem Google Fonts.

### 2.3 Símbolo e versões

- O símbolo junta uma engrenagem (engenharia), a letra "e" e uma lâmpada (soluções/ideias).
- Os logótipos não foram redesenhados. Foram preparados a partir dos originais, sem alterar formas nem cores:
  - **Cabeçalho:** versão horizontal, fundo transparente (PNG).
  - **Rodapé e fundos escuros:** versão horizontal clara. O azul e o vermelho mantêm-se e só o texto grafite passa a branco.
  - **CMS:** símbolo e versão horizontal.
  - **Favicon:** símbolo recortado (ICO e PNG de 32, 180, 192 e 512 px).
- ⚠️ Os originais são JPEG com 1280 px de largura e fundo branco. A transparência foi obtida por recorte do branco. **Para impressão e qualidade máxima, é preciso pedir o logótipo vectorial (AI, SVG ou PDF).**

---

## 3. Análise da carta de apresentação (pp. 1–13)

| Secção | Conteúdo confirmado |
|---|---|
| Quem somos | Empresa que presta serviços essenciais a organizações públicas e privadas, com soluções integradas em transporte e logística de mercadorias, materiais consumíveis, víveres e géneros alimentícios, e equipamentos informáticos |
| Certificação | A carta afirma: "Somos certificados pelo Serviço Nacional de Contratação Pública (SNCP), como fornecedores oficiais de bens e serviços ao Estado" ⚠️ ver D2 |
| Missão | "Fornecer bens e serviços com qualidade, eficiência e transparência, contribuindo para o desenvolvimento de empresas e instituições públicas e privadas em Angola" |
| Visão | "Ser referência nacional no fornecimento de bens e serviços" |
| Valores | Qualidade (eficiência e rigor), Integridade (ética e honestidade), Credibilidade (confiança e fiabilidade), Compromisso (responsabilidade e entrega), Independência (transparência e imparcialidade) |
| Serviços | Transporte e Logística de Mercadorias; Materiais Consumíveis; Víveres e Géneros Alimentícios; Equipamentos Informáticos; Prestação de Serviços Gerais; Produtos de Higiene e Limpeza (p. 7) |
| Subserviços | **Transporte:** colecta, transporte nacional de cargas, distribuição e entrega, armazenamento e distribuição, gestão e logística. **Víveres:** merenda escolar, arroz, feijão, óleo, açúcar, carnes, lacticínios, enlatados, cereais. **Consumíveis:** material de escritório, papel, toners, canetas, pastas de arquivo, clips, post-it, carimbos, livros de registo. **Higiene:** vassouras, detergentes, esfregonas ("apas" no original), escovas, lixívia, baldes de lixo, luvas, panos de limpeza. **Informática:** computadores, impressoras, software de gestão administrativa, equipamentos de rede |
| Diferenciais | Fornecedor certificado pelo SNCP; Experiência e profissionalismo; Qualidade garantida; Atendimento personalizado; Compromisso com prazos |
| Citação | "Na Edrolaine, acreditamos que a eficiência e a qualidade são a base de um serviço de excelência…" |
| Clientes | ESPB (Bengo); ISPK (Kwanza Sul); Liceu 14 de Abril – Lucira (Namibe); Ministério da Educação (Luanda); INADE (Luanda) |
| Parceiros | G & Filhos, Lda. (produtos de higiene e limpeza); Binary.ao (equipamentos informáticos); Paulo Lucas – Adriano Alves (distribuidora de bens alimentares) |
| Processo | 1. Consulta inicial; 2. Elaboração da proposta; 3. Parceria e suporte contínuo |
| Contactos | Sequele, Bloco 13, Prédio 2A, Apt.º 301 · +244 922 600 637 · edrolaine@hotmail.com · edrolaine.ao |

Os textos foram corrigidos (acentuação e concordância, segundo o AO45) sem mudar o sentido institucional.

### Imagens da carta
A carta usa 11 fotografias de banco de imagens (armazém, equipa com tablet, xadrez, empilhadora/contentor, víveres, material de escritório, limpeza, informática, caixas, mapa). **Não são fotografias da EDROLAINE.** Foram aproveitadas como imagens **ilustrativas** e assinaladas como tal no CMS. A resolução é baixa (466–1357 px), por isso no hero e nos fundos usam-se fotografias de banco de imagens de maior resolução (ver §7).

Os logótipos dos 3 parceiros foram extraídos da carta (p. 11). Estão em baixa resolução (≈400 px) e devem ser substituídos por originais fornecidos pelos parceiros.

---

## 4. Documentação legal (pp. 14–25): utilização no site

| Dado | Valor | Uso público |
|---|---|---|
| Firma registada | "EDROLAINE - ENGINHERIA E SOLUÇÕES, LDA." | ⚠️ D1 |
| NIF | 5001685201 | Sim, no rodapé (identificação legal habitual em Angola). Configurável |
| Sede legal | Rua Rainha Ginga, Edifício Boa Esperança, R/C, Casa n.º 01, Ingombota, Luanda | Guardada no CMS em campo próprio (`Sede legal`). **Não aparece na página de contactos.** O CMS permite mostrá-la no rodapé, se a empresa quiser |
| Data de registo | 11/10/2023 | Não publicada (pode servir para "Desde 2023", se a empresa aprovar) |
| Alvará comercial | n.º 5000838179, válido até 03/11/2028, CAE 82900 | Não publicado. Fica registado no CMS como nota interna |
| Capital, sócios, quotas, gerente, moradas pessoais, NISS, certidões, assinaturas, códigos de controlo | — | **Nunca publicados** |

O objecto social do registo é muito mais amplo do que a carta (engenharia, construção, energia, mineração, etc.). O site apresenta **apenas os serviços da carta**, que são a oferta comercial aprovada.

---

## 5. Divergências a confirmar pela EDROLAINE

| # | Questão | Tratamento provisório |
|---|---|---|
| D1 | O registo e a AGT indicam "ENGINHERIA" (gralha). O logótipo e o pedido indicam "ENGENHARIA & SOLUÇÕES" | O site usa "EDROLAINE – Engenharia & Soluções, Lda.". A denominação legal é editável no CMS. Recomenda-se rectificar o registo |
| D2 | A carta declara certificação SNCP, mas a documentação **não inclui o certificado** | O diferencial "Fornecedor certificado pelo SNCP" é criado **despublicado**, com nota interna. Publicar só depois de confirmado (nº e validade) |
| D3 | Endereço público (Sequele) diferente da sede legal (Ingombota) | Dois campos separados. O site público usa Sequele |
| D4 | Escreve-se "Liceu 14M de Abril-Lucira" | Publicado como "Liceu 14 de Abril – Lucira". Confirmar o nome oficial |
| D5 | "INADE": a carta diz "Avaliação e Desenvolvimento **de** Educação" e o pedido diz "**da** Educação" | Usa-se "Instituto Nacional de Avaliação e Desenvolvimento da Educação (INADE)" |
| D6 | Autorização dos clientes para aparecerem no site | Nomes em texto, sem logótipos (não existem ficheiros oficiais). Confirmar a autorização |
| D7 | WhatsApp, redes sociais e horário não constam da carta | Campos vazios no CMS. O botão de WhatsApp usa o telefone principal (+244 922 600 637) até ser indicado outro número. Confirmar se esse número tem WhatsApp |
| D8 | Não existem projectos documentados | O portfólio fica **sem projectos publicados**. Há um exemplo em rascunho, claramente marcado como demonstrativo, que serve de modelo |
| D9 | "Produtos de Higiene e Limpeza" aparece na p. 7, mas não na lista de serviços da p. 5 | Tratado como serviço próprio (como no pedido) |
| D10 | Não existem testemunhos | Módulo disponível no CMS. A secção só aparece quando houver testemunhos publicados |
| D11 | O e-mail institucional é @hotmail.com, mas o domínio edrolaine.ao existe | Recomenda-se criar contas @edrolaine.ao (ex.: geral@edrolaine.ao) e configurar o SMTP |

---

## 6. Análise do template Trucker

### 6.1 Estrutura
```
Trucker/
├── index.html, index-two.html          2 homepages
├── about, service, service-details, team, team-details,
│   pricing, faq, blog-standard, blog-details, contact, 404.html
└── assets/
    ├── css/  bootstrap.min.css (5.3.0-alpha3), style.css (compilado), font-awesome-pro.css (6.0),
    │         animate, magnific-popup, nice-select, odometer, swiper
    ├── sass/ base, components, custom-class, pages, theme (29 ficheiros .scss)
    ├── js/   jquery 3.6.4, bootstrap 5.3, swiper 9.3.2, wow, jarallax, magnific-popup,
    │         nice-select, odometer, imagesloaded, script.js
    ├── fonts/ Font Awesome Pro 6 (solid/regular/light/brands), flaticon
    └── images/ home-1, home-2, inner, icon, logo, shep
Documentation/   manual do tema
```

### 6.2 Características técnicas
- **Bootstrap 5.3**: mantém-se. Serve o site e o CMS, como na Editreia.
- **Cores fixas** no CSS compilado: `#2A9D8F` (verde, 103 ocorrências) e `#062E39` (petróleo, 48). O Sass não usa variáveis CSS. **Solução:** o script `app/scripts/build-theme.php` gera `trucker-edrolaine.css` a partir do `style.css` original e troca as cores do tema por variáveis `--ed-*`. O original não é alterado e a regeneração é possível.
- **Fontes** DM Sans, Heebo e Jost, carregadas do Google Fonts por `@import`. Esse import é removido no CSS gerado e as fontes passam a locais.
- **Imagens:** quase todas são placeholders cinzentos com as dimensões escritas (ex.: "1919×1047"). Não há fotografias reais a aproveitar. Os ícones PNG (hero, contactos, processo) são genéricos de transporte.
- **script.js:** preloader, sliders Swiper, popup de vídeo, range slider, FAQ, barra circular, jarallax, contadores (odometer), popup de pesquisa, botão "voltar ao topo", header sticky, menu mobile, nice-select e WOW.

### 6.3 Escolha da homepage
**Base: `index-two.html` (Home 2)**, com componentes da Home 1:

| Secção Edrolaine | Componente do Trucker |
|---|---|
| Topbar + header | `trucker__header-area-home-2` (topbar com localização, e-mail e telefone; menu; botão de acção) |
| Hero | `trucker__hero-area-home-2`: slider Swiper com forma diagonal (fica com a cor da marca) |
| Faixa de serviços sob o hero | `trucker__hero-features` da Home 1 (6 ícones) → as 6 áreas de serviço |
| Conheça a Edrolaine | `trucker__about-area_home-2` |
| Serviços | `trucker__feature-area-home-2` (cartões com ícone e botão) |
| Diferenciais | `trucker__skill-area-home-2` / `work-system` da Home 1 (passos com linha) |
| Como trabalhamos | `work-system` da Home 1 (3 passos) |
| Clientes | Lista institucional textual (componente novo, discreto) |
| Parceiros | `trucker__brand-area-home-2` (faixa de logótipos) |
| Chamada à acção | `trucker__banner-area-home-2` (jarallax) |
| Rodapé | `trucker__footer-area-home-2` |
| Páginas interiores | `trucker__breadcrumb-area`, `service-details`, `contact`, `faq`, `404` |

### 6.4 Elementos do template não utilizados, e porquê
| Elemento | Motivo |
|---|---|
| Pricing / tabelas de preços | A empresa trabalha por proposta, sem preços públicos |
| Team / team details | Não há dados autorizados da equipa (e dados pessoais não devem ser publicados) |
| Blog | Fora do âmbito pedido. A arquitectura permite acrescentá-lo depois |
| Formulário de booking (distância, peso, frete) e "Track order" | Não existe serviço de rastreio. Substituídos pelo pedido de proposta |
| Contadores (odometer) | Não há números confirmados. **O componente fica disponível** e aparece só se o CMS tiver indicadores publicados |
| Mapa da Europa (Home 2) | Não se aplica |
| Popup de pesquisa | Sem utilidade num site com poucas páginas. Removido para não haver botões sem função |
| Newsletter do rodapé | Não existe serviço de newsletter. Não se deixam formulários sem função |

---

## 7. Fotografias

- A empresa não forneceu fotografias próprias.
- **Fontes:** (1) fotografias da carta de apresentação; (2) fotografias de banco de imagens com licença de uso comercial livre (Unsplash), descarregadas para `02_IDENTIDADE/fotografias-ilustrativas/` com o registo do autor em `CREDITOS.md`.
- Todas são importadas para a biblioteca de media com a marca **"ilustrativa"**. O CMS lista-as e permite substituí-las ("Substituir ficheiro") sem mexer no código.
- Nenhuma imagem ilustrativa é associada a um projecto publicado nem apresentada como trabalho realizado.

---

## 8. Ambiente técnico verificado

| Item | Estado |
|---|---|
| PHP | 8.2.12 (XAMPP), com gd, fileinfo, intl, mbstring, openssl, pdo_mysql e zip |
| Base de dados | MariaDB 10.4.32 (XAMPP) |
| Apache | Activo (`http://localhost/`) |
| Composer | Não instalado globalmente. As dependências vêm do projecto Editreia (mesmas versões, `composer.lock`) |
| Node.js | Disponível, mas **não é usado** (sem build de front-end) |

---

## 9. Conclusão
Os materiais chegam para um site completo e verdadeiro. A oferta, a missão, a visão, os valores, os clientes, os parceiros e os contactos estão confirmados pela carta. As lacunas (fotografias reais, projectos, certificado SNCP, logótipo vectorial, redes sociais e WhatsApp) ficam como campos configuráveis ou conteúdos despublicados, para não inventar informação.

Arquitectura proposta: ver [ARQUITECTURA_TECNICA.md](ARQUITECTURA_TECNICA.md).
