<!DOCTYPE html>
<html lang="id" dir="ltr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title><?= htmlspecialchars($siteTitle . ' - ' . $siteTagline, ENT_QUOTES, 'UTF-8') ?></title>
<script>
(function () {
  try {
    if (localStorage && localStorage.getItem('theme') === 'dark') {
      document.documentElement.classList.add('dark-mode');
    }
  } catch (e) {}
})();
</script>
<link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>"/>
<meta name="description" content="<?= htmlspecialchars($siteDesc, ENT_QUOTES, 'UTF-8') ?>"/>
<meta name="theme-color" content="<?= htmlspecialchars($themeColor, ENT_QUOTES, 'UTF-8') ?>"/>
<link rel="stylesheet" href="<?= htmlspecialchars($cssUrl, ENT_QUOTES, 'UTF-8') ?>"/>
<link rel="stylesheet" href="asset/style.css?v=20261222-v2"/>
<link rel="stylesheet" href="asset/extra.css?v=20261222-v2"/>
</head>
<body>

