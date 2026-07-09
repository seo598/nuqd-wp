<?php
/**
 * Header template.
 *
 * @package nuqd_wp
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<script>document.documentElement.classList.remove('no-js');</script>
	<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
	<meta name="color-scheme" content="dark" />
	<meta name="theme-color" content="#060a13" />
	<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo.svg" type="image/svg+xml" />
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main">Skip to content</a>
  <div class="bg-glow" aria-hidden="true"></div>
  <div class="bg-grid" aria-hidden="true"></div>

  <!-- ===================== NAV ===================== -->
  <header class="nav" id="nav">
    <div class="nav__inner">
      <a class="brand" href="#top" aria-label="Nuqd — home">
        <img class="brand__mark" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo.svg" alt="" width="34" height="34" />
        <span class="brand__name">Nuqd</span>
      </a>
      <nav class="nav__links" aria-label="Primary">
        <a href="#markets">Markets</a>
        <a href="#assets">Assets</a>
        <a href="#coin">NUQD Coin</a>
        <a href="#wallets">Wallets</a>
        <a href="#gcc">GCC</a>
        <a href="#faq">FAQ</a>
      </nav>
      <div class="nav__cta">
        <a class="btn btn--ghost" href="#get">Sign in</a>
        <a class="btn btn--primary" href="#get">Get the app</a>
      </div>
      <button class="nav__burger" id="burger" aria-label="Open menu" aria-expanded="false" aria-controls="menu">
        <span></span><span></span><span></span>
      </button>
    </div>
    <div class="menu" id="menu" aria-hidden="true">
      <a href="#markets">Markets</a>
      <a href="#assets">Assets</a>
      <a href="#coin">NUQD Coin</a>
      <a href="#wallets">Wallets</a>
      <a href="#gcc">GCC</a>
      <a href="#security">Security</a>
      <a href="#faq">FAQ</a>
      <a class="btn btn--primary" href="#get">Get the app</a>
    </div>
  </header>
