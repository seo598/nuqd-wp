<?php
/**
 * Footer template.
 *
 * @package nuqd_wp
 */
?>

<footer class="footer">
    <div class="footer__top">
      <div class="footer__brand">
        <a class="brand" href="#top"><img class="brand__mark" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo.svg" alt="" width="30" height="30" /><span class="brand__name">Nuqd</span></a>
        <p>The GCC's everything-money platform. Crypto, stocks, real estate and the NUQD coin — managed or self-custody, your call.</p>
      </div>
      <div class="footer__cols">
        <div><h4>Markets</h4><a href="#markets">Crypto</a><a href="#markets">Tokenized stocks</a><a href="#assets">Gulf Asset Exchange</a><a href="#assets">List your asset</a><a href="#coin">NUQD coin</a></div>
        <div><h4>Products</h4><a href="#get">Wallet</a><a href="#earn">Earn</a><a href="#products">Borrow</a><a href="#products">Exchange</a><a href="#products">Card</a><a href="#coin">Launchpad</a></div>
        <div><h4>Company</h4><a href="#gcc">GCC coverage</a><a href="#security">Security</a><a href="#faq">FAQ</a><a href="#">Brand</a></div>
        <div><h4>Legal</h4><a href="#top">Terms</a><a href="#top">Privacy</a><a href="#top">Risk disclosure</a></div>
      </div>
    </div>
    <div class="footer__bar">
      <span>© 2026 Nuqd. All rights reserved.</span>
      <span class="footer__disc">Preview software. Self-custody wallets default to testnets. Crypto and tokenized assets are volatile and may not be covered by deposit-insurance schemes. Rates illustrative. NUQD is a utility token; value not guaranteed. Product availability varies by market pending regulatory approvals.</span>
    </div>
  </footer>

<?php wp_footer(); ?>
</body>
</html>
