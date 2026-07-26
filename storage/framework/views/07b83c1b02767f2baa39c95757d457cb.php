<?php
    use App\Support\Seo;

    $pageTitle = trim($__env->yieldContent('title')) ?: null;
    $metaDescription = trim($__env->yieldContent('meta_description')) ?: null;
    $ogType = trim($__env->yieldContent('og_type')) ?: 'website';
    $ogImageOverride = trim($__env->yieldContent('og_image')) ?: null;
    $robots = trim($__env->yieldContent('robots')) ?: Seo::robotsDefault();

    $fullTitle = Seo::pageTitle($pageTitle);
    $description = Seo::description($metaDescription);
    $canonical = Seo::canonical();
    $shareImage = Seo::shareImageMeta($ogImageOverride ?: null, $pageTitle);
    $siteName = Seo::siteName();
    $logoUrl = Seo::organizationLogoUrl();
?>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title><?php echo e($fullTitle); ?></title>
<meta name="description" content="<?php echo e($description); ?>">
<meta name="keywords" content="<?php echo e(Seo::keywords()); ?>">
<meta name="robots" content="<?php echo e($robots); ?>">
<meta name="author" content="<?php echo e($siteName); ?>">
<meta name="application-name" content="<?php echo e($siteName); ?>">
<link rel="canonical" href="<?php echo e($canonical); ?>">

<?php if($favicon = \App\Models\Setting::faviconUrl()): ?>
    <link rel="icon" href="<?php echo e(route('favicon')); ?>" type="<?php echo e(\App\Models\Setting::faviconMimeType()); ?>">
    <link rel="shortcut icon" href="<?php echo e(route('favicon')); ?>">
<?php endif; ?>
<?php if($logoUrl): ?>
    <link rel="apple-touch-icon" href="<?php echo e($logoUrl); ?>">
<?php elseif($favicon): ?>
    <link rel="apple-touch-icon" href="<?php echo e(route('favicon')); ?>">
<?php endif; ?>

<meta property="og:site_name" content="<?php echo e($siteName); ?>">
<meta property="og:locale" content="<?php echo e(app()->getLocale() === 'en' ? 'en_US' : str_replace('-', '_', app()->getLocale())); ?>">
<meta property="og:title" content="<?php echo e($fullTitle); ?>">
<meta property="og:description" content="<?php echo e($description); ?>">
<meta property="og:type" content="<?php echo e($ogType); ?>">
<meta property="og:url" content="<?php echo e($canonical); ?>">
<meta property="og:image" content="<?php echo e($shareImage['url']); ?>">
<meta property="og:image:secure_url" content="<?php echo e(str_starts_with($shareImage['url'], 'http://') ? preg_replace('#^http://#', 'https://', $shareImage['url']) : $shareImage['url']); ?>">
<meta property="og:image:alt" content="<?php echo e($shareImage['alt']); ?>">
<?php if($shareImage['width']): ?>
    <meta property="og:image:width" content="<?php echo e($shareImage['width']); ?>">
<?php endif; ?>
<?php if($shareImage['height']): ?>
    <meta property="og:image:height" content="<?php echo e($shareImage['height']); ?>">
<?php endif; ?>
<?php if($shareImage['mime']): ?>
    <meta property="og:image:type" content="<?php echo e($shareImage['mime']); ?>">
<?php endif; ?>

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo e($fullTitle); ?>">
<meta name="twitter:description" content="<?php echo e($description); ?>">
<meta name="twitter:image" content="<?php echo e($shareImage['url']); ?>">
<meta name="twitter:image:alt" content="<?php echo e($shareImage['alt']); ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

<script type="application/ld+json">
<?php echo json_encode(array_filter([
    '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => $siteName,
    'url' => url('/'),
    'logo' => $logoUrl,
    'description' => Seo::defaultDescription(),
    'email' => \App\Models\Setting::get('contact_email'),
    'sameAs' => collect(\App\Support\ContactChannels::configured())
        ->where('enabled', true)
        ->pluck('url')
        ->filter(fn ($url) => is_string($url) && str_starts_with($url, 'http'))
        ->values()
        ->all(),
], fn ($value) => $value !== null && $value !== '' && $value !== []), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>

</script>
<script type="application/ld+json">
<?php echo json_encode(array_filter([
    '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org',
    '@type' => 'WebPage',
    'name' => $fullTitle,
    'description' => $description,
    'url' => $canonical,
    'inLanguage' => str_replace('_', '-', app()->getLocale()),
    'isPartOf' => [
        '@type' => 'WebSite',
        'name' => $siteName,
        'url' => url('/'),
    ],
    'primaryImageOfPage' => [
        '@type' => 'ImageObject',
        'url' => $shareImage['url'],
        'caption' => $shareImage['alt'],
    ],
], fn ($value) => $value !== null && $value !== ''), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>

</script>

<?php echo $__env->yieldPushContent('structured_data'); ?>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/partials/seo-head.blade.php ENDPATH**/ ?>