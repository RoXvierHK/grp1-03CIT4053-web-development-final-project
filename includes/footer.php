<?php
/*
  Assignment: Final Project Part II
  Project: IKEA Hong Kong Website
  Scope: Output the shared site footer, scripts and closing tags for every dynamic page.
  Group: 1
  Members:
    ZHAO Yuheng    (Student ID: 24545131)
    CAI Peijia     (Student ID: 25522310)
    CHAN Pak Ching (Student ID: 25529697)
  Date: 2026-12-05
*/

/*
  Shared page shell (bottom part).
  Input (optional, set by the page before including this file):
    $extraJs - optional array of extra deferred script paths, e.g. ['js/home-category-strip.js'].
  Output: the shared site footer, floating contact shortcut, Bootstrap and site-shell scripts, and closing tags.
*/
$extraJs = $extraJs ?? [];
?>
    <!-- Global Back-to-top bar: centered divider link on mobile/tablet, fixed left-gutter button on desktop. -->
    <div class="shell back-to-top-wrap">
      <a id="back-to-top" class="site-back-to-top" href="#top" aria-label="Back to top">
        <span class="site-back-to-top__icon" aria-hidden="true"></span>
        <span class="site-back-to-top__label">Back to top</span>
      </a>
    </div>

    <!-- Begin shared site footer: service highlights, 4 link columns, social & payment row, language switcher, and legal bar. -->
    <footer class="home-footer">
      <div class="shell footer-main-links">
        <div class="row g-0 footer-columns-row">
          <div class="col-12 col-md-4 footer-group footer-service-col">
            <section class="mb-4">
              <h2>Home planning service</h2>
              <p>
                IKEA provides a one-stop professional home planning advice, and
                provides a variety of professional services to display your
                favorite furniture and home accessories so that you can make
                better use of the space in your home.
              </p>
              <a
                class="btn btn-dark btn-sm rounded-pill"
                href="https://www.ikea.com.hk/en/campaign/home-planning-service"
                aria-label="Learn more about Home planning service"
                >Learn more</a
              >
            </section>
            <section class="mb-4">
              <h2>IKEA for Business</h2>
              <p>
                From remote products orders, interior planning to delivery and
                assembly, we are here for commercial clients at every stage.
              </p>
              <a
                class="btn btn-dark btn-sm rounded-pill"
                href="https://www.ikea.com.hk/en/ikea-for-business/index"
                aria-label="Learn more about IKEA for Business"
                >Learn more</a
              >
            </section>
          </div>
          <section class="col-12 col-md-2 footer-group footer-group--collapsible">
            <h2>
              <span class="d-none d-md-inline">Services</span>
              <button
                class="footer-collapse-btn d-md-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#footer-services"
                aria-expanded="false"
                aria-controls="footer-services"
              >
                <span>Services</span>
                <svg class="footer-collapse-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
            </h2>
            <ul id="footer-services" class="footer-links collapse d-md-block">
              <li><a href="https://www.ikea.com.hk/en/customerservice/about-service/delivery">Delivery service</a></li>
              <li><a href="https://www.ikea.com.hk/en/customerservice/about-service/pick-up-service">Pick-up service</a></li>
              <li><a href="https://www.ikea.com.hk/en/customerservice/about-service/assembly">Assembly service</a></li>
              <li><a href="https://www.ikea.com.hk/en/customerservice/about-service/installation-services">Installation service</a></li>
              <li><a href="https://www.ikea.com.hk/en/customerservice/about-service/disposal-of-old-furniture-service">Old Furniture Removal</a></li>
              <li><a href="https://www.ikea.com.hk/en/customerservice">See all services</a></li>
            </ul>
          </section>
          <section class="col-12 col-md-2 footer-group footer-group--collapsible">
            <h2>
              <span class="d-none d-md-inline">Help</span>
              <button
                class="footer-collapse-btn d-md-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#footer-help"
                aria-expanded="false"
                aria-controls="footer-help"
              >
                <span>Help</span>
                <svg class="footer-collapse-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
            </h2>
            <ul id="footer-help" class="footer-links collapse d-md-block">
              <li><a href="https://www.ikea.com.hk/en/customerservice/index">Customer services</a></li>
              <li><a href="https://www.ikea.com.hk/en/customerservice/about-shopping/return-policy">Exchange &amp; Return policy</a></li>
              <li><a href="https://www.ikea.com.hk/en/ikea-planner">Planning tools</a></li>
              <li><a href="https://www.ikea.com.hk/en/customerservice/about-product/guarantees-and-warranties">Product Guarantees</a></li>
              <li><a href="contact.php">Contact us</a></li>
              <li><a href="faq.php">FAQ</a></li>
              <li><a href="https://www.ikea.com.hk/en/rescheduling/tracking">Track &amp; Manage order</a></li>
              <li><a href="https://www.ikea.com.hk/en/recalls">Product Recalls</a></li>
            </ul>
          </section>
          <section class="col-12 col-md-2 footer-group footer-group--collapsible">
            <h2>
              <span class="d-none d-md-inline">About</span>
              <button
                class="footer-collapse-btn d-md-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#footer-about"
                aria-expanded="false"
                aria-controls="footer-about"
              >
                <span>About</span>
                <svg class="footer-collapse-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
            </h2>
            <ul id="footer-about" class="footer-links collapse d-md-block">
              <li><a href="https://www.ikea.com.hk/en/about/about-us">About us</a></li>
              <li><a href="https://www.ikea.com.hk/en/about/working-at-the-ikea-group">Working at IKEA</a></li>
              <li><a href="https://www.ikea.com.hk/en/about/people-and-planet">People &amp; planet</a></li>
              <li><a href="https://www.ikea.com.hk/en/where-are-we">Store locator</a></li>
              <li><a href="https://www.ikea.com.hk/en/ikea-food">IKEA food</a></li>
              <li><a href="https://www.ikea.com.hk/en/campaign/ikea-app">IKEA APP</a></li>
            </ul>
          </section>
          <section class="col-12 col-md-2 footer-group footer-group--collapsible">
            <h2>
              <span class="d-none d-md-inline">Popular Products</span>
              <button
                class="footer-collapse-btn d-md-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#footer-popular-products"
                aria-expanded="false"
                aria-controls="footer-popular-products"
              >
                <span>Popular Products</span>
                <svg class="footer-collapse-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
            </h2>
            <ul id="footer-popular-products" class="footer-links collapse d-md-block">
              <li><a href="https://www.ikea.com.hk/en/products/mattresses-and-accessories">Mattresses and accessories</a></li>
              <li><a href="https://www.ikea.com.hk/en/products/sofas-and-armchairs/sofas">Sofas</a></li>
              <li><a href="https://www.ikea.com.hk/en/products/beds">Beds</a></li>
              <li><a href="https://www.ikea.com.hk/en/products/wardrobes-and-chest-of-drawers/wardrobes">Wardrobes</a></li>
              <li><a href="https://www.ikea.com.hk/en/products/sofas-and-armchairs/sofa-beds">Sofa beds</a></li>
              <li><a href="https://www.ikea.com.hk/en/products/bookcase/bookcases">Bookcases</a></li>
              <li><a href="https://www.ikea.com.hk/en/products/childrens-sleep-furniture-bath-and-care/childrens-beds-and-mattresses">Children&#x27;s beds and mattresses</a></li>
              <li><a href="https://www.ikea.com.hk/en/products/wardrobes-and-chest-of-drawers/wardrobe---pax-system">PAX Wardrobe system</a></li>
              <li><a href="https://www.ikea.com.hk/en/products/work-desks/home-desks">Home desks</a></li>
              <li><a href="products.php">Explore More Product</a></li>
            </ul>
          </section>
        </div>

        <!-- Footer social icons, accepted payment methods, and language switcher pill. -->
        <div class="footer-meta-row">
          <div class="footer-meta-left">
            <div class="footer-social-list" aria-label="IKEA Hong Kong social media">
              <a class="footer-social-btn footer-social-btn--facebook" href="https://www.facebook.com/IKEAhongkong" target="_blank" rel="noopener" aria-label="Facebook"><span aria-hidden="true"></span></a>
              <a class="footer-social-btn footer-social-btn--instagram" href="https://www.instagram.com/ikeahongkong" target="_blank" rel="noopener" aria-label="Instagram"><span aria-hidden="true"></span></a>
              <a class="footer-social-btn footer-social-btn--youtube" href="https://www.youtube.com/channel/UCcQ5WlinXufbKizIJHlI4LQ" target="_blank" rel="noopener" aria-label="YouTube"><span aria-hidden="true"></span></a>
              <a class="footer-social-btn footer-social-btn--whatsapp" href="https://bit.ly/4aM90ks" target="_blank" rel="noopener" aria-label="WhatsApp"><span aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="20.23" height="31.99" viewBox="0 0 448 512" fill="currentColor"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7 .9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z" /></svg></span></a>
            </div>
            <div class="footer-payment-list" aria-label="Accepted payment methods">
              <a class="footer-payment-badge" href="https://www.ikea.com.hk/en/customerservice/about-service/financing" aria-label="Visa">
                <img src="img/footer/visa.svg" width="46" height="30" alt="Visa" />
              </a>
              <a class="footer-payment-badge" href="https://www.ikea.com.hk/en/customerservice/about-service/financing" aria-label="MasterCard">
                <img src="img/footer/mastercard.svg" width="45" height="30" alt="MasterCard" />
              </a>
              <a class="footer-payment-badge" href="https://www.ikea.com.hk/en/customerservice/about-service/financing" aria-label="American Express">
                <img src="img/footer/amex.svg" width="30" height="30" alt="American Express" />
              </a>
              <a class="footer-payment-badge" href="https://www.ikea.com.hk/en/customerservice/about-service/financing" aria-label="WeChat Pay">
                <img src="img/footer/wechatpay.svg" width="46" height="30" alt="WeChat Pay" />
              </a>
              <a class="footer-payment-badge" href="https://www.ikea.com.hk/en/customerservice/about-service/financing" aria-label="AlipayHK">
                <img src="img/footer/alipay.svg" width="46" height="30" alt="AlipayHK" />
              </a>
              <a class="footer-payment-badge" href="https://www.ikea.com.hk/en/customerservice/about-service/financing" aria-label="PayMe">
                <img src="img/footer/payme.svg" width="46" height="30" alt="PayMe" />
              </a>
              <a class="footer-payment-badge" href="https://www.ikea.com.hk/en/customerservice/about-service/financing" aria-label="Octopus">
                <img src="img/footer/octopus.svg" width="46" height="30" alt="Octopus" />
              </a>
              <a class="footer-payment-badge" href="https://www.ikea.com.hk/en/customerservice/about-service/financing" aria-label="BoC Pay">
                <img src="img/footer/bocpay.svg" width="30" height="30" alt="BoC Pay" />
              </a>
              <a class="footer-payment-badge" href="https://www.ikea.com.hk/en/customerservice/about-shopping/ikea-gift-card" aria-label="IKEA Gift Card">
                <i class="footer-gift-icon" aria-hidden="true"></i>
              </a>
            </div>
          </div>

          <div class="dropdown footer-lang-wrap">
            <button
              type="button"
              class="footer-lang-btn dropdown-toggle"
              data-bs-toggle="dropdown"
              aria-expanded="false"
            >
              <span>English</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item active" href="index.php" lang="en">English</a></li>
              <li><a class="dropdown-item" href="https://www.ikea.com.hk/zh" lang="zh-Hant" hreflang="zh-Hant">中文</a></li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Bottom copyright and legal links bar matching IKEA HK's footerMainLegal. -->
      <div class="shell footer-legal-shell">
        <div class="footer-legal">
          <p class="footer-legal__copy">&copy; Inter IKEA Systems B.V. 2026</p>
          <ul class="footer-legal__links">
            <li><a href="https://www.ikea.com.hk/en/customerservice/about-shopping/terms-and-conditions/privacy-policy">Privacy Policy</a></li>
            <li><a href="https://www.ikea.com.hk/en/customerservice/about-shopping/terms-and-conditions/terms-of-use">Terms of use</a></li>
            <li><a href="https://www.ikea.com.hk/en/cookie-policy">Cookie Policy</a></li>
          </ul>
        </div>
      </div>
    </footer>
    <!-- End of shared site footer. -->

    <!-- Floating customer service chat button matching IKEA HK's bottom-right yellow shortcut. -->
    <a
      class="home-chat-button"
      href="contact.php"
      aria-label="Chat with IKEA customer service"
    >
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <path
          fill-rule="evenodd"
          clip-rule="evenodd"
          d="M19 4C20.6569 4 22 5.34315 22 7V14C22 15.6569 20.6569 17 19 17H12.4105L8.41366 21H6V17H5C3.34315 17 2 15.6569 2 14V7C2 5.34315 3.34315 4 5 4H19ZM20 7C20 6.44772 19.5523 6 19 6H5C4.44772 6 4 6.44772 4 7V14C4 14.5523 4.44772 15 5 15H8V18.5845L11.5817 15H19C19.5523 15 20 14.5523 20 14V7Z"
          fill="#111111"
        />
      </svg>
    </a>
    <!-- Bootstrap powers dropdowns, collapsible footer lists, search toggle, and navigation drawer. -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>
    <!-- Shared drawer panels, pinned scroll menu, back-to-top button, and hotspot popovers. -->
    <script src="js/site-shell.js" defer></script>
    <?php foreach ($extraJs as $jsFile): ?>
    <script src="<?= htmlspecialchars($jsFile, ENT_QUOTES, 'UTF-8') ?>" defer></script>
    <?php endforeach; ?>
  </body>
</html>
