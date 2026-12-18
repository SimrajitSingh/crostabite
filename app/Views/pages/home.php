<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="crostabite-home">
  <section class="crostabite-hero">
    <div class="crostabite-hero-pattern"></div>
    <div class="crostabite-hero-inner">
      <div class="crostabite-hero-visual">
        <div class="crostabite-pizza-glow"></div>
        <div class="crostabite-pizza-frame">
          <img src="assets/images/hero.jpg" alt="Fresh Crostabite pizza">
        </div>
        <span class="ingredient ingredient-tomato"></span>
        <span class="ingredient ingredient-leaf ingredient-leaf-one"></span>
        <span class="ingredient ingredient-leaf ingredient-leaf-two"></span>
        <span class="ingredient ingredient-chilli">✦</span>
        <div class="crostabite-delivery-chip">
          <span><i data-lucide="bike"></i></span>
          <div><small>Your Order</small><strong>Out for Delivery!</strong></div>
        </div>
      </div>

      <div class="crostabite-hero-copy">
        <p class="crostabite-kicker">Freshly made. Stone-fired. Full of flavour.</p>
        <h1>HOT. FRESH.<br><span>MADE TO</span><br>CRAVE.</h1>
        <p class="crostabite-hero-text">Handcrafted pizzas, loaded with flavour and delivered hot to your door.</p>
        <div class="crostabite-hero-buttons">
          <a href="<?= base_url('menu') ?>" class="crostabite-btn crostabite-btn-primary">Order Now</a>
          <a href="<?= base_url('menu') ?>" class="crostabite-btn crostabite-btn-outline">View Menu</a>
        </div>
        <div class="crostabite-hero-stats">
          <?php foreach ([['50k+','Happy Customers'],['4.8★','Avg. Rating'],['30 min','Avg. Delivery']] as [$value,$label]): ?>
            <div><strong><?= $value ?></strong><span><?= $label ?></span></div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <section class="crostabite-service-strip">
    <div class="crostabite-service-inner">
      <?php foreach ([
        ['utensils','Order Your Food','Pick your favourites from our freshly prepared pizza menu.'],
        ['bike','30-Min Delivery','Fast delivery from our kitchen to your door, hot and fresh.'],
        ['badge-check','Premium Ingredients','Fresh produce, quality cheese and dough made with care.'],
      ] as [$icon,$heading,$desc]): ?>
        <div class="crostabite-service-item">
          <div class="crostabite-service-icon"><i data-lucide="<?= $icon ?>"></i></div>
          <div><h3><?= esc($heading) ?></h3><p><?= esc($desc) ?></p></div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="crostabite-promo-line">BUY 1 GET 1 FREE · CODE: <strong>B1G1</strong> <span></span> 20% OFF FIRST ORDER · CODE: <strong>FIRST20</strong></div>
  </section>

  <section class="crostabite-section crostabite-bestsellers">
    <div class="max-w-7xl mx-auto px-4">
      <div class="crostabite-section-heading">
        <div><p>Fan Favourites</p><h2>OUR BEST SELLERS</h2></div>
        <a href="<?= base_url('menu') ?>">View All <i data-lucide="arrow-right"></i></a>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($bestSellers as $pizza): ?><?= view('components/pizza_card', compact('pizza','catalog')) ?><?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="crostabite-cravings">
    <div class="crostabite-dark-pattern"></div>
    <div class="max-w-7xl mx-auto px-4 relative z-10">
      <div class="text-center mb-10"><p class="crostabite-kicker">Choose your mood</p><h2>WHAT ARE YOU <span>CRAVING?</span></h2></div>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php foreach ([['Classic Pizzas','pizza'],['Premium Pizzas','crown'],['Veg Pizzas','leaf'],['Non-Veg Pizzas','drumstick']] as [$label,$icon]): ?>
          <a href="<?= base_url('menu?category='.urlencode($label)) ?>" class="crostabite-category-card">
            <span><i data-lucide="<?= $icon ?>"></i></span><strong><?= esc($label) ?></strong><small>Explore menu</small>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="crostabite-section crostabite-build">
    <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-12 items-center">
      <div class="crostabite-build-image">
        <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591?w=900&h=900&fit=crop&auto=format" alt="Build your perfect pizza">
        <div class="crostabite-image-stamp"><i data-lucide="flame"></i><span>Fresh<br>from oven</span></div>
      </div>
      <div>
        <p class="crostabite-eyebrow">Personalize It</p>
        <h2 class="crostabite-big-heading">BUILD YOUR<br>PERFECT <span>PIZZA</span></h2>
        <p class="crostabite-muted">Start with your favourite base, pick your crust, and pile on the toppings.</p>
        <div class="crostabite-steps">
          <?php foreach ([['01','Choose Your Base','Classic tomato, BBQ, white garlic, or tikka'],['02','Pick Your Crust','Classic, thin crust, or cheese burst'],['03','Load the Toppings','7+ fresh toppings to mix and match']] as [$step,$heading,$desc]): ?>
            <div class="crostabite-step"><span><?= $step ?></span><div><h3><?= esc($heading) ?></h3><p><?= esc($desc) ?></p></div></div>
          <?php endforeach; ?>
        </div>
        <a href="<?= base_url('menu') ?>" class="crostabite-btn crostabite-btn-dark">Start Building <i data-lucide="arrow-right"></i></a>
      </div>
    </div>
  </section>

  <section class="crostabite-why">
    <div class="max-w-7xl mx-auto px-4">
      <div class="text-center mb-12"><p class="crostabite-eyebrow">Why Us</p><h2 class="crostabite-big-heading">WHY <span>CROSTABITE?</span></h2></div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <?php foreach ([['flame','Stone-Fired Flavor','Every pizza fired at 400°C for authentic char and crunch.'],['shield-check','Premium Ingredients','We source only the freshest produce and cheeses.'],['bike','30-Min Delivery','From our kitchen to your door in 30 minutes.'],['heart','Made with Love','Each pizza is handcrafted by expert pizzaiolos.']] as [$icon,$heading,$desc]): ?>
          <div class="crostabite-why-card"><span><i data-lucide="<?= $icon ?>"></i></span><h3><?= esc($heading) ?></h3><p><?= esc($desc) ?></p></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="crostabite-section crostabite-testimonials">
    <div class="max-w-7xl mx-auto px-4">
      <div class="text-center mb-10"><p class="crostabite-eyebrow">Testimonials</p><h2 class="crostabite-big-heading">WHAT OUR <span>FANS SAY</span></h2></div>
      <div class="grid md:grid-cols-3 gap-6">
        <?php foreach ([['Priya S.','Bandra, Mumbai','The Meat Lovers is absolute perfection. Crispy crust, loaded toppings, arrived piping hot.'],['Rahul M.','Andheri, Mumbai','Ordered the Four Cheese and was completely blown away. The cheese burst crust is next level.'],['Ananya K.','Juhu, Mumbai','The Paneer Tikka pizza changed my life. The tikka sauce is incredible. 10/10!']] as [$name,$location,$review]): ?>
          <div class="crostabite-review-card"><?= view('components/stars',['rating'=>5]) ?><p>&quot;<?= esc($review) ?>&quot;</p><strong><?= esc($name) ?></strong><small><?= esc($location) ?></small></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="crostabite-final-cta">
    <div class="crostabite-dark-pattern"></div>
    <div class="max-w-7xl mx-auto px-4 relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
      <div><p class="crostabite-kicker">Fresh pizza is closer than you think</p><h2>HUNGRY? WE'RE <span>30 MINS</span> AWAY.</h2><p>Order now and get 20% off your first pizza.</p></div>
      <a href="<?= base_url('menu') ?>" class="crostabite-btn crostabite-btn-primary">Order Now <i data-lucide="arrow-right"></i></a>
    </div>
  </section>
</div>
<?= $this->endSection() ?>
