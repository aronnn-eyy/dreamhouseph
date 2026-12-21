<?php $title='About'; require 'includes/header.php';
$who=[
 ['First-time buyers','First-time homebuyers','Start with what you can comfortably pay each month. We help you compare projects and understand each step before you reserve.'],
 ['Growing families','Growing families looking for a better home','Compare house models by bedrooms, baths and outdoor space, and look at the community your children will grow up in.'],
 ['OFWs','Overseas Filipino Workers investing in the Philippines','Explore projects from wherever you work, and ask us for the details you need before deciding.'],
 ['Investors','Property investors seeking long-term opportunities','Compare developments and locations side by side with your long-term goals in mind.']]; ?>
<link rel="stylesheet" href="assets/css/about.css?v=<?=filemtime(__DIR__.'/assets/css/about.css')?>">
<div class="ab">
<section><div class="container"><div class="row g-5 align-items-center">
 <div class="col-lg-5"><h1>About Dream House PH</h1><p class="ab-motto">Turning dreams into homes</p>
  <p class="lead">Every family deserves a place they can truly call home. We help Filipinos find the property that matches their dreams, lifestyle and future goals.</p>
  <a class="btn btn-warning" href="project.php">See our projects</a></div>
 <div class="col-lg-7"><figure class="ab-photo"><?=img(IMG.'2026/03/filipino-family-outside-together-thumb.jpg','A Filipino family walking hand in hand outdoors',2)?></figure></div>
</div></div></section>
<section class="pt-0"><div class="container"><div class="col-lg-8 mx-auto">
 <h2>Para sa Pamilya, Para sa Pangarap</h2>
 <p>Dream House PH is a platform where buyers can explore a wide range of properties, from modern condominiums in the city to spacious house and lot communities in peaceful suburban locations.</p>
 <p class="mb-0">By partnering with respected developers such as Antel Land, we make it easier for individuals, families and investors to find homes that offer comfort and long-term value.</p>
</div></div></section>
<section class="ab-goals"><div class="container"><div class="row g-5">
 <div class="col-md-6"><h2>Our vision</h2><p class="mb-0">To become one of the most trusted real estate platforms in the Philippines, where buyers can confidently explore options, compare developments and make informed decisions, with trusted developers and professional guidance in one place.</p></div>
 <div class="col-md-6 ps-md-5"><h2>Our mission</h2><p class="mb-0">To help Filipinos achieve homeownership through access to quality projects, transparent information and reliable guidance, whether you are buying your first home, investing or planning for your family’s future.</p></div>
</div></div></section>
<section class="ab-who"><div class="container"><h2>Who we serve</h2><div class="row g-4">
 <div class="col-md-5"><div class="nav nav-pills flex-column" role="tablist"><?php foreach($who as $i=>$w): ?><button type="button" class="nav-link<?=$i?'':' active'?>" id="wt<?=$i?>" data-bs-toggle="pill" data-bs-target="#wp<?=$i?>" role="tab" aria-controls="wp<?=$i?>" aria-selected="<?=$i?'false':'true'?>"><?=e($w[0])?></button><?php endforeach; ?></div></div>
 <div class="col-md-7"><div class="tab-content"><?php foreach($who as $i=>$w): ?><div class="tab-pane fade<?=$i?'':' show active'?>" id="wp<?=$i?>" role="tabpanel" aria-labelledby="wt<?=$i?>"><h3><?=e($w[1])?></h3><p><?=e($w[2])?></p></div><?php endforeach; ?></div></div>
</div></div></section>
<section class="pt-0"><div class="container"><h2>How we help you buy</h2><ol class="ab-steps row g-4">
 <li class="col-md-4"><h3>Explore</h3><p>Browse condominiums and house and lot communities.</p></li>
 <li class="col-md-4"><h3>Compare</h3><p>Weigh developments, house models and locations side by side.</p></li>
 <li class="col-md-4"><h3>Decide</h3><p>Talk to us for the information and guidance you need.</p></li>
</ol></div></section>
<section class="ab-proj pt-0"><div class="container"><h2>Explore our projects</h2><div class="row g-4">
 <div class="col-md-6"><a href="project.php?p=antel-grand-village"><?=img(IMG.'2026/03/antel-grand-village-full-areal-view.jpg','Aerial view of Antel Grand Village')?><h3>Antel Grand Village</h3></a></div>
 <div class="col-md-6"><a href="project.php?p=anyana"><?=img(IMG.'2026/03/anyana-full-arial-view-with-label.jpg','Aerial view of Anyana')?><h3>Anyana</h3></a></div>
</div></div></section>
<section class="ab-end"><div class="container"><div class="row g-5 align-items-center">
 <div class="col-md-6"><figure><?=img(IMG.'2026/03/handing-over-dream-house-keys-image.jpg','Handing over the keys to a new home')?></figure></div>
 <div class="col-md-6"><h2>Our commitment</h2><p>We are committed to helping every client take a confident step toward owning a home. Buying one is more than a financial decision: it is about security, memories and a better future for your family.</p>
  <p class="ab-motto">Every dream deserves a home.</p><a class="btn btn-warning" href="contact.php"><i class="bi bi-chat-dots"></i> Talk to us</a></div>
</div></div></section>
</div>
<?php require 'includes/footer.php'; ?>
