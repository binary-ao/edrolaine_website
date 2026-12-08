<?php

/*
|--------------------------------------------------------------------------
| Catálogo de permissões e perfis iniciais
|--------------------------------------------------------------------------
| As permissões são sincronizadas com a tabela "permissions" pelo seeder
| (php artisan db:seed --class=AccessControlSeeder). As associações perfil ↔
| permissão podem depois ser alteradas no CMS (Utilizadores › Perfis).
|
| O perfil "super-admin" tem sempre acesso total (Gate::before) e não pode
| ser editado nem eliminado.
*/

return [

    'super_admin_role' => 'super-admin',

    'permissions' => [
        'Conteúdos' => [
            'pages.manage' => 'Gerir páginas',
            'services.manage' => 'Gerir serviços e categorias',
            'projects.manage' => 'Gerir projectos e categorias',
            'clients.manage' => 'Gerir clientes',
            'partners.manage' => 'Gerir parceiros',
            'news.manage' => 'Gerir notícias',
            'gallery.manage' => 'Gerir a galeria de fotografias',
            'testimonials.manage' => 'Gerir testemunhos',
            'content.manage' => 'Gerir homepage e conteúdos institucionais',
            'media.manage' => 'Gerir biblioteca de media',
            'menus.manage' => 'Gerir menus',
        ],
        'Comunicação' => [
            'messages.manage' => 'Consultar e gerir mensagens de contacto',
            'quotations.manage' => 'Consultar e gerir pedidos de proposta',
        ],
        'Administração' => [
            'settings.manage' => 'Editar informação institucional, contactos, SEO e redes sociais',
            'users.manage' => 'Gerir utilizadores',
            'roles.manage' => 'Gerir perfis e permissões',
            'activity.view' => 'Consultar o registo de actividade',
        ],
    ],

    'roles' => [
        'super-admin' => [
            'name' => 'Super Administrador',
            'description' => 'Acesso total, incluindo utilizadores, perfis e permissões.',
            'permissions' => '*',
        ],
        'admin' => [
            'name' => 'Administrador',
            'description' => 'Gere conteúdos, mensagens, pedidos de proposta e configurações do website.',
            'permissions' => [
                'pages.manage', 'services.manage', 'projects.manage', 'news.manage', 'gallery.manage', 'clients.manage', 'partners.manage',
                'testimonials.manage', 'content.manage', 'media.manage', 'menus.manage',
                'messages.manage', 'quotations.manage', 'settings.manage', 'activity.view',
            ],
        ],
        'editor' => [
            'name' => 'Editor de Conteúdos',
            'description' => 'Gere os conteúdos do website, sem acesso a mensagens, propostas ou configurações críticas.',
            'permissions' => [
                'pages.manage', 'services.manage', 'projects.manage', 'news.manage', 'gallery.manage', 'clients.manage', 'partners.manage',
                'testimonials.manage', 'content.manage', 'media.manage',
            ],
        ],
    ],
];
