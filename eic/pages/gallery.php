<?php
/**
 * EIC College — Gallery Page
 */
$page_title = 'Gallery';

// All gallery images with captions and categories
$gallery_items = [
    ['file' => 'image1.jpg',  'caption' => 'EIC College Campus',           'category' => 'campus'],
    ['file' => 'image2.jpg',  'caption' => 'Students at EIC',              'category' => 'students'],
    ['file' => 'image3.jpg',  'caption' => 'Science Laboratory',           'category' => 'facilities'],
    ['file' => 'image4.jpg',  'caption' => 'Annual Sports Meet',           'category' => 'events'],
    ['file' => 'image5.jpg',  'caption' => 'Cultural Program',             'category' => 'events'],
    ['file' => 'image6.jpg',  'caption' => 'Graduation Ceremony',         'category' => 'events'],
    ['file' => 'image7.jpg',  'caption' => 'Principal Sir',         'category' => 'facilities'],
    ['file' => 'image8.jpg',  'caption' => 'Team Members',  'category' => 'facilities'],
    ['file' => 'image9.jpg',  'caption' => 'Program Session',           'category' => 'students'],
    ['file' => 'image10.jpg', 'caption' => 'Science Exhibition',          'category' => 'events'],
    ['file' => 'image11.jpg', 'caption' => 'Farewell Cake ',            'category' => 'campus'],
    ['file' => 'image12.jpg', 'caption' => 'Orientation Program',         'category' => 'events'],
];

$categories = [
    'all'        => 'All Photos',
    'campus'     => 'Campus',
    'students'   => 'Students',
    'facilities' => 'Facilities',
    'events'     => 'Events',
];

require_once BASE_PATH . '/includes/header.php';
?>

<!-- PAGE HERO -->
<div class="page-hero">
  <div class="container">
    <span class="section-tag">Campus Life</span>
    <h1>Gallery</h1>
    <p>Glimpses of life at Everest Innovative College — campus, events, students, and more.</p>
    
  </div>
</div>

<!-- FILTER TABS -->
<section style="padding:48px 0;background:var(--bg-light);">
  <div class="container">
    <!-- Filter Buttons -->
    <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-bottom:36px;">
      <?php foreach ($categories as $key => $label): ?>
      <button class="gallery-filter-btn <?php echo $key === 'all' ? 'active' : ''; ?>"
              data-filter="<?php echo e($key); ?>"
              onclick="filterGallery('<?php echo e($key); ?>', this)">
        <?php echo e($label); ?>
      </button>
      <?php endforeach; ?>
    </div>

    <!-- Gallery Grid -->
    <div class="full-gallery-grid" id="gallery-grid">
      <?php foreach ($gallery_items as $item): ?>
      <div class="full-gallery-item" data-category="<?php echo e($item['category']); ?>">
        <img src="<?php echo img($item['file']); ?>" alt="<?php echo e($item['caption']); ?>"
             loading="lazy"
             onerror="this.parentElement.style.background='var(--bg-section)';this.style.display='none';">
        <div class="full-gallery-overlay">
          <p><?php echo $item['caption']; ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <p id="no-results" style="display:none;text-align:center;color:var(--text-light);font-size:15px;padding:40px 0;">
      No photos found in this category yet.
    </p>
  </div>
</section>

<script>
function filterGallery(cat, btn) {
  // Update active button
  document.querySelectorAll('.gallery-filter-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');

  const items = document.querySelectorAll('.full-gallery-item');
  let visible = 0;
  items.forEach(item => {
    const match = cat === 'all' || item.dataset.category === cat;
    item.style.display = match ? 'block' : 'none';
    if (match) visible++;
  });
  document.getElementById('no-results').style.display = visible === 0 ? 'block' : 'none';
}
</script>

<!-- VIDEO / VIRTUAL TOUR CTA -->
<section style="padding:60px 0;background:var(--primary);text-align:center;">
  <div class="container">
    <span class="section-tag" style="background:var(--accent);">Take a Tour</span>
    <h2 style="font-family:'Playfair Display',serif;font-size:32px;color:#fff;margin:16px 0 12px;">Experience EIC in Person</h2>
    <p style="color:rgba(255,255,255,.75);font-size:16px;max-width:520px;margin:0 auto 28px;line-height:1.7;">
      Photos only tell part of the story. Visit our campus to see our facilities, meet our faculty, and get a feel for life at Everest Innovative College.
    </p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
      <a href="<?php echo page_url('contact'); ?>" class="btn-primary" style="display:inline-block;">Schedule a Visit</a>
      <a href="<?php echo page_url('admissions'); ?>" class="btn-outline" style="display:inline-block;">Apply Now</a>
    </div>
  </div>
</section>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
