<?php
    $org = array_filter([
        '@context' => 'https://schema.org',
        '@type' => ['Organization', 'LocalBusiness'],
        '@id' => url('/').'#organizacao',
        'name' => setting('company.legal_name', setting('company.name', 'EDROLAINE')),
        'alternateName' => setting('company.name', 'EDROLAINE'),
        'url' => url('/'),
        'logo' => setting_media('branding.logo')?->url() ?? asset('assets/img/logo-edrolaine.png'),
        'image' => asset('icon-512.png'),
        'description' => setting('seo.default_description'),
        'email' => setting('contact.email'),
        'telephone' => setting('contact.phone'),
        'taxID' => setting('company.nif'),
        'address' => setting('contact.address') ? [
            '@type' => 'PostalAddress',
            'streetAddress' => setting('contact.address'),
            'addressLocality' => 'Luanda',
            'addressCountry' => 'AO',
        ] : null,
        'areaServed' => ['@type' => 'Country', 'name' => 'Angola'],
        'sameAs' => collect(app(\App\Support\Settings::class)->socialLinks())->pluck('url')->values()->all() ?: null,
    ]);
?>
<script type="application/ld+json"><?php echo json_encode($org, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG); ?></script>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/partials/jsonld-organization.blade.php ENDPATH**/ ?>