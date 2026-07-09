<?php
/**
 * Front page — the full one-page Nuqd site.
 *
 * @package nuqd_wp
 */
get_header();
?>

<main id="main">
    <span id="top"></span>

    <!-- ===================== HERO ===================== -->
    <section class="hero">
      <div class="hero__copy reveal">
        <p class="eyebrow">
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo.svg" alt="" width="18" height="18" style="border-radius:5px" />
          The GCC's everything-money platform
        </p>
        <h1 class="hero__title">Crypto. Stocks.<br>Real estate.<br><span class="grad-brand">Built for the Gulf.</span></h1>
        <p class="hero__lede">
          Buy, earn, borrow, and swap over 100 digital assets. Own fractions of <b>real global stocks</b>
          and <b>income-generating Gulf property</b>. Fund it all in your own currency — BHD, SAR, AED,
          KWD, QAR, or OMR — in an Arabic-first app designed around how the Gulf actually banks, saves, and builds.
        </p>
        <div class="hero__actions">
          <a class="btn btn--primary btn--lg" href="#get">Get the app</a>
          <a class="btn btn--ghost btn--lg" href="#get">Launch the wallet
            <svg class="i" viewBox="0 0 24 24"><path d="M7 17 17 7M9 7h8v8"/></svg>
          </a>
        </div>
        <ul class="hero__badges">
          <li><svg class="i" viewBox="0 0 24 24"><path d="M12 3 4 6v6c0 5 3.4 7.7 8 9 4.6-1.3 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/></svg> Regulation-aware</li>
          <li><svg class="i" viewBox="0 0 24 24"><path d="M4 12h16M12 4c2.5 2.3 3.9 5.1 3.9 8S14.5 17.7 12 20c-2.5-2.3-3.9-5.1-3.9-8S9.5 6.3 12 4Z"/><circle cx="12" cy="12" r="8"/></svg> Arabic-first, 6 GCC markets</li>
          <li><svg class="i" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg> Self-custody available</li>
        </ul>
      </div>

      <div class="hero__visual reveal" aria-hidden="true">
        <div class="halo"></div>
        <div class="coin coin--a">₿</div>
        <div class="coin coin--b">◎</div>
        <div class="phone">
          <div class="phone__notch"></div>
          <div class="phone__screen">
            <div class="pcard">
              <span class="pcard__label">Portfolio balance</span>
              <span class="pcard__value">$48,204<span class="pcard__cents">.19</span></span>
              <span class="pcard__delta">▲ 6.4% today</span>
            </div>
            <div class="prow"><span class="prow__ic ic-btc">₿</span><div class="prow__meta"><b>Bitcoin</b><small>0.42 BTC</small></div><span class="prow__amt">$28,360<em class="up">+2.1%</em></span></div>
            <div class="prow"><span class="prow__ic ic-stock">▲</span><div class="prow__meta"><b>US Tech · Stock token</b><small>4.2 shares</small></div><span class="prow__amt">$11,940<em class="up">+1.2%</em></span></div>
            <div class="prow"><span class="prow__ic ic-re">⌂</span><div class="prow__meta"><b>Manama Bay Tower</b><small>Real estate · 0.4%</small></div><span class="prow__amt">$7,904<em class="up">8.1% yield</em></span></div>
            <div class="pactions"><span class="pbtn pbtn--brand">Buy</span><span class="pbtn">Earn</span><span class="pbtn">Send</span></div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== TRUST STRIP ===================== -->
    <section class="strip reveal">
      <span class="strip__label">Three asset classes · six local currencies · one balance</span>
      <ul class="strip__items">
        <li>Bitcoin</li><li>Ethereum</li><li>Solana</li><li>Stock tokens</li><li>Property tokens</li><li>BHD · SAR · AED · KWD · QAR · OMR</li>
      </ul>
    </section>

    <!-- ===================== MARKETS ===================== -->
    <section class="section" id="markets">
      <header class="section__head reveal">
        <p class="section__eyebrow">Three markets, one platform</p>
        <h2 class="section__title">Everything worth owning, <span class="grad-brand">finally in one place.</span></h2>
        <p class="section__sub">Most platforms give you crypto. Nuqd gives you the full picture: digital assets, tokenized real equities, and tokenized real property — side by side, in a single portfolio you control.</p>
      </header>
      <div class="mkt">
        <article class="mkt__card reveal">
          <span class="mkt__ic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M9.5 8.5h3.2a2 2 0 0 1 0 4H9.5h3.6a2 2 0 0 1 0 4H9.5M11 6.7v1.8M11 16.5v1.8"/></svg></span>
          <span class="mkt__tag">Live today. Not a roadmap.</span>
          <h3>Crypto</h3>
          <p>Buy, earn, borrow, and swap BTC, ETH, SOL, and 100+ assets. Keep them in your custodial Nuqd Account for one-tap convenience — or hold your own keys with the self-custody Nuqd Wallet. Both are real, built, and yours to choose between.</p>
        </article>
        <article class="mkt__card reveal">
          <span class="mkt__ic"><svg viewBox="0 0 24 24"><path d="M4 19V5M4 19h16"/><path d="M8 15v-4M12 15V8M16 15v-6M20 15V6" stroke-width="2.4"/></svg></span>
          <span class="mkt__tag">Real equities. Fractional access.</span>
          <h3>Tokenized stocks</h3>
          <p>Fractional exposure to real global stocks — the companies you already know — each token backed 1:1 by the underlying share. No full-share minimums, no overseas brokerage paperwork. Localized for GCC investors from day one.</p>
        </article>
        <article class="mkt__card reveal">
          <span class="mkt__ic"><svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V8l5-4v17M10 21V4l9 5v12"/><path d="M13.5 12h2M13.5 16h2M7 11h1M7 15h1"/></svg></span>
          <span class="mkt__tag">Own the Gulf, brick by brick.</span>
          <h3>Tokenized real estate</h3>
          <p>Fractional ownership of income-generating property across the Gulf. Each token represents a real stake in a real building, with rental yield paid out to holders. Property investing without the seven-figure entry ticket.</p>
        </article>
      </div>
    </section>

    <!-- ===================== GULF ASSET EXCHANGE ===================== -->
    <section class="section" id="assets">
      <header class="section__head reveal">
        <p class="section__eyebrow">The Gulf Asset Exchange</p>
        <h2 class="section__title">Own a piece of the Gulf's <span class="grad-brand">real economy.</span></h2>
        <p class="section__sub">Nuqd sources, vets and acquires income-generating assets across the GCC — then structures each one with regulated partners into fractional digital ownership. Real assets. Real income streams, designed to flow to holders. From BHD 10, subject to availability in your jurisdiction.</p>
      </header>

      <div class="ax__grid">
        <article class="ax__card reveal">
          <span class="ax__pill">Rental yield</span>
          <span class="ax__ic"><svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V8l5-4v17M10 21V4l9 5v12"/><path d="M13.5 12h2M13.5 16h2M7 11h1M7 15h1"/></svg></span>
          <h3>Prime Real Estate</h3>
          <p>Waterfront apartments in Manama, grade-A offices in Riyadh, serviced residences in Dubai Marina. Tenanted, managed, income-producing — with rental income designed to distribute to fraction holders on a targeted monthly cycle, net of costs and subject to occupancy.</p>
        </article>
        <article class="ax__card reveal">
          <span class="ax__pill">Profit share</span>
          <span class="ax__ic"><svg viewBox="0 0 24 24"><rect x="3" y="8" width="18" height="12" rx="2"/><path d="M9 8V6a3 3 0 0 1 6 0v2M3 13h18"/></svg></span>
          <h3>Private Businesses</h3>
          <p>Established Gulf SMEs — the coffee chains, clinics and logistics firms that quietly power the region. Nuqd acquires equity stakes through dedicated structures, with profit distributions designed to flow through to fraction holders when the business performs.</p>
        </article>
        <article class="ax__card reveal">
          <span class="ax__pill">Trade income</span>
          <span class="ax__ic"><svg viewBox="0 0 24 24"><path d="M12 3 3 7.5v9L12 21l9-4.5v-9z"/><path d="M3 7.5l9 4.5 9-4.5M12 12v9"/></svg></span>
          <h3>Commodities &amp; Trade</h3>
          <p>Exposure to the flows the Gulf runs on: Bahraini aluminum offtake, Saudi agriculture harvests, port and warehouse logistics contracts. Real cargo and real contracts, structured into tradeable fractions — with returns tied to how each trade actually performs.</p>
        </article>
        <article class="ax__card reveal">
          <span class="ax__pill">Defined-term income</span>
          <span class="ax__ic"><svg viewBox="0 0 24 24"><path d="M7 3h8l4 4v14H7z"/><path d="M15 3v4h4M10.5 12h5M10.5 16h5"/></svg></span>
          <h3>Income Notes</h3>
          <p>Notes built on real asset cash flows, drawing on structures familiar to the region — with defined terms and targeted periodic payouts, not guaranteed ones. Each note is independently structured; where a Shariah review applies, it is disclosed per offering.</p>
        </article>
        <article class="ax__card reveal">
          <span class="ax__pill">Passion assets</span>
          <span class="ax__ic"><svg viewBox="0 0 24 24"><path d="M6 4h12l4 6-10 10L2 10z"/><path d="M2 10h20M12 20 8 10l3-6M12 20l4-10-3-6"/></svg></span>
          <h3>Rare &amp; Collectible</h3>
          <p>Limited-run GT cars, grand complication watches, championship-line falcons. Authenticated, insured, vaulted in the region — assets the Gulf already collects, now ownable in fractions. Collectible values move with collector demand and can fall as well as rise.</p>
        </article>
        <article class="ax__card reveal">
          <span class="ax__pill">Launchpad access</span>
          <span class="ax__ic"><svg viewBox="0 0 24 24"><path d="M12 15c-2 0-3-1-3-1s-1.5-5 2-9c1.6-1.8 4.4-1.8 6 0 3.5 4 2 9 2 9s-1 1-3 1"/><path d="M9 14l-3.5 2L7 12M15 14l3.5 2L17 12M10 18c0 2-1 3-1 3h6s-1-1-1-3"/><circle cx="13.5" cy="8.5" r="1.4"/></svg></span>
          <h3>Startup Equity</h3>
          <p>Early stakes in Gulf startups raising through the NUQD Launchpad — the same pipeline where value is designed to flow back to NUQD holders. Venture-style exposure with venture-style risk: high potential, high failure rate, GCC-first deal flow.</p>
        </article>
      </div>

      <div class="ax__pipe reveal">
        <h3>How an asset gets onto Nuqd</h3>
        <div class="flow">
          <div class="flow__step"><b>Source &amp; vet.</b> Our GCC acquisitions team screens hundreds of assets — title, cash flow, tenancy, audit history. Only a fraction make the cut.</div>
          <div class="flow__step"><b>Acquire &amp; wrap.</b> Nuqd buys the asset outright or partners with its owner, then places it in a dedicated legal wrapper (SPV) — so your fraction maps to a defined claim on a real structure, not a promise.</div>
          <div class="flow__step"><b>Tokenize &amp; list.</b> The SPV is issued as digital fractions, structured with regulated partners and offered where authorizations permit — priced in BHD, SAR, AED and more.</div>
          <div class="flow__step"><b>Distribute.</b> Rental income, profit share or note payouts are designed to flow to holders automatically, net of fees and subject to asset performance. NUQD coin holders get early access and priority allocation terms.</div>
        </div>
      </div>

      <div class="issuer reveal">
        <div>
          <h3>Own a building? Run a company? <span class="grad-brand">Tokenize it.</span></h3>
          <p>Unlock liquidity without giving up the keys. Bring your income-generating asset to Nuqd and we handle the heavy lifting — independent valuation, legal structuring, the SPV wrapper and the offering process, working with regulated partners at every step. You keep operating. Investors across the Gulf fund your next move.</p>
          <p class="issuer__sell"><svg class="i" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg> Prefer a clean exit? Nuqd also acquires income-generating GCC assets directly — one valuation, one transaction, done.</p>
        </div>
        <a class="btn btn--primary btn--lg" href="#get">Apply to list your asset</a>
      </div>

      <p class="coinx__disc reveal" style="margin-top:1.3rem">Nuqd is not a licensed exchange, broker-dealer or bank. Offerings are structured with regulated partners and made available only where required authorizations are in place. Fractional asset investments carry risk: income distributions are targets, not guarantees; values and payouts can go down as well as up; collectibles and startup equity can lose most or all of their value. References to Sukuk-inspired structures do not constitute Shariah certification unless expressly stated per offering. This is not investment advice.</p>
    </section>

    <!-- ===================== NUQD COIN ===================== -->
    <section class="section" id="coin">
      <div class="coinx__wrap reveal">
        <div class="coinx__head">
          <p class="section__eyebrow">The NUQD coin</p>
          <h2 class="section__title">The token that builds companies — <span class="grad-brand">and shares what they build.</span></h2>
          <p class="section__sub" style="margin-top:1rem">NUQD is more than the platform's native token. It powers the Nuqd Launchpad: a program that helps Gulf startups launch, raise, and grow using the coin. When those startups succeed, the value they generate is designed to flow back to the people holding NUQD.</p>
        </div>
        <div class="coinx__grid">
          <div class="pillar reveal"><h3>The Gulf startup launchpad</h3><p>Nuqd partners with promising GCC startups and helps them launch and grow using the NUQD coin — from token-powered fundraising to ecosystem distribution. We back the builders; the coin does the work.</p></div>
          <div class="pillar reveal"><h3>Value designed to flow back</h3><p>Launchpad success fees and ecosystem growth are designed to return to NUQD holders through buybacks and rewards. As the startups we help succeed, the benefit is engineered to accrue to the coin — not disappear into a corporate balance sheet.</p></div>
          <div class="pillar reveal"><h3>Holder utility, every day</h3><p>Holding NUQD works even between launches: lower trading fees across the platform, boosted rates on Nuqd Earn, and early access to launchpad allocations before they open to everyone else.</p></div>
          <div class="pillar reveal"><h3>A stake in the ecosystem</h3><p>NUQD holders sit at the center of everything Nuqd builds. As the platform adds markets, partners, and startups, the coin is designed to be the connective tissue — and holders the first to benefit from what grows.</p></div>
        </div>
        <div class="flow reveal">
          <div class="flow__step">A Gulf startup joins the Nuqd Launchpad and is vetted by our team.</div>
          <div class="flow__step">It raises and grows using the NUQD coin — funding, distribution, and ecosystem support in one.</div>
          <div class="flow__step">As the startup succeeds, launchpad success fees and ecosystem growth flow back into the NUQD economy.</div>
          <div class="flow__step">That value is designed to reach holders through buybacks, rewards, and expanding utility.</div>
        </div>
        <p class="coinx__disc">NUQD is a utility token. Its value is not guaranteed, rewards and buyback programs may change, and the token is subject to applicable regulation in each market. This is not investment advice.</p>
      </div>
    </section>

    <!-- ===================== STATS ===================== -->
    <section class="stats">
      <div class="stat reveal"><b class="stat__num" data-count="100" data-suffix="+">0</b><span>assets to buy, earn &amp; borrow</span></div>
      <div class="stat reveal"><b class="stat__num" data-count="6" data-suffix="+">0</b><span>Gulf asset classes on the exchange</span></div>
      <div class="stat reveal"><b class="stat__num" data-count="6">0</b><span>GCC markets &amp; currencies</span></div>
      <div class="stat reveal"><b class="stat__lit">24/7</b><span>security &amp; support</span></div>
    </section>

    <!-- ===================== DUAL WALLET ===================== -->
    <section class="section" id="wallets">
      <header class="section__head reveal">
        <p class="section__eyebrow">Custodial &amp; self-custody</p>
        <h2 class="section__title">Two ways to hold it all.<br><span class="grad-brand">One Nuqd.</span></h2>
        <p class="section__sub">Want it managed and effortless? Or fully in your own hands? Most platforms make you pick a side. Nuqd gives you both — switch anytime.</p>
      </header>
      <div class="duo">
        <article class="duo__card reveal">
          <span class="duo__tag">Managed · CeFi</span>
          <h3>Nuqd Account</h3>
          <p class="duo__lede">The easy way in. Buy with a card, earn automatically, borrow against your holdings, and access stocks and property tokens — while Nuqd handles keys and custody for you.</p>
          <ul class="ticks">
            <li>Buy &amp; sell instantly in your local currency</li>
            <li>Crypto, stock tokens &amp; property tokens together</li>
            <li>Earn interest and rental yield automatically</li>
            <li>Insured custody, monitored 24/7</li>
          </ul>
          <a class="duo__go" href="#get">Open an account
            <svg class="i" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        </article>
        <article class="duo__card duo__card--wallet reveal">
          <span class="duo__tag duo__tag--alt">Self-custody · DeFi</span>
          <h3>Nuqd Wallet</h3>
          <p class="duo__lede">The purist's choice. Your 12-word key is generated and encrypted on your device — never on a server. Hold Bitcoin, Ethereum and Solana with true self-custody.</p>
          <ul class="ticks">
            <li>Your keys never leave your device</li>
            <li>Multi-chain: BTC, ETH &amp; EVM, SOL</li>
            <li>Send &amp; receive with QR codes</li>
            <li>No accounts, no KYC to move your own money</li>
          </ul>
          <a class="duo__go" href="#get">Launch the wallet
            <svg class="i" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        </article>
      </div>
    </section>

    <!-- ===================== PRODUCTS ===================== -->
    <section class="section" id="products">
      <header class="section__head reveal">
        <p class="section__eyebrow">The platform</p>
        <h2 class="section__title">Eight products. <span class="grad-brand">One login.</span></h2>
      </header>
      <div class="prod">
        <article class="prod__card reveal">
          <span class="prod__ic"><svg viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="13" rx="2.5"/><path d="M3 10h18M16 14.5h2"/></svg></span>
          <h3>Wallet</h3>
          <p>Self-custody BTC, ETH and SOL from one recovery phrase, encrypted on your device.</p>
          <a href="#get">Open wallet →</a>
        </article>
        <article class="prod__card prod__card--feat reveal">
          <span class="prod__ic"><svg viewBox="0 0 24 24"><path d="M3 17V7m0 10 5-5 4 3 6-7m0 0h-4m4 0v4"/></svg></span>
          <span class="prod__pill">Up to 14% APR</span>
          <h3>Earn</h3>
          <p>Daily interest on crypto and stablecoins, compounding automatically.</p>
          <a href="#earn">See rates →</a>
        </article>
        <article class="prod__card reveal">
          <span class="prod__ic"><svg viewBox="0 0 24 24"><path d="M4 19V5M4 19h16"/><path d="M8 15v-4M12 15V8M16 15v-6"/></svg></span>
          <h3>Stocks</h3>
          <p>Real global equities as tokens, backed 1:1 — fractional from day one.</p>
          <a href="#markets">Explore stocks →</a>
        </article>
        <article class="prod__card reveal">
          <span class="prod__ic"><svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V8l5-4v17M10 21V4l9 5v12"/></svg></span>
          <h3>Real estate</h3>
          <p>Fractional Gulf property with rental yield paid to token holders.</p>
          <a href="#markets">Explore property →</a>
        </article>
        <article class="prod__card reveal">
          <span class="prod__ic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
          <h3>Borrow</h3>
          <p>Instant credit against your portfolio — without selling a single asset.</p>
          <a href="#get">Borrow →</a>
        </article>
        <article class="prod__card reveal">
          <span class="prod__ic"><svg viewBox="0 0 24 24"><path d="M4 8h13l-3-3M20 16H7l3 3"/></svg></span>
          <h3>Exchange</h3>
          <p>Swap between 100+ assets in seconds at competitive rates.</p>
          <a href="#get">Trade →</a>
        </article>
        <article class="prod__card reveal">
          <span class="prod__ic"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="M3 9h18M6.5 15h4"/></svg></span>
          <span class="prod__pill prod__pill--alt">Cashback in NUQD</span>
          <h3>Card</h3>
          <p>Spend any balance anywhere, with cashback paid in NUQD.</p>
          <a href="#get">Order card →</a>
        </article>
        <article class="prod__card reveal">
          <span class="prod__ic"><svg viewBox="0 0 24 24"><path d="M12 2 3 7v10l9 5 9-5V7z"/><path d="M12 22V12M3 7l9 5 9-5"/></svg></span>
          <h3>Launchpad</h3>
          <p>Back vetted Gulf startups early — powered by the NUQD coin.</p>
          <a href="#coin">How it works →</a>
        </article>
      </div>
    </section>

    <!-- ===================== GCC ===================== -->
    <section class="section" id="gcc">
      <header class="section__head reveal">
        <p class="section__eyebrow">GCC-first, not GCC-eventually</p>
        <h2 class="section__title">Built in the Gulf, <span class="grad-brand">for the Gulf.</span></h2>
        <p class="section__sub">Global platforms treat the GCC as an afterthought — a currency toggle and a translated help page. Nuqd starts here. Bahrain, Saudi Arabia, the UAE, Kuwait, Qatar, and Oman are not our expansion plan. They are the plan.</p>
      </header>
      <div class="gcc__grid">
        <div class="gcc__card reveal"><h3>Your currency, straight in</h3><p>Fund your account directly in BHD, SAR, AED, KWD, QAR, or OMR. No routing through dollars, no surprise FX spread, no waiting on an international wire.</p></div>
        <div class="gcc__card reveal"><h3>Arabic-first, by design</h3><p>Nuqd isn't translated into Arabic — it's built in it. Every screen, every statement, every support conversation works natively in Arabic and English.</p></div>
        <div class="gcc__card reveal"><h3>Regulation-aware from day one</h3><p>We build with regional regulators in mind, not around them. Clear disclosures, honest language, and a compliance-first approach in every market.</p></div>
        <div class="gcc__card reveal"><h3>Wired into the Gulf startup scene</h3><p>Through the NUQD Launchpad, we back the region's founders directly. The Gulf's startup ecosystem isn't just our market — it's our portfolio.</p></div>
      </div>
      <div class="gcc__flags reveal">
        <span>🇧🇭 Bahrain · BHD</span><span>🇸🇦 Saudi Arabia · SAR</span><span>🇦🇪 UAE · AED</span><span>🇰🇼 Kuwait · KWD</span><span>🇶🇦 Qatar · QAR</span><span>🇴🇲 Oman · OMR</span>
      </div>
    </section>

    <!-- ===================== EARN ===================== -->
    <section class="section earn" id="earn">
      <div class="earn__grid">
        <div class="earn__copy reveal">
          <p class="section__eyebrow">Nuqd Earn</p>
          <h2 class="section__title">Your money, <span class="grad-brand">working while you sleep.</span></h2>
          <p class="section__sub">Interest accrues daily and pays out automatically — and NUQD holders earn boosted rates. No lock-ups on flexible terms.</p>
          <a class="btn btn--primary btn--lg" href="#get">Start earning</a>
        </div>
        <div class="earn__rates reveal">
          <div class="rate"><span class="rate__ic ic-btc">₿</span><div class="rate__meta"><b>Bitcoin</b><small>Flexible term</small></div><span class="rate__apr">up to 7%</span></div>
          <div class="rate"><span class="rate__ic ic-usdc">$</span><div class="rate__meta"><b>USDC · USDT</b><small>Stablecoins</small></div><span class="rate__apr">up to 14%</span></div>
          <div class="rate"><span class="rate__ic ic-re">⌂</span><div class="rate__meta"><b>Property tokens</b><small>Rental yield</small></div><span class="rate__apr">up to 9%</span></div>
          <div class="rate"><span class="rate__ic ic-sol">◎</span><div class="rate__meta"><b>Solana</b><small>Staking</small></div><span class="rate__apr">up to 9%</span></div>
          <p class="rate__note">Rates are illustrative and vary with market conditions, term, and NUQD holder tier.</p>
        </div>
      </div>
    </section>

    <!-- ===================== SECURITY ===================== -->
    <section class="section security" id="security">
      <header class="section__head reveal">
        <p class="section__eyebrow">Security</p>
        <h2 class="section__title">Protected on both sides <span class="grad-brand">of the coin.</span></h2>
        <p class="section__sub">Managed or self-custody, the same obsession with security applies.</p>
      </header>
      <div class="secgrid">
        <article class="sec reveal">
          <span class="sec__ic"><svg viewBox="0 0 24 24"><path d="M12 3 4 6v6c0 5 3.4 7.7 8 9 4.6-1.3 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/></svg></span>
          <h3>Custody-grade protection</h3>
          <p>Managed balances are held with institutional custody, cold storage and continuous monitoring, backed by insurance.</p>
        </article>
        <article class="sec reveal">
          <span class="sec__ic"><svg viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="10" rx="2.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg></span>
          <h3>Keys never leave your device</h3>
          <p>In the self-custody wallet, your recovery phrase is sealed with AES-GCM (web) or the iOS Keychain / Android Keystore, and never transmitted.</p>
        </article>
        <article class="sec reveal">
          <span class="sec__ic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg></span>
          <h3>Biometric &amp; 2FA</h3>
          <p>Face ID, fingerprint and passcode gate the wallet; two-factor and device approvals protect your account.</p>
        </article>
        <article class="sec reveal">
          <span class="sec__ic"><svg viewBox="0 0 24 24"><path d="M9 3h6M12 3v4M6 21h12a2 2 0 0 0 2-2v-6a8 8 0 1 0-16 0v6a2 2 0 0 0 2 2Z"/></svg></span>
          <h3>Real assets, real backing</h3>
          <p>Stock tokens held 1:1 against the underlying share; property tokens tied to real, income-generating buildings — claims on real assets, not synthetic prices.</p>
        </article>
      </div>
    </section>

    <!-- ===================== APP SHOWCASE ===================== -->
    <section class="section showcase reveal">
      <header class="section__head">
        <p class="section__eyebrow">The app</p>
        <h2 class="section__title">Beautiful on <span class="grad-brand">every screen.</span></h2>
      </header>
      <div class="showcase__phones" aria-hidden="true">
        <div class="mini mini--l"><div class="mini__hd">Stocks</div><div class="mini__b">US Tech token<br><b>$284.10</b><em class="up">+1.2%</em></div><div class="mini__cta">Buy fraction</div></div>
        <div class="mini mini--c"><div class="mini__hd lit">Launchpad</div><div class="mini__b">Gulf startup raise<br><b>NUQD</b><em class="up">early access</em></div><div class="mini__cta lit">Back this founder</div></div>
        <div class="mini mini--r"><div class="mini__hd">Property</div><div class="mini__b">Manama Bay Tower<br><b>8.1%</b><em>rental yield</em></div><div class="mini__cta">Own a fraction</div></div>
      </div>
    </section>

    <!-- ===================== RATINGS ===================== -->
    <section class="section ratings">
      <div class="rate-head reveal">
        <div class="rate-badge"><b>4.8</b><span class="stars">★★★★★</span><small>App Store &amp; Google Play</small></div>
      </div>
      <div class="quotes">
        <blockquote class="reveal"><p>“Crypto, Apple stock and a piece of a tower in Manama — in one app, in dinars. Nothing else in the region comes close.”</p><cite>— Layla K. · Bahrain</cite></blockquote>
        <blockquote class="reveal"><p>“I hold my Bitcoin in self-custody and my stock tokens in the account. Both feel like the same product. That's rare.”</p><cite>— Marcus D. · Dubai</cite></blockquote>
        <blockquote class="reveal"><p>“Backed my first startup through the Launchpad. Watching value flow back to the coin makes you feel like an owner, not a user.”</p><cite>— Sophia R. · Riyadh</cite></blockquote>
      </div>
    </section>

    <!-- ===================== GET / CTA ===================== -->
    <section class="cta" id="get">
      <div class="cta__inner reveal">
        <h2>Own the future, <span class="grad-brand">the Gulf way.</span></h2>
        <p>Start in the browser in seconds, or get the app for the full Nuqd platform — account, wallet, stocks, property, and the NUQD coin in one.</p>
        <div class="cta__actions">
          <a class="btn btn--primary btn--lg" href="#get">Launch the wallet</a>
          <div class="badges">
            <span class="store"><svg viewBox="0 0 24 24" class="i"><path d="M16 3c.1 1.2-.4 2.3-1.1 3.1-.8.9-2 1.5-3.1 1.4-.1-1.2.4-2.4 1.1-3.1C13.6 3.6 14.9 3 16 3Zm3.3 15.3c-.6 1.3-.9 1.9-1.6 3-1 1.6-2.4 3.6-4.2 3.6-1.6 0-2-1-4.1-1-2.1 0-2.6 1-4.1 1-1.8 0-3.1-1.8-4.1-3.4C-1.3 18-1.6 12.3 1.1 9.4 2 8.3 3.5 7.6 5 7.6c1.6 0 2.6 1 4 1 1.3 0 2.1-1 4-1 1.4 0 2.9.8 3.9 2.1-3.4 1.9-2.9 6.8 2.4 8.6Z"/></svg><span><small>Download on the</small><b>App Store</b></span></span>
            <span class="store"><svg viewBox="0 0 24 24" class="i"><path d="M3 3.5 13.5 12 3 20.5c-.3-.2-.5-.6-.5-1V4.5c0-.4.2-.8.5-1Zm12 9.6 2.7 2.2-3.3 1.9-2.4-2 3-2.1Zm0-2.2-3-2.1 2.4-2 3.3 1.9L15 10.9Zm5.2-.2 1.5.8c.7.4.7 1.4 0 1.8l-1.5.8-2.9-1.7 2.9-1.7Z"/></svg><span><small>Get it on</small><b>Google Play</b></span></span>
          </div>
        </div>
        <p class="cta__soon">iOS &amp; Android · rolling out across the GCC</p>
      </div>
    </section>

    <!-- ===================== FAQ ===================== -->
    <section class="section faq" id="faq">
      <header class="section__head reveal">
        <p class="section__eyebrow">FAQ</p>
        <h2 class="section__title">Questions, <span class="grad-brand">answered.</span></h2>
      </header>
      <div class="faq__list">
        <details class="reveal"><summary>What is the NUQD coin?<span class="faq__x" aria-hidden="true"></span></summary><p>NUQD is the platform's native utility token. Holding it unlocks lower trading fees, boosted Nuqd Earn rates, and early access to launchpad allocations. It also powers the Nuqd Launchpad, where Gulf startups launch and grow using the coin — with success fees and ecosystem growth designed to flow back to holders through buybacks and rewards. NUQD is a utility token: its value is not guaranteed and it is subject to applicable regulation.</p></details>
        <details class="reveal"><summary>Are the tokenized stocks and real estate backed by real assets?<span class="faq__x" aria-hidden="true"></span></summary><p>Yes. Every tokenized stock on Nuqd represents fractional exposure to a real global equity, held 1:1 against the underlying share. Every real estate token represents fractional ownership of a real, income-generating property in the Gulf, with rental yield paid out to token holders. These are claims on real assets — not synthetic prices or derivatives.</p></details>
        <details class="reveal"><summary>If I buy a fraction of a Manama apartment, what do I actually own?<span class="faq__x" aria-hidden="true"></span></summary><p>Your token represents a fractional interest in a dedicated legal entity (SPV) that owns the asset — a defined structure, not a promise. Rental or business income received by the SPV is designed to distribute to fraction holders in proportion to their holdings, net of fees and subject to the asset's performance and applicable regulation. You can hold in your Nuqd Account, withdraw to your Wallet, or — where secondary trading is available in your jurisdiction — list your fraction for sale.</p></details>
        <details class="reveal"><summary>Which GCC countries does Nuqd support?<span class="faq__x" aria-hidden="true"></span></summary><p>Nuqd is built for all six GCC markets: Bahrain, Saudi Arabia, the UAE, Kuwait, Qatar, and Oman. You can fund your account directly in BHD, SAR, AED, KWD, QAR, or OMR, and use the full platform in Arabic or English. Availability of specific products may vary by market as we work with regulators in each jurisdiction.</p></details>
        <details class="reveal"><summary>What's the difference between the Nuqd Account and the Nuqd Wallet?<span class="faq__x" aria-hidden="true"></span></summary><p>The <b>Account</b> is managed (custodial): Nuqd safeguards the keys so you can buy, earn, borrow and hold stock and property tokens effortlessly. The <b>Wallet</b> is self-custody: your recovery phrase is generated and encrypted on your device and never leaves it. Use either, or both.</p></details>
        <details class="reveal"><summary>Is Nuqd audited and regulated?<span class="faq__x" aria-hidden="true"></span></summary><p>Nuqd is early software and defaults new self-custody wallets to testnets. Treat it as a preview and don't store significant real funds until it has completed a professional security audit and the relevant licensing for managed services in your region.</p></details>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
